<?php
declare(strict_types=1);

namespace RamLab\Services;

use RamLab\Core\Database;
use RamLab\Core\HttpException;
use RamLab\Engine\Prng;

/**
 * Cuestionarios previos y posteriores al juego.
 *
 * Tipos: text (abierta), single (selección única), multiple (selección múltiple),
 * likert (escala de 5 o 7 puntos), number (numérica), matrix (varios ítems con la misma escala).
 * Cada pregunta tiene un código de variable que se usa como columna en la exportación.
 * Condicional: show_if {code, equals} muestra la pregunta solo si otra respuesta coincide.
 */
final class QuestionnaireService
{
    public const TYPES = [
        'single'   => 'Selección única',
        'multiple' => 'Selección múltiple',
        'likert'   => 'Escala Likert',
        'matrix'   => 'Matriz de ítems (escala Likert)',
        'number'   => 'Respuesta numérica',
        'text'     => 'Respuesta abierta',
    ];

    public function __construct(private readonly Database $db)
    {
    }

    /** Valida los datos del formulario de una pregunta. @return array{0:?array,1:?string} */
    public function buildQuestion(int $questionnaireId, array $in): array
    {
        $type = (string) ($in['type'] ?? '');
        if (!isset(self::TYPES[$type])) {
            return [null, 'Elija un tipo de pregunta válido.'];
        }
        $prompt = trim((string) ($in['prompt'] ?? ''));
        if ($prompt === '' || mb_strlen($prompt) > 2000) {
            return [null, 'Escriba el enunciado de la pregunta (hasta 2000 caracteres).'];
        }
        $code = strtolower(trim((string) ($in['code'] ?? '')));
        if ($code === '') {
            $n = (int) $this->db->value('SELECT COUNT(*) FROM questions WHERE questionnaire_id = ?', [$questionnaireId]) + 1;
            do {
                $code = 'q' . $n++;
            } while ($this->db->value('SELECT id FROM questions WHERE questionnaire_id = ? AND code = ?', [$questionnaireId, $code]));
        }
        if (!preg_match('/^[a-z][a-z0-9_]{0,39}$/', $code)) {
            return [null, 'El código debe empezar con una letra y usar solo minúsculas, números y guion bajo (máximo 40).'];
        }
        if ($this->db->value('SELECT id FROM questions WHERE questionnaire_id = ? AND code = ?', [$questionnaireId, $code])) {
            return [null, "Ya existe una pregunta con el código «{$code}» en este cuestionario."];
        }
        $lines = static fn (string $k) => array_values(array_filter(array_map('trim', preg_split('/\R/', (string) ($in[$k] ?? '')) ?: []), static fn ($l) => $l !== ''));
        $opts = [];
        switch ($type) {
            case 'single':
            case 'multiple':
                $labels = $lines('options');
                if (count($labels) < 2 || count($labels) > 30) {
                    return [null, 'Escriba entre 2 y 30 alternativas, una por línea.'];
                }
                $opts = ['options' => array_map(static fn ($l, $i) => ['value' => (string) ($i + 1), 'label' => mb_substr($l, 0, 300)], $labels, array_keys($labels))];
                break;
            case 'likert':
            case 'matrix':
                $points = (int) ($in['points'] ?? 5);
                if (!in_array($points, [5, 7], true)) {
                    return [null, 'La escala debe tener 5 o 7 puntos.'];
                }
                $opts = [
                    'points' => $points,
                    'left'   => mb_substr(trim((string) ($in['left'] ?? 'Totalmente en desacuerdo')), 0, 80) ?: 'Totalmente en desacuerdo',
                    'right'  => mb_substr(trim((string) ($in['right'] ?? 'Totalmente de acuerdo')), 0, 80) ?: 'Totalmente de acuerdo',
                ];
                if ($type === 'matrix') {
                    $items = $lines('items');
                    if (count($items) < 2 || count($items) > 30) {
                        return [null, 'Escriba entre 2 y 30 ítems de la matriz, uno por línea.'];
                    }
                    $opts['items'] = array_map(static fn ($l, $i) => ['code' => (string) ($i + 1), 'label' => mb_substr($l, 0, 300)], $items, array_keys($items));
                }
                break;
            case 'number':
                $min = filter_var($in['min'] ?? '', FILTER_VALIDATE_FLOAT);
                $max = filter_var($in['max'] ?? '', FILTER_VALIDATE_FLOAT);
                $opts = ['min' => $min === false ? null : $min, 'max' => $max === false ? null : $max];
                if ($opts['min'] !== null && $opts['max'] !== null && $opts['min'] > $opts['max']) {
                    return [null, 'El mínimo no puede ser mayor que el máximo.'];
                }
                break;
        }
        $showIf = null;
        $ifCode = strtolower(trim((string) ($in['show_if_code'] ?? '')));
        if ($ifCode !== '') {
            if (!$this->db->value('SELECT id FROM questions WHERE questionnaire_id = ? AND code = ?', [$questionnaireId, $ifCode])) {
                return [null, "La condición se refiere a una pregunta anterior que no existe («{$ifCode}»)."];
            }
            $showIf = ['code' => $ifCode, 'equals' => trim((string) ($in['show_if_value'] ?? ''))];
        }
        $order = (int) $this->db->value('SELECT COALESCE(MAX(sort_order), 0) + 1 FROM questions WHERE questionnaire_id = ?', [$questionnaireId]);
        return [[
            'questionnaire_id' => $questionnaireId,
            'code' => $code,
            'sort_order' => $order,
            'type' => $type,
            'prompt' => $prompt,
            'options_json' => json_encode($opts, JSON_UNESCAPED_UNICODE),
            'variable_code' => $code,
            'show_if_json' => $showIf === null ? null : json_encode($showIf, JSON_UNESCAPED_UNICODE),
            'randomize' => in_array($type, ['single', 'multiple', 'matrix'], true) && !empty($in['randomize']) ? 1 : 0,
            'required' => empty($in['optional']) ? 1 : 0,
        ], null];
    }

