<?php
declare(strict_types=1);

namespace RamLab\Analytics;

use RamLab\Core\Database;
use RamLab\Core\HttpException;
use RamLab\Export\Dataset;
use RamLab\Services\QuestionnaireService;

/**
 * Analítica avanzada de un experimento: comparaciones entre grupos, series por ronda (análisis
 * longitudinal descriptivo), tablas de contingencia e integración de juegos y cuestionarios.
 *
 * Trabaja sobre el mismo conjunto de datos que se exporta (Dataset), con dos unidades de análisis:
 * - observación: una fila por participante y ronda;
 * - participante: el promedio de cada persona a lo largo de sus rondas. Es la unidad adecuada para
 *   comparar condiciones, porque las rondas de una misma persona no son independientes.
 *
 * Cada análisis devuelve también un guion de R que lo reproduce desde datos.csv del paquete de
 * análisis; esa es la compuerta de la fase: toda cifra del panel se puede verificar fuera de RAM LAB.
 */
final class AnalysisService
{
    private const NOT_OUTCOME = ['round', 'group', 'is_bot', 'excluded'];
    private const NOT_FACTOR = ['participant', 'group', 'decision_origin', 'game', 'bot_profile', 'is_bot', 'excluded'];
    private const MAX_LEVELS = 12;

    /** @var list<array> */
    public array $rows;
    /** @var array<string,array> */
    public array $dict = [];
    /** @var array<string,list<string>> variable derivada => ítems de la matriz */
    public array $derived = [];

    public function __construct(private readonly Database $db, private readonly int $experimentId, public readonly bool $humansOnly = true, public readonly string $session = '')
    {
        $d = Dataset::build($db, $experimentId, $humansOnly);
        $rows = $d->rows;
        if ($session !== '') {
            $rows = array_values(array_filter($rows, static fn ($r) => $r['session'] === $session));
        }
        foreach ($d->dictionary as $v) {
            $this->dict[$v['code']] = $v;
        }
        // Índice de cada matriz de cuestionario: promedio de sus ítems (nulo si falta alguno).
        $qs = new QuestionnaireService($db);
        foreach (['pre', 'post'] as $moment) {
            foreach ($qs->forExperiment($experimentId, $moment) as $q) {
                if ($q['type'] !== 'matrix') {
                    continue;
                }
                $items = array_map(static fn ($it) => $q['code'] . '_' . $it['code'], $q['options']['items']);
                $code = $q['code'] . '_media';
                $this->derived[$code] = $items;
                $this->dict[$code] = ['code' => $code, 'label' => 'Promedio de los ítems de «' . mb_strimwidth(preg_replace('/\s+/', ' ', $q['prompt']) ?? '', 0, 60, '…') . '»', 'scale' => 'interval', 'type' => ['kind' => 'numeric', 'integer' => false]];
                foreach ($rows as &$r) {
                    $vals = array_map(static fn ($c) => $r[$c] ?? null, $items);
                    $r[$code] = in_array(null, $vals, true) ? null : array_sum($vals) / count($vals);
                }
                unset($r);
            }
        }
        $this->rows = $rows;
    }

    /** Variables disponibles para el panel. */
    public function catalog(): array
    {
        $outcomes = [];
        $factors = [];
        foreach ($this->dict as $c => $v) {
            $numeric = ($v['type']['kind'] ?? '') === 'numeric';
            if ($numeric && in_array($v['scale'], ['ratio', 'interval', 'ordinal'], true) && !in_array($c, self::NOT_OUTCOME, true)) {
                $outcomes[] = ['code' => $c, 'label' => $v['label'], 'source' => $this->source($c)];
            }
            if (in_array($c, self::NOT_FACTOR, true) || ($v['scale'] ?? '') === 'ratio' || ($v['scale'] ?? '') === 'interval') {
                continue;
            }
            $levels = array_unique(array_filter(array_column($this->rows, $c), static fn ($x) => $x !== null && $x !== ''));
            if (count($levels) >= 1 && count($levels) <= self::MAX_LEVELS) {
                $factors[] = ['code' => $c, 'label' => $v['label'], 'source' => $this->source($c), 'levels' => count($levels), 'byParticipant' => $c !== 'round' && $this->constantWithinParticipant($c)];
            }
        }
        return ['outcomes' => $outcomes, 'factors' => $factors];
    }

