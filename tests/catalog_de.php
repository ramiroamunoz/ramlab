<?php
declare(strict_types=1);

/**
 * Pruebas de la Fase 7.4 (categorías D y E: psicología social y marketing): reglas, medidas y referencias
 * de cada juego, y partidas completas a través del motor.
 * Uso (solo desarrollo): php tests/catalog_de.php
 */

use RamLab\Core\App;
use RamLab\Core\Database;
use RamLab\Core\Migrator;
use RamLab\Database\Seeder;
use RamLab\Engine\Engine;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;
use RamLab\Engine\Registry;
use RamLab\Games\Compromise\CompromiseGame;
use RamLab\Games\Consumer\ConsumerGame;
use RamLab\Games\Intergroup\IntergroupGame;
use RamLab\Games\Prisoners\PrisonersGame;
use RamLab\Games\PublicGoods\PublicGoodsGame;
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
    return new GroupContext($p, 1, 1, $m, $st, nest($d), $now, $hist, 99, $bots);
}
/** Convierte decisiones escritas como 'pid:tipo' => payload al formato del motor [pid][tipo]. */
function nest(array $d): array
{
    $out = [];
    foreach ($d as $k => $v) {
        if (is_string($k) && str_contains($k, ':')) {
            [$pid, $t] = explode(':', $k, 2);
            $out[(int) $pid][$t] = $v;
        } else {
            $out[$k] = $v;
        }
    }
    return $out;
}
/** Publicación del catálogo leída del manifiesto. */
function pub(string $key): array
{
    foreach (glob(dirname(__DIR__) . '/games/*/manifest.json') as $f) {
        foreach (json_decode(file_get_contents($f), true)['publishes'] as $p) {
            if ($p['key'] === $key) {
                return $p;
            }
        }
    }
    return [];
}
function cfg(object $g, array $in): array
{
    [$p, $e] = $g->validateConfig($in);
    if ($e) {
        echo '  (config) ' . json_encode($e, JSON_UNESCAPED_UNICODE) . "\n";
    }
    return $p;
}
/* ------------------------------------------------ Prisionero con errores */
section('D-80 Cooperación bajo incertidumbre (errores de ejecución)');
$g = new PrisonersGame();
$p0 = cfg($g, ['R' => 30, 'T' => 40, 'P' => 0, 'S' => -10, 'noise' => 0, 'horizon' => 'known', 'labels' => 'cooperate']);
$m = [1 => 'player', 2 => 'player'];
$c = cx($p0, $m, ['stage' => 'done'], ['1:choose' => ['action' => 'C'], '2:choose' => ['action' => 'D']]);
$r = $g->resolveGroup($c);
check($r['outcome']['actions'] === $r['outcome']['intended'], 'sin error, lo ejecutado coincide con la intención');
check($r['payoffs'][1] == -10 && $r['payoffs'][2] == 40, 'pagos S y T con acciones C y D');
$pn = cfg($g, ['R' => 30, 'T' => 40, 'P' => 0, 'S' => -10, 'noise' => 40, 'horizon' => 'known', 'labels' => 'cooperate']);
$errs = 0;
$okPay = true;
$okVar = true;
for ($s = 1; $s <= 600; $s++) {
    $cc = new GroupContext($pn, 1, 1, $m, ['stage' => 'done'], nest(['1:choose' => ['action' => 'C'], '2:choose' => ['action' => 'C']]), 0.0, [], $s, []);
    $rr = $g->resolveGroup($cc);
    $errs += ($rr['outcome']['actions'][1] !== 'C') + ($rr['outcome']['actions'][2] !== 'C');
    $okPay = $okPay && $rr['payoffs'][1] === PrisonersGame::payoff($pn, $rr['outcome']['actions'][1], $rr['outcome']['actions'][2]);
    $av = $g->analyticVariables($cc, 1, $rr['outcome']);
    $okVar = $okVar && $av['action'] === 1 && $av['error'] === (int) ($rr['outcome']['actions'][1] !== 'C') && $av['realized_action'] === (int) ($rr['outcome']['actions'][1] === 'C');
}
$rate = $errs / 1200;
check($rate > 0.35 && $rate < 0.45, 'con 40 % de error, la tasa observada está cerca de 0,40 (' . round($rate, 3) . ')');
check($okPay, 'los pagos se calculan con las acciones ejecutadas');
check($okVar, 'variables: intención, acción ejecutada y error coherentes');
$same = $g->resolveGroup(new GroupContext($pn, 3, 2, $m, ['stage' => 'done'], nest(['1:choose' => ['action' => 'C'], '2:choose' => ['action' => 'D']]), 0.0, [], 77, []));
$same2 = $g->resolveGroup(new GroupContext($pn, 3, 2, $m, ['stage' => 'done'], nest(['1:choose' => ['action' => 'C'], '2:choose' => ['action' => 'D']]), 0.0, [], 77, []));
check($same === $same2, 'los errores son reproducibles con la misma semilla');
$v = $g->viewFor($c, 1, $r['outcome']);
check($v['noise'] === 0.0, 'la vista informa la probabilidad de error');
$bot = $g->bot('tf2t');
$h = static fn (array $partner) => array_map(static fn ($a) => ['outcome' => ['actions' => [1 => 'C', 2 => $a]]], $partner);
$bd = static fn (array $hist) => $bot->decide(new GroupContext($pn, count($hist) + 1, 1, $m, ['stage' => 'choose'], [], 0.0, [1 => $hist], 5, []), 1, 'choose', Prng::derive(1, 'x'))['action'];
check($bd([]) === 'C' && $bd($h(['D'])) === 'C' && $bd($h(['D', 'D'])) === 'D' && $bd($h(['D', 'C'])) === 'C', 'ojo por dos ojos perdona un error aislado y castiga dos seguidos');
$f = pub('cooperation_uncertainty');
check(($f['defaults']['noise'] ?? null) == 12.5 && ($f['defaults']['delta'] ?? null) == 88, 'la publicación usa error 12,5 % y continuación 88 %');
[, $eBad] = $g->validateConfig(['R' => 30, 'T' => 40, 'P' => 0, 'S' => -10, 'noise' => 41]);
check($eBad !== [], 'rechaza un error mayor a 40 %');