    /** ¿El cuestionario está ligado a un experimento con configuración congelada? */
    public function isLocked(int $questionnaireId): bool
    {
        return (bool) $this->db->value(
            "SELECT COUNT(*) FROM experiment_questionnaires eq JOIN experiments e ON e.id = eq.experiment_id
             WHERE eq.questionnaire_id = ? AND e.status <> 'draft'",
            [$questionnaireId]
        );
    }

    public function questions(int $questionnaireId): array
    {
        return array_map([$this, 'decode'], $this->db->all('SELECT * FROM questions WHERE questionnaire_id = ? ORDER BY sort_order, id', [$questionnaireId]));
    }

    private function decode(array $q): array
    {
        $q['options'] = json_decode((string) $q['options_json'], true) ?: [];
        $q['show_if'] = $q['show_if_json'] ? json_decode($q['show_if_json'], true) : null;
        return $q;
    }

    /** Preguntas de un experimento para un momento (pre/post), en orden. */
    public function forExperiment(int $experimentId, string $moment): array
    {
        $out = [];
        $qs = $this->db->all(
            'SELECT questionnaire_id FROM experiment_questionnaires WHERE experiment_id = ? AND moment = ? ORDER BY sort_order, id',
            [$experimentId, $moment]
        );
        foreach ($qs as $row) {
            foreach ($this->questions((int) $row['questionnaire_id']) as $q) {
                $out[] = $q;
            }
        }
        return $out;
    }

    public function hasMoment(int $experimentId, string $moment): bool
    {
        return (bool) $this->db->value('SELECT COUNT(*) FROM experiment_questionnaires WHERE experiment_id = ? AND moment = ?', [$experimentId, $moment]);
    }

    /** Orden reproducible de alternativas para cada participante. */
    public static function ordered(array $q, int $participantId): array
    {
        $key = $q['type'] === 'matrix' ? 'items' : 'options';
        $list = $q['options'][$key] ?? [];
        if ($q['randomize'] && $list) {
            $list = Prng::derive($participantId, 'q:' . $q['id'])->shuffle($list);
        }
        return $list;
    }

    /** ¿Se muestra la pregunta dadas las respuestas previas (por código)? */
    public static function visible(array $q, array $answersByCode): bool
    {
        if (!$q['show_if']) {
            return true;
        }
        $a = $answersByCode[$q['show_if']['code']] ?? null;
        if (is_array($a)) {
            return in_array($q['show_if']['equals'], array_map('strval', $a), true);
        }
        return $a !== null && (string) $a === (string) $q['show_if']['equals'];
    }

