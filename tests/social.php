<?php
declare(strict_types=1);

/**
 * Pruebas de la Fase 4 (psicología social): reglas y pagos de cada juego
 * y partidas completas a través del motor.
 * Uso (solo desarrollo): php tests/social.php
 */

use RamLab\Core\App;
use RamLab\Core\Database;
use RamLab\Core\Migrator;
use RamLab\Database\Seeder;
use RamLab\Engine\Engine;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;
use RamLab\Engine\Registry;
use RamLab\Games\Cascades\CascadesGame;
use RamLab\Games\CollectiveRisk\CollectiveRiskGame;
use RamLab\Games\Conformity\ConformityGame;
use RamLab\Games\GiftExchange\GiftExchangeGame;
use RamLab\Games\MinimalGroup\MinimalGroupGame;
use RamLab\Games\Reputation\ReputationGame;
use RamLab\Games\SocialInfluence\SocialInfluenceGame;
use RamLab\Services\ExperimentService;
use RamLab\Services\SessionService;

$root = dirname(__DIR__);
require $root . '/app/Core/Autoloader.php';
RamLab\Core\Autoloader::register($root);
App::boot($root);
require $root . '/database/seeds/Seeder.php';

$passed = 0;
$failed = [];
function check(bool $c, string $n): void
{
    global $passed, $failed;
    if ($c) {
        $passed++;
    } else {
        $failed[] = $n;
        echo "  FALLA: $n\n";
    }
}
function section(string $t): void
{
    echo "\n== $t\n";
}
function cx(array $p, array $m, array $st, array $d = [], float $now = 0.0, array $bots = [], array $hist = []): GroupContext
{
    return new GroupContext($p, 1, 1, $m, $st, $d, $now, $hist, 99, $bots);
}
function cfg(object $g, array $in): array
{
    [$p, $e] = $g->validateConfig($in);
    if ($e) {
        echo '  (config) ' . json_encode($e, JSON_UNESCAPED_UNICODE) . "\n";
    }
    return $p;
}

/* ------------------------------------------------------------ Cascadas */
section('Cascadas de información');
check(CascadesGame::publicDiff(['A', 'A', 'B', 'B']) === 2, 'tras A, A el historial entra en cascada y deja de informar');
check(CascadesGame::publicDiff(['A', 'B', 'A']) === 1, 'sin cascada, cada predicción revela una pista');
check(CascadesGame::bayes(2, 'b') === 'A' && CascadesGame::bayes(1, 'b') === 'B' && CascadesGame::bayes(0, 'b') === 'B', 'regla bayesiana: cascada con |d| ≥ 2; empate → propia pista');
$g = new CascadesGame();
$p = cfg($g, ['group_size' => 4, 'precision' => '2/3', 'prize' => 20]);
$m4 = [1 => 'player', 2 => 'player', 3 => 'player', 4 => 'player'];
$c = cx($p, $m4, ['stage' => 'guess']);
$order = CascadesGame::order($c);
check(count($g->pendingActions($c)) === 1 && $g->pendingActions($c)[0][0] === $order[0], 'decide uno por vez, en el orden sorteado');
$d = [];
foreach ($order as $pid) {
    $d[$pid] = ['guess' => ['urn' => 'A']];
}
$r = $g->resolveGroup(cx($p, $m4, ['stage' => 'done'], $d));
$urn = CascadesGame::urn($c);
check(array_sum($r['payoffs']) === ($urn === 'A' ? 80 : 0), 'gana el premio quien acierta la urna');
$hits = 0;
for ($k = 1; $k <= 400; $k++) {
    $ck = new GroupContext($p, $k, 1, $m4, [], [], 0.0, [], 7);
    $hits += CascadesGame::signal($ck, 1) === strtolower(CascadesGame::urn($ck)) ? 1 : 0;
}
check($hits > 230 && $hits < 300, "las pistas aciertan con probabilidad cercana a 2/3 ($hits de 400)");