/* ------------------------------------------------ Liderazgo */
section('D-72 Liderazgo con el ejemplo (bienes públicos con líder)');
$g = new PublicGoodsGame();
$pl = cfg($g, ['group_size' => 4, 'endowment' => 20, 'mpcr' => 0.5, 'leader' => true, 'punishment' => false]);
$roles = $g->roles($pl);
check(count($roles) === 4 && count(array_keys($roles, 'leader', true)) === 1, 'un líder y tres integrantes');
$ml = [1 => 'leader', 2 => 'member', 3 => 'member', 4 => 'member'];
$st = $g->initGroupState($pl, $ml);
$c = cx($pl, $ml, $st);
$pend = $g->pendingActions($c);
check($pend === [[1, 'contribute']], 'primero decide solo el líder');
[$pay, $err] = $g->validateAction($c, 1, 'contribute', ['amount' => 15]);
$st2 = $g->applyAction(cx($pl, $ml, $st, ['1:contribute' => $pay]), 1, 'contribute', $pay);
$c2 = cx($pl, $ml, $st2, ['1:contribute' => $pay]);
$pend2 = $g->pendingActions($c2);
check(count($pend2) === 3 && !in_array(1, array_column($pend2, 0), true), 'luego deciden los tres seguidores');
$v = $g->viewFor($c2, 2);
check(($v['leader_contribution'] ?? null) == 15 && empty($v['is_leader']), 'los seguidores ven el aporte del líder');
$bot = $g->bot('conditional');
$bdec = $bot->decide($c2, 2, 'contribute', Prng::derive(3, 'y'));
check(($bdec['amount'] ?? null) == 15, 'el seguidor condicional iguala al líder (' . json_encode($bdec) . ')');
$f = pub('leading_by_example');
check(($f['fixed']['leader'] ?? null) === true && ($f['fixed']['punishment'] ?? null) === false, 'la publicación fija líder y sin castigo');
$p0 = cfg($g, ['group_size' => 4, 'endowment' => 20, 'mpcr' => 0.5, 'punishment' => false]);
check(!in_array('leader', $g->roles($p0), true) && $g->initGroupState($p0, [1 => 'member'])['stage'] !== 'lead', 'sin líder, el juego base no cambia');