    /**
     * Valida y guarda las respuestas de un participante para un momento.
     * @return array<string,string> errores por código de pregunta
     */
    public function save(array $participant, string $moment, array $input, ?int $rtMs): array
    {
        $expId = (int) $this->db->value('SELECT experiment_id FROM sessions WHERE id = ?', [$participant['session_id']]);
        $questions = $this->forExperiment($expId, $moment);
        $answers = [];
        $errors = [];
        $rows = [];
        foreach ($questions as $q) {
            $raw = $input[$q['code']] ?? null;
            if (!self::visible($q, $answers)) {
                continue;
            }
            [$text, $num, $err, $parsed] = $this->parse($q, $raw);
            if ($err !== null) {
                $errors[$q['code']] = $err;
                continue;
            }
            if ($parsed === null) {
                if ($q['required']) {
                    $errors[$q['code']] = 'Esta pregunta es obligatoria.';
                }
                continue;
            }
            $answers[$q['code']] = $parsed;
            $rows[] = [$q['id'], $text, $num];
        }
        if ($errors) {
            return $errors;
        }
        $this->db->transaction(function () use ($rows, $participant, $moment, $rtMs): void {
            $gi = $this->db->value('SELECT id FROM game_instances WHERE session_id = ? ORDER BY id DESC LIMIT 1', [$participant['session_id']]);
            foreach ($rows as [$qid, $text, $num]) {
                $this->db->run(
                    'INSERT INTO responses (question_id, participant_id, game_instance_id, value_text, value_num, rt_ms, created_at)
                     VALUES (?, ?, ?, ?, ?, ?, ?)
                     ON DUPLICATE KEY UPDATE value_text = VALUES(value_text), value_num = VALUES(value_num), rt_ms = VALUES(rt_ms)',
                    [$qid, $participant['id'], $moment === 'post' ? $gi : null, $text, $num, $rtMs, now_ms()]
                );
            }
            $this->db->update('participants', [$moment === 'pre' ? 'pre_done_at' : 'post_done_at' => $this->db->now()], 'id = ?', [$participant['id']]);
        });
        return [];
    }

    /** @return array{0:?string,1:?float,2:?string,3:mixed} [texto, número, error, valor interpretado] */
    private function parse(array $q, mixed $raw): array
    {
        $o = $q['options'];
        switch ($q['type']) {
            case 'text':
                $t = trim((string) $raw);
                if (mb_strlen($t) > 5000) {
                    return [null, null, 'La respuesta es demasiado larga (máximo 5000 caracteres).', null];
                }
                return [$t === '' ? null : $t, null, null, $t === '' ? null : $t];
            case 'number':
                $s = str_replace(',', '.', trim((string) $raw));
                if ($s === '') {
                    return [null, null, null, null];
                }
                if (!is_numeric($s)) {
                    return [null, null, 'Escriba un número.', null];
                }
                $v = (float) $s;
                if (($o['min'] ?? null) !== null && $v < $o['min'] || ($o['max'] ?? null) !== null && $v > $o['max']) {
                    return [null, null, 'El número está fuera del rango permitido.', null];
                }
                return [null, $v, null, $s];
            case 'single':
                $valid = array_column($o['options'], 'value');
                if ($raw === null || $raw === '') {
                    return [null, null, null, null];
                }
                if (!in_array((string) $raw, $valid, true)) {
                    return [null, null, 'Alternativa no válida.', null];
                }
                return [null, (float) $raw, null, (string) $raw];
            case 'multiple':
                $valid = array_column($o['options'], 'value');
                $sel = array_values(array_intersect($valid, array_map('strval', (array) $raw)));
                if ($sel === []) {
                    return [null, null, null, null];
                }
                return [implode(';', $sel), (float) count($sel), null, $sel];
            case 'likert':
                $v = filter_var($raw, FILTER_VALIDATE_INT);
                if ($raw === null || $raw === '') {
                    return [null, null, null, null];
                }
                if ($v === false || $v < 1 || $v > (int) $o['points']) {
                    return [null, null, 'Valor fuera de la escala.', null];
                }
                return [null, (float) $v, null, (string) $v];
            case 'matrix':
                $vals = [];
                foreach ($o['items'] as $it) {
                    $v = filter_var(((array) $raw)[$it['code']] ?? null, FILTER_VALIDATE_INT);
                    if ($v !== false && $v >= 1 && $v <= (int) $o['points']) {
                        $vals[$it['code']] = $v;
                    }
                }
                if ($vals === []) {
                    return [null, null, null, null];
                }
                if (count($vals) < count($o['items']) && $q['required']) {
                    return [null, null, 'Responda todos los ítems de la matriz.', null];
                }
                return [json_encode($vals), null, null, $vals];
        }
        return [null, null, 'Tipo de pregunta desconocido.', null];
    }

