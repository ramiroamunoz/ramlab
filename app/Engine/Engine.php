<?php
declare(strict_types=1);

namespace RamLab\Engine;

use PDOException;
use RamLab\Core\Database;
use RamLab\Core\HttpException;
use RamLab\Engine\Contracts\GameModule;

/**
 * Motor experimental común.
 *
 * Gobierna sesiones, rondas, grupos, roles, decisiones, agentes, plazos y pagos.
 * Delega en el módulo de cada juego únicamente las reglas y el cálculo de pagos.
 * Toda mutación ocurre dentro de una transacción que bloquea la fila de la instancia
 * (SELECT … FOR UPDATE); así dos solicitudes simultáneas no pueden resolver dos veces.
 */
final class Engine
{
    public const ONLINE_SECONDS = 20;

    public function __construct(private readonly Database $db)
    {
    }

    /* =========================================================================
     * Arranque de la partida
     * ====================================================================== */

    public function start(int $sessionId): int
    {
        return $this->db->transaction(function () use ($sessionId): int {
            $s = $this->db->one('SELECT * FROM sessions WHERE id = ? FOR UPDATE', [$sessionId]);
            if (!$s || $s['status'] !== 'open') {
                throw new HttpException(422, 'La sesión no está abierta para iniciar una partida.');
            }
            $eg = $this->db->one(
                'SELECT eg.*, gv.manifest_json FROM experiment_games eg JOIN game_versions gv ON gv.id = eg.game_version_id
                 WHERE eg.experiment_id = ? ORDER BY eg.sort_order LIMIT 1',
                [$s['experiment_id']]
            );
            if (!$eg) {
                throw new HttpException(422, 'El experimento no tiene juegos configurados.');
            }
            if ($this->db->value('SELECT id FROM game_instances WHERE session_id = ? AND experiment_game_id = ?', [$sessionId, $eg['id']])) {
                throw new HttpException(422, 'La partida ya fue iniciada en esta sesión.');
            }
            $manifest = json_decode($eg['manifest_json'], true);
            $stored = json_decode($eg['params_json'], true);
            $params = $stored['engine'] + $stored['game'] + ['game_key' => $stored['game_key']];
            $module = Registry::module($manifest['key']);
            $size = $module->groupSize($params);

            $hrows = $this->db->all(
                "SELECT id, condition_id FROM participants WHERE session_id = ? AND is_bot = 0 AND status = 'joined' AND pre_done_at IS NOT NULL ORDER BY id",
                [$sessionId]
            );
            $humans = array_map('intval', array_column($hrows, 'id'));
            if ($humans === []) {
                throw new HttpException(422, 'Todavía no hay participantes confirmados en la sala (instrucciones leídas y cuestionario previo completo, si lo hay).');
            }

            $profileId = fn (string $k): int => (int) ($this->db->value('SELECT id FROM bot_profiles WHERE profile_key = ?', [$manifest['key'] . '.' . $k])
                ?: $this->db->value('SELECT id FROM bot_profiles WHERE profile_key = ?', [$k]));
            $botProfileId = $profileId($params['bot_profile']);
            // Población de agentes: con pesos, cada agente recibe un perfil sorteado con la semilla (reproducible).
            $mix = array_filter((array) ($params['bot_mix'] ?? []), static fn ($w, $k) => (int) $w > 0 && isset($manifest['bots'][$k]), ARRAY_FILTER_USE_BOTH);
            $mixIds = [];
            foreach ($mix as $k => $w) {
                $mixIds[$k] = $profileId((string) $k);
            }
            $fixedGroups = null;
            $now = $this->db->now();
            $mixSeed = Prng::childSeed($s['seed'], 'botmix:' . $sessionId);
            // Los agentes heredan la condición de la partición que completan: nunca se mezclan tratamientos en un grupo.
            $makeBot = function (?int $cond) use ($sessionId, $botProfileId, $now, $mix, $mixIds, $mixSeed): int {
                $n = (int) $this->db->value('SELECT COUNT(*) FROM participants WHERE session_id = ? AND is_bot = 1', [$sessionId]) + 1;
                $pid = $botProfileId;
                if (count($mix) > 1) {
                    $r = Prng::derive($mixSeed, 'bot:' . $n)->float() * array_sum($mix);
                    foreach ($mix as $k => $w) {
                        $r -= $w;
                        if ($r < 0) {
                            $pid = $mixIds[$k];
                            break;
                        }
                    }
                }
                return $this->db->insert('participants', [
                    'session_id' => $sessionId, 'code' => sprintf('B-%03d', $n), 'is_bot' => 1,
                    'bot_profile_id' => $pid ?: null, 'condition_id' => $cond, 'status' => 'playing', 'joined_at' => $now,
                ]);
            };
            $byCond = [];
            foreach ($hrows as $h) {
                $byCond[(int) $h['condition_id']][] = (int) $h['id'];
            }
            if ($params['modality'] === 'individual') {
                $fixedGroups = [];
                foreach ($hrows as $h) {
                    $g = [(int) $h['id']];
                    for ($i = 1; $i < $size; $i++) {
                        $g[] = $makeBot($h['condition_id'] !== null ? (int) $h['condition_id'] : null);
                    }
                    $fixedGroups[] = $g;
                }
            } else {
                foreach ($byCond as $cond => $members) {
                    $need = $size === 0 ? max(0, 2 - count($members)) : (count($members) % $size === 0 ? 0 : $size - count($members) % $size);
                    for ($i = 0; $i < $need; $i++) {
                        $makeBot($cond ?: null);
                    }
                }
            }
            $this->db->run(
                "UPDATE participants SET status = 'playing' WHERE session_id = ? AND is_bot = 0 AND status = 'joined' AND pre_done_at IS NOT NULL",
                [$sessionId]
            );
            $seed = Prng::childSeed($s['seed'], 'game:' . $eg['sort_order']);
            $instanceId = $this->db->insert('game_instances', [
                'session_id'         => $sessionId,
                'experiment_game_id' => $eg['id'],
                'status'             => 'running',
                'current_round'      => 0,
                'params_json'        => json_encode($params, JSON_UNESCAPED_UNICODE),
                'state_json'         => json_encode([
                    'module' => $manifest['key'], 'fixed_groups' => $fixedGroups, 'slots' => (object) [],
                    'history' => (object) [], 'payment_round' => null,
                ]),
                'seed'       => $seed,
                'started_at' => $now,
            ]);
            $this->db->update('sessions', ['status' => 'running'], 'id = ?', [$sessionId]);
            $this->event($sessionId, $instanceId, null, 'game_started', ['participants' => count($humans), 'group_size' => $size]);
            $inst = $this->lockInstance($instanceId);
            $this->openRound($inst, 1);
            $this->bump($instanceId);
            return $instanceId;
        });
    }