/* ---------------------------------------------------------------- Asch */
section('Conformidad (Asch)');
$g = new ConformityGame();
$p = cfg($g, ['condition' => 'group', 'trials' => 12, 'critical' => 8, 'majority' => 6]);
$c = cx($p, [1 => 'participant'], ['stage' => 'trials']);
$t = ConformityGame::trials($c, 1);
check(count($t) === 12 && count(array_filter($t, static fn ($x) => $x['critical'])) === 8, '12 ensayos, 8 críticos');
check(!$t[0]['critical'] && !$t[1]['critical'], 'los dos primeros ensayos son neutros');
check(count(array_filter($t, static fn ($x) => $x['critical'] && $x['majority'] !== $x['correct'])) === 8, 'en los críticos la mayoría elige una línea errónea');
check(count(array_filter($t, static fn ($x) => $x['lines'][$x['correct']] === $x['std'])) === 12, 'la línea correcta mide lo mismo que la de referencia');
$minDiff = min(array_map(static fn ($x) => min(array_map(static fn ($l) => $l === $x['std'] ? 999 : abs($l - $x['std']) / $x['std'], $x['lines'])), $t));
check($minDiff >= 0.17, 'las líneas incorrectas difieren al menos un 17 % (diferencia visible)');
$d = [];
foreach ($t as $i => $x) {
    $d[1]['trial' . ($i + 1)] = ['choice' => $x['majority']];
}
$r = $g->resolveGroup(cx($p, [1 => 'participant'], ['stage' => 'done'], $d));
$av = $g->analyticVariables(cx($p, [1 => 'participant'], ['stage' => 'done'], $d), 1, $r['outcome']);
check($av['conformed'] === 8 && $av['conformity_rate'] == 1.0 && $av['errors_neutral'] === 0, 'seguir siempre a la mayoría: 8 conformidades y 0 errores neutros');
check($g->debriefing($p) !== null, 'el juego tiene explicación posterior');
check($g->viewFor(cx(cfg($g, ['condition' => 'alone']), [1 => 'participant'], ['stage' => 'trials']), 1)['trial']['majority'] ?? null === null, 'en la condición de control no se muestra la mayoría');

/* ------------------------------------------------------ Influencia social */
section('Influencia social en estimaciones');
$s = SocialInfluenceGame::stats([100, 200, 400]);
check($s['median'] == 200 && abs($s['geomean'] - 200) < 0.01, 'mediana y media geométrica');
$g = new SocialInfluenceGame();
$p = cfg($g, ['truth' => 1000, 'prize' => 10, 'info' => 'mean']) + ['rounds' => 2];
check(SocialInfluenceGame::payoff($p, 900) == 9.0 && SocialInfluenceGame::payoff($p, 3000) == 0.0, 'precisión: 10 × (1 − error relativo), sin negativos');
$m2 = [1 => 'estimator', 2 => 'estimator'];
$hist = [1 => [['round' => 1, 'outcome' => ['estimates' => [1 => 800, 2 => 1200], 'stats' => SocialInfluenceGame::stats([800, 1200])], 'payoff' => 0]],
         2 => [['round' => 1, 'outcome' => ['estimates' => [1 => 800, 2 => 1200], 'stats' => SocialInfluenceGame::stats([800, 1200])], 'payoff' => 0]]];
$r1 = $g->resolveGroup(new GroupContext($p, 1, 1, $m2, ['stage' => 'done'], [1 => ['estimate' => ['value' => 800]], 2 => ['estimate' => ['value' => 1200]]], 0.0, [], 9));
check($r1['payoffs'][1] == 0 && $r1['payoffs'][2] == 0, 'en las rondas intermedias el pago no se revela (0)');
$r2 = $g->resolveGroup(new GroupContext($p, 2, 1, $m2, ['stage' => 'done'], [1 => ['estimate' => ['value' => 1000]], 2 => ['estimate' => ['value' => 1000]]], 0.0, $hist, 9));
check($r2['payoffs'][1] == 18.0 && $r2['payoffs'][2] == 18.0, 'en la última ronda se suma la precisión de todas (8 + 10)');
$v = $g->viewFor(new GroupContext($p, 2, 1, $m2, ['stage' => 'estimate'], [], 0.0, $hist, 9), 1);
check($v['prev_mean'] == 1000 && $v['prev_mine'] == 800 && !isset($v['prev_all']), 'condición promedio: ve su estimación anterior y el promedio, no la lista');

