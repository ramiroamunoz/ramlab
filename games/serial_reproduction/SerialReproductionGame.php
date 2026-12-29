<?php
declare(strict_types=1);

namespace RamLab\Games\SerialReproduction;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Reproducción serial (Bartlett, 1932; Allport y Postman, 1947): la persona 1 lee el mensaje original,
 * lo escribe de memoria; la persona 2 lee solo esa versión, y así sucesivamente. Cada eslabón tiene
 * dos acciones: «read» (termina la lectura; desde entonces el texto ya no se le muestra) y «write».
 * Los detalles clave se codifican automáticamente por palabras clave; es una medida aproximada y se
 * recomienda verificarla a mano con los textos exportados. Mensajes de redacción propia.
 */
final class SerialReproductionGame extends BaseGame
{
    public const MAX_LEN = 2000;

    public const STORIES = [
        'market' => [
            'text' => 'El martes a las siete y media de la mañana, en el Mercado Los Pozos, un camión de reparto de color verde perdió los frenos al bajar por la calle Quijarro. El conductor, un hombre de unos cincuenta años con gorra roja, tocó la bocina para avisar a la gente y desvió el camión hacia un puesto de frutas que estaba cerrado. Nadie resultó herido, pero se rompieron unas trescientas naranjas y dos cajas de huevos. Una vendedora llamada Doña Teresa grabó todo con su celular y dijo que el camión ya había fallado la semana anterior. La policía llegó veinte minutos después y la empresa dueña del camión prometió pagar los daños antes del viernes.',
            'details' => [
                'martes' => ['martes'], 'hora' => ['siete'], 'mercado' => ['pozos'], 'camion' => ['camión', 'camion'], 'verde' => ['verde'], 'frenos' => ['freno'],
                'calle' => ['quijarro'], 'gorra' => ['gorra'], 'roja' => ['roj'], 'bocina' => ['bocina'], 'frutas' => ['fruta', 'naranja'], 'heridos' => ['herid', 'nadie'],
                'naranjas' => ['trescientas', '300'], 'huevos' => ['huevo'], 'teresa' => ['teresa'], 'celular' => ['celular', 'grab', 'video'], 'semana' => ['semana'],
                'policia' => ['polic'], 'veinte' => ['veinte', '20'], 'pagar' => ['pag'], 'viernes' => ['viernes'],
            ],
        ],
        'campus' => [
            'text' => 'La universidad informó el lunes que la biblioteca central cerrará tres semanas por una remodelación que costará cerca de dos millones de bolivianos. Mientras dure la obra, los libros más pedidos se prestarán desde el aula 204 del bloque B, de ocho de la mañana a seis de la tarde, y los fines de semana no habrá préstamos. La directora, la licenciada Mariela Suárez, explicó que la biblioteca tendrá cuarenta computadoras nuevas, una sala silenciosa y enchufes en todas las mesas. Algunos estudiantes reclamaron porque el cierre coincide con los exámenes finales; la universidad respondió que el aula de estudio del tercer piso quedará abierta hasta la medianoche.',
            'details' => [
                'lunes' => ['lunes'], 'biblioteca' => ['biblioteca'], 'tres_semanas' => ['tres semanas', '3 semanas'], 'remodelacion' => ['remodel', 'obra', 'arregl'],
                'costo' => ['millon', 'millón'], 'aula' => ['204'], 'bloque' => ['bloque'], 'ocho' => ['ocho', '8'], 'seis' => ['seis', '6'], 'fines' => ['fin de semana', 'fines de semana', 'sábado', 'domingo'],
                'directora' => ['director'], 'nombre' => ['suárez', 'suarez', 'mariela'], 'computadoras' => ['computador'], 'cuarenta' => ['cuarenta', '40'], 'silenciosa' => ['silencios'],
                'enchufes' => ['enchufe'], 'examenes' => ['examen', 'exámen'], 'reclamo' => ['reclam', 'queja'], 'tercer_piso' => ['tercer', '3er'], 'medianoche' => ['medianoche', 'noche'],
            ],
        ],
    ];

    protected function dir(): string
    {
        return __DIR__;
    }

    public function groupSize(array $params): int
    {
        return (int) $params['group_size'];
    }

    public function roles(array $params): array
    {
        return ['link'];
    }

    public static function words(string $t): int
    {
        return count(preg_split('/\s+/u', trim($t), -1, PREG_SPLIT_NO_EMPTY));
    }

    public static function details(string $story, string $t): int
    {
        $low = mb_strtolower($t);
        $n = 0;
        foreach (self::STORIES[$story]['details'] as $keys) {
            foreach ($keys as $k) {
                if (str_contains($low, $k)) {
                    $n++;
                    break;
                }
            }
        }
        return $n;
    }

    /** Orden fijo de la cadena: el orden de los integrantes del grupo. */
    private static function chain(GroupContext $ctx): array
    {
        return $ctx->memberIds();
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['pos' => 0, 'texts' => [], 'stage' => 'chain'];
    }