    /* =========================================================================
     * Rondas
     * ====================================================================== */

    private function openRound(array $inst, int $roundNo): void
    {
        $params = $inst['params'];
        $module = $this->module($inst);
        $state = $inst['state'];
        $size = $module->groupSize($params);
        $prows = $this->db->all(
            "SELECT id, condition_id FROM participants WHERE session_id = ? AND status = 'playing' ORDER BY id",
            [$inst['session_id']]
        );
        $condOf = [];
        $parts = [];
        foreach ($prows as $r) {
            $condOf[(int) $r['id']] = (int) $r['condition_id'];
            $parts[(int) $r['condition_id']][] = (int) $r['id'];
        }
        $overrides = $this->conditionOverrides((int) $inst['session_id']);
        $groupSize = $size;
        $prng = Prng::derive($inst['seed'], "round:$roundNo:matching");
        $groups = [];
        // Con grupos fijos se reutilizan tal cual; si no, cada condición se empareja por separado.
        foreach ($state['fixed_groups'] !== null ? [0 => array_keys($condOf)] : $parts as $pids) {
            $sz = $groupSize === 0 ? count($pids) : $groupSize;
            array_push($groups, ...Matcher::form(
                $pids,
                $sz,
                $roundNo,
                $params['matching'],
                $params['role_assignment'],
                $state['fixed_groups'],
                (array) $state['slots'],
                (array) $state['history'],
                $prng
            ));
        }
        if ($size === 0) {
            $size = max(array_map('count', $groups) ?: [0]);
        }
        if ($params['matching'] === 'partner' && $state['fixed_groups'] === null) {
            $state['fixed_groups'] = array_map(static fn ($g) => array_values($g), $groups);
        }

        // Si el grupo es mayor que la lista de roles (p. ej., toda la sala), los roles se alternan en ciclo.
        $base = array_values($module->roles($params));
        $roles = [];
        for ($i = 0; $i < max($size, count($base)); $i++) {
            $roles[] = $base[$i % count($base)];
        }
        $now = microtime(true);
        $roundGroups = [];
        $slots = (array) $state['slots'];
        $history = (array) $state['history'];
        foreach ($groups as $i => $g) {
            $gk = $i + 1;
            $members = [];
            foreach ($g as $slot => $pid) {
                $members[$pid] = $roles[$slot];
                $slots[$pid] = $slot;
            }
            foreach (Matcher::pairsOf($g) as $key) {
                $history[$key] = ($history[$key] ?? 0) + 1;
            }
            $cond = $condOf[(int) reset($g)] ?? 0;
            $ovr = $overrides[$cond] ?? [];
            $gstate = $module->initGroupState($ovr ? array_replace($params, $ovr) : $params, $members);
            // Instante de apertura del grupo y temporizadores relativos (para relojes y mercados continuos).
            $gstate['t0'] = $now;
            foreach (['wake_in' => 'wake_at', 'ends_in' => 'ends_at'] as $rel => $abs) {
                if (isset($gstate[$rel])) {
                    $gstate[$abs] = $now + (float) $gstate[$rel];
                    unset($gstate[$rel]);
                }
            }
            $roundGroups[(string) $gk] = [
                'cond'          => $cond ?: null,
                'ovr'           => $ovr ?: null,
                'members'       => $members,
                'state'         => $gstate,
                'stage'         => $gstate['stage'] ?? '',
                'stage_started' => $now,
                'resolved'      => false,
                'excluded'      => false,
                'outcome'       => null,
                'payoffs'       => null,
            ];
        }
        $roundId = $this->db->insert('rounds', [
            'game_instance_id' => $inst['id'],
            'round_no'         => $roundNo,
            'status'           => 'open',
            'state_json'       => json_encode(['groups' => $roundGroups, 'results_until' => null], JSON_UNESCAPED_UNICODE),
            'started_at'       => now_ms(),
        ]);
        foreach ($roundGroups as $gk => $grp) {
            foreach ($grp['members'] as $pid => $role) {
                $this->db->insert('pairings', ['round_id' => $roundId, 'participant_id' => $pid, 'group_key' => (int) $gk, 'role' => $role]);
            }
        }
        $state['slots'] = $slots;
        $state['history'] = $history;
        $this->db->update('game_instances', [
            'current_round' => $roundNo,
            'state_json'    => json_encode($state, JSON_UNESCAPED_UNICODE),
        ], 'id = ?', [$inst['id']]);
        $this->event($inst['session_id'], $inst['id'], null, 'round_started', ['round' => $roundNo, 'groups' => count($roundGroups)]);

        $inst['state'] = $state;
        $inst['current_round'] = $roundNo;
        $this->process($inst, $this->loadRound($inst['id'], $roundNo), false);
    }

