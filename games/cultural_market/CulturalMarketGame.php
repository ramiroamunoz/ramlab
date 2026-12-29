<?php
declare(strict_types=1);

namespace RamLab\Games\CulturalMarket;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Mercado cultural artificial (Salganik, Dodds y Watts, 2006). Cada grupo es un «mundo» que evoluciona por
 * separado. Las personas eligen qué ideas apoyar entre 16; con influencia social ven los apoyos acumulados
 * en su mundo. El estado guarda los apoyos y el orden de llegada; el informe calcula la desigualdad (Gini)
 * y la impredecibilidad entre mundos de una misma condición.
 */
final class CulturalMarketGame extends BaseGame
{
    /** Ideas de redacción propia: código => [nombre, descripción, atractivo latente para los agentes 1–10]. */
    public const ITEMS = [
        'i01' => ['Mercado en tu puerta', 'Suscripción semanal de frutas y verduras de productores de los valles, entregada en bicicleta de carga.', 7],
        'i02' => ['Turno Fácil', 'Aplicación para reservar turno en consultorios y peluquerías de barrio sin hacer fila.', 8],
        'i03' => ['Lavandería por kilo', 'Recojo y entrega de ropa lavada por kilo para estudiantes y oficinistas.', 6],
        'i04' => ['Ruta Segura', 'Mapa colaborativo de micros con horarios reales y alertas de desvíos.', 8],
        'i05' => ['Ropa circular', 'Tienda en línea de ropa de segunda mano revisada y lavada, con cambio gratuito.', 6],
        'i06' => ['Comedor de oficina', 'Almuerzos caseros por suscripción mensual entregados a empresas pequeñas.', 7],
        'i07' => ['Tutor en línea', 'Clases particulares de matemática por videollamada con tutores universitarios.', 7],
        'i08' => ['Huerta en el balcón', 'Kits de huerta urbana con semillas, macetas y guía paso a paso.', 5],
        'i09' => ['Mascota feliz', 'Paseo y cuidado de mascotas por horas, con seguimiento por GPS.', 6],
        'i10' => ['Taller móvil', 'Mecánica básica de motos a domicilio con diagnóstico gratuito.', 6],
        'i11' => ['Envases que vuelven', 'Productos de limpieza a granel con envases retornables.', 5],
        'i12' => ['Fiesta en caja', 'Cajas armadas con todo lo necesario para cumpleaños infantiles.', 5],
        'i13' => ['Bici compartida', 'Alquiler de bicicletas por minutos entre facultades del campus.', 7],
        'i14' => ['Contador de bolsillo', 'Aplicación que ordena facturas y calcula impuestos de pequeños comercios.', 6],
        'i15' => ['Sabores del Oriente', 'Tienda en línea de productos típicos cruceños para enviar al exterior.', 6],
        'i16' => ['Energía del techo', 'Instalación de paneles solares pequeños con pago en cuotas.', 7],
    ];

    protected function dir(): string
    {
        return __DIR__;
    }

    public function groupSize(array $params): int
    {
        return (int) $params['world_size'];
    }

    public function roles(array $params): array
    {
        return ['consumer'];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['counts' => array_fill_keys(array_keys(self::ITEMS), 0), 'arrivals' => []];
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return $this->allMust($ctx, 'choose');
    }

