<?php
declare(strict_types=1);

namespace RamLab\Core;

/**
 * Validación del lado del servidor.
 * Reglas: required, email, min:n, max:n, int, between:a,b, in:a|b|c, same:campo
 */
final class Validator
{
    public array $errors = [];

    public function __construct(private readonly array $data, private readonly array $rules, private readonly array $labels = [])
    {
        foreach ($rules as $field => $spec) {
            $value = $data[$field] ?? null;
            $value = is_string($value) ? trim($value) : $value;
            foreach (explode('|', $spec) as $rule) {
                [$name, $arg] = array_pad(explode(':', $rule, 2), 2, null);
                if ($name !== 'required' && ($value === null || $value === '')) {
                    continue;
                }
                $label = $labels[$field] ?? $field;
                $err = match ($name) {
                    'required' => ($value === null || $value === '') ? "El campo «{$label}» es obligatorio." : null,
                    'email'    => filter_var($value, FILTER_VALIDATE_EMAIL) ? null : "«{$label}» no es un correo válido.",
                    'min'      => mb_strlen((string) $value) < (int) $arg ? "«{$label}» debe tener al menos {$arg} caracteres." : null,
                    'max'      => mb_strlen((string) $value) > (int) $arg ? "«{$label}» admite como máximo {$arg} caracteres." : null,
                    'int'      => filter_var($value, FILTER_VALIDATE_INT) === false ? "«{$label}» debe ser un número entero." : null,
                    'between'  => $this->between($value, (string) $arg) ? null : "«{$label}» debe estar entre " . str_replace(',', ' y ', (string) $arg) . '.',
                    'in'       => in_array((string) $value, explode(',', (string) $arg), true) ? null : "«{$label}» tiene un valor no permitido.",
                    'same'     => $value === ($data[$arg] ?? null) ? null : "«{$label}» no coincide.",
                    default    => null,
                };
                if ($err) {
                    $this->errors[$field] = $err;
                    break;
                }
            }
        }
    }

    private function between(mixed $v, string $arg): bool
    {
        [$a, $b] = array_map('floatval', explode(',', $arg));
        return is_numeric($v) && (float) $v >= $a && (float) $v <= $b;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    public function first(): string
    {
        return (string) (array_values($this->errors)[0] ?? '');
    }
}