/* ------------------------------------------------- Intercambio de regalos */
section('Reciprocidad: intercambio de regalos');
$g = new GiftExchangeGame();
$p = cfg($g, ['v' => 120, 'w_min' => 20, 'fixed_cost' => 20]);
$pay = GiftExchangeGame::payoffs($p, 60, 0.5);
check($pay['employer'] == 30.0 && $pay['worker'] === 34, 'pagos de Fehr et al. (1993): (120 − 60) × 0,5 = 30 y 60 − 6 − 20 = 34');
check(GiftExchangeGame::cost(1.0) === 18 && GiftExchangeGame::cost(0.1) === 0, 'costos del esfuerzo: 0 a 18');
[, $e] = $g->validateAction(cx($p, [1 => 'employer', 2 => 'worker'], ['stage' => 'effort']), 2, 'effort', ['effort' => 0.55]);
check($e !== null, 'el esfuerzo va en pasos de 0,1');
[, $e] = $g->validateConfig(['w_min' => 10, 'fixed_cost' => 20]);
check(isset($e['w_min']), 'el salario mínimo debe cubrir el costo fijo');

/* ------------------------------------------------------------- Grupo mínimo */
section('Identidad grupal (grupo mínimo)');
$g = new MinimalGroupGame();
$p = cfg($g, ['assignment' => 'preference', 'pairs' => 6, 'pot' => 20]);
$m6 = array_fill_keys(range(1, 6), 'member');
$d = [];
foreach ([1 => 'g', 2 => 'g', 3 => 'g', 4 => 'o', 5 => 'o', 6 => 'o'] as $pid => $s0) {
    $d[$pid]['prefs'] = ['prefs' => array_fill(0, 6, $s0)];
}
$c = cx($p, $m6, ['stage' => 'allocate'], $d);
$gr = MinimalGroupGame::groups($c);
check($gr[1] === 'G' && $gr[6] === 'O', 'cada persona va al grupo del estilo que prefirió');
$tasks = MinimalGroupGame::tasks($c, 1, $gr);
check(count($tasks) === 4 && !in_array(1, array_merge(array_column($tasks, 1), array_column($tasks, 2)), true), 'cuatro repartos y nunca para sí mismo');
$dAll = array_fill_keys(range(1, 6), 'g');
$d2 = [];
foreach ($dAll as $pid => $s0) {
    $d2[$pid]['prefs'] = ['prefs' => array_fill(0, 6, 'g')];
}
$gr2 = MinimalGroupGame::groups(cx($p, $m6, ['stage' => 'allocate'], $d2));
$cnt = array_count_values($gr2);
check(($cnt['G'] ?? 0) >= 2 && ($cnt['O'] ?? 0) >= 2, 'si todos prefieren lo mismo, se equilibran los grupos al azar');
foreach ($m6 as $pid => $_) {
    $d[$pid]['alloc'] = ['shares' => array_fill(0, count(MinimalGroupGame::tasks($c, $pid, $gr)), 10)];
}
$r = $g->resolveGroup(cx($p, $m6, ['stage' => 'done'], $d));
check(array_sum($r['payoffs']) === 6 * count($tasks) * 20, 'se reparte exactamente el total de los montos');

/* ---------------------------------------------------------------- Reputación */
section('Reputación (puntaje de imagen)');
$g = new ReputationGame();
$p = cfg($g, ['group_size' => 4, 'benefit' => 4, 'cost' => 1, 'endowment' => 5, 'info' => 'score']);
$c = new GroupContext($p, 2, 1, $m4, ['stage' => 'give'], [], 0.0, [], 9);
$rec = ReputationGame::recipients($c);
check(count(array_unique($rec)) === 4 && !in_array(true, array_map(static fn ($a, $b) => $a === $b, array_keys($rec), $rec), true), 'cada uno dona a otra persona y recibe de una');
check(!in_array(true, array_map(static fn ($a) => $rec[$rec[$a]] === $a, array_keys($rec)), true), 'nadie dona a quien le dona en la misma ronda');
check(ReputationGame::score([true, true, false]) === 1, 'puntaje de imagen: ayudas − no ayudas');
$d = [1 => ['give' => ['yes' => true]], 2 => ['give' => ['yes' => false]], 3 => ['give' => ['yes' => true]], 4 => ['give' => ['yes' => false]]];
$r = $g->resolveGroup(new GroupContext($p, 1, 1, $m4, ['stage' => 'done'], $d, 0.0, [], 9));
check(array_sum($r['payoffs']) === 4 * 5 + 2 * (4 - 1), 'pagos: saldo inicial + b por ayuda recibida − c por ayuda dada');

