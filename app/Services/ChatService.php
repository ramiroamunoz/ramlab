<?php
declare(strict_types=1);

namespace RamLab\Services;

use RamLab\Core\Database;
use RamLab\Core\HttpException;
use RamLab\Engine\Engine;

/**
 * Canal de mensajes entre participantes. Solo funciona cuando el juego lo abre (chatChannel)
 * y cada participante lee únicamente los mensajes de su ronda, su grupo y su canal.
 */
final class ChatService
{
    public const MAX_LEN = 400;
    public const MIN_GAP_MS = 800;

    public function __construct(private readonly Database $db)
    {
    }

    public function read(array $participant, int $after): array
    {
        $c = (new Engine($this->db))->chatContext($participant);
        if ($c === null) {
            return ['open' => false];
        }
        $rows = $this->db->all(
            'SELECT id, participant_id, body FROM chat_messages WHERE round_id = ? AND group_key = ? AND channel = ? AND id > ? ORDER BY id LIMIT 200',
            [$c['round_id'], $c['group_key'], $c['channel'], max(0, $after)]
        );
        $me = (int) $participant['id'];
        return ['open' => true, 'title' => $c['title'], 'room' => $c['round_id'] . ':' . $c['group_key'] . ':' . $c['channel'],
            'members' => array_values($c['labels']), 'me' => $c['labels'][(int) $participant['id']] ?? '?',
            'messages' => array_map(static fn ($m) => ['id' => (int) $m['id'], 'from' => $c['labels'][(int) $m['participant_id']] ?? '?', 'mine' => (int) $m['participant_id'] === $me, 'body' => $m['body']], $rows)];
    }

    public function post(array $participant, string $body): array
    {
        $body = trim(preg_replace('/\s+/u', ' ', $body) ?? '');
        if ($body === '') {
            throw new HttpException(422, 'Escriba un mensaje.');
        }
        if (mb_strlen($body) > self::MAX_LEN) {
            throw new HttpException(422, 'El mensaje no puede superar ' . self::MAX_LEN . ' caracteres.');
        }
        $c = (new Engine($this->db))->chatContext($participant);
        if ($c === null) {
            throw new HttpException(409, 'La conversación está cerrada en este momento.');
        }
        $gap = $this->db->value('SELECT TIMESTAMPDIFF(MICROSECOND, MAX(created_at), UTC_TIMESTAMP(3)) FROM chat_messages WHERE participant_id = ? AND round_id = ?', [$participant['id'], $c['round_id']]);
        if ($gap !== null && (int) $gap / 1000 < self::MIN_GAP_MS) {
            throw new HttpException(429, 'Espere un momento antes de enviar otro mensaje.');
        }
        $id = $this->db->insert('chat_messages', [
            'session_id' => $c['session_id'], 'round_id' => $c['round_id'], 'group_key' => $c['group_key'], 'channel' => $c['channel'],
            'participant_id' => (int) $participant['id'], 'body' => $body, 'created_at' => gmdate('Y-m-d H:i:s') . sprintf('.%03d', (int) (fmod(microtime(true), 1) * 1000)),
        ]);
        return ['ok' => true, 'id' => $id];
    }

    /** Mensajes de una sesión para exportar (código anónimo del participante, ronda, grupo y canal). */
    public function export(int $sessionId): array
    {
        return $this->db->all(
            'SELECT s.access_code AS session, r.round_no AS round, m.group_key AS `group`, m.channel, p.code AS participant, m.created_at AS sent_at, m.body AS message
             FROM chat_messages m JOIN rounds r ON r.id = m.round_id JOIN participants p ON p.id = m.participant_id JOIN sessions s ON s.id = m.session_id
             WHERE m.session_id = ? ORDER BY m.id',
            [$sessionId]
        );
    }
}