    /**
     * Columnas de exportación por participante: código de sesión|participante => [columna => valor].
     * Las matrices generan una columna por ítem (codigo_1, codigo_2…).
     * @return array{0: array<string,array<string,mixed>>, 1: list<array>} [valores, diccionario]
     */
    public function exportColumns(int $experimentId): array
    {
        $dict = [];
        $byQuestion = [];
        foreach (['pre', 'post'] as $moment) {
            foreach ($this->forExperiment($experimentId, $moment) as $q) {
                $byQuestion[(int) $q['id']] = $q;
                $label = mb_substr(preg_replace('/\s+/', ' ', $q['prompt']) ?? '', 0, 160);
                if ($q['type'] === 'matrix') {
                    foreach ($q['options']['items'] as $it) {
                        $dict[] = ['code' => $q['code'] . '_' . $it['code'], 'label' => "[$moment] $label — " . $it['label'], 'scale' => 'ordinal', 'values' => ['1' => $q['options']['left'], (string) $q['options']['points'] => $q['options']['right']]];
                    }
                } else {
                    $values = match ($q['type']) {
                        'single', 'multiple' => array_column($q['options']['options'], 'label', 'value'),
                        'likert' => ['1' => $q['options']['left'], (string) $q['options']['points'] => $q['options']['right']],
                        default => null,
                    };
                    $dict[] = array_filter(['code' => $q['code'], 'label' => "[$moment] $label" . ($q['type'] === 'multiple' ? ' (valores separados por ;)' : ''),
                        'scale' => match ($q['type']) { 'number' => 'ratio', 'likert' => 'ordinal', 'text', 'multiple', 'single' => 'nominal' }, 'values' => $values], static fn ($v) => $v !== null);
                }
            }
        }
        if (!$byQuestion) {
            return [[], []];
        }
        $in = implode(',', array_map('intval', array_keys($byQuestion)));
        $vals = [];
        $rows = $this->db->all(
            "SELECT r.question_id, r.value_text, r.value_num, p.code, s.access_code
             FROM responses r JOIN participants p ON p.id = r.participant_id JOIN sessions s ON s.id = p.session_id
             WHERE r.question_id IN ($in) AND s.experiment_id = ?",
            [$experimentId]
        );
        foreach ($rows as $r) {
            $q = $byQuestion[(int) $r['question_id']];
            $key = $r['access_code'] . '|' . $r['code'];
            if ($q['type'] === 'matrix') {
                foreach ((array) json_decode((string) $r['value_text'], true) as $item => $v) {
                    $vals[$key][$q['code'] . '_' . $item] = (int) $v;
                }
            } elseif (in_array($q['type'], ['text', 'multiple'], true)) {
                $vals[$key][$q['code']] = $r['value_text'];
            } else {
                $n = (float) $r['value_num'];
                $vals[$key][$q['code']] = floor($n) === $n ? (int) $n : $n;
            }
        }
        return [$vals, $dict];
    }

    public function ensureOwner(int $questionnaireId, int $userId, bool $isAdmin): array
    {
        $q = $this->db->one('SELECT * FROM questionnaires WHERE id = ?', [$questionnaireId]);
        if (!$q || ((int) $q['owner_id'] !== $userId && !$isAdmin)) {
            throw new HttpException(404, 'Cuestionario no encontrado.');
        }
        return $q;
    }
}
