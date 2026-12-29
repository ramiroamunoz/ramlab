<?php
declare(strict_types=1);

/**
 * Pruebas del primer catálogo (Fase 2): reglas y pagos de cada juego,
 * y partidas completas de los diez juegos a través del motor.
 * Uso (solo desarrollo): php tests/games.php
 */

use RamLab\Core\App;
use RamLab\Core\Database;
use RamLab\Core\Migrator;
use RamLab\Database\Seeder;
use RamLab\Engine\Engine;
use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;
use RamLab\Engine\Registry;
use RamLab\Games\Beauty\BeautyGame;
use RamLab\Games\Centipede\CentipedeGame;
use RamLab\Games\Coordination\CoordinationGame;
use RamLab\Games\Prisoners\PrisonersGame;
use RamLab\Games\PublicGoods\PublicGoodsGame;
use RamLab\Games\Risk\RiskGame;
use RamLab\Games\Trust\TrustGame;
use RamLab\Games\Volunteer\VolunteerGame;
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
/** Contexto de prueba con decisiones ya tomadas. */
function ctx(array $params, array $members, array $state, array $decisions = [], array $history = []): GroupContext
{
    return new GroupContext($params, 1, 1, $members, $state, $decisions, 0.0, $history, 99);
}
function near(float $a, float $b): bool
{
    return abs($a - $b) < 1e-6;
}

/* ------------------------------------------------------------------ Riesgo */
section('Elección bajo Riesgo (Holt y Laury)');
$g = new RiskGame();
[$p] = $g->validateConfig(['scale' => 1]);
$prof = RiskGame::profile(['A', 'A', 'A', 'A', 'B', 'B', 'B', 'B', 'B', 'B']);
check($prof['safe'] === 4 && $prof['consistent'] && $prof['switch_row'] === 5, 'AAAABBBBBB: 4 seguras, coherente, cambia en la fila 5');
check($prof['crra'] === RiskGame::CRRA[4], 'intervalo CRRA de neutralidad para 4 seguras');
check(!RiskGame::profile(['A', 'B', 'A', 'B', 'B', 'B', 'B', 'B', 'B', 'B'])['consistent'], 'cambios múltiples: no coherente');
check(!RiskGame::profile(array_fill(0, 10, 'A'))['consistent'], 'A en la fila 10 (dominada): no coherente');
$c = ctx($p, [5 => 'decider'], ['stage' => 'done'], [5 => ['choices' => ['choices' => array_fill(0, 10, 'A')]]]);
$r = $g->resolveGroup($c);
$exp = $r['outcome']['high'] ? 2.00 : 1.60;
check(near($r['payoffs'][5], $exp), 'pago de la opción A según el dado');
check($r['outcome']['row'] >= 1 && $r['outcome']['row'] <= 10, 'fila sorteada entre 1 y 10');
check($g->resolveGroup($c) === $r, 'resolución reproducible con la misma semilla');
[, $e] = $g->validateAction($c, 5, 'choices', ['choices' => ['A', 'B']]);
check($e !== null, 'rechaza menos de 10 elecciones');

