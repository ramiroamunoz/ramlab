<?php
declare(strict_types=1);

namespace RamLab\Services;

use RamLab\Core\Database;
use RamLab\Core\HttpException;

final class SessionService
{
    /** Sin caracteres ambiguos (0/O, 1/I/L). */
    private const ALPHABET = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

    public function __construct(private readonly Database $db)
    {
    }

    public static function randomCode(int $len): string
    {
        $out = '';
        for ($i = 0; $i < $len; $i++) {
            $out .= self::ALPHABET[random_int(0, strlen(self::ALPHABET) - 1)];
        }
        return $out;
    }

    public function open(int $experimentId, int $userId, ?string $label, int $max, ?int $conditionId = null): int
    {
        return $this->db->transaction(function () use ($experimentId, $userId, $label, $max, $conditionId): int {
            (new ExperimentService($this->db))->lock($experimentId);
            $exp = $this->db->one('SELECT seed, status FROM experiments WHERE id = ?', [$experimentId]);
            if ($exp['status'] === 'archived') {
                throw new HttpException(422, 'El experimento está archivado.');
            }
            $assignment = (string) $this->db->value('SELECT assignment FROM experiments WHERE id = ?', [$experimentId]);
            if ($assignment === 'session') {
                $conditionId = $conditionId ? (int) $this->db->value('SELECT id FROM experiment_conditions WHERE id = ? AND experiment_id = ?', [$conditionId, $experimentId]) : 0;
                if (!$conditionId) {
                    throw new HttpException(422, 'Con asignación por sesión hay que elegir la condición que recibirá esta sesión.');
                }
            } else {
                $conditionId = null;
            }
            do {
                $code = self::randomCode(6);
            } while ($this->db->value('SELECT id FROM sessions WHERE access_code = ?', [$code]));
            return $this->db->insert('sessions', [
                'experiment_id'    => $experimentId,
                'access_code'      => $code,
                'label'            => $label ?: null,
                'status'           => 'open',
                'max_participants' => max(2, min(200, $max)),
                'seed'             => $exp['seed'],
                'condition_id'     => $conditionId,
                'opened_at'        => $this->db->now(),
                'created_by'       => $userId,
            ]);
        });
    }

    /**
     * Registra a un participante con un código de acceso.
     * @return array{participant: array, token: string}
     */
    public function join(string $accessCode): array
    {
        $code = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $accessCode) ?? '');
        return $this->db->transaction(function () use ($code): array {
            $s = $this->db->one('SELECT * FROM sessions WHERE access_code = ? FOR UPDATE', [$code]);
            if (!$s || !in_array($s['status'], ['open', 'running', 'paused'], true)) {
                throw new HttpException(422, 'El código no corresponde a una sesión activa.');
            }
            $humans = (int) $this->db->value('SELECT COUNT(*) FROM participants WHERE session_id = ? AND is_bot = 0', [$s['id']]);
            if ($humans >= (int) $s['max_participants']) {
                throw new HttpException(422, 'La sesión alcanzó el máximo de participantes.');
            }
            do {
                $pcode = 'P-' . self::randomCode(4);
            } while ($this->db->value('SELECT id FROM participants WHERE session_id = ? AND code = ?', [$s['id'], $pcode]));
            $token = bin2hex(random_bytes(32));
            $cond = $this->assignCondition($s, $humans);
            $id = $this->db->insert('participants', [
                'session_id'   => $s['id'],
                'code'         => $pcode,
                'token_hash'   => hash('sha256', $token),
                'condition_id' => $cond ?: null,
                'status'       => $s['status'] === 'open' ? 'joined' : 'waiting',
                'joined_at'    => $this->db->now(),
                'last_seen_at' => $this->db->now(),
            ]);
            return ['participant' => $this->db->one('SELECT * FROM participants WHERE id = ?', [$id]), 'token' => $token];
        });
    }

    /**
     * Asigna la condición experimental de quien ingresa.
     *
     * - session: todos los participantes de la sesión reciben la condición elegida al abrirla.
     * - block:   aleatorización por bloques permutados. Cada bloque contiene cada condición tantas veces
     *            como su peso y se baraja con una semilla derivada de la sesión; el n-ésimo ingreso
     *            recibe la posición n del bloque correspondiente. Así los tamaños quedan equilibrados
     *            y la secuencia completa puede reconstruirse desde la semilla.
     * - simple:  sorteo independiente ponderado por peso (tamaños no garantizados).
     */
    public function assignCondition(array $session, int $order): ?int
    {
        $conds = $this->db->all('SELECT id, weight FROM experiment_conditions WHERE experiment_id = ? ORDER BY id', [$session['experiment_id']]);
        if (!$conds) {
            return null;
        }
        if (!empty($session['condition_id'])) {
            return (int) $session['condition_id'];
        }
        if (count($conds) === 1) {
            return (int) $conds[0]['id'];
        }
        $mode = (string) $this->db->value('SELECT assignment FROM experiments WHERE id = ?', [$session['experiment_id']]);
        $block = [];
        foreach ($conds as $c) {
            for ($i = 0; $i < max(1, (int) $c['weight']); $i++) {
                $block[] = (int) $c['id'];
            }
        }
        if ($mode === 'simple') {
            return $block[\RamLab\Engine\Prng::derive($session['seed'], "assign:simple:$order")->int(0, count($block) - 1)];
        }
        $k = intdiv($order, count($block));
        $perm = \RamLab\Engine\Prng::derive($session['seed'], 'assign:block:' . $session['id'] . ":$k")->shuffle($block);
        return $perm[$order % count($block)];
    }

    public function confirm(array $participant, ?int $consentId = null): void
    {
        if ($participant['consent_at'] !== null) {
            return;
        }
        // Se guarda la versión exacta que la persona tuvo en pantalla, aunque luego se publique otra.
        $consent = $consentId ? $this->db->value(
            'SELECT c.id FROM consents c JOIN sessions s ON s.experiment_id = c.experiment_id WHERE s.id = ? AND c.id = ?',
            [$participant['session_id'], $consentId]
        ) : null;
        $consent = $consent ?: $this->db->value(
            'SELECT c.id FROM consents c JOIN sessions s ON s.experiment_id = c.experiment_id WHERE s.id = ? ORDER BY c.id DESC LIMIT 1',
            [$participant['session_id']]
        );
        $expId = (int) $this->db->value('SELECT experiment_id FROM sessions WHERE id = ?', [$participant['session_id']]);
        $hasPre = (new QuestionnaireService($this->db))->hasMoment($expId, 'pre');
        $this->db->update('participants', [
            'consent_at' => $this->db->now(), 'consent_id' => $consent ?: null,
            'pre_done_at' => $hasPre ? null : $this->db->now(),
        ], 'id = ?', [$participant['id']]);
    }

    public function byToken(?string $token): ?array
    {
        if (!$token || !preg_match('/^[0-9a-f]{64}$/', $token)) {
            return null;
        }
        return $this->db->one('SELECT * FROM participants WHERE token_hash = ? AND is_bot = 0', [hash('sha256', $token)]);
    }

    public function touch(array $participant): void
    {
        $last = $participant['last_seen_at'] ? strtotime($participant['last_seen_at'] . ' UTC') : 0;
        if (time() - $last >= 5) {
            $this->db->update('participants', ['last_seen_at' => $this->db->now()], 'id = ?', [$participant['id']]);
        }
    }
}