    private function source(string $c): string
    {
        if (isset($this->derived[$c])) {
            return 'cuestionario';
        }
        if (in_array($c, ['session', 'condition', 'role', 'round', 'payoff', 'rt_ms'], true)) {
            return 'diseño';
        }
        return str_starts_with((string) ($this->dict[$c]['label'] ?? ''), '[') ? 'cuestionario' : 'juego';
    }

    private function constantWithinParticipant(string $c): bool
    {
        $seen = [];
        foreach ($this->rows as $r) {
            $v = $r[$c] ?? null;
            if ($v === null || $v === '') {
                continue;
            }
            $k = $r['session'] . '|' . $r['participant'];
            if (isset($seen[$k]) && $seen[$k] !== (string) $v) {
                return false;
            }
            $seen[$k] = (string) $v;
        }
        return true;
    }

    private function check(string $c, bool $factor = false): void
    {
        if (!isset($this->dict[$c])) {
            throw new HttpException(422, "La variable «{$c}» no existe en este experimento.");
        }
    }

    /**
     * Filas de la unidad elegida. Unidad participante: promedio de cada variable numérica pedida
     * y valor (constante) de cada factor pedido.
     * @return list<array<string,mixed>>
     */
    public function units(string $unit, array $numeric, array $factors): array
    {
        foreach (array_merge($numeric, $factors) as $c) {
            $this->check($c);
        }
        if ($unit === 'observation') {
            return $this->rows;
        }
        foreach ($factors as $f) {
            if ($f === 'round') {
                throw new HttpException(422, 'Para agrupar por ronda, elija la unidad «observación» o use la pestaña «Evolución por ronda».');
            }
            if (!$this->constantWithinParticipant($f)) {
                throw new HttpException(422, 'La variable «' . ($this->dict[$f]['label'] ?? $f) . '» cambia de una ronda a otra; con la unidad «participante» no puede usarse para agrupar. Elija la unidad «observación».');
            }
        }
        $by = [];
        foreach ($this->rows as $r) {
            $k = $r['session'] . '|' . $r['participant'];
            $by[$k]['session'] = $r['session'];
            $by[$k]['participant'] = $r['participant'];
            foreach ($numeric as $c) {
                $by[$k]['_' . $c] ??= [];
                if ($r[$c] !== null && $r[$c] !== '') {
                    $by[$k]['_' . $c][] = (float) $r[$c];
                }
            }
            foreach ($factors as $c) {
                if (($r[$c] ?? null) !== null && $r[$c] !== '') {
                    $by[$k][$c] = $r[$c];
                }
            }
        }
        $out = [];
        foreach ($by as $u) {
            foreach ($numeric as $c) {
                $u[$c] = $u['_' . $c] ? array_sum($u['_' . $c]) / count($u['_' . $c]) : null;
                unset($u['_' . $c]);
            }
            foreach ($factors as $c) {
                $u[$c] ??= null;
            }
            $out[] = $u;
        }
        return $out;
    }

    public function levelLabel(string $factor, $value): string
    {
        $vals = $this->dict[$factor]['values'] ?? [];
        return isset($vals[(string) $value]) ? $value . ' · ' . $vals[(string) $value] : (string) $value;
    }

    /** Niveles ordenados: numéricos de menor a mayor; texto en orden alfabético (como R). */
    private function levels(array $values, string $factor = ''): array
    {
        $l = array_values(array_unique(array_map('strval', array_filter($values, static fn ($x) => $x !== null && $x !== ''))));
        if ($factor === 'condition') {
            // Condiciones en el orden del diseño: la base (la primera creada) es la referencia.
            $order = array_flip(array_column($this->db->all('SELECT code FROM experiment_conditions WHERE experiment_id = ? ORDER BY id', [$this->experimentId]), 'code'));
            usort($l, static fn ($a, $b) => ($order[$a] ?? 99) <=> ($order[$b] ?? 99) ?: strcmp($a, $b));
            return $l;
        }
        $num = $l && !array_filter($l, static fn ($x) => !is_numeric($x));
        usort($l, $num ? static fn ($a, $b) => (float) $a <=> (float) $b : static fn ($a, $b) => strcmp($a, $b));
        return $l;
    }

