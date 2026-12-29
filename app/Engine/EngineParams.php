<?php
declare(strict_types=1);

namespace RamLab\Engine;

/**
 * Parámetros comunes que gestiona el motor para cualquier juego.
 * Cada manifiesto limita las opciones disponibles (modalidades, emparejamientos, políticas).
 */
final class EngineParams
{
    public const MODALITIES = [
        'pairs'      => 'Entre participantes',
        'individual' => 'Individual contra un agente',
    ];

    public const MATCHING = [
        'partner'          => 'Pareja fija',
        'stranger'         => 'Extraños (nueva pareja al azar)',
        'perfect_stranger' => 'Extraños perfectos (sin repetir)',
    ];

    public const TIMEOUT = [
        'bot_substitute' => 'Decide un agente sustituto',
        'default_action' => 'Acción por defecto del juego',
        'exclude'        => 'Excluir al grupo (pago cero)',
    ];

    public const PAYMENT = [
        'cumulative'   => 'Suma de todas las rondas',
        'random_round' => 'Una ronda sorteada al azar',
        'last_round'   => 'Última ronda',
    ];

    public const ROLE_ASSIGNMENT = [
        'random'    => 'Aleatoria',
        'alternate' => 'Rotación en cada ronda',
        'fixed'     => 'Fija desde la primera ronda',
    ];

    /** Definición de campos, filtrada por lo que admite el manifiesto. */
    public static function fields(array $manifest): array
    {
        $pick = static fn (array $all, array $allowed) => array_intersect_key($all, array_flip($allowed));
        // Un juego puede fijar parámetros del motor (p. ej., las subastas de reloj no usan plazo por decisión).
        return array_diff_key(self::all($manifest, $pick), $manifest['engine_fixed'] ?? []);
    }

    private static function all(array $manifest, callable $pick): array
    {
        return [
            'modality'        => ['type' => 'enum', 'label' => 'Modalidad', 'values' => $pick(self::MODALITIES, $manifest['modalities']), 'default' => $manifest['modalities'][0]],
            'matching'        => ['type' => 'enum', 'label' => 'Emparejamiento entre rondas', 'values' => $pick(self::MATCHING, $manifest['matching']), 'default' => $manifest['matching'][0]],
            'role_assignment' => ['type' => 'enum', 'label' => 'Asignación de roles', 'values' => self::ROLE_ASSIGNMENT, 'default' => 'random'],
            'rounds'          => ['type' => 'int', 'label' => 'Número de rondas', 'min' => 1, 'max' => 50, 'default' => 1],
            'decision_seconds' => ['type' => 'int', 'label' => 'Tiempo para decidir (segundos; 0 = sin límite)', 'min' => 0, 'max' => 600, 'default' => 60],
            'results_seconds' => ['type' => 'int', 'label' => 'Tiempo para ver el resultado entre rondas (segundos)', 'min' => 3, 'max' => 120, 'default' => 8],
            'timeout_policy'  => ['type' => 'enum', 'label' => 'Si vence el plazo', 'values' => $pick(self::TIMEOUT, $manifest['timeout_policies']), 'default' => $manifest['timeout_policies'][0]],
            'bot_profile'     => ['type' => 'enum', 'label' => 'Agente programado', 'values' => array_map(static fn ($b) => $b['name'], $manifest['bots']), 'default' => array_key_first($manifest['bots'])],
            'payment_rule'    => ['type' => 'enum', 'label' => 'Regla de pago', 'values' => self::PAYMENT, 'default' => 'cumulative'],
        ] + (count($manifest['bots']) > 1 ? [
            // Población de agentes: cada agente que se crea recibe un perfil sorteado con estos pesos (0 = no se usa).
            'bot_mix'         => ['type' => 'mix', 'label' => 'Población de agentes', 'values' => array_map(static fn ($b) => $b['name'], $manifest['bots']), 'default' => []],
        ] : []) + [
            // Error de ejecución: probabilidad de que un agente, en una decisión, actúe con otro perfil del juego.
            'bot_noise'       => ['type' => 'int', 'label' => 'Error de ejecución de los agentes (%)', 'min' => 0, 'max' => 50, 'default' => 0],
        ];
    }

    /** Normaliza un conjunto de valores según la definición de campos. @return array{0:array,1:array} */
    public static function normalize(array $fields, array $input): array
    {
        $out = [];
        $errors = [];
        foreach ($fields as $key => $f) {
            $v = $input[$key] ?? $f['default'];
            switch ($f['type']) {
                case 'int':
                    if (filter_var($v, FILTER_VALIDATE_INT) === false) {
                        $errors[$key] = "«{$f['label']}» debe ser un número entero.";
                        $v = $f['default'];
                    }
                    $v = (int) $v;
                    if ($v < $f['min'] || $v > $f['max']) {
                        $errors[$key] = "«{$f['label']}» debe estar entre {$f['min']} y {$f['max']}.";
                    }
                    break;
                case 'decimal':
                    $v = str_replace(',', '.', trim((string) $v));
                    if (!is_numeric($v)) {
                        $errors[$key] = "«{$f['label']}» debe ser un número.";
                        $v = $f['default'];
                    }
                    $v = round((float) $v, 2);
                    if ($v < $f['min'] || $v > $f['max']) {
                        $errors[$key] = "«{$f['label']}» debe estar entre {$f['min']} y {$f['max']}.";
                    }
                    break;
                case 'bool':
                    $v = in_array($v, [true, 1, '1', 'on', 'true'], true);
                    break;
                case 'mix':
                    $w = [];
                    foreach ($f['values'] as $k => $label) {
                        $x = is_array($v) ? ($v[$k] ?? 0) : 0;
                        $x = $x === '' || $x === null ? 0 : $x;
                        if (filter_var($x, FILTER_VALIDATE_INT) === false || (int) $x < 0 || (int) $x > 10) {
                            $errors[$key] = "Los pesos de «{$f['label']}» deben ser enteros entre 0 y 10.";
                            $x = 0;
                        }
                        if ((int) $x > 0) {
                            $w[$k] = (int) $x;
                        }
                    }
                    // Un solo perfil con peso equivale a no mezclar: se guarda vacío y se usa el agente elegido arriba.
                    $v = count($w) > 1 ? $w : [];
                    break;
                case 'enum':
                    $v = (string) $v;
                    if (!array_key_exists($v, $f['values'])) {
                        $errors[$key] = "«{$f['label']}» tiene un valor no permitido.";
                        $v = (string) $f['default'];
                    }
                    break;
                default:
                    $v = trim((string) $v);
                    if (isset($f['max_length']) && mb_strlen($v) > $f['max_length']) {
                        $errors[$key] = "«{$f['label']}» es demasiado largo.";
                    }
            }
            $out[$key] = $v;
        }
        return [$out, $errors];
    }
}