    /** Texto que recibe la persona en la posición i (0 = original). */
    public static function input(GroupContext $ctx, int $i): string
    {
        $texts = $ctx->state['texts'];
        for ($j = $i - 1; $j >= 0; $j--) {
            if (($texts[$j]['text'] ?? '') !== '') {
                return $texts[$j]['text'];
            }
        }
        return self::STORIES[$ctx->params['story']]['text'];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        $pos = (int) $ctx->state['pos'];
        $chain = self::chain($ctx);
        if ($ctx->state['stage'] !== 'chain' || !isset($chain[$pos])) {
            return [];
        }
        $pid = $chain[$pos];
        return [[$pid, $ctx->decision($pid, 'read') === null ? 'read' : 'write']];
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        if ($type === 'read') {
            return [['read' => true], null];
        }
        $t = trim(preg_replace('/\s+/u', ' ', (string) ($payload['text'] ?? '')) ?? '');
        if ($t === '') {
            return [null, 'Escriba lo que recuerde del mensaje.'];
        }
        if (mb_strlen($t) > self::MAX_LEN) {
            return [null, 'El texto no puede superar ' . self::MAX_LEN . ' caracteres.'];
        }
        return [['text' => $t], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $st = $ctx->state;
        if ($type === 'read') {
            $st['read_at'][$pid] = round($ctx->now, 3);
            return $st;
        }
        $st['texts'][] = ['pid' => $pid, 'text' => (string) $payload['text'], 'missing' => !empty($payload['missing'])];
        $st['pos']++;
        if ($st['pos'] >= count(self::chain($ctx))) {
            $st['stage'] = 'done';
        }
        return $st;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function defaultAction(GroupContext $ctx, int $pid, string $type): array
    {
        return $type === 'read' ? ['read' => true] : ['text' => '', 'missing' => true];
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        return ['payoffs' => array_fill_keys($ctx->memberIds(), 0), 'outcome' => ['texts' => $ctx->state['texts'], 'story' => $ctx->params['story'],
            'original' => self::STORIES[$ctx->params['story']]['text'], 'rule' => 'serial_reproduction']];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $chain = self::chain($ctx);
        $mine = array_search($pid, $chain, true);
        $pos = (int) $ctx->state['pos'];
        $pending = $this->myPending($ctx, $pid);
        $v = ['pending' => $pending, 'position' => $mine + 1, 'n' => count($chain), 'current' => $pos + 1, 'read_seconds' => (int) $ctx->params['read_seconds']];
        if ($pending && $pending[0] === 'read') {
            $v['text'] = self::input($ctx, $mine);
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $v['outcome'] = ['original' => $outcome['original'], 'versions' => array_map(static fn ($t) => $t['missing'] ? '(sin respuesta)' : $t['text'], $outcome['texts'])];
            }
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return isset($payload['text']) ? (float) self::words((string) $payload['text']) : null;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $chain = self::chain($ctx);
        $i = (int) array_search($pid, $chain, true);
        $story = $ctx->params['story'];
        $mine = null;
        foreach ($outcome['texts'] ?? [] as $t) {
            if ((int) $t['pid'] === $pid) {
                $mine = $t;
            }
        }
        $in = $outcome ? (function () use ($outcome, $i, $story) {
            for ($j = $i - 1; $j >= 0; $j--) {
                if (($outcome['texts'][$j]['text'] ?? '') !== '') {
                    return $outcome['texts'][$j]['text'];
                }
            }
            return self::STORIES[$story]['text'];
        })() : null;
        return [
            'position' => $i + 1, 'story' => $story,
            'words_in' => $in === null ? null : self::words($in),
            'words_out' => $mine === null || $mine['missing'] ? null : self::words($mine['text']),
            'details_out' => $mine === null || $mine['missing'] ? null : self::details($story, $mine['text']),
            'details_total' => count(self::STORIES[$story]['details']),
            'missing' => $mine === null ? null : (int) $mine['missing'],
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new SerialReproductionBot();
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded']));
        $pos = [];
        foreach ($rows as $r) {
            if ($r['words_out'] !== null) {
                $pos[(int) $r['position']]['w'][] = $r['words_out'];
                $pos[(int) $r['position']]['d'][] = 100 * $r['details_out'] / max(1, $r['details_total']);
            }
        }
        ksort($pos);
        $labels = array_map(static fn ($k) => 'Eslabón ' . $k, array_keys($pos));
        $w = array_map(static fn ($x) => round(array_sum($x['w']) / count($x['w']), 1), array_values($pos));
        $d = array_map(static fn ($x) => round(array_sum($x['d']) / count($x['d']), 1), array_values($pos));
        $orig = $rows ? self::words(self::STORIES[$rows[0]['story']]['text']) : null;
        return [
            'kpis' => [
                self::kpi('Palabras del original', $orig ?? '—', ''),
                self::kpi('Palabras en el último eslabón', $w ? end($w) : '—', 'promedio de las cadenas'),
                self::kpi('Detalles que sobreviven al final', $d ? end($d) . ' %' : '—', 'Allport y Postman (1947): cerca del 70 % se pierde en 5 o 6 transmisiones'),
                self::kpi('Cadenas', $rows ? count(array_unique(array_map(static fn ($r) => $r['session'] . ':' . $r['group'], $rows))) : 0, ''),
            ],
            'charts' => [['title' => 'Longitud y detalles a lo largo de la cadena', 'note' => 'Los detalles se codifican automáticamente por palabras clave: es una medida aproximada. Revise los textos exportados para una codificación manual.', 'kind' => 'line',
                'labels' => $labels, 'series' => [['label' => 'Palabras', 'data' => $w], ['label' => 'Detalles conservados (%)', 'data' => $d, 'axis' => 'y2']], 'y' => ['min' => 0, 'title' => 'Palabras'], 'y2' => ['min' => 0, 'max' => 100, 'title' => '%']]],
            'table' => [self::stat('Palabras escritas', array_column($rows, 'words_out')), self::stat('Detalles conservados', array_column($rows, 'details_out'))],
        ];
    }
}