    /**
     * Ejecuta agentes, plazos vencidos y resoluciones hasta que no haya nada pendiente.
     * Devuelve true si algo cambió.
     */
    private function process(array $inst, array $round, bool $checkTimeouts): bool
    {
        if ($round['status'] !== 'open') {
            return false;
        }
        $module = $this->module($inst);
        $params = $inst['params'];
        $rs = $round['state'];
        $decisions = $this->loadDecisions((int) $round['id']);
        $bots = $this->botProfiles((int) $inst['session_id']);
        $history = $this->loadHistory((int) $inst['id'], (int) $round['round_no']);
        $changed = false;
        $now = microtime(true);

        foreach ($rs['groups'] as $gk => &$grp) {
            if ($grp['resolved']) {
                continue;
            }
            for ($guard = 0; $guard < 200; $guard++) {
                $ctx = $this->ctx($params, (int) $round['round_no'], (int) $gk, $grp, $decisions, $now, $history, $inst['seed'], $bots);
                if ($module->isGroupComplete($ctx)) {
                    $this->resolveGroup($module, $ctx, $grp, (int) $round['id']);
                    $changed = true;
                    break;
                }
                $pending = $module->pendingActions($ctx);
                $acted = false;
                foreach ($pending as [$pid, $type]) {
                    if (isset($bots[$pid])) {
                        $prng = Prng::derive($inst['seed'], "round:{$round['round_no']}:group:$gk:bot:$pid:$type");
                        $profile = $bots[$pid];
                        // Error de ejecución: con la probabilidad indicada, el agente actúa esta vez con otro perfil del juego.
                        $noise = (int) ($params['bot_noise'] ?? 0);
                        if ($noise > 0) {
                            $others = array_values(array_diff(array_keys(Registry::manifest($inst['state']['module'])['bots']), [$profile]));
                            $np = Prng::derive($inst['seed'], "round:{$round['round_no']}:group:$gk:bot:$pid:$type:noise");
                            if ($others !== [] && $np->chance($noise / 100)) {
                                $profile = $others[$np->int(0, count($others) - 1)];
                                $this->event($inst['session_id'], $inst['id'], $pid, 'bot_tremble', ['round' => $round['round_no'], 'action' => $type, 'as' => $profile]);
                            }
                        }
                        $payload = $module->bot($profile)->decide($ctx, $pid, $type, $prng);
                        $this->record($module, $ctx, $grp, $decisions, (int) $round['id'], $pid, $type, $payload, 'bot', null, null);
                        $acted = true;
                        break;
                    }
                }
                if (!$acted && $checkTimeouts && $this->expired($params, $grp, $now) && $pending !== []) {
                    $policy = $params['timeout_policy'];
                    if ($policy === 'exclude') {
                        $this->excludeGroup($grp, (int) $round['id'], (int) $gk);
                        $changed = true;
                        break;
                    }
                    [$pid, $type] = $pending[0];
                    if ($policy === 'bot_substitute') {
                        $prng = Prng::derive($inst['seed'], "round:{$round['round_no']}:group:$gk:timeout:$pid:$type");
                        $payload = $module->bot($params['bot_profile'])->decide($ctx, $pid, $type, $prng);
                    } else {
                        $payload = $module->defaultAction($ctx, $pid, $type);
                    }
                    $this->record($module, $ctx, $grp, $decisions, (int) $round['id'], $pid, $type, $payload, 'timeout', null, null);
                    $this->event($inst['session_id'], $inst['id'], $pid, 'decision_timeout', ['round' => $round['round_no'], 'action' => $type, 'policy' => $policy]);
                    $acted = true;
                }
                if (!$acted) {
                    break;
                }
                $changed = true;
            }
            if (!$grp['resolved']) {
                $ctx = $this->ctx($params, (int) $round['round_no'], (int) $gk, $grp, $decisions, $now, $history, $inst['seed'], $bots);
                $wake = $module->wakeAt($ctx);
                $old = $grp['state']['wake_at'] ?? null;
                if ($wake !== $old) {
                    if ($wake === null) {
                        unset($grp['state']['wake_at']);
                    } else {
                        $grp['state']['wake_at'] = $wake;
                    }
                    // Un evento programado ya ocurrido (p. ej., un agente que se retira) cambia lo que ven los participantes.
                    $changed = true;
                }
            }
        }
        unset($grp);

        $allResolved = array_reduce($rs['groups'], static fn ($c, $g) => $c && $g['resolved'], true);
        if ($allResolved) {
            $rs['results_until'] = $now + $params['results_seconds'];
            $this->db->update('rounds', [
                'status' => 'resolved', 'state_json' => json_encode($rs, JSON_UNESCAPED_UNICODE), 'resolved_at' => now_ms(),
            ], 'id = ?', [$round['id']]);
            $this->event($inst['session_id'], $inst['id'], null, 'round_resolved', ['round' => $round['round_no']]);
            $n = (int) $round['round_no'];
            if ($n >= (int) $params['rounds'] || !$module->continues($params, $n, Prng::derive($inst['seed'], "continue:$n"))) {
                $this->finish($inst);
            }
            return true;
        }
        if ($changed) {
            $this->db->update('rounds', ['state_json' => json_encode($rs, JSON_UNESCAPED_UNICODE)], 'id = ?', [$round['id']]);
        }
        return $changed;
    }

    private function record(GameModule $module, GroupContext $ctx, array &$grp, array &$decisions, int $roundId, int $pid, string $type, array $payload, string $origin, ?string $idem, ?int $rtMs): void
    {
        [$clean, $error] = $module->validateAction($ctx, $pid, $type, $payload);
        if ($error !== null) {
            throw new HttpException(422, $error);
        }
        $this->db->insert('decisions', [
            'round_id'        => $roundId,
            'participant_id'  => $pid,
            'group_key'       => $ctx->groupKey,
            'role'            => $ctx->members[$pid],
            'action_type'     => $type,
            'payload_json'    => json_encode($clean, JSON_UNESCAPED_UNICODE),
            'value_num'       => $module->decisionValue($type, $clean),
            'rt_ms'           => $rtMs,
            'origin'          => $origin,
            'idempotency_key' => $idem,
            'created_at'      => now_ms(),
        ]);
        $decisions[$ctx->groupKey][$pid][$type] = $clean;
        $newState = $module->applyAction($ctx->withDecision($pid, $type, $clean), $pid, $type, $clean);
        $grp['state'] = $newState;
        if (($newState['stage'] ?? '') !== $grp['stage']) {
            $grp['stage'] = $newState['stage'] ?? '';
            $grp['stage_started'] = microtime(true);
        }
    }

    private function resolveGroup(GameModule $module, GroupContext $ctx, array &$grp, int $roundId): void
    {
        $res = $module->resolveGroup($ctx);
        foreach ($ctx->members as $pid => $role) {
            $this->db->insert('rewards', [
                'round_id' => $roundId, 'participant_id' => $pid, 'group_key' => $ctx->groupKey,
                'points' => round((float) ($res['payoffs'][$pid] ?? 0), 2), 'rule' => $res['outcome']['rule'] ?? 'game', 'created_at' => now_ms(),
            ]);
        }
        $grp['resolved'] = true;
        $grp['outcome'] = $res['outcome'];
        $grp['payoffs'] = $res['payoffs'];
        $grp['state']['ended_at'] = $ctx->now;
        unset($grp['state']['wake_at']);
    }