    /** Orden de presentación para una persona, según la condición y los apoyos actuales. */
    public static function orderFor(GroupContext $ctx, int $pid): array
    {
        $codes = Prng::derive($ctx->seed, 'cm:' . $pid)->shuffle(array_keys(self::ITEMS));
        if (!empty($ctx->params['influence']) && ($ctx->params['display'] ?? 'ranked') === 'ranked') {
            $pos = array_flip($codes);
            $c = $ctx->state['counts'];
            usort($codes, static fn ($a, $b) => [$c[$b], $pos[$a]] <=> [$c[$a], $pos[$b]]);
        }
        return $codes;
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $max = (int) $ctx->params['max_support'];
        $sel = array_values(array_unique(array_map('strval', (array) ($payload['supports'] ?? []))));
        foreach ($sel as $c) {
            if (!isset(self::ITEMS[$c])) {
                return [null, 'Idea no reconocida.'];
            }
        }
        if (count($sel) < 1 || count($sel) > $max) {
            return [null, 'Apoye entre 1 y ' . $max . ' ideas.'];
        }
        $opened = array_values(array_intersect(array_keys(self::ITEMS), array_map('strval', (array) ($payload['opened'] ?? []))));
        sort($sel);
        return [['supports' => $sel, 'opened' => $opened], null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $s = $ctx->state;
        $leaderCount = max($s['counts']);
        $leaders = $leaderCount > 0 ? array_keys(array_filter($s['counts'], static fn ($n) => $n === $leaderCount)) : [];
        $s['arrivals'][] = ['pid' => $pid, 'leaders' => $leaders, 'leader_count' => $leaderCount];
        foreach ($payload['supports'] as $c) {
            $s['counts'][$c]++;
        }
        return $s;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $this->pendingActions($ctx) === [];
    }

    public function defaultAction(GroupContext $ctx, int $pid, string $type): array
    {
        return ['supports' => [self::orderFor($ctx, $pid)[0]], 'opened' => []];
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $pay = array_fill_keys($ctx->memberIds(), 0.0);
        return ['payoffs' => $pay, 'outcome' => ['rule' => 'cultural_market', 'counts' => $ctx->state['counts'], 'arrivals' => $ctx->state['arrivals']]];
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $inf = !empty($ctx->params['influence']);
        $v = ['pending' => $this->myPending($ctx, $pid), 'influence' => $inf, 'max' => (int) $ctx->params['max_support'],
            'items' => array_map(static fn ($c) => ['code' => $c, 'name' => self::ITEMS[$c][0], 'pitch' => self::ITEMS[$c][1]], self::orderFor($ctx, $pid))];
        if ($inf) {
            $v['counts'] = $ctx->state['counts'];
        }
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $c = $outcome['counts'];
                arsort($c);
                $v['outcome'] = ['top' => array_map(static fn ($k) => [self::ITEMS[$k][0], $c[$k]], array_slice(array_keys($c), 0, 3)),
                    'mine' => array_map(static fn ($k) => self::ITEMS[$k][0], $ctx->decision($pid, 'choose')['supports'] ?? []), 'gini' => self::gini(array_values($outcome['counts']))];
            }
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return (float) count($payload['supports'] ?? []);
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $d = $ctx->decision($pid, 'choose');
        $arr = null;
        $idx = null;
        foreach ($outcome['arrivals'] ?? [] as $i => $a) {
            if ((int) $a['pid'] === $pid) {
                $arr = $a;
                $idx = $i + 1;
            }
        }
        $inf = (int) !empty($ctx->params['influence']);
        return [
            'influence' => $inf,
            'world' => ($inf ? 'S' : 'I') . '-' . $ctx->groupKey,
            'arrival' => $idx,
            'supports' => $d ? implode(';', $d['supports']) : null,
            'n_supported' => $d ? count($d['supports']) : null,
            'n_opened' => $d ? count($d['opened']) : null,
            'chose_leader' => $arr && $arr['leaders'] ? (int) (array_intersect($arr['leaders'], $d['supports']) !== []) : null,
            'leader_count' => $arr['leader_count'] ?? null,
        ];
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new CulturalMarketBot($profileKey === 'default' ? 'herding' : $profileKey);
    }

    /* ------------------------------------------------------- Medidas de Salganik, Dodds y Watts (2006) */

    /** Gini de las cuotas de mercado: Σi Σj |mi − mj| / (2 S Σ m). */
    public static function gini(array $counts): ?float
    {
        $n = count($counts);
        $tot = array_sum($counts);
        if ($n === 0 || $tot <= 0) {
            return null;
        }
        $s = 0.0;
        foreach ($counts as $a) {
            foreach ($counts as $b) {
                $s += abs($a - $b);
            }
        }
        return round($s / (2 * $n * $tot), 3);
    }