/* -------------------------------------------------------------- Prisionero */
section('Dilema del Prisionero');
$g = new PrisonersGame();
[$p, $e] = $g->validateConfig(['R' => 30, 'T' => 50, 'P' => 10, 'S' => 0]);
check($e === [], 'matriz por defecto válida');
[, $e] = $g->validateConfig(['R' => 30, 'T' => 70, 'P' => 10, 'S' => 0]);
check(isset($e['R']), 'rechaza 2R ≤ T + S');
[, $e] = $g->validateConfig(['R' => 10, 'T' => 50, 'P' => 30, 'S' => 0]);
check(isset($e['T']), 'rechaza P > R');
$m = [1 => 'player', 2 => 'player'];
foreach ([['C', 'C', 30, 30], ['C', 'D', 0, 50], ['D', 'C', 50, 0], ['D', 'D', 10, 10]] as [$a, $b, $pa, $pb]) {
    $c = ctx($p, $m, ['stage' => 'done'], [1 => ['choose' => ['action' => $a]], 2 => ['choose' => ['action' => $b]]]);
    $r = $g->resolveGroup($c);
    check($r['payoffs'] === [1 => $pa, 2 => $pb], "pagos $a$b = $pa/$pb");
}
$hist = [1 => [['round' => 1, 'outcome' => ['actions' => [1 => 'C', 2 => 'D']], 'members' => $m, 'payoff' => 0]]];
check($g->bot('tft')->decide(ctx($p, $m, ['stage' => 'choose'], [], $hist), 1, 'choose', Prng::derive(1, 'x'))['action'] === 'D', 'ojo por ojo responde D tras una D');
check($g->bot('tft')->decide(ctx($p, $m, ['stage' => 'choose']), 1, 'choose', Prng::derive(1, 'x'))['action'] === 'C', 'ojo por ojo empieza cooperando');
$cont = 0;
for ($i = 0; $i < 2000; $i++) {
    $cont += $g->continues(['horizon' => 'random', 'delta' => 75], 1, Prng::derive($i, 'c')) ? 1 : 0;
}
check($cont > 1400 && $cont < 1600, 'horizonte aleatorio: continúa ~75 % de las veces');
check($g->continues(['horizon' => 'known', 'delta' => 1], 1, Prng::derive(1, 'c')), 'horizonte conocido: siempre continúa');

/* --------------------------------------------------------------- Confianza */
section('Juego de la Confianza');
$g = new TrustGame();
[$p] = $g->validateConfig(['endowment' => 100, 'multiplier' => 3, 'step' => 10, 'trustee_endowment' => 0]);
$m = [1 => 'investor', 2 => 'trustee'];
$c = ctx($p, $m, ['stage' => 'send']);
$st = $g->applyAction($c->withDecision(1, 'send', ['amount' => 0]), 1, 'send', ['amount' => 0]);
check($st['stage'] === 'done', 'si no envía nada, no hay etapa de devolución');
$c = ctx($p, $m, ['stage' => 'return'], [1 => ['send' => ['amount' => 50]]]);
[, $e] = $g->validateAction($c, 2, 'return', ['amount' => 151]);
check($e !== null, 'no puede devolver más de lo recibido (150)');
$r = $g->resolveGroup(ctx($p, $m, ['stage' => 'done'], [1 => ['send' => ['amount' => 50]], 2 => ['return' => ['amount' => 60]]]));
check($r['payoffs'] === [1 => 110, 2 => 90], 'envía 50, recibe 150, devuelve 60: 110 / 90');
$y = $g->bot('fair')->decide($c, 2, 'return', Prng::derive(1, 'f'))['amount'];
check($y === 50, 'agente equitativo iguala pagos (devuelve 50: ambos terminan con 100)');

