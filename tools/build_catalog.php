<?php
declare(strict_types=1);

/**
 * Genera docs/CATALOGO.md: catálogo consolidado de RAM LAB a partir de los manifiestos y las fichas.
 * Uso (desarrollo): php tools/build_catalog.php
 * No se ejecuta en el servidor; el archivo generado viaja dentro del paquete de cada versión.
 */

$root = dirname(__DIR__);
$app = require $root . '/config/app.php';
$version = $app['version'] ?? '';

const CATS = [
    'A' => ['Economía experimental y teoría de juegos', 1, 20],
    'B' => ['Mercados, competencia y subastas', 21, 40],
    'C' => ['Psicología económica y sesgos cognitivos', 41, 60],
    'D' => ['Psicología social y comportamiento colectivo', 61, 80],
    'E' => ['Marketing y comportamiento del consumidor', 81, 100],
    'F' => ['Comportamiento organizacional y negociación', 101, 115],
    'G' => ['Investigación social y decisiones públicas', 116, 125],
];

/** Títulos del catálogo de referencia del proyecto (125 ítems). */
const NAMES = [
    1 => 'Juego del Ultimátum', 'Juego del Dictador', 'Juego de la Confianza', 'Dilema del Prisionero', 'Juego de Bienes Públicos',
    'Juego del Ciempiés', 'Juego del Voluntario', 'Juego Halcón-Paloma', 'Juego de Coordinación', 'Juego de la Belleza',
    'Dilema del Viajero', 'Juego de Intercambio de Regalos', 'Juego de Castigo a Terceros', 'Juego de Castigo Antisocial', 'Juego de Bienes Comunes',
    'Juego de Recursos Compartidos', 'Juego de Contribución Voluntaria', 'Juego de Negociación Bilateral', 'Juego de Negociación Secuencial', 'Juego de Negociación Multilateral',
    'Subasta Inglesa', 'Subasta Holandesa', 'Subasta de Primer Precio', 'Subasta de Segundo Precio (Vickrey)', 'Subasta de Oferta Sellada',
    'Doble Subasta', 'Juego de Entrada al Mercado', 'Juego de Competencia de Precios', 'Competencia de Cantidades Cournot', 'Competencia de Liderazgo Stackelberg',
    'Competencia Monopolística', 'Mercado de Información Asimétrica', 'Mercado de los Limones', 'Juego de Señalización', 'Juego de Selección Adversa',
    'Juego de Riesgo Moral', 'Juego de Diferenciación de Productos', 'Juego de Formación de Precios', 'Juego de Oferta y Demanda', 'Juego de Escasez y Distribución de Recursos',
    'Efecto Anclaje', 'Efecto Encuadre', 'Aversión a la Pérdida', 'Efecto Dotación', 'Costos Hundidos',
    'Exceso de Confianza', 'Sesgo de Disponibilidad', 'Sesgo de Confirmación', 'Efecto de Arrastre', 'Efecto de Default',
    'Efecto Señuelo', 'Paradoja de la Elección', 'Efecto de Escasez', 'Efecto de Primacía y Recencia', 'Preferencia Intertemporal',
    'Descuento Temporal', 'Juego de Elección bajo Riesgo', 'Juego de Loterías', 'Paradoja de Allais', 'Paradoja de Ellsberg',
    'Cascadas de Información', 'Conformidad Social', 'Influencia de la Mayoría', 'Difusión de Responsabilidad', 'Dilema de Acción Colectiva',
    'Juego de Identidad Grupal', 'Juego de Cooperación Intergrupal', 'Juego de Confianza Social', 'Juego de Reputación', 'Juego de Reciprocidad',
    'Juego de Normas Sociales', 'Juego de Liderazgo', 'Juego de Persuasión', 'Juego de Polarización de Grupo', 'Juego de Difusión de Información',
    'Juego de Rumores', 'Juego de Decisiones Colectivas', 'Juego de Conformidad con Autoridad', 'Juego de Influencia de Expertos', 'Juego de Cooperación bajo Incertidumbre',
    'Juego de Sensibilidad al Precio', 'Juego de Disposición a Pagar', 'Juego de Percepción de Valor', 'Juego de Preferencia de Marca', 'Juego de Elección de Productos',
    'Juego de Posicionamiento Competitivo', 'Juego de Diferenciación de Marcas', 'Juego de Promociones y Descuentos', 'Juego de Precios Psicológicos', 'Juego de Anclaje de Precios',
    'Juego de Paquetes y Bundling', 'Juego de Elección de Portafolio', 'Juego de Publicidad y Persuasión', 'Juego de Recomendaciones Sociales', 'Juego de Influencia de Reseñas',
    'Juego de Lealtad de Marca', 'Juego de Experiencia del Consumidor', 'Juego de Preferencias Declaradas frente a Reveladas', 'Juego de Decisión de Compra', 'Juego de Competencia entre Marcas',
    'Juego de Negociación Salarial', 'Juego de Incentivos Laborales', 'Juego de Esfuerzo y Recompensa', 'Juego de Delegación', 'Juego de Liderazgo (organizacional)',
    'Juego de Conflicto Organizacional', 'Juego de Resolución de Conflictos', 'Juego de Negociación de Equipos', 'Juego de Cooperación entre Departamentos', 'Juego de Distribución de Presupuesto',
    'Juego de Asignación de Recursos', 'Juego de Selección de Personal', 'Juego de Evaluación del Desempeño', 'Juego de Motivación Intrínseca y Extrínseca', 'Juego de Decisiones Gerenciales',
    'Juego de Acción Colectiva', 'Juego de Participación Ciudadana', 'Juego de Distribución de Recursos Públicos', 'Juego de Cooperación Comunitaria', 'Juego de Bienes Públicos Locales',
    'Juego de Confianza Institucional', 'Juego de Decisiones Ambientales', 'Juego de Recursos Naturales Compartidos', 'Juego de Negociación Ambiental', 'Juego de Dilemas Sociales',
];