    /** Impredecibilidad: media entre ideas de la diferencia absoluta media de cuota entre pares de mundos. */
    public static function unpredictability(array $worlds): ?float
    {
        $w = array_values(array_filter($worlds, static fn ($c) => array_sum($c) > 0));
        $k = count($w);
        if ($k < 2) {
            return null;
        }
        $shares = array_map(static fn ($c) => array_map(static fn ($x) => $x / array_sum($c), $c), $w);
        $u = 0.0;
        foreach (array_keys(self::ITEMS) as $item) {
            $sum = 0.0;
            for ($a = 0; $a < $k; $a++) {
                for ($b = $a + 1; $b < $k; $b++) {
                    $sum += abs(($shares[$a][$item] ?? 0) - ($shares[$b][$item] ?? 0));
                }
            }
            $u += $sum / ($k * ($k - 1) / 2);
        }
        return round($u / count(self::ITEMS), 4);
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['supports'] !== null));
        $worlds = [];
        $cond = [];
        foreach ($rows as $r) {
            $w = $r['condition'] . ':' . $r['world'];
            $worlds[$w] ??= array_fill_keys(array_keys(self::ITEMS), 0);
            $cond[$w] = (int) $r['influence'];
            foreach (explode(';', (string) $r['supports']) as $c) {
                if (isset($worlds[$w][$c])) {
                    $worlds[$w][$c]++;
                }
            }
        }
        $by = [1 => [], 0 => []];
        foreach ($worlds as $w => $c) {
            $by[$cond[$w]][$w] = $c;
        }
        $meanGini = static function (array $ws) {
            $g = array_values(array_filter(array_map(static fn ($c) => self::gini(array_values($c)), $ws), static fn ($x) => $x !== null));
            return $g ? round(array_sum($g) / count($g), 3) : null;
        };
        $f = static fn ($x) => $x === null ? '—' : str_replace('.', ',', (string) $x);
        $lead = array_values(array_filter($rows, static fn ($r) => $r['chose_leader'] !== null));
        $leadPct = static function (int $inf) use ($lead) {
            $g = array_values(array_filter($lead, static fn ($r) => (int) $r['influence'] === $inf));
            return $g ? self::pct(array_sum(array_column($g, 'chose_leader')), count($g)) : null;
        };
        $series = [];
        foreach ($worlds as $w => $c) {
            $tot = array_sum($c) ?: 1;
            $series[] = ['label' => ($cond[$w] ? 'Influencia · ' : 'Independiente · ') . explode(':', $w)[1], 'data' => array_map(static fn ($x) => round(100 * $x / $tot, 1), array_values($c))];
        }
        return [
            'kpis' => [
                self::kpi('Desigualdad (Gini) · con influencia', $f($meanGini($by[1])), count($by[1]) . ' mundo(s)'),
                self::kpi('Desigualdad (Gini) · independiente', $f($meanGini($by[0])), count($by[0]) . ' mundo(s)'),
                self::kpi('Impredecibilidad entre mundos con influencia', $f(self::unpredictability($by[1])), 'requiere al menos 2 mundos'),
                self::kpi('Apoyan a la idea líder', ($leadPct(1) === null ? '—' : $f($leadPct(1)) . ' %') . ' / ' . ($leadPct(0) === null ? '—' : $f($leadPct(0)) . ' %'), 'con influencia / independiente'),
            ],
            'charts' => [['title' => 'Cuota de apoyos de cada idea por mundo', 'note' => 'Porcentaje de los apoyos del mundo que recibió cada idea. Salganik, Dodds y Watts (2006): con influencia social, el éxito fue más desigual y menos predecible.', 'kind' => 'bar',
                'labels' => array_map(static fn ($i) => $i[0], array_values(self::ITEMS)), 'series' => $series, 'y' => ['min' => 0, 'title' => '% de los apoyos']]],
            'table' => [
                self::stat('Ideas apoyadas por persona · con influencia', array_column(array_filter($rows, static fn ($r) => (int) $r['influence'] === 1), 'n_supported')),
                self::stat('Ideas apoyadas por persona · independiente', array_column(array_filter($rows, static fn ($r) => (int) $r['influence'] === 0), 'n_supported')),
                self::stat('Descripciones abiertas · con influencia', array_column(array_filter($rows, static fn ($r) => (int) $r['influence'] === 1), 'n_opened')),
                self::stat('Descripciones abiertas · independiente', array_column(array_filter($rows, static fn ($r) => (int) $r['influence'] === 0), 'n_opened')),
            ],
        ];
    }
}