    private function excludeGroup(array &$grp, int $roundId, int $gk): void
    {
        foreach ($grp['members'] as $pid => $role) {
            $this->db->insert('rewards', [
                'round_id' => $roundId, 'participant_id' => $pid, 'group_key' => $gk,
                'points' => 0, 'rule' => 'excluded_timeout', 'created_at' => now_ms(),
            ]);
        }
        $grp['resolved'] = true;
        $grp['excluded'] = true;
        $grp['outcome'] = ['excluded' => true, 'rule' => 'excluded_timeout'];
        $grp['payoffs'] = array_fill_keys(array_keys($grp['members']), 0);
    }

    private function finish(array $inst): void
    {
        $state = $inst['state'];
        $rule = $inst['params']['payment_rule'];
        // Rondas efectivamente jugadas (puede ser menor que el máximo si el horizonte es aleatorio).
        $rounds = max(1, (int) $inst['current_round']);
        $state['payment_round'] = match ($rule) {
            'random_round' => Prng::derive($inst['seed'], 'payment')->int(1, $rounds),
            'last_round'   => $rounds,
            default        => null,
        };
        $this->db->update('game_instances', [
            'status' => 'finished', 'finished_at' => $this->db->now(), 'state_json' => json_encode($state, JSON_UNESCAPED_UNICODE),
        ], 'id = ?', [$inst['id']]);
        $this->db->run("UPDATE participants SET status = 'finished' WHERE session_id = ? AND status = 'playing'", [$inst['session_id']]);
        $this->event($inst['session_id'], $inst['id'], null, 'game_finished', ['payment_round' => $state['payment_round']]);
    }

    private function expired(array $params, array $grp, float $now): bool
    {
        $ds = (int) $params['decision_seconds'];
        return $ds > 0 && $now >= $grp['stage_started'] + $ds;
    }

    /* =========================================================================
     * Resolución perezosa: se invoca en cada consulta de estado
     * ====================================================================== */

    public function tick(int $instanceId): bool
    {
        $inst = $this->db->one(
            'SELECT gi.*, s.status AS session_status FROM game_instances gi JOIN sessions s ON s.id = gi.session_id WHERE gi.id = ?',
            [$instanceId]
        );
        if (!$inst || $inst['status'] !== 'running' || $inst['session_status'] !== 'running') {
            return false;
        }
        if (!$this->somethingDue($inst)) {
            return false;
        }
        return $this->db->transaction(function () use ($instanceId): bool {
            $inst = $this->lockInstance($instanceId);
            if ($inst['status'] !== 'running' || $inst['session_status'] !== 'running') {
                return false;
            }
            $round = $this->loadRound($instanceId, (int) $inst['current_round']);
            $changed = false;
            if ($round['status'] === 'open') {
                $changed = $this->process($inst, $round, true);
            } elseif ((float) ($round['state']['results_until'] ?? 0) <= microtime(true)
                && (int) $inst['current_round'] < (int) $inst['params']['rounds']) {
                $this->openRound($inst, (int) $inst['current_round'] + 1);
                $changed = true;
            }
            if ($changed) {
                $this->bump($instanceId);
            }
            return $changed;
        });
    }

    private function somethingDue(array $inst): bool
    {
        $params = json_decode($inst['params_json'], true);
        $round = $this->db->one('SELECT status, state_json FROM rounds WHERE game_instance_id = ? AND round_no = ?', [$inst['id'], $inst['current_round']]);
        if (!$round) {
            return false;
        }
        $rs = json_decode($round['state_json'], true);
        $now = microtime(true);
        if ($round['status'] === 'resolved') {
            return (int) $inst['current_round'] < (int) $params['rounds'] && (float) ($rs['results_until'] ?? 0) <= $now;
        }
        foreach ($rs['groups'] as $g) {
            if ($g['resolved']) {
                continue;
            }
            // Juegos con reloj (subastas, mercados continuos) piden ser despertados en un instante dado.
            if ($this->expired($params, $g, $now) || (isset($g['state']['wake_at']) && (float) $g['state']['wake_at'] <= $now)) {
                return true;
            }
        }
        return false;
    }

    /* =========================================================================
     * Decisiones humanas
     * ====================================================================== */