/* ---------------------------------------------------------- Bienes Públicos */
section('Bienes Públicos');
$g = new PublicGoodsGame();
[$p, $e] = $g->validateConfig(['group_size' => 4, 'endowment' => 20, 'multiplier' => '1,6', 'punishment' => '0']);
check($e === [] && near($p['multiplier'], 1.6), 'multiplicador decimal con coma aceptado');
[, $e] = $g->validateConfig(['group_size' => 4, 'multiplier' => 4]);
check(isset($e['multiplier']), 'rechaza multiplicador ≥ integrantes');
$m = [1 => 'member', 2 => 'member', 3 => 'member', 4 => 'member'];
$dec = [1 => ['contribute' => ['amount' => 20]], 2 => ['contribute' => ['amount' => 0]], 3 => ['contribute' => ['amount' => 10]], 4 => ['contribute' => ['amount' => 10]]];
$r = $g->resolveGroup(ctx($p, $m, ['stage' => 'done'], $dec));
check($r['payoffs'] === [1 => 16.0, 2 => 36.0, 3 => 26.0, 4 => 26.0], 'aportes 20/0/10/10: fondo 40×1,6/4 = 16 cada uno; pagos 16/36/26/26');
[$pp] = $g->validateConfig(['group_size' => 4, 'endowment' => 20, 'multiplier' => 1.6, 'punishment' => '1', 'punish_max' => 10, 'punish_cost' => 1, 'punish_impact' => 3]);
$dec2 = $dec;
$dec2[1]['punish'] = ['points' => ['B' => 4, 'C' => 0, 'D' => 0]];
$dec2[2]['punish'] = ['points' => ['A' => 0, 'C' => 0, 'D' => 0]];
$dec2[3]['punish'] = ['points' => ['A' => 0, 'B' => 2, 'D' => 0]];
$dec2[4]['punish'] = ['points' => ['A' => 0, 'B' => 0, 'C' => 0]];
$r = $g->resolveGroup(ctx($pp, $m, ['stage' => 'done'], $dec2));
check(near($r['payoffs'][2], 36 - 3 * 6) && near($r['payoffs'][1], 16 - 4) && near($r['payoffs'][3], 26 - 2), 'castigo: B pierde 18 (6 pts × 3); A y C pagan 4 y 2');
$c = ctx($pp, $m, ['stage' => 'punish'], $dec);
[, $e] = $g->validateAction($c, 1, 'punish', ['points' => ['B' => 11]]);
check($e !== null, 'rechaza puntos de castigo sobre el máximo');
$view = $g->viewFor(ctx($pp, $m, ['stage' => 'contribute'], [1 => ['contribute' => ['amount' => 5]]]), 2);
check(!isset($view['others']), 'antes de la etapa de castigo no se revelan aportes ajenos');

/* ------------------------------------------------------------------ Belleza */
section('Concurso de Belleza');
$g = new BeautyGame();
[$p] = $g->validateConfig(['group_size' => 0, 'p' => '2/3', 'statistic' => 'mean', 'upper' => 100, 'prize' => 90]);
$m = [1 => 'player', 2 => 'player', 3 => 'player'];
$r = $g->resolveGroup(ctx($p, $m, ['stage' => 'done'], [1 => ['guess' => ['value' => 30]], 2 => ['guess' => ['value' => 60]], 3 => ['guess' => ['value' => 90]]]));
check(near($r['outcome']['target'], 40.0) && $r['payoffs'] === [1 => 90.0, 2 => 0, 3 => 0], 'promedio 60, objetivo 40: gana 30 con todo el premio');
$r = $g->resolveGroup(ctx($p, $m, ['stage' => 'done'], [1 => ['guess' => ['value' => 20]], 2 => ['guess' => ['value' => 20]], 3 => ['guess' => ['value' => 80]]]));
check($r['payoffs'][1] === 45.0 && $r['payoffs'][2] === 45.0, 'empate: el premio se divide en partes iguales');
check($g->bot('level1')->decide(ctx($p, $m, []), 1, 'guess', Prng::derive(1, 'b'))['value'] === 33, 'nivel 1 elige 2/3 × 50 ≈ 33');

/* ------------------------------------------------------------- Coordinación */
section('Coordinación de esfuerzo mínimo');
$g = new CoordinationGame();
[$p] = $g->validateConfig(['group_size' => 3, 'a' => 20, 'b' => 10, 'c' => 60]);
check(CoordinationGame::payoff($p, 7, 7) === 130 && CoordinationGame::payoff($p, 1, 1) === 70 && CoordinationGame::payoff($p, 1, 7) === 10, 'pagos de Van Huyck et al. (1990) en centavos: 130, 70 y 10');
$r = $g->resolveGroup(ctx($p, [1 => 'player', 2 => 'player', 3 => 'player'], ['stage' => 'done'], [1 => ['effort' => ['level' => 5]], 2 => ['effort' => ['level' => 3]], 3 => ['effort' => ['level' => 7]]]));
check($r['outcome']['min'] === 3 && $r['payoffs'] === [1 => 70, 2 => 90, 3 => 50], 'mínimo 3: pagos 70/90/50');
[, $e] = $g->validateConfig(['a' => 10, 'b' => 10]);
check(isset($e['a']), 'rechaza a ≤ b');