    /* ---------------------------------------------------------------- Comparación */

    public function compare(string $var, string $by, string $unit): array
    {
        $u = $this->units($unit, [$var], $by === '' ? [] : [$by]);
        $groups = [];
        $missing = 0;
        foreach ($u as $r) {
            $g = $by === '' ? 'Total' : $r[$by];
            if ($r[$var] === null || $g === null || $g === '') {
                $missing++;
                continue;
            }
            $groups[(string) $g][] = (float) $r[$var];
        }
        $levels = $by === '' ? array_keys($groups) : $this->levels(array_keys($groups), $by);
        $ref = $levels[0] ?? null;
        $table = [];
        foreach ($levels as $l) {
            $s = Stats::summary($groups[$l]);
            $table[] = $s + [
                'level' => $l, 'label' => $by === '' ? 'Total' : $this->levelLabel($by, $l),
                'diff' => $l === $ref || $s['mean'] === null ? null : $s['mean'] - Stats::mean($groups[$ref]),
                'd' => $l === $ref ? null : Stats::cohenD($groups[$l], $groups[$ref]),
            ];
        }
        return [
            'kind' => 'compare', 'var' => $var, 'by' => $by, 'unit' => $unit, 'reference' => $ref,
            'table' => $table, 'missing' => $missing,
            'r' => $this->rCompare($var, $by, $unit, $ref),
        ];
    }

    /* ------------------------------------------------------------- Longitudinal */

    public function longitudinal(string $var, string $by): array
    {
        $this->check($var);
        if ($by !== '') {
            $this->check($by);
        }
        $series = [];
        $points = [];
        foreach ($this->rows as $r) {
            if ($r[$var] === null || $r[$var] === '' || ($by !== '' && ($r[$by] === null || $r[$by] === ''))) {
                continue;
            }
            $g = $by === '' ? 'Total' : (string) $r[$by];
            $series[$g][(int) $r['round']][] = (float) $r[$var];
            $points[$g][] = [(int) $r['round'], (float) $r[$var]];
        }
        $levels = $by === '' ? array_keys($series) : $this->levels(array_keys($series), $by);
        $rounds = array_values(array_unique(array_map('intval', array_column($this->rows, 'round'))));
        sort($rounds);
        $first = $rounds[0] ?? null;
        $last = $rounds ? end($rounds) : null;
        $out = [];
        foreach ($levels as $g) {
            $byRound = [];
            ksort($series[$g]);
            foreach ($series[$g] as $rn => $vals) {
                $byRound[] = ['round' => $rn] + Stats::summary($vals);
            }
            [, $slope] = Stats::ols(array_column($points[$g], 0), array_column($points[$g], 1));
            $out[] = [
                'level' => $g, 'label' => $by === '' ? 'Total' : $this->levelLabel($by, $g), 'rounds' => $byRound, 'slope' => $slope,
                'first' => $byRound[0]['mean'] ?? null, 'last' => $byRound ? end($byRound)['mean'] : null,
                'within' => $this->withinChange($var, $by, $g, (int) $first, (int) $last),
            ];
        }
        return [
            'kind' => 'longitudinal', 'var' => $var, 'by' => $by, 'first_round' => $first, 'last_round' => $last,
            'series' => $out, 'trajectories' => $this->trajectories($var), 'r' => $this->rLongitudinal($var, $by),
        ];
    }

