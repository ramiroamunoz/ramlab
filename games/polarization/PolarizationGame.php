<?php
declare(strict_types=1);

namespace RamLab\Games\Polarization;

use RamLab\Engine\BaseGame;
use RamLab\Engine\Contracts\BotStrategy;
use RamLab\Engine\GroupContext;

/**
 * Polarización de grupo con dilemas de elección (formato de Wallach, Kogan y Bem, 1962, con ítems propios):
 * cada persona indica la probabilidad mínima de éxito (1, 3, 5, 7, 9 o 10 de 10) que exigiría para
 * recomendar la opción arriesgada; luego el grupo conversa por chat y cada persona vuelve a responder.
 * Etapas: pre → discusión (hasta que todos terminen o venza el plazo) → post.
 */
final class PolarizationGame extends BaseGame
{
    public const ITEMS = ['job', 'thesis', 'loan', 'match'];
    public const SCALE = [1, 3, 5, 7, 9, 10];
    public const MID = 5.5;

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
        return ['member'];
    }

    public function initGroupState(array $params, array $members): array
    {
        return ['stage' => 'pre'];
    }

    /** Etapa efectiva: la discusión termina cuando todos la cierran o vence el plazo. */
    public static function stage(GroupContext $ctx): string
    {
        $s = $ctx->state['stage'];
        if ($s === 'discuss') {
            $allDone = true;
            foreach ($ctx->memberIds() as $pid) {
                $allDone = $allDone && ($ctx->decision($pid, 'done') !== null || in_array($pid, $ctx->bots, true));
            }
            if ($allDone || $ctx->now >= (float) ($ctx->state['discuss_ends'] ?? 0)) {
                return 'post';
            }
        }
        return $s;
    }

    public function chatChannel(GroupContext $ctx, int $pid): ?string
    {
        return self::stage($ctx) === 'discuss' ? 'group' : null;
    }

    public function chatTitle(GroupContext $ctx, int $pid): string
    {
        return 'Discusión del grupo';
    }

    public function pendingActions(GroupContext $ctx): array
    {
        return match (self::stage($ctx)) {
            'pre' => $this->allMust($ctx, 'pre'),
            'discuss' => array_values(array_filter($this->allMust($ctx, 'done'), fn ($a) => !in_array($a[0], $ctx->bots, true))),
            'post' => $this->allMust($ctx, 'post'),
            default => [],
        };
    }

    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        if ($type === 'done') {
            return [['done' => true], null];
        }
        $out = [];
        foreach (self::ITEMS as $k) {
            $v = (int) ($payload[$k] ?? 0);
            if (!in_array($v, self::SCALE, true)) {
                return [null, 'Responda los cuatro dilemas.'];
            }
            $out[$k] = $v;
        }
        return [$out, null];
    }

    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array
    {
        $st = $ctx->state;
        if ($type === 'pre' && $this->allMust($ctx, 'pre') === []) {
            $st['stage'] = 'discuss';
            $st['discuss_ends'] = $ctx->now + (int) $ctx->params['discuss_seconds'];
        } elseif ($type === 'post' && $this->allMust($ctx, 'post') === []) {
            $st['stage'] = 'done';
        }
        return $st;
    }

    public function isGroupComplete(GroupContext $ctx): bool
    {
        return $ctx->state['stage'] === 'done';
    }

    public function wakeAt(GroupContext $ctx): ?float
    {
        return self::stage($ctx) === 'discuss' ? round((float) $ctx->state['discuss_ends'], 3) : null;
    }

    public function defaultAction(GroupContext $ctx, int $pid, string $type): array
    {
        if ($type === 'done') {
            return ['done' => true];
        }
        $prev = $type === 'post' ? $ctx->decision($pid, 'pre') : null;
        return $prev ?? array_fill_keys(self::ITEMS, 5);
    }

    public function resolveGroup(GroupContext $ctx): array
    {
        $pre = [];
        $post = [];
        foreach ($ctx->memberIds() as $pid) {
            $pre[$pid] = $ctx->decision($pid, 'pre');
            $post[$pid] = $ctx->decision($pid, 'post');
        }
        return ['payoffs' => array_fill_keys($ctx->memberIds(), 0), 'outcome' => ['pre' => $pre, 'post' => $post, 'rule' => 'polarization']];
    }

    public static function groupMeans(array $pre): array
    {
        $m = [];
        foreach (self::ITEMS as $k) {
            $v = array_column(array_values($pre), $k);
            $m[$k] = $v ? array_sum($v) / count($v) : null;
        }
        return $m;
    }

    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array
    {
        $st = self::stage($ctx);
        $v = ['pending' => $this->myPending($ctx, $pid), 'stage' => $st, 'n' => count($ctx->memberIds()),
            'left' => $st === 'discuss' ? max(0, (int) round((float) $ctx->state['discuss_ends'] - $ctx->now)) : null,
            'mine_pre' => $ctx->decision($pid, 'pre')];
        if ($outcome !== null) {
            if (!empty($outcome['excluded'])) {
                $v['outcome'] = ['excluded' => true];
            } else {
                $gm = self::groupMeans($outcome['pre']);
                $pm = self::groupMeans($outcome['post']);
                $v['outcome'] = ['pre' => $outcome['pre'][$pid] ?? $outcome['pre'][(string) $pid], 'post' => $outcome['post'][$pid] ?? $outcome['post'][(string) $pid],
                    'group_pre' => array_map(static fn ($x) => round($x, 1), $gm), 'group_post' => array_map(static fn ($x) => round($x, 1), $pm)];
            }
        }
        return $v;
    }

    public function decisionValue(string $type, array $payload): ?float
    {
        return $type === 'done' ? null : array_sum(array_intersect_key($payload, array_flip(self::ITEMS))) / 4;
    }

    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array
    {
        $pre = $outcome['pre'][$pid] ?? $outcome['pre'][(string) $pid] ?? null;
        $post = $outcome['post'][$pid] ?? $outcome['post'][(string) $pid] ?? null;
        $r = [];
        foreach (self::ITEMS as $k) {
            $r['pre_' . $k] = $pre[$k] ?? null;
            $r['post_' . $k] = $post[$k] ?? null;
        }
        if ($pre && $post) {
            $gm = self::groupMeans($outcome['pre']);
            $toward = 0;
            foreach (self::ITEMS as $k) {
                $dir = $gm[$k] < self::MID ? -1 : ($gm[$k] > self::MID ? 1 : 0);
                $toward += $dir !== 0 && ($post[$k] - $pre[$k]) * $dir > 0 ? 1 : 0;
            }
            $r['pre_mean'] = round(array_sum($pre) / 4, 3);
            $r['post_mean'] = round(array_sum($post) / 4, 3);
            $r['shift'] = round($r['post_mean'] - $r['pre_mean'], 3);
            $r['group_pre_mean'] = round(array_sum($gm) / 4, 3);
            $r['toward_group'] = $toward;
        } else {
            $r += ['pre_mean' => null, 'post_mean' => null, 'shift' => null, 'group_pre_mean' => null, 'toward_group' => null];
        }
        return $r;
    }

    public function bot(string $profileKey): BotStrategy
    {
        return new PolarizationBot();
    }

    public function report(array $rows): array
    {
        $rows = array_values(array_filter($rows, static fn ($r) => !$r['excluded'] && $r['shift'] !== null));
        $lab = ['job' => 'Empleo', 'thesis' => 'Tesis', 'loan' => 'Préstamo', 'match' => 'Partido'];
        $pre = [];
        $post = [];
        foreach (self::ITEMS as $k) {
            $a = array_column($rows, 'pre_' . $k);
            $b = array_column($rows, 'post_' . $k);
            $pre[] = $a ? round(array_sum($a) / count($a), 2) : null;
            $post[] = $b ? round(array_sum($b) / count($b), 2) : null;
        }
        $n = count($rows);
        $tw = array_sum(array_column($rows, 'toward_group'));
        $sh = $n ? round(array_sum(array_column($rows, 'shift')) / $n, 2) : null;
        return [
            'kpis' => [
                self::kpi('Cambio medio', $sh === null ? '—' : str_replace('.', ',', (string) $sh), 'negativo = más arriesgado tras discutir'),
                self::kpi('Movimientos hacia la tendencia del grupo', $n ? self::pct($tw, 4 * $n) . ' %' : '—', 'de los ítems respondidos'),
                self::kpi('Participantes', $n, ''),
            ],
            'charts' => [['title' => 'Probabilidad mínima exigida antes y después de discutir', 'note' => 'Valores bajos indican mayor disposición al riesgo. La polarización aparece cuando el grupo se aleja aún más del centro (5,5) en la dirección en que ya estaba.', 'kind' => 'bar',
                'labels' => array_values($lab), 'series' => [['label' => 'Antes', 'data' => $pre], ['label' => 'Después', 'data' => $post]], 'y' => ['min' => 1, 'max' => 10, 'title' => 'De 10']]],
            'table' => [self::stat('Promedio antes', array_column($rows, 'pre_mean')), self::stat('Promedio después', array_column($rows, 'post_mean')), self::stat('Cambio', array_column($rows, 'shift'))],
        ];
    }
}