    public function submit(array $participant, string $type, array $payload, ?string $idem, ?int $rtMs): array
    {
        $instanceId = (int) $this->db->value(
            "SELECT id FROM game_instances WHERE session_id = ? AND status IN ('running','finished') ORDER BY id DESC LIMIT 1",
            [$participant['session_id']]
        );
        if (!$instanceId) {
            throw new HttpException(422, 'La partida todavía no comenzó.');
        }
        if ($idem !== null && !preg_match('/^[0-9a-f-]{36}$/', $idem)) {
            $idem = null;
        }
        try {
            return $this->db->transaction(function () use ($instanceId, $participant, $type, $payload, $idem, $rtMs): array {
                $inst = $this->lockInstance($instanceId);
                if ($idem !== null && $this->db->value('SELECT id FROM decisions WHERE idempotency_key = ?', [$idem])) {
                    return ['ok' => true, 'duplicate' => true];
                }
                if ($inst['session_status'] !== 'running' || $inst['status'] !== 'running') {
                    throw new HttpException(422, $inst['session_status'] === 'paused' ? 'La sesión está en pausa.' : 'La partida no está activa.');
                }
                $round = $this->loadRound($instanceId, (int) $inst['current_round']);
                $pid = (int) $participant['id'];
                $gk = $this->groupOf($round, $pid);
                if ($gk === null || $round['status'] !== 'open') {
                    throw new HttpException(422, 'No corresponde decidir en este momento.');
                }
                $grp = $round['state']['groups'][$gk];
                if ($grp['resolved']) {
                    throw new HttpException(422, 'Esta ronda ya fue resuelta.');
                }
                $now = microtime(true);
                if ($this->expired($inst['params'], $grp, $now)) {
                    $this->process($inst, $round, true);
                    $this->bump($instanceId);
                    throw new HttpException(422, 'El plazo para decidir venció.');
                }
                $module = $this->module($inst);
                $decisions = $this->loadDecisions((int) $round['id']);
                $ctx = $this->ctx($inst['params'], (int) $round['round_no'], (int) $gk, $grp, $decisions, $now, $this->loadHistory($instanceId, (int) $round['round_no']), $inst['seed'], $this->botProfiles((int) $inst['session_id']));
                $isPending = false;
                foreach ($module->pendingActions($ctx) as [$p, $t]) {
                    if ($p === $pid && $t === $type) {
                        $isPending = true;
                    }
                }
                if (!$isPending) {
                    throw new HttpException(422, 'Esa decisión no corresponde en este momento.');
                }
                $rs = $round['state'];
                $this->record($module, $ctx, $rs['groups'][$gk], $decisions, (int) $round['id'], $pid, $type, $payload, 'human', $idem, $rtMs);
                $this->db->update('rounds', ['state_json' => json_encode($rs, JSON_UNESCAPED_UNICODE)], 'id = ?', [$round['id']]);
                $round['state'] = $rs;
                $this->process($inst, $round, false);
                $this->bump($instanceId);
                return ['ok' => true];
            });
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return ['ok' => true, 'duplicate' => true];
            }
            throw $e;
        }
    }

    /* =========================================================================
     * Vista del participante
     * ====================================================================== */

    public function participantState(array $participant): array
    {
        $session = $this->db->one('SELECT id, status, experiment_id FROM sessions WHERE id = ?', [$participant['session_id']]);
        $instance = $this->db->one('SELECT id FROM game_instances WHERE session_id = ? ORDER BY id DESC LIMIT 1', [$session['id']]);
        if ($instance) {
            $this->tick((int) $instance['id']);
            $instance = $this->db->one(
                'SELECT gi.*, s.status AS session_status FROM game_instances gi JOIN sessions s ON s.id = gi.session_id WHERE gi.id = ?',
                [$instance['id']]
            );
        }
        $base = [
            'server_now' => (int) round(microtime(true) * 1000),
            'session'    => $session['status'],
            'me'         => ['code' => $participant['code']],
        ];
        $statusNow = $this->db->value('SELECT status FROM participants WHERE id = ?', [$participant['id']]);
        if (!$instance) {
            return $base + ['v' => 's:' . $session['status'], 'phase' => $session['status'] === 'closed' ? 'closed' : 'lobby'];
        }
        $v = 's:' . $session['status'] . ':' . $instance['version'];
        if ($statusNow === 'waiting' || $statusNow === 'joined') {
            return $base + ['v' => $v, 'phase' => 'late'];
        }
        $inst = $this->decorate($instance);
        $module = $this->module($inst);
        $round = $this->loadRound((int) $inst['id'], (int) $inst['current_round']);
        $pid = (int) $participant['id'];
        $gk = $this->groupOf($round, $pid);
        $history = $this->db->all(
            'SELECT r.round_no, rw.points FROM rewards rw JOIN rounds r ON r.id = rw.round_id
             WHERE rw.participant_id = ? AND r.game_instance_id = ? ORDER BY r.round_no',
            [$pid, $inst['id']]
        );
        $total = round(array_sum(array_map('floatval', array_column($history, 'points'))), 2);
        $out = $base + [
            'v'      => $v,
            'module' => $inst['state']['module'],
            'round'  => (int) $inst['current_round'],
            'rounds' => (int) $inst['params']['rounds'],
            'rounds_hidden' => ($inst['params']['horizon'] ?? '') === 'random',
            'history' => array_map(static fn ($h) => ['round' => (int) $h['round_no'], 'points' => (float) $h['points']], $history),
            'total'  => $total,
            'unit'   => $inst['params']['unit'] ?? 'puntos',
        ];
        if ($gk === null) {
            return $out + ['phase' => 'late'];
        }
        $grp = $round['state']['groups'][$gk];
        $decisions = $this->loadDecisions((int) $round['id']);
        $ctx = $this->ctx($inst['params'], (int) $round['round_no'], (int) $gk, $grp, $decisions, microtime(true), $this->loadHistory((int) $inst['id'], (int) $round['round_no']), $inst['seed'], $this->botProfiles((int) $inst['session_id']));
        $out['view'] = $module->viewFor($ctx, $pid, $grp['resolved'] ? $grp['outcome'] : null);
        $out['excluded'] = $grp['excluded'];
        $out['role'] = $grp['members'][$pid] ?? null;

        if ($inst['session_status'] === 'paused') {
            return $out + ['phase' => 'paused'];
        }
        if ($inst['status'] === 'finished' || $inst['status'] === 'aborted') {
            $pr = $inst['state']['payment_round'] ?? null;
            $paid = $pr === null ? $total : $this->pointsInRound($history, (int) $pr);
            $postPending = $this->db->value('SELECT post_done_at FROM participants WHERE id = ?', [$pid]) === null
                && (int) $this->db->value("SELECT COUNT(*) FROM experiment_questionnaires WHERE experiment_id = ? AND moment = 'post'", [$session['experiment_id']]) > 0;
            $debrief = $module instanceof BaseGame ? $module->debriefing($inst['params']) : null;
            if ($debrief !== null) {
                $this->db->run('UPDATE participants SET debriefed_at = COALESCE(debriefed_at, ?) WHERE id = ?', [$this->db->now(), $pid]);
            }
            return $out + [
                'debriefing' => $debrief,
                'post_pending' => $postPending,
                'phase' => 'finished',
                'payment' => ['rule' => $inst['params']['payment_rule'], 'round' => $pr, 'points' => $paid],
                'aborted' => $inst['status'] === 'aborted',
            ];
        }
        if ($grp['resolved']) {
            $until = (float) ($round['state']['results_until'] ?? 0);
            return $out + [
                'phase'      => $round['status'] === 'resolved' ? 'results' : 'group_done',
                'next_at'    => $round['status'] === 'resolved' ? (int) round($until * 1000) : null,
            ];
        }
        $mine = false;
        foreach ($module->pendingActions($ctx) as [$p]) {
            if ($p === $pid) {
                $mine = true;
            }
        }
        $ds = (int) $inst['params']['decision_seconds'];
        $deadline = $ds > 0 ? $grp['stage_started'] + $ds : null;
        if (isset($grp['state']['ends_at'])) {
            $deadline = $deadline === null ? (float) $grp['state']['ends_at'] : min($deadline, (float) $grp['state']['ends_at']);
        }
        return $out + [
            'phase'    => $mine ? 'decide' : 'wait',
            'deadline' => $deadline === null ? null : (int) round($deadline * 1000),
        ];
    }

    /**
     * Contexto del canal de mensajes para un participante: ronda, grupo y canal abierto (o null si no hay chat).
     * El juego decide con chatChannel(GroupContext, pid) si el chat está abierto y en qué canal escribe cada integrante.
     */
    public function chatContext(array $participant): ?array
    {
        $instance = $this->db->one('SELECT id FROM game_instances WHERE session_id = ? ORDER BY id DESC LIMIT 1', [$participant['session_id']]);
        if (!$instance) {
            return null;
        }
        $inst = $this->decorate($this->db->one('SELECT gi.*, s.status AS session_status FROM game_instances gi JOIN sessions s ON s.id = gi.session_id WHERE gi.id = ?', [$instance['id']]));
        if ($inst['status'] !== 'running' || $inst['session_status'] !== 'running') {
            return null;
        }
        $module = $this->module($inst);
        if (!method_exists($module, 'chatChannel')) {
            return null;
        }
        $round = $this->loadRound((int) $inst['id'], (int) $inst['current_round']);
        $pid = (int) $participant['id'];
        $gk = $round ? $this->groupOf($round, $pid) : null;
        if ($gk === null) {
            return null;
        }
        $grp = $round['state']['groups'][$gk];
        if ($grp['resolved'] || $grp['excluded']) {
            return null;
        }
        $ctx = $this->ctx($inst['params'], (int) $round['round_no'], (int) $gk, $grp, $this->loadDecisions((int) $round['id']), microtime(true), [], $inst['seed']);
        $channel = $module->chatChannel($ctx, $pid);
        if ($channel === null) {
            return null;
        }
        $labels = [];
        foreach ($ctx->memberIds() as $m) {
            if ($module->chatChannel($ctx, $m) === $channel || $m === $pid) {
                $labels[$m] = $ctx->letter($m);
            }
        }
        return ['session_id' => (int) $participant['session_id'], 'round_id' => (int) $round['id'], 'group_key' => (string) $gk, 'channel' => $channel, 'labels' => $labels,
            'title' => method_exists($module, 'chatTitle') ? $module->chatTitle($ctx, $pid) : 'Conversación del grupo'];
    }

    private function pointsInRound(array $history, int $roundNo): float
    {
        foreach ($history as $h) {
            if ((int) $h['round_no'] === $roundNo) {
                return (float) $h['points'];
            }
        }
        return 0.0;
    }

    /* =========================================================================
     * Control docente
     * ====================================================================== */

    public function pause(int $sessionId): void
    {
        $this->db->transaction(function () use ($sessionId): void {
            $s = $this->db->one('SELECT * FROM sessions WHERE id = ? FOR UPDATE', [$sessionId]);
            if ($s['status'] !== 'running') {
                throw new HttpException(422, 'Solo se puede pausar una partida en curso.');
            }
            $this->db->update('sessions', ['status' => 'paused'], 'id = ?', [$sessionId]);
            $inst = $this->db->one("SELECT id, current_round FROM game_instances WHERE session_id = ? AND status = 'running'", [$sessionId]);
            if ($inst && (int) $inst['current_round'] > 0) {
                // Se guarda el instante de la pausa para detener los relojes de subastas y mercados.
                $round = $this->loadRound((int) $inst['id'], (int) $inst['current_round']);
                $rs = $round['state'];
                $rs['paused_at'] = microtime(true);
                $this->db->update('rounds', ['state_json' => json_encode($rs, JSON_UNESCAPED_UNICODE)], 'id = ?', [$round['id']]);
            }
            $this->event($sessionId, null, null, 'session_paused', null);
            $this->bumpSession($sessionId);
        });
    }

    public function resume(int $sessionId): void
    {
        $this->db->transaction(function () use ($sessionId): void {
            $s = $this->db->one('SELECT * FROM sessions WHERE id = ? FOR UPDATE', [$sessionId]);
            if ($s['status'] !== 'paused') {
                throw new HttpException(422, 'La sesión no está en pausa.');
            }
            $inst = $this->db->one("SELECT id, current_round, params_json FROM game_instances WHERE session_id = ? AND status = 'running'", [$sessionId]);
            if ($inst) {
                // Los plazos se reinician para no penalizar el tiempo de pausa.
                $round = $this->loadRound((int) $inst['id'], (int) $inst['current_round']);
                $rs = $round['state'];
                $now = microtime(true);
                $paused = max(0.0, $now - (float) ($rs['paused_at'] ?? $now));
                foreach ($rs['groups'] as &$g) {
                    if (!$g['resolved']) {
                        $g['stage_started'] = $now;
                        // Los relojes se desplazan lo que duró la pausa: el precio no avanza mientras está detenido.
                        foreach (['t0', 'wake_at', 'ends_at'] as $k) {
                            if (isset($g['state'][$k])) {
                                $g['state'][$k] = (float) $g['state'][$k] + $paused;
                            }
                        }
                    }
                }
                unset($g, $rs['paused_at']);
                if ($round['status'] === 'resolved') {
                    $rs['results_until'] = $now + (int) json_decode($inst['params_json'], true)['results_seconds'];
                }
                $this->db->update('rounds', ['state_json' => json_encode($rs, JSON_UNESCAPED_UNICODE)], 'id = ?', [$round['id']]);
            }
            $this->db->update('sessions', ['status' => 'running'], 'id = ?', [$sessionId]);
            $this->event($sessionId, null, null, 'session_resumed', null);
            $this->bumpSession($sessionId);
        });
    }

    public function close(int $sessionId): void
    {
        $this->db->transaction(function () use ($sessionId): void {
            $s = $this->db->one('SELECT * FROM sessions WHERE id = ? FOR UPDATE', [$sessionId]);
            if (in_array($s['status'], ['closed', 'archived'], true)) {
                return;
            }
            $inst = $this->db->one("SELECT id FROM game_instances WHERE session_id = ? AND status = 'running'", [$sessionId]);
            if ($inst) {
                $this->db->update('game_instances', ['status' => 'aborted', 'finished_at' => $this->db->now()], 'id = ?', [$inst['id']]);
                $this->event($sessionId, (int) $inst['id'], null, 'game_aborted', ['reason' => 'session_closed']);
            }
            $this->db->run("UPDATE participants SET status = 'finished' WHERE session_id = ? AND status IN ('playing','joined','waiting')", [$sessionId]);
            $this->db->update('sessions', ['status' => 'closed', 'closed_at' => $this->db->now()], 'id = ?', [$sessionId]);
            $this->event($sessionId, null, null, 'session_closed', null);
            $this->bumpSession($sessionId);
        });
    }

    /** Estado para el monitor docente. */
    public function monitor(int $sessionId): array
    {
        $s = $this->db->one('SELECT * FROM sessions WHERE id = ?', [$sessionId]);
        $inst = $this->db->one('SELECT * FROM game_instances WHERE session_id = ? ORDER BY id DESC LIMIT 1', [$sessionId]);
        if ($inst) {
            $this->tick((int) $inst['id']);
            $inst = $this->db->one('SELECT * FROM game_instances WHERE id = ?', [$inst['id']]);
        }
        $parts = $this->db->all(
            'SELECT id, code, is_bot, status, consent_at, pre_done_at, last_seen_at,
                    TIMESTAMPDIFF(SECOND, last_seen_at, UTC_TIMESTAMP()) AS seen_ago
             FROM participants WHERE session_id = ? ORDER BY is_bot, id',
            [$sessionId]
        );
        $out = [
            'session' => ['status' => $s['status'], 'code' => $s['access_code']],
            'participants' => array_map(fn ($p) => [
                'code'      => $p['code'],
                'bot'       => (bool) $p['is_bot'],
                'status'    => $p['status'],
                'confirmed' => $p['pre_done_at'] !== null || (bool) $p['is_bot'],
                'online'    => (bool) $p['is_bot'] || ($p['seen_ago'] !== null && (int) $p['seen_ago'] <= self::ONLINE_SECONDS),
            ], $parts),
            'game' => null,
        ];
        if ($inst) {
            $params = json_decode($inst['params_json'], true);
            $round = $this->db->one('SELECT * FROM rounds WHERE game_instance_id = ? AND round_no = ?', [$inst['id'], $inst['current_round']]);
            $resolved = $total = 0;
            if ($round) {
                foreach (json_decode($round['state_json'], true)['groups'] as $g) {
                    $total++;
                    $resolved += $g['resolved'] ? 1 : 0;
                }
            }
            $out['game'] = [
                'status' => $inst['status'], 'round' => (int) $inst['current_round'], 'rounds' => (int) $params['rounds'],
                'groups_total' => $total, 'groups_resolved' => $resolved,
                'round_status' => $round['status'] ?? null,
                'decisions' => (int) $this->db->value(
                    'SELECT COUNT(*) FROM decisions d JOIN rounds r ON r.id = d.round_id WHERE r.game_instance_id = ?',
                    [$inst['id']]
                ),
            ];
        }
        return $out;
    }

    /* =========================================================================
     * Filas analíticas (una por participante y ronda)
     * ====================================================================== */

    public function analyticRows(int $experimentId, bool $includeBots = true): array
    {
        $rows = [];
        $instances = $this->db->all(
            'SELECT gi.*, s.access_code, s.id AS sid FROM game_instances gi JOIN sessions s ON s.id = gi.session_id
             WHERE s.experiment_id = ? ORDER BY gi.id',
            [$experimentId]
        );
        foreach ($instances as $instRow) {
            $inst = $this->decorate($instRow);
            $module = $this->module($inst);
            $parts = [];
            foreach ($this->db->all('SELECT p.id, p.code, p.is_bot, ec.code AS cond, bp.profile_key FROM participants p
                    LEFT JOIN experiment_conditions ec ON ec.id = p.condition_id
                    LEFT JOIN bot_profiles bp ON bp.id = p.bot_profile_id WHERE p.session_id = ?', [$instRow['sid']]) as $p) {
                $parts[(int) $p['id']] = $p;
            }
            $botMap = $this->botProfiles((int) $instRow['sid']);
            $rounds = $this->db->all("SELECT * FROM rounds WHERE game_instance_id = ? AND status = 'resolved' ORDER BY round_no", [$inst['id']]);
            foreach ($rounds as $r) {
                $rs = json_decode($r['state_json'], true);
                $decRows = $this->db->all('SELECT participant_id, group_key, action_type, payload_json, rt_ms, origin FROM decisions WHERE round_id = ?', [$r['id']]);
                $decisions = [];
                $meta = [];
                foreach ($decRows as $d) {
                    $decisions[(int) $d['group_key']][(int) $d['participant_id']][$d['action_type']] = json_decode($d['payload_json'], true);
                    $meta[(int) $d['participant_id']][$d['action_type']] = $d;
                }
                foreach ($rs['groups'] as $gk => $grp) {
                    $ctx = $this->ctx($inst['params'], (int) $r['round_no'], (int) $gk, $grp, $decisions, (float) ($grp['state']['ended_at'] ?? 0.0), [], $inst['seed'], $botMap);
                    foreach ($grp['members'] as $pid => $role) {
                        $p = $parts[(int) $pid];
                        if (!$includeBots && $p['is_bot']) {
                            continue;
                        }
                        $row = [
                            'session'     => $instRow['access_code'],
                            'participant' => $p['code'],
                            'is_bot'      => (int) $p['is_bot'],
                            'bot_profile' => $p['profile_key'],
                            'condition'   => $p['cond'] ?? 'base',
                            'game'        => $inst['params']['game_key'],
                            'round'       => (int) $r['round_no'],
                            'group'       => (int) $gk,
                            'role'        => $role,
                            'excluded'    => (int) $grp['excluded'],
                            'payoff'      => round((float) ($grp['payoffs'][$pid] ?? 0), 2),
                        ];
                        $row += $module->analyticVariables($ctx, (int) $pid, $grp['outcome']);
                        $origins = [];
                        $rt = null;
                        foreach ($meta[(int) $pid] ?? [] as $type => $d) {
                            $origins[] = $type . ':' . $d['origin'];
                            $rt = $d['rt_ms'] !== null ? (int) $d['rt_ms'] : $rt;
                        }
                        $row['decision_origin'] = implode(';', $origins);
                        $row['rt_ms'] = $rt;
                        $rows[] = $row;
                    }
                }
            }
        }
        return $rows;
    }

    /* =========================================================================
     * Utilidades internas
     * ====================================================================== */

    private function lockInstance(int $id): array
    {
        $row = $this->db->one(
            'SELECT gi.*, s.status AS session_status FROM game_instances gi JOIN sessions s ON s.id = gi.session_id WHERE gi.id = ? FOR UPDATE',
            [$id]
        );
        if (!$row) {
            throw new HttpException(404, 'Partida no encontrada.');
        }
        return $this->decorate($row);
    }

    private function decorate(array $row): array
    {
        $row['params'] = json_decode($row['params_json'], true);
        $row['state'] = json_decode((string) $row['state_json'], true);
        $row['id'] = (int) $row['id'];
        $row['session_id'] = (int) $row['session_id'];
        return $row;
    }

    private function module(array $inst): GameModule
    {
        return Registry::module($inst['state']['module']);
    }

    private function loadRound(int $instanceId, int $roundNo): array
    {
        $r = $this->db->one('SELECT * FROM rounds WHERE game_instance_id = ? AND round_no = ?', [$instanceId, $roundNo]);
        if (!$r) {
            throw new HttpException(404, 'Ronda no encontrada.');
        }
        $r['state'] = json_decode($r['state_json'], true);
        return $r;
    }

    private function loadDecisions(int $roundId): array
    {
        $out = [];
        foreach ($this->db->all('SELECT participant_id, group_key, action_type, payload_json FROM decisions WHERE round_id = ?', [$roundId]) as $d) {
            $out[(int) $d['group_key']][(int) $d['participant_id']][$d['action_type']] = json_decode($d['payload_json'], true);
        }
        return $out;
    }

    private function ctx(array $params, int $roundNo, int $gk, array $grp, array $decisions, float $now, array $history = [], int|string $seed = 0, array $bots = []): GroupContext
    {
        $members = [];
        foreach ($grp['members'] as $pid => $role) {
            $members[(int) $pid] = $role;
        }
        $h = [];
        foreach ($members as $pid => $role) {
            $h[$pid] = $history[$pid] ?? [];
        }
        $botIds = array_values(array_filter(array_keys($members), static fn ($pid) => isset($bots[$pid])));
        if (!empty($grp['ovr'])) {
            $params = array_replace($params, $grp['ovr']);
        }
        return new GroupContext($params, $roundNo, $gk, $members, $grp['state'], $decisions[$gk] ?? [], $now, $h, $seed, $botIds);
    }

    /**
     * Historial de las rondas resueltas anteriores a $beforeRound, por participante.
     * Permite agentes condicionales (p. ej., ojo por ojo) y retroalimentación entre rondas.
     */
    private function loadHistory(int $instanceId, int $beforeRound): array
    {
        if ($beforeRound <= 1) {
            return [];
        }
        $out = [];
        $rows = $this->db->all(
            "SELECT round_no, state_json FROM rounds WHERE game_instance_id = ? AND round_no < ? AND status = 'resolved' ORDER BY round_no",
            [$instanceId, $beforeRound]
        );
        foreach ($rows as $r) {
            $rs = json_decode($r['state_json'], true);
            foreach ($rs['groups'] as $gk => $g) {
                $members = [];
                foreach ($g['members'] as $pid => $role) {
                    $members[(int) $pid] = $role;
                }
                foreach ($members as $pid => $role) {
                    $out[$pid][] = [
                        'round'   => (int) $r['round_no'],
                        'group'   => (int) $gk,
                        'role'    => $role,
                        'members' => $members,
                        'outcome' => $g['outcome'],
                        'payoff'  => (float) ($g['payoffs'][$pid] ?? $g['payoffs'][(string) $pid] ?? 0),
                        'excluded' => (bool) $g['excluded'],
                    ];
                }
            }
        }
        return $out;
    }

    private function groupOf(array $round, int $pid): ?string
    {
        foreach ($round['state']['groups'] as $gk => $g) {
            if (isset($g['members'][$pid]) || isset($g['members'][(string) $pid])) {
                return (string) $gk;
            }
        }
        return null;
    }

    /** @return array<int,string> participant_id => clave de perfil de agente */
    /** Parámetros del juego que modifica cada condición: condition_id => [clave => valor]. */
    private function conditionOverrides(int $sessionId): array
    {
        $out = [];
        foreach ($this->db->all(
            'SELECT ec.id, ec.params_override_json FROM experiment_conditions ec JOIN sessions s ON s.experiment_id = ec.experiment_id WHERE s.id = ?',
            [$sessionId]
        ) as $c) {
            $o = $c['params_override_json'] ? json_decode($c['params_override_json'], true) : [];
            if ($o) {
                $out[(int) $c['id']] = $o;
            }
        }
        return $out;
    }

    private function botProfiles(int $sessionId): array
    {
        $out = [];
        foreach ($this->db->all('SELECT p.id, bp.profile_key FROM participants p LEFT JOIN bot_profiles bp ON bp.id = p.bot_profile_id
                WHERE p.session_id = ? AND p.is_bot = 1', [$sessionId]) as $b) {
            $key = (string) ($b['profile_key'] ?? 'fair');
            $out[(int) $b['id']] = str_contains($key, '.') ? substr($key, strpos($key, '.') + 1) : $key;
        }
        return $out;
    }

    private function bump(int $instanceId): void
    {
        $this->db->run('UPDATE game_instances SET version = version + 1 WHERE id = ?', [$instanceId]);
    }

    private function bumpSession(int $sessionId): void
    {
        $this->db->run('UPDATE game_instances SET version = version + 1 WHERE session_id = ?', [$sessionId]);
    }

    public function event(int $sessionId, ?int $instanceId, ?int $participantId, string $type, ?array $payload): void
    {
        $expId = (int) $this->db->value('SELECT experiment_id FROM sessions WHERE id = ?', [$sessionId]);
        $this->db->insert('experiment_events', [
            'experiment_id'    => $expId,
            'session_id'       => $sessionId,
            'game_instance_id' => $instanceId,
            'participant_id'   => $participantId,
            'event_type'       => $type,
            'payload_json'     => $payload === null ? null : json_encode($payload, JSON_UNESCAPED_UNICODE),
            'occurred_at'      => now_ms(),
        ]);
    }
}