/* ------------------------------------------------ Intergrupal */
section('D-67 Cooperación intergrupal');
$g = new IntergroupGame();
$pi = cfg($g, ['structure' => 'intergroup', 'team_size' => 3, 'endowment' => 6, 'k' => 3, 'base' => 10]);
check($g->groupSize($pi) === 6 && count(array_keys($g->roles($pi), 'team_b', true)) === 3, 'dos equipos de tres');
check(IntergroupGame::payoff($pi, false, 0, 0) > IntergroupGame::payoff($pi, true, 1, 0), 'no aportar es dominante');
check(IntergroupGame::payoff($pi, true, 3, 0) > IntergroupGame::payoff($pi, false, 0, 0), 'el equipo gana si todos aportan y el rival no');
check(IntergroupGame::payoff($pi, true, 3, 3) < IntergroupGame::payoff($pi, false, 0, 0), 'si aportan todos en ambos equipos, todos pierden frente a nadie');
$mi = [1 => 'team_a', 2 => 'team_a', 3 => 'team_a', 4 => 'team_b', 5 => 'team_b', 6 => 'team_b'];
$dec = [];
foreach ([1 => 1, 2 => 1, 3 => 0, 4 => 1, 5 => 0, 6 => 0] as $pid => $x) {
    $dec["$pid:choose"] = ['contribute' => (bool) $x];
}
$r = $g->resolveGroup(cx($pi, $mi, ['stage' => 'done'], $dec));
check($r['payoffs'][1] === 13.0 && $r['payoffs'][3] === 19.0 && $r['payoffs'][4] === 7.0 && $r['payoffs'][5] === 13.0, 'pagos: 10 + 6·(1−c) + 3·(propios − rivales)');
$av = $g->analyticVariables(cx($pi, $mi, ['stage' => 'done'], $dec), 4, $r['outcome']);
check($av['team'] === 'B' && $av['team_contributors'] === 1 && $av['rival_contributors'] === 2 && $av['contribute'] === 1, 'variables analíticas del equipo B');
$ps = cfg($g, ['structure' => 'single', 'team_size' => 3, 'endowment' => 6, 'k' => 3, 'base' => 10]);
check($g->groupSize($ps) === 3 && $g->roles($ps) === ['team_a'], 'el control tiene un solo equipo');
$r = $g->resolveGroup(cx($ps, [1 => 'team_a', 2 => 'team_a', 3 => 'team_a'], ['stage' => 'done'], ['1:choose' => ['contribute' => true], '2:choose' => ['contribute' => false], '3:choose' => ['contribute' => true]]));
check($r['payoffs'][2] === 22.0 && $r['payoffs'][1] === 16.0, 'pago del control: 10 + 6·(1−c) + 3·propios');
[, $e1] = $g->validateConfig(['structure' => 'intergroup', 'team_size' => 3, 'endowment' => 6, 'k' => 6]);
[, $e2] = $g->validateConfig(['structure' => 'intergroup', 'team_size' => 3, 'endowment' => 6, 'k' => 2]);
check($e1 !== [] && $e2 !== [], 'rechaza valores sin dilema (k ≥ E o n·k ≤ E)');
[$ok, $bad] = $g->validateAction(cx($pi, $mi, ['stage' => 'choose']), 1, 'choose', ['contribute' => 'x']);
check($ok === null && $bad !== null, 'rechaza una respuesta inválida');
$bot = $g->bot('conditional');
$hist = [1 => [['role' => 'team_a', 'outcome' => ['count' => ['team_a' => 1, 'team_b' => 3]]]]];
$bc = new GroupContext($pi, 2, 1, $mi, ['stage' => 'choose'], [], 0.0, $hist, 9, []);
check($bot->decide($bc, 1, 'choose', Prng::derive(1, 'a'))['contribute'] === false && $bot->decide(cx($pi, $mi, ['stage' => 'choose']), 1, 'choose', Prng::derive(1, 'a'))['contribute'] === true, 'el condicional aporta al inicio y deja de aportar si su equipo no lo hizo');