    /** Cambio dentro de la persona entre la primera y la última ronda del experimento. */
    private function withinChange(string $var, string $by, string $level, int $first, int $last): array
    {
        if ($first === $last) {
            return ['n' => 0, 'mean' => null, 'sd' => null];
        }
        $a = [];
        $b = [];
        foreach ($this->rows as $r) {
            if ($r[$var] === null || $r[$var] === '' || ($by !== '' && (string) $r[$by] !== $level)) {
                continue;
            }
            $k = $r['session'] . '|' . $r['participant'];
            if ((int) $r['round'] === $first) {
                $a[$k] = (float) $r[$var];
            } elseif ((int) $r['round'] === $last) {
                $b[$k] = (float) $r[$var];
            }
        }
        $d = [];
        foreach ($a as $k => $v) {
            if (isset($b[$k])) {
                $d[] = $b[$k] - $v;
            }
        }
        return ['n' => count($d), 'mean' => Stats::mean($d), 'sd' => Stats::sd($d)];
    }

    /** Trayectorias individuales para el gráfico (hasta 60 personas, en orden de código). */
    private function trajectories(string $var): array
    {
        $t = [];
        foreach ($this->rows as $r) {
            if ($r[$var] !== null && $r[$var] !== '') {
                $t[$r['session'] . ' ' . $r['participant']][] = ['x' => (int) $r['round'], 'y' => (float) $r[$var]];
            }
        }
        ksort($t);
        return array_slice(array_map(static fn ($k, $p) => ['label' => $k, 'points' => $p], array_keys($t), $t), 0, 60);
    }

    /* ---------------------------------------------------------- Contingencia */

    public function crosstab(string $a, string $b, string $unit): array
    {
        $u = $this->units($unit, [], [$a, $b]);
        $count = [];
        $missing = 0;
        foreach ($u as $r) {
            if ($r[$a] === null || $r[$a] === '' || $r[$b] === null || $r[$b] === '') {
                $missing++;
                continue;
            }
            $count[(string) $r[$a]][(string) $r[$b]] = ($count[(string) $r[$a]][(string) $r[$b]] ?? 0) + 1;
        }
        $ra = $this->levels(array_keys($count), $a);
        $cb = $this->levels(array_merge(...array_map('array_keys', array_values($count ?: [[]]))), $b);
        $rows = [];
        $colTot = array_fill_keys($cb, 0);
        $total = 0;
        foreach ($ra as $x) {
            $cells = [];
            $rt = array_sum($count[$x]);
            foreach ($cb as $y) {
                $n = $count[$x][$y] ?? 0;
                $cells[] = ['n' => $n, 'row_pct' => $rt ? 100 * $n / $rt : null];
                $colTot[$y] += $n;
            }
            $total += $rt;
            $rows[] = ['level' => $x, 'label' => $this->levelLabel($a, $x), 'cells' => $cells, 'total' => $rt];
        }
        foreach ($rows as &$row) {
            foreach ($row['cells'] as $i => &$c) {
                $c['col_pct'] = $colTot[$cb[$i]] ? 100 * $c['n'] / $colTot[$cb[$i]] : null;
            }
        }
        unset($row, $c);
        return [
            'kind' => 'crosstab', 'a' => $a, 'b' => $b, 'unit' => $unit,
            'cols' => array_map(fn ($y) => ['level' => $y, 'label' => $this->levelLabel($b, $y), 'total' => $colTot[$y]], $cb),
            'rows' => $rows, 'total' => $total, 'missing' => $missing,
            'r' => $this->rCrosstab($a, $b, $unit),
        ];
    }

    /* ----------------------------------------------------------- Asociación */

    public function association(string $x, string $y, string $unit): array
    {
        $u = $this->units($unit, [$x, $y], []);
        $px = [];
        $py = [];
        $pts = [];
        foreach ($u as $r) {
            if ($r[$x] === null || $r[$y] === null) {
                continue;
            }
            $px[] = (float) $r[$x];
            $py[] = (float) $r[$y];
            $pts[] = ['x' => (float) $r[$x], 'y' => (float) $r[$y]];
        }
        [$a, $b] = Stats::ols($px, $py);
        return [
            'kind' => 'association', 'x' => $x, 'y' => $y, 'unit' => $unit, 'n' => count($px),
            'pearson' => Stats::pearson($px, $py), 'spearman' => Stats::spearman($px, $py),
            'intercept' => $a, 'slope' => $b,
            'points' => array_slice($pts, 0, 1000),
            'r' => $this->rAssociation($x, $y, $unit),
        ];
    }