/* --------------------------------------------------------------- Voluntario */
section('Dilema del Voluntario');
$g = new VolunteerGame();
[$p] = $g->validateConfig(['group_size' => 3, 'U' => 100, 'K' => 40]);
check(near(round(VolunteerGame::eqProb($p, 3), 4), 0.3675), 'equilibrio mixto con N = 3, K/U = 0,4: 1 − √0,4 = 0,3675');
$m = [1 => 'player', 2 => 'player', 3 => 'player'];
$r = $g->resolveGroup(ctx($p, $m, ['stage' => 'done'], [1 => ['volunteer' => ['yes' => true]], 2 => ['volunteer' => ['yes' => false]], 3 => ['volunteer' => ['yes' => false]]]));
check($r['payoffs'] === [1 => 60, 2 => 100, 3 => 100], 'un voluntario: 60 / 100 / 100');
$r = $g->resolveGroup(ctx($p, $m, ['stage' => 'done'], [1 => ['volunteer' => ['yes' => false]], 2 => ['volunteer' => ['yes' => false]], 3 => ['volunteer' => ['yes' => false]]]));
check($r['payoffs'] === [1 => 0, 2 => 0, 3 => 0] && !$r['outcome']['provided'], 'nadie se ofrece: todos 0');

/* ---------------------------------------------------------------- Ciempiés */
section('Juego del Ciempiés');
$g = new CentipedeGame();
[$p] = $g->validateConfig(['nodes' => '4', 'large' => 40, 'small' => 10, 'growth' => 2, 'elicitation' => 'direct']);
$mp = [1 => [40, 10], 2 => [20, 80], 3 => [160, 40], 4 => [80, 320], 5 => [640, 160]];
$ok = true;
foreach ($mp as $end => [$f, $s]) {
    $pay = CentipedeGame::payoffsAt($p, $end);
    $ok = $ok && $pay['first'] === $f && $pay['second'] === $s;
}
check($ok, 'pagos del juego de 4 movimientos de McKelvey y Palfrey (1992), en centavos');
$m = [1 => 'first', 2 => 'second'];
$c = ctx($p, $m, ['stage' => 'node', 'node' => 1]);
check($g->pendingActions($c) === [[1, 'move1']], 'el turno 1 corresponde al jugador 1');
$st = $g->applyAction($c, 1, 'move1', ['take' => false, 'node' => 1]);
check($st === ['stage' => 'node', 'node' => 2], 'pasar avanza al turno 2');
check($g->pendingActions(ctx($p, $m, $st)) === [[2, 'move2']], 'el turno 2 corresponde al jugador 2');
[$ps] = $g->validateConfig(['nodes' => '4', 'large' => 40, 'small' => 10, 'growth' => 2, 'elicitation' => 'strategy']);
$c = ctx($ps, $m, ['stage' => 'plan'], [1 => ['plan' => ['take_at' => 3]], 2 => ['plan' => ['take_at' => 2]]]);
check($g->applyAction($c, 2, 'plan', ['take_at' => 2]) === ['stage' => 'done', 'end' => 2], 'estrategia: termina en el primer turno planificado (2)');
[, $e] = $g->validateAction(ctx($ps, $m, ['stage' => 'plan']), 1, 'plan', ['take_at' => 2]);
check($e !== null, 'el jugador 1 no puede planificar en un turno del jugador 2');

/* ------------------------------------------------------- Partidas completas */
section('Partidas completas de los diez juegos');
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

// Acceso a los métodos internos del motor para construir el contexto de una decisión humana simulada.
$peek = Closure::bind(function (array $participant) {
    $inst = $this->decorate($this->db->one('SELECT gi.*, s.status AS session_status FROM game_instances gi JOIN sessions s ON s.id = gi.session_id WHERE gi.session_id = ? ORDER BY gi.id DESC LIMIT 1', [$participant['session_id']]));
    $round = $this->loadRound($inst['id'], (int) $inst['current_round']);
    $gk = $this->groupOf($round, (int) $participant['id']);
    $grp = $round['state']['groups'][$gk];
    return [$inst, $this->ctx($inst['params'], (int) $round['round_no'], (int) $gk, $grp, $this->loadDecisions((int) $round['id']), microtime(true), $this->loadHistory($inst['id'], (int) $round['round_no']), $inst['seed'])];
}, $engine, Engine::class);