/* ------------------------------------------------ Compromiso */
section('E-85 Efecto compromiso');
$g = new CompromiseGame();
$pc = cfg($g, ['condition' => 'random']);
$noDom = true;
foreach (CompromiseGame::SETS as $s) {
    foreach ([['X', 'Y'], ['Y', 'Z'], ['X', 'Z']] as [$a, $b]) {
        $qa = $s['up'] ? $s[$a][1] : -$s[$a][1];
        $qb = $s['up'] ? $s[$b][1] : -$s[$b][1];
        $noDom = $noDom && $s[$a][0] < $s[$b][0] && $qa < $qb;
    }
}
check($noDom, 'X, Y y Z intercambian precio por calidad: ninguna domina a otra');
$counts = ['pair_low' => 0, 'pair_high' => 0, 'triple' => 0];
for ($pid = 1; $pid <= 300; $pid++) {
    $counts[CompromiseGame::condition(cx($pc, [$pid => 'respondent'], []), $pid, 'phone')]++;
}
check(min($counts) > 70, 'las tres condiciones se asignan con frecuencias parecidas (' . implode('/', $counts) . ')');
$c = cx(cfg($g, ['condition' => 'pair_low']), [5 => 'respondent'], ['stage' => 'choose']);
[$ok] = $g->validateAction($c, 5, 'choices', ['choices' => ['internet' => 'X', 'apartment' => 'Y', 'phone' => 'Y']]);
[$bad] = $g->validateAction($c, 5, 'choices', ['choices' => ['internet' => 'Z', 'apartment' => 'Y', 'phone' => 'Y']]);
check($ok !== null && $bad === null, 'solo acepta opciones presentes en la condición');
$ct = cx(cfg($g, ['condition' => 'triple']), [5 => 'respondent'], ['stage' => 'done'], ['5:choices' => ['choices' => ['internet' => 'Y', 'apartment' => 'Y', 'phone' => 'X']]]);
$r = $g->resolveGroup($ct);
$av = $g->analyticVariables($ct, 5, $r['outcome']);
check($av['chose_middle'] === 2 && $av['n_triple'] === 3 && $av['cond_phone'] === 'triple', 'cuenta las elecciones de Y en tríos');
$rows = [
    ['cond_internet' => 'pair_low', 'choice_internet' => 'X', 'cond_apartment' => 'pair_low', 'choice_apartment' => 'Y', 'cond_phone' => 'triple', 'choice_phone' => 'Y'],
    ['cond_internet' => 'triple', 'choice_internet' => 'Y', 'cond_apartment' => 'triple', 'choice_apartment' => 'Z', 'cond_phone' => 'pair_low', 'choice_phone' => 'X'],
];
check(CompromiseGame::relShare($rows, 'pair_low', 'X') === 33.3 && CompromiseGame::relShare($rows, 'triple', 'X') === 100.0, 'proporción relativa de Y frente a X en par y en trío');
$b = $g->bot('compromise')->decide($ct, 5, 'choices', Prng::derive(2, 'b'));
check($b['choices'] === ['internet' => 'Y', 'apartment' => 'Y', 'phone' => 'Y'], 'el agente de término medio elige Y en tríos');