    /* --------------------------------------------------------------- Guiones R */

    private function rHead(array $cols): string
    {
        $L = [
            '# RAM LAB · reproducción del análisis en R base (sin paquetes)',
            '# Ejecútelo en la carpeta del paquete de análisis (contiene datos.csv), exportado con el filtro',
            '# «' . ($this->humansOnly ? 'solo participantes humanos' : 'incluye agentes programados') . '».',
            'datos <- read.csv("datos.csv", fileEncoding = "UTF-8-BOM", na.strings = "", check.names = FALSE,',
            '                  colClasses = c(session = "character", participant = "character", condition = "character", role = "character"))',
        ];
        if ($this->session !== '') {
            $L[] = 'datos <- datos[datos$session == ' . $this->rs($this->session) . ', ]';
        }
        foreach ($cols as $c) {
            if (isset($this->derived[$c])) {
                $L[] = 'datos[[' . $this->rs($c) . ']] <- rowMeans(datos[c(' . implode(', ', array_map([$this, 'rs'], $this->derived[$c])) . ')])';
            }
        }
        $L[] = 'resumen <- function(x) c(n = length(x), media = mean(x), de = sd(x), min = min(x),';
        $L[] = '  q1 = unname(quantile(x, 0.25)), mediana = unname(quantile(x, 0.5)), q3 = unname(quantile(x, 0.75)), max = max(x))';
        return implode("\n", $L) . "\n";
    }

    /** Código R que deja en «u» una fila por unidad con las columnas pedidas. */
    private function rUnits(string $unit, array $numeric, array $factors): string
    {
        $all = array_merge($numeric, $factors);
        if ($unit === 'observation') {
            return 'u <- datos[, c(' . implode(', ', array_map([$this, 'rs'], array_unique(array_merge(['session', 'participant'], $all)))) . '), drop = FALSE]' . "\n";
        }
        $L = ['# Unidad: participante (promedio de sus rondas; los factores son constantes por persona)',
            'u <- unique(datos[, c("session", "participant")])'];
        foreach ($numeric as $c) {
            $L[] = 'm <- aggregate(datos[[' . $this->rs($c) . ']], by = list(session = datos$session, participant = datos$participant), FUN = function(x) if (all(is.na(x))) NA else mean(x, na.rm = TRUE))';
            $L[] = 'names(m)[3] <- ' . $this->rs($c);
            $L[] = 'u <- merge(u, m, by = c("session", "participant"), all.x = TRUE)';
        }
        foreach ($factors as $c) {
            $L[] = 'f <- unique(datos[!is.na(datos[[' . $this->rs($c) . ']]), c("session", "participant", ' . $this->rs($c) . ')])';
            $L[] = 'u <- merge(u, f, by = c("session", "participant"), all.x = TRUE)';
        }
        return implode("\n", $L) . "\n";
    }

    private function rCompare(string $var, string $by, string $unit, ?string $ref): string
    {
        $s = $this->rHead([$var]) . $this->rUnits($unit, [$var], $by === '' ? [] : [$by]);
        $y = 'u[[' . $this->rs($var) . ']]';
        if ($by === '') {
            return $s . "y <- {$y}[!is.na({$y})]\nresultado <- as.data.frame(t(resumen(y)), row.names = \"Total\")\nprint(round(resultado, 4))\n";
        }
        $g = 'u[[' . $this->rs($by) . ']]';
        return $s . implode("\n", [
            "ok <- !is.na({$y}) & !is.na({$g})",
            "grupos <- split({$y}[ok], {$g}[ok])",
            'resultado <- as.data.frame(do.call(rbind, lapply(grupos, resumen)))',
            '# Diferencia de medias y d de Cohen (DE combinada) respecto de la referencia ' . $this->rs((string) $ref),
            'd_cohen <- function(a, b) (mean(a) - mean(b)) / sqrt(((length(a) - 1) * var(a) + (length(b) - 1) * var(b)) / (length(a) + length(b) - 2))',
            'ref <- grupos[[' . $this->rs((string) $ref) . ']]',
            'resultado$dif <- sapply(grupos, function(x) mean(x) - mean(ref))',
            'resultado$d <- sapply(grupos, function(x) d_cohen(x, ref))',
            'print(round(resultado, 4))',
        ]) . "\n";
    }