/* ------------------------------------------------------------ Riesgo colectivo */
section('Riesgo colectivo');
$g = new CollectiveRiskGame();
$p = cfg($g, ['group_size' => 6, 'endowment' => 40, 'max_give' => 4, 'target_pct' => 50, 'risk' => 100]) + ['rounds' => 2];
check(CollectiveRiskGame::target($p, 6) === 120, 'meta del diseño original: 120 con 6 personas y 40 de dotación');
$m6p = array_fill_keys(range(1, 6), 'player');
$h = [];
foreach ($m6p as $pid => $_) {
    $h[$pid] = [['round' => 1, 'outcome' => ['contributions' => array_fill_keys(range(1, 6), 4)], 'payoff' => 0]];
}
$d = [];
foreach ($m6p as $pid => $_) {
    $d[$pid] = ['give' => ['amount' => 4]];
}
$r = $g->resolveGroup(new GroupContext($p, 2, 1, $m6p, ['stage' => 'done'], $d, 0.0, $h, 9));
check($r['outcome']['group_total'] === 48 && !$r['outcome']['reached'] && $r['outcome']['disaster'] && $r['payoffs'][1] === 0, 'meta no alcanzada y riesgo 100 %: todos pierden lo guardado');
$p2 = cfg($g, ['group_size' => 6, 'endowment' => 40, 'max_give' => 4, 'target_pct' => 10, 'risk' => 100]) + ['rounds' => 2];
$r = $g->resolveGroup(new GroupContext($p2, 2, 1, $m6p, ['stage' => 'done'], $d, 0.0, $h, 9));
check($r['outcome']['reached'] && $r['payoffs'][1] === 32, 'meta alcanzada: conserva 40 − 8 = 32');
$r = $g->resolveGroup(new GroupContext($p2, 1, 1, $m6p, ['stage' => 'done'], $d, 0.0, [], 9));
check($r['payoffs'][1] === 0 && !$r['outcome']['final'], 'antes de la última ronda el pago es 0');
[, $e] = $g->validateAction(new GroupContext($p, 2, 1, $m6p, ['stage' => 'give'], [], 0.0, [1 => [['round' => 1, 'outcome' => ['contributions' => [1 => 38]], 'payoff' => 0]]], 9), 1, 'give', ['amount' => 4]);
check($e !== null, 'no se puede aportar más de lo que queda');