/* ------------------------------------------------ Viñetas de consumo */
section('E-83, 88, 89, 91, 92 y 99 Viñetas de comportamiento del consumidor');
$g = new ConsumerGame();
$mk = static fn (string $sc, string $cond) => cfg($g, ['scenario' => $sc, 'condition' => $cond]);
foreach (ConsumerGame::CONDITIONS as $sc => $conds) {
    $seen = [];
    for ($pid = 1; $pid <= 200; $pid++) {
        $seen[ConsumerGame::conditionOf(cx($mk($sc, 'random'), [$pid => 'respondent'], []), $pid)] = true;
    }
    check(count($seen) === count($conds), "$sc: el azar asigna las " . count($conds) . ' condiciones');
}
[, $e] = $g->validateConfig(['scenario' => 'beer', 'condition' => 'c']);
check($e !== [], 'rechaza una condición inexistente para la situación');
$run = static function (string $sc, string $cond, array $ans) use ($g, $mk) {
    $c = cx($mk($sc, $cond), [7 => 'respondent'], ['stage' => 'answer']);
    [$pay, $err] = $g->validateAction($c, 7, 'answers', $ans);
    if ($pay === null) {
        return [null, $err];
    }
    $cd = cx($mk($sc, $cond), [7 => 'respondent'], ['stage' => 'done'], ['7:answers' => $pay]);
    return [$g->analyticVariables($cd, 7, $g->resolveGroup($cd)['outcome']), null];
};
[$a] = $run('beer', 'a', ['wtp' => '25.5']);
check($a['arm'] === 'hotel' && $a['wtp'] === 25.5, 'bebida: registra condición y precio máximo');
[$a, $err] = $run('beer', 'a', ['wtp' => -3]);
check($a === null && $err !== null, 'bebida: rechaza precios negativos');
[$a] = $run('discount_frame', 'b', ['attract_low' => 3, 'attract_high' => '6']);
check($a['frame_low'] === 'abs' && $a['attract_high'] === 6, 'descuento: encuadre y escalas');
[$a] = $run('psych_pricing', 'b', ['expensive' => 5, 'buy' => 2]);
check($a['price'] === 300 && $a['left_digit'] === 3, 'precio: 300 con primer dígito 3');
[$a] = $run('psych_pricing', 'a', ['expensive' => 5, 'buy' => 2]);
check($a['price'] === 299 && $a['left_digit'] === 2, 'precio: 299 con primer dígito 2');
[$a] = $run('bundle', 'a', ['wtp_a' => 300]);
check($a['wtp_a'] === 300.0 && $a['wtp_b'] === null, 'vajilla A sola: sin valor para B');
[$a, $err] = $run('bundle', 'c', ['wtp_a' => 300]);
check($a === null, 'vajillas juntas: exige los dos precios');
[$a] = $run('portfolio', 'b', ['alloc_a' => 50]);
check($a['stock_share'] === 75.0, 'portafolio: 50/50 entre acciones y balanceado = 75 % en acciones');
[$a] = $run('portfolio', 'c', ['alloc_a' => 40]);
check($a['stock_share'] === 30.0, 'portafolio: 40 % en bonos y 60 % en balanceado = 30 % en acciones');
[$a] = $run('mental_accounting', 'd', ['buy_ticket' => 'no', 'travel' => 'yes']);
check($a['lost'] === 'ticket' && $a['calc_price'] === 'high' && $a['buy_ticket'] === 0 && $a['travel'] === 1, 'contabilidad mental: condiciones y respuestas');
$rows = [];
foreach ([['bill_low', 1, 1], ['bill_high', 1, 0], ['ticket_low', 0, 1], ['ticket_high', 0, 0]] as [$cond, $bt, $tr]) {
    $rows[] = ['excluded' => false, 'scenario' => 'mental_accounting', 'arm' => $cond, 'lost' => explode('_', $cond)[0], 'calc_price' => explode('_', $cond)[1], 'buy_ticket' => $bt, 'travel' => $tr, 'payoff' => 0];
}
$rep = $g->report($rows);
check($rep['kpis'][0]['value'] === '100 %' && $rep['kpis'][1]['value'] === '0 %' && $rep['kpis'][3]['value'] === '0 %', 'contabilidad mental: indicadores por condición');
$rows = [];
foreach ([10, 20, 30] as $w) {
    $rows[] = ['excluded' => false, 'scenario' => 'beer', 'arm' => 'hotel', 'wtp' => $w];
    $rows[] = ['excluded' => false, 'scenario' => 'beer', 'arm' => 'grocery', 'wtp' => $w / 2];
}
$rep = $g->report($rows);
check($rep['kpis'][0]['value'] === '20' && $rep['kpis'][1]['value'] === '10' && $rep['kpis'][2]['value'] === '10', 'bebida: medianas y diferencia');
$okBots = true;
foreach (ConsumerGame::CONDITIONS as $sc => $conds) {
    foreach (['a', 'b', 'c', 'd'] as $i => $l) {
        if ($i >= count($conds)) {
            break;
        }
        foreach (['biased', 'rational', 'random'] as $prof) {
            $c = cx($mk($sc, $l), [7 => 'respondent'], ['stage' => 'answer']);
            [$pay] = $g->validateAction($c, 7, 'answers', $g->bot($prof)->decide($c, 7, 'answers', Prng::derive($i, $prof)));
            $okBots = $okBots && $pay !== null;
        }
    }
}
check($okBots, 'las respuestas de los tres agentes son válidas en todas las condiciones');
$rat = [];
foreach (['stock_bond', 'stock_bal', 'bond_bal'] as $i => $cond) {
    $c = cx($mk('portfolio', ['a', 'b', 'c'][$i]), [7 => 'respondent'], ['stage' => 'answer']);
    $d = $g->bot('rational')->decide($c, 7, 'answers', Prng::derive(1, 'r'));
    $rat[] = ($d['alloc_a'] * ConsumerGame::FUNDS[$cond][0] + (100 - $d['alloc_a']) * ConsumerGame::FUNDS[$cond][1]) / 100;
}
check(count(array_unique($rat)) === 1, 'el agente normativo mantiene el mismo riesgo con cualquier menú');