    private function rLongitudinal(string $var, string $by): string
    {
        $s = $this->rHead([$var]);
        $g = $by === '' ? 'rep("Total", nrow(d))' : 'd[[' . $this->rs($by) . ']]';
        return $s . implode("\n", [
            'd <- datos[!is.na(datos[[' . $this->rs($var) . ']])' . ($by === '' ? '' : ' & !is.na(datos[[' . $this->rs($by) . ']])') . ', ]',
            'd$y <- d[[' . $this->rs($var) . ']]',
            "d\$g <- as.character({$g})",
            '# Serie por ronda: n, media y desviación estándar',
            'resultado <- do.call(rbind, lapply(split(d, list(d$g, d$round), drop = TRUE), function(s)',
            '  data.frame(grupo = s$g[1], ronda = s$round[1], n = nrow(s), media = mean(s$y), de = if (nrow(s) > 1) sd(s$y) else NA)))',
            'resultado <- resultado[order(resultado$grupo, resultado$ronda), ]',
            'rownames(resultado) <- paste(resultado$grupo, resultado$ronda, sep = ".")',
            'print(resultado)',
            '# Pendiente lineal descriptiva (cambio medio por ronda): coef(lm(y ~ ronda))',
            'pendientes <- sapply(split(d, d$g), function(s) unname(coef(lm(y ~ round, data = s))[2]))',
            'print(pendientes)',
            '# Cambio dentro de la persona entre la primera y la última ronda',
            'r0 <- min(datos$round); r1 <- max(datos$round)',
            'w <- merge(d[d$round == r0, c("session", "participant", "g", "y")], d[d$round == r1, c("session", "participant", "g", "y")], by = c("session", "participant", "g"))',
            'if (nrow(w) > 0) { cambios <- aggregate(cbind(cambio = w$y.y - w$y.x) ~ g, data = w, FUN = mean); print(cambios) }',
        ]) . "\n";
    }

    private function rCrosstab(string $a, string $b, string $unit): string
    {
        return $this->rHead([]) . $this->rUnits($unit, [], [$a, $b]) . implode("\n", [
            'tabla <- table(u[[' . $this->rs($a) . ']], u[[' . $this->rs($b) . ']])',
            'print(tabla)',
            'print(round(100 * prop.table(tabla, 1), 2))  # porcentaje por fila',
            'print(round(100 * prop.table(tabla, 2), 2))  # porcentaje por columna',
            'resultado <- as.data.frame.matrix(tabla)',
        ]) . "\n";
    }

    private function rAssociation(string $x, string $y, string $unit): string
    {
        return $this->rHead([$x, $y]) . $this->rUnits($unit, [$x, $y], []) . implode("\n", [
            'xx <- u[[' . $this->rs($x) . ']]; yy <- u[[' . $this->rs($y) . ']]',
            'ok <- !is.na(xx) & !is.na(yy)',
            'recta <- coef(lm(yy[ok] ~ xx[ok]))',
            'resultado <- data.frame(n = sum(ok), pearson = cor(xx[ok], yy[ok]), spearman = cor(xx[ok], yy[ok], method = "spearman"),',
            '                        intercepto = unname(recta[1]), pendiente = unname(recta[2]), row.names = "asociacion")',
            'print(round(resultado, 4))',
        ]) . "\n";
    }

    private function rs(string $s): string
    {
        return '"' . str_replace(['\\', '"'], ['\\\\', '\\"'], $s) . '"';
    }
}