/** Motivo de los ítems todavía no implementados. */
const PENDING = [
    40 => 'No se encontró un protocolo experimental de referencia lo bastante específico; se retomará cuando haya una fuente verificable.',
    47 => 'El problema clásico (Tversky y Kahneman, 1973) depende de frecuencias de letras del inglés; traducirlo sin datos del español sería incorrecto.',
    73 => 'Exige mensajes validados (argumentos fuertes y débiles) en español.',
    78 => 'El paradigma clásico (Milgram, 1963) no puede reproducirse por razones éticas.',
    93 => 'Exige mensajes publicitarios validados en español.',
    95 => 'Requiere estímulos de reseñas con valencia y volumen controlados.',
    96 => 'Sin experimento canónico; se desarrollará como simulación didáctica identificada como tal.',
    97 => 'Sin experimento canónico; se desarrollará como simulación didáctica identificada como tal.',
    100 => 'Sin experimento canónico; se desarrollará como simulación didáctica identificada como tal.',
    107 => 'Ya existe el canal de mensajes (0.12.0); falta fijar un protocolo de referencia verificable para la resolución de conflictos con mediación.',
    111 => 'Sin un experimento de referencia distinto de los ya implementados (la negociación legislativa, A-20, ya cubre el reparto de presupuestos); se evaluará como simulación didáctica.',
    121 => 'La confianza institucional se mide sobre todo con encuestas; no hay un juego de referencia que la aísle. Puede trabajarse con el juego de la confianza y un cuestionario posterior.',
];

$pubs = [];
foreach (glob($root . '/games/*/manifest.json') as $mf) {
    $m = json_decode(file_get_contents($mf), true);
    foreach ($m['publishes'] as $p) {
        $ficha = dirname($mf) . '/docs/ficha-' . $p['key'] . '.md';
        $pubs[$p['no']] = $p + ['module' => $m['key'], 'ficha' => is_file($ficha) ? file_get_contents($ficha) : null, 'players' => $m['players']];
    }
}
ksort($pubs);
$cover = [];
foreach ($pubs as $no => $p) {
    $cover[$no] = $no;
    foreach ($p['also'] ?? [] as $a) {
        $cover[$a] ??= $no;
    }
}

$code = static function (int $no): string {
    foreach (CATS as $l => [, $a, $b]) {
        if ($no >= $a && $no <= $b) {
            return $l . '-' . $no;
        }
    }
    return (string) $no;
};
$anchor = static fn (int $no): string => 'j' . $no;
$typeLabel = static fn (string $t): string => $t === 'classic' ? 'Experimento clásico documentado' : 'Simulación didáctica';