/* ------------------------------------------------- Partidas completas */
section('Partidas completas de los siete juegos nuevos');
$cfg = ['host' => 'localhost', 'port' => 3306, 'name' => 'ramlab_test', 'user' => 'ramlab', 'pass' => 'ramlab'];
$adm = new PDO('mysql:host=localhost', 'ramlab', 'ramlab');
$adm->exec('DROP DATABASE IF EXISTS ramlab_test');
$adm->exec('CREATE DATABASE ramlab_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
$db = new Database($cfg);
App::setDb($db);
(new Migrator($db, $root . '/database/migrations'))->migrate();
Seeder::run($db);
$sync = Registry::sync($db);
check($sync['added'] === 85, "catálogo con 85 juegos (hay {$sync['added']})");
$uid = $db->insert('users', ['name' => 'T', 'email' => 't@t.bo', 'password_hash' => 'x', 'created_at' => $db->now()]);
$engine = new Engine($db);

$peek = Closure::bind(function (array $participant) {
    $inst = $this->decorate($this->db->one('SELECT gi.*, s.status AS session_status FROM game_instances gi JOIN sessions s ON s.id = gi.session_id WHERE gi.session_id = ? ORDER BY gi.id DESC LIMIT 1', [$participant['session_id']]));
    $round = $this->loadRound($inst['id'], (int) $inst['current_round']);
    $gk = $this->groupOf($round, (int) $participant['id']);
    $grp = $round['state']['groups'][$gk];
    return [$inst, $this->ctx($inst['params'], (int) $round['round_no'], (int) $gk, $grp, $this->loadDecisions((int) $round['id']), microtime(true), $this->loadHistory($inst['id'], (int) $round['round_no']), $inst['seed'], $this->botProfiles((int) $inst['session_id']))];
}, $engine, Engine::class);

/** Simula que pasan $s segundos: retrasa todos los relojes de la ronda abierta. */
$travel = static function (int $inst, float $s) use ($db): void {
    foreach ($db->all("SELECT id, state_json FROM rounds WHERE game_instance_id = ? AND status = 'open'", [$inst]) as $r) {
        $rs = json_decode($r['state_json'], true);
        foreach ($rs['groups'] as &$gr) {
            $gr['stage_started'] -= $s;
            foreach (['t0', 'wake_at', 'ends_at', 'bot_next'] as $k) {
                if (isset($gr['state'][$k])) {
                    $gr['state'][$k] -= $s;
                }
            }
            foreach ($gr['state']['trades'] ?? [] as $i => $t) {
                $gr['state']['trades'][$i]['t'] -= $s;
            }
        }
        unset($gr);
        $db->update('rounds', ['state_json' => json_encode($rs, JSON_UNESCAPED_UNICODE)], 'id = ?', [$r['id']]);
    }
    // Las decisiones humanas de los relojes guardan su instante: también se desplazan.
    foreach ($db->all("SELECT d.id, d.payload_json FROM decisions d JOIN rounds r ON r.id = d.round_id WHERE r.game_instance_id = ? AND r.status = 'open'", [$inst]) as $d) {
        $pl = json_decode($d['payload_json'], true);
        if (isset($pl['t'])) {
            $pl['t'] -= $s;
            $db->update('decisions', ['payload_json' => json_encode($pl)], 'id = ?', [$d['id']]);
        }
    }
};

$games = [
    'information_cascades' => [['group_size' => 4], 6, 'simple'],
    'social_conformity' => [['condition' => 'random', 'trials' => 8, 'critical' => 4], 4, 'simple'],
    'social_influence_estimates' => [['group_size' => 0, 'info' => 'full'], 6, 'simple'],
    'gift_exchange' => [['desired' => '1'], 5, 'simple'],
    'group_identity' => [['assignment' => 'preference'], 7, 'simple'],
    'reputation_image_scoring' => [['group_size' => 0, 'info' => 'score'], 6, 'simple'],
    'collective_risk' => [['group_size' => 4, 'show_members' => '1'], 7, 'simple'],
];
foreach ($games as $key => [$gp, $nHumans, $kind]) {
    $f = (new ExperimentService($db))->formFields($key);
    $modality = $f['manifest']['modalities'][0];
    [$exp, $errs] = (new ExperimentService($db))->create($uid, [
        'title' => "Prueba $key", 'game_key' => $key, 'purpose' => 'teaching',
        'engine' => ['modality' => $modality, 'rounds' => 2, 'decision_seconds' => 0, 'results_seconds' => 3, 'matching' => $f['manifest']['matching'][0], 'bot_profile' => array_key_first($f['manifest']['bots'])],
        'game' => $gp,
    ], false);
    if ($errs) {
        check(false, "$key: configuración válida (" . implode(' ', $errs) . ')');
        continue;
    }
    $sid = (new SessionService($db))->open((int) $exp, $uid, null, 60);
    $code = $db->value('SELECT access_code FROM sessions WHERE id = ?', [$sid]);
    $humans = [];
    for ($i = 0; $i < $nHumans; $i++) {
        $j = (new SessionService($db))->join($code);
        (new SessionService($db))->confirm($j['participant']);
        $humans[] = $j['participant'];
    }
    $engine->start($sid);
    $inst = (int) $db->value('SELECT id FROM game_instances WHERE session_id = ?', [$sid]);
    $module = Registry::module($f['manifest']['key']);
    $guard = 0;
    $humanActs = 0;
    while ($guard++ < 400) {
        if ($db->value('SELECT status FROM game_instances WHERE id = ?', [$inst]) === 'finished') {
            break;
        }
        $acted = false;
        foreach ($humans as $hi => $h) {
            $st = $engine->participantState($h);
            if (($st['phase'] ?? '') !== 'decide') {
                continue;
            }
            [, $c] = $peek($h);
            $type = $st['view']['pending'][0];
            if ($kind === 'clock') {
                // El primer humano actúa al tercer paso del reloj; los demás esperan.
                if ($hi !== 0 || $guard % 3 !== 0) {
                    continue;
                }
                $payload = [];
            } elseif ($kind === 'market') {
                $v = $st['view'];
                $unit = $v['units'][$v['traded']];
                $other = $v['role'] === 'buyer' ? $v['ask'] : $v['bid'];
                if ($other && !$other['mine'] && ($v['role'] === 'buyer' ? $other['price'] <= $unit : $other['price'] >= $unit)) {
                    $payload = ['op' => 'accept'];
                } else {
                    $own = $v['role'] === 'buyer' ? $v['bid'] : $v['ask'];
                    $price = $v['role'] === 'buyer' ? min($unit, ($own['price'] ?? 0) + 3) : max($unit, ($own['price'] ?? 999) - 3);
                    if (($own && ($v['role'] === 'buyer' ? $price <= $own['price'] : $price >= $own['price'])) || $guard % 2) {
                        continue;
                    }
                    $payload = ['op' => $v['role'] === 'buyer' ? 'bid' : 'ask', 'price' => $price];
                }
            } else {
                $payload = $module->bot(array_key_first($f['manifest']['bots']))->decide($c, (int) $h['id'], $type, Prng::derive($h['id'] . $guard, $type));
            }
            try {
                $engine->submit($h, $type, $payload, null, 900 + $guard);
                $humanActs++;
                $acted = true;
            } catch (Throwable $ex) {
                // Una acción tardía (reloj ya cerrado) se rechaza; se sigue simulando.
            }
            break;
        }
        if (!$acted) {
            if (in_array($kind, ['clock', 'market'], true)) {
                $travel($inst, $kind === 'clock' ? 1.0 : 2.5);
            }
            $db->run("UPDATE rounds SET state_json = JSON_SET(state_json, '$.results_until', 0) WHERE game_instance_id = ? AND status = 'resolved'", [$inst]);
            $engine->tick($inst);
        }
    }
    $played = (int) $db->value("SELECT COUNT(*) FROM rounds WHERE game_instance_id = ? AND status = 'resolved'", [$inst]);
    check($db->value('SELECT status FROM game_instances WHERE id = ?', [$inst]) === 'finished' && $played === 2, "$key: la partida termina con 2 rondas ($played)");
    check($humanActs > 0, "$key: hubo decisiones humanas ($humanActs)");
    $parts = (int) $db->value("SELECT COUNT(*) FROM participants WHERE session_id = ? AND status = 'finished'", [$sid]);
    $rewards = (int) $db->value('SELECT COUNT(*) FROM rewards rw JOIN rounds r ON r.id = rw.round_id WHERE r.game_instance_id = ?', [$inst]);
    check($rewards === $parts * $played, "$key: un pago por participante y ronda ($rewards = $parts × $played)");
    $dup = (int) $db->value('SELECT COUNT(*) FROM (SELECT round_id, participant_id, action_type, COUNT(*) c FROM decisions GROUP BY 1,2,3 HAVING c > 1) x');
    check($dup === 0, "$key: sin decisiones duplicadas");
    $rows = $engine->analyticRows((int) $exp);
    check(count($rows) === $parts * $played, "$key: filas analíticas = participantes × rondas");
    $rep = $module->report(array_values(array_filter($rows, static fn ($r) => !$r['is_bot'])));
    check(isset($rep['kpis'], $rep['charts'], $rep['table']) && count($rep['charts']) >= 1, "$key: informe con indicadores y gráficos");
    $json = json_encode($rep);
    check($json !== false && !str_contains($json, 'NAN') && !str_contains($json, 'INF'), "$key: informe serializable");
    $fin = $engine->participantState($humans[0]);
    check($fin['phase'] === 'finished' && isset($fin['view']['outcome']), "$key: el participante ve el resultado final");
    $missing = array_diff(array_column($module->variableDictionary(), 'code'), array_keys($rows[0]));
    check($missing === [], "$key: variables del diccionario en la exportación" . ($missing ? ' (faltan ' . implode(', ', $missing) . ')' : ''));
    if ($key === 'social_conformity') {
        $deb = (int) $db->value('SELECT COUNT(*) FROM participants WHERE session_id = ? AND is_bot = 0 AND debriefed_at IS NOT NULL', [$sid]);
        check($deb >= 1 && isset($fin['debriefing']), "conformidad: se registra la explicación posterior ($deb)");
    }
}

echo "\nRESULTADO: $passed pruebas correctas, " . count($failed) . " fallas\n";
exit($failed ? 1 : 0);