$games = [
    'ultimatum' => [[], 7], 'dictator' => [[], 5], 'risk_choice' => [['scale' => 1], 5],
    'prisoners_dilemma' => [['horizon' => 'random', 'delta' => 60], 6], 'trust' => [[], 6],
    'public_goods' => [['group_size' => 4, 'punishment' => '1', 'multiplier' => 1.6], 7],
    'beauty_contest' => [['group_size' => 0], 9], 'coordination_min_effort' => [['group_size' => 3, 'feedback' => 'all'], 7],
    'volunteers_dilemma' => [['group_size' => 3], 8], 'centipede' => [['elicitation' => 'direct'], 6],
];
foreach ($games as $key => [$gp, $nHumans]) {
    $f = (new ExperimentService($db))->formFields($key);
    $modality = $f['manifest']['modalities'][0];
    [$exp, $errs] = (new ExperimentService($db))->create($uid, [
        'title' => "Prueba $key", 'game_key' => $key, 'purpose' => 'teaching',
        'engine' => ['modality' => $modality, 'rounds' => 3, 'decision_seconds' => 0, 'results_seconds' => 3, 'matching' => $f['manifest']['matching'][0]],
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
    while ($guard++ < 200) {
        $status = $db->value('SELECT status FROM game_instances WHERE id = ?', [$inst]);
        if ($status === 'finished') {
            break;
        }
        $acted = false;
        foreach ($humans as $h) {
            $st = $engine->participantState($h);
            if (($st['phase'] ?? '') !== 'decide') {
                continue;
            }
            [, $c] = $peek($h);
            foreach ($st['view']['pending'] as $type) {
                $payload = $module->bot('random')->decide($c, (int) $h['id'], $type, Prng::derive($h['id'] . $guard, $type));
                $engine->submit($h, $type, $payload, null, 1000 + $guard);
                $acted = true;
                break;
            }
        }
        if (!$acted) {
            $db->run("UPDATE rounds SET state_json = JSON_SET(state_json, '$.results_until', 0) WHERE game_instance_id = ? AND status = 'resolved'", [$inst]);
            $engine->tick($inst);
        }
    }
    $played = (int) $db->value("SELECT COUNT(*) FROM rounds WHERE game_instance_id = ? AND status = 'resolved'", [$inst]);
    $status = $db->value('SELECT status FROM game_instances WHERE id = ?', [$inst]);
    check($status === 'finished', "$key: la partida termina");
    $expectRounds = $key === 'prisoners_dilemma' ? $played >= 1 && $played <= 3 : $played === 3;
    check($expectRounds, "$key: rondas jugadas correctas ($played)");
    $parts = (int) $db->value("SELECT COUNT(*) FROM participants WHERE session_id = ? AND status = 'finished'", [$sid]);
    $rewards = (int) $db->value('SELECT COUNT(*) FROM rewards rw JOIN rounds r ON r.id = rw.round_id WHERE r.game_instance_id = ?', [$inst]);
    check($rewards === $parts * $played, "$key: un pago por participante y ronda ($rewards = $parts × $played)");
    $dup = (int) $db->value('SELECT COUNT(*) FROM (SELECT round_id, participant_id, action_type, COUNT(*) c FROM decisions GROUP BY 1,2,3 HAVING c > 1) x');
    check($dup === 0, "$key: sin decisiones duplicadas");
    $rows = $engine->analyticRows((int) $exp);
    check(count($rows) === $parts * $played, "$key: filas analíticas = participantes × rondas");
    $rep = $module->report(array_values(array_filter($rows, static fn ($r) => !$r['is_bot'])));
    check(isset($rep['kpis'], $rep['charts'], $rep['table']) && count($rep['charts']) >= 1, "$key: informe de resultados con indicadores y gráficos");
    $fin = $engine->participantState($humans[0]);
    check($fin['phase'] === 'finished' && isset($fin['view']), "$key: el participante ve el resumen final");
    $dict = array_column($module->variableDictionary(), 'code');
    $missing = array_diff($dict, array_keys($rows[0]));
    check($missing === [], "$key: todas las variables del diccionario están en la exportación" . ($missing ? ' (faltan ' . implode(', ', $missing) . ')' : ''));
}


/* ------------------------------------------------------------ Cuestionarios */
section('Cuestionarios previos y posteriores');
$qs = new \RamLab\Services\QuestionnaireService($db);
$qid = $db->insert('questionnaires', ['owner_id' => $uid, 'title' => 'Perfil', 'created_at' => $db->now()]);
$specs = [
    ['type' => 'single', 'prompt' => 'Sexo', 'code' => 'sexo', 'options' => "Mujer\nHombre\nPrefiero no decir"],
    ['type' => 'number', 'prompt' => 'Edad', 'code' => 'edad', 'min' => '15', 'max' => '99'],
    ['type' => 'multiple', 'prompt' => 'Redes que usa', 'code' => 'redes', 'options' => "Facebook\nInstagram\nTikTok", 'randomize' => '1'],
    ['type' => 'likert', 'prompt' => 'Confío en los demás', 'code' => 'conf', 'points' => '7'],
    ['type' => 'matrix', 'prompt' => 'Valoración', 'code' => 'val', 'points' => '5', 'items' => "Precio\nCalidad"],
    ['type' => 'text', 'prompt' => '¿Por qué?', 'code' => 'porque', 'optional' => '1', 'show_if_code' => 'sexo', 'show_if_value' => '1'],
];
foreach ($specs as $sp) {
    [$row, $err] = $qs->buildQuestion($qid, $sp);
    check($err === null, "pregunta {$sp['type']} válida" . ($err ? ": $err" : ''));
    if ($row) {
        $db->insert('questions', $row);
    }
}
[, $err] = $qs->buildQuestion($qid, ['type' => 'single', 'prompt' => 'x', 'code' => 'sexo', 'options' => "a\nb"]);
check($err !== null, 'rechaza código de variable repetido');
[, $err] = $qs->buildQuestion($qid, ['type' => 'single', 'prompt' => 'x', 'options' => 'solo una']);
check($err !== null, 'rechaza selección con menos de 2 alternativas');
$post = $db->insert('questionnaires', ['owner_id' => $uid, 'title' => 'Final', 'created_at' => $db->now()]);
[$row] = $qs->buildQuestion($post, ['type' => 'likert', 'prompt' => 'Fue justo', 'code' => 'justo', 'points' => '5']);
$db->insert('questions', $row);
[$exp, $errs] = (new ExperimentService($db))->create($uid, ['title' => 'Con cuestionarios', 'game_key' => 'dictator', 'engine' => ['rounds' => 1, 'decision_seconds' => 0], 'game' => []], false);
$db->insert('experiment_questionnaires', ['experiment_id' => $exp, 'questionnaire_id' => $qid, 'moment' => 'pre', 'sort_order' => 1]);
$db->insert('experiment_questionnaires', ['experiment_id' => $exp, 'questionnaire_id' => $post, 'moment' => 'post', 'sort_order' => 2]);
$sid = (new SessionService($db))->open((int) $exp, $uid, null, 60);
$snap = json_decode($db->value('SELECT config_snapshot_json FROM experiments WHERE id = ?', [$exp]), true);
check(count($snap['questionnaires']) === 2 && count($snap['questionnaires'][0]['questions']) >= 1, 'la configuración congelada incluye los cuestionarios');
$code = $db->value('SELECT access_code FROM sessions WHERE id = ?', [$sid]);
$ps = [];
for ($i = 0; $i < 2; $i++) {
    $j = (new SessionService($db))->join($code);
    (new SessionService($db))->confirm($j['participant']);
    $ps[] = $db->one('SELECT * FROM participants WHERE id = ?', [$j['participant']['id']]);
}
check($ps[0]['pre_done_at'] === null, 'con cuestionario previo, confirmar no basta para entrar');
try {
    $engine->start($sid);
    check(false, 'no se puede iniciar sin participantes con el cuestionario previo completo');
} catch (\RamLab\Core\HttpException) {
    check(true, 'no se puede iniciar sin participantes con el cuestionario previo completo');
}
$errs = $qs->save($ps[0], 'pre', ['sexo' => '1', 'edad' => '150', 'redes' => ['2'], 'conf' => '6', 'val' => ['1' => '4', '2' => '5']], 5000);
check(isset($errs['edad']), 'valida el rango numérico (edad 150)');
$errs = $qs->save($ps[0], 'pre', ['sexo' => '1', 'edad' => '21', 'redes' => ['2'], 'conf' => '6', 'val' => ['1' => '4']], 5000);
check(isset($errs['val']), 'exige todos los ítems de una matriz obligatoria');
$errs = $qs->save($ps[0], 'pre', ['sexo' => '1', 'edad' => '21', 'redes' => ['2', '3'], 'conf' => '6', 'val' => ['1' => '4', '2' => '5'], 'porque' => 'Porque sí'], 5000);
check($errs === [], 'guarda respuestas válidas');
$errs = $qs->save($ps[1], 'pre', ['sexo' => '2', 'edad' => '30', 'redes' => ['1'], 'conf' => '3', 'val' => ['1' => '2', '2' => '3'], 'porque' => 'no debería guardarse'], 4000);
check($errs === [], 'la pregunta condicional oculta no es obligatoria');
check((int) $db->value("SELECT COUNT(*) FROM responses r JOIN questions q ON q.id = r.question_id WHERE q.code = 'porque'") === 1, 'la respuesta a una pregunta condicional oculta no se guarda');
$engine->start($sid);
check($db->value('SELECT status FROM sessions WHERE id = ?', [$sid]) === 'running', 'con el cuestionario previo completo, la partida inicia');
$inst = (int) $db->value('SELECT id FROM game_instances WHERE session_id = ?', [$sid]);
foreach ($ps as $p0) {
    $st = $engine->participantState($db->one('SELECT * FROM participants WHERE id = ?', [$p0['id']]));
    if ($st['phase'] === 'decide') {
        $engine->submit($p0, 'offer', ['offer' => 30], null, 900);
    }
}
$fin = $engine->participantState($db->one('SELECT * FROM participants WHERE id = ?', [$ps[0]['id']]));
check($fin['phase'] === 'finished' && $fin['post_pending'] === true, 'al terminar se ofrece el cuestionario posterior');
$qs->save($db->one('SELECT * FROM participants WHERE id = ?', [$ps[0]['id']]), 'post', ['justo' => '4'], 2000);
$fin = $engine->participantState($db->one('SELECT * FROM participants WHERE id = ?', [$ps[0]['id']]));
check($fin['post_pending'] === false, 'tras responder, ya no queda cuestionario pendiente');
[$vals, $dict] = $qs->exportColumns((int) $exp);
$p0code = $code . '|' . $ps[0]['code'];
check(($vals[$p0code]['sexo'] ?? null) === 1 && ($vals[$p0code]['redes'] ?? null) === '2;3' && ($vals[$p0code]['val_2'] ?? null) === 5 && ($vals[$p0code]['justo'] ?? null) === 4, 'exportación: valores por código (única, múltiple, matriz, posterior)');
check(in_array('val_1', array_column($dict, 'code'), true) && in_array('justo', array_column($dict, 'code'), true), 'diccionario con las variables de los cuestionarios');

echo "\n" . ($failed ? 'RESULTADO: ' . count($failed) . " fallas, $passed correctas\n" : "RESULTADO: $passed pruebas correctas, 0 fallas\n");
exit($failed ? 1 : 0);