$out = [];
$out[] = '# RAM LAB · Catálogo de juegos y experimentos';
$out[] = '';
$out[] = 'Versión ' . $version . ' · generado el ' . date('Y-m-d') . ' con `php tools/build_catalog.php`.';
$out[] = '';
$out[] = 'Este documento reúne en un solo archivo la información de cada juego publicado en RAM LAB: su código en el catálogo de referencia, el tipo (experimento clásico documentado o simulación didáctica), un resumen y la ficha técnica completa con objetivos de aprendizaje, fundamento teórico, reglas, variables, preguntas para la clase y referencias en formato APA 7. Al final de cada categoría se indican los ítems del catálogo de referencia que todavía no están implementados y el motivo.';
$out[] = '';
$total = count($pubs);
$covered = count($cover);
$out[] = "**Resumen:** $total juegos publicados que cubren $covered de los 125 ítems del catálogo de referencia (algunos juegos cubren más de un ítem).";
$out[] = '';
$out[] = '| Categoría | Ítems | Cubiertos | Pendientes |';
$out[] = '|---|---|---|---|';
foreach (CATS as $l => [$name, $a, $b]) {
    $n = $b - $a + 1;
    $c = count(array_filter(array_keys($cover), static fn ($x) => $x >= $a && $x <= $b));
    $out[] = "| $l. $name | $n | $c | " . ($n - $c) . ' |';
}
$out[] = '';
$out[] = '## Índice';
$out[] = '';
foreach (CATS as $l => [$name, $a, $b]) {
    $out[] = "**$l. $name**";
    $out[] = '';
    for ($no = $a; $no <= $b; $no++) {
        if (isset($pubs[$no])) {
            $out[] = '- [' . $code($no) . ' · ' . $pubs[$no]['title']['es'] . '](#' . $anchor($no) . ')';
        } elseif (isset($cover[$no])) {
            $out[] = '- ' . $code($no) . ' · ' . NAMES[$no] . ' → cubierto por [' . $code($cover[$no]) . '](#' . $anchor($cover[$no]) . ')';
        } else {
            $out[] = '- ' . $code($no) . ' · ' . NAMES[$no] . ' · *pendiente*';
        }
    }
    $out[] = '';
}

foreach (CATS as $l => [$name, $a, $b]) {
    $out[] = '---';
    $out[] = '';
    $out[] = "## $l. $name";
    $out[] = '';
    $pend = [];
    for ($no = $a; $no <= $b; $no++) {
        if (!isset($pubs[$no])) {
            if (!isset($cover[$no])) {
                $pend[] = $no;
            }
            continue;
        }
        $p = $pubs[$no];
        $out[] = '<a id="' . $anchor($no) . '"></a>';
        $out[] = '';
        $out[] = '### ' . $code($no) . ' · ' . $p['title']['es'];
        $out[] = '';
        $also = array_map($code, $p['also'] ?? []);
        $out[] = '*' . $typeLabel($p['type']) . '* · módulo `' . $p['module'] . '` · clave `' . $p['key'] . '`' . ($also ? ' · también cubre ' . implode(', ', $also) : '');
        $out[] = '';
        $out[] = '> ' . $p['summary']['es'];
        $out[] = '';
        if ($p['ficha'] === null) {
            $out[] = '*Ficha no disponible.*';
        } else {
            // Las secciones de la ficha bajan dos niveles para quedar dentro del juego.
            $out[] = trim(preg_replace('/^## /m', '#### ', $p['ficha']));
        }
        $out[] = '';
    }
    if ($pend) {
        $out[] = "### Ítems pendientes de la categoría $l";
        $out[] = '';
        foreach ($pend as $no) {
            $out[] = '- **' . $code($no) . ' · ' . NAMES[$no] . '.** ' . (PENDING[$no] ?? 'Programado para una próxima tanda de la Fase 7.');
        }
        $out[] = '';
    }
}

$out[] = '---';
$out[] = '';
$out[] = '## Nota sobre las referencias';
$out[] = '';
$out[] = 'Cada ficha cita sus fuentes en formato APA 7. Las referencias de los motivos de ítems pendientes son: Milgram, S. (1963). Behavioral study of obedience. *The Journal of Abnormal and Social Psychology, 67*(4), 371–378. https://doi.org/10.1037/h0040525; y Tversky, A., & Kahneman, D. (1973). Availability: A heuristic for judging frequency and probability. *Cognitive Psychology, 5*(2), 207–232.';
$out[] = '';
$out[] = 'Ramiro Muñoz-Arévalo · ramiromunoz.org';
$out[] = '';

file_put_contents($root . '/docs/CATALOGO.md', implode("\n", $out));
$missing = array_keys(array_filter($pubs, static fn ($p) => $p['ficha'] === null));
echo "docs/CATALOGO.md: $total juegos, $covered ítems cubiertos" . ($missing ? ' · sin ficha: ' . implode(', ', $missing) : '') . "\n";