/* ------------------------------------------------- Partidas completas */
section('Partidas completas de los diez juegos nuevos');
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
    'cooperation_uncertainty' => [['horizon' => 'known'], 2, 'simple'],
    'leading_by_example' => [[], 3, 'simple'],
    'intergroup_cooperation' => [[], 6, 'simple'],
    'product_choice_compromise' => [[], 3, 'simple'],
    'value_perception' => [[], 3, 'simple'],
    'discount_framing' => [[], 3, 'simple'],
    'psychological_pricing' => [[], 4, 'simple'],
    'bundling' => [[], 3, 'simple'],
    'portfolio_choice' => [[], 3, 'simple'],
    'mental_accounting' => [[], 4, 'simple'],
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
    $fixed = array_values($f['publication']['fixed'] ?? []);
    $dict = array_filter($module->variableDictionary(), static fn ($v) => !isset($v['task']) || in_array($v['task'], $fixed, true));
    $missing = array_diff(array_column($dict, 'code'), array_keys($rows[0]));
    check($missing === [], "$key: variables del diccionario en la exportación" . ($missing ? ' (faltan ' . implode(', ', $missing) . ')' : ''));
    if ($key === 'social_conformity') {
        $deb = (int) $db->value('SELECT COUNT(*) FROM participants WHERE session_id = ? AND is_bot = 0 AND debriefed_at IS NOT NULL', [$sid]);
        check($deb >= 1 && isset($fin['debriefing']), "conformidad: se registra la explicación posterior ($deb)");
    }
}

echo "\nRESULTADO: $passed pruebas correctas, " . count($failed) . " fallas\n";
exit($failed ? 1 : 0);
