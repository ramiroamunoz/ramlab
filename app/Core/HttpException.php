<?php
declare(strict_types=1);

namespace RamLab\Core;

use RuntimeException;

final class HttpException extends RuntimeException
{
    public function __construct(public readonly int $status, string $message = '')
    {
        parent::__construct($message ?: match ($status) {
            400 => 'Solicitud inválida.',
            403 => 'No tiene permiso para acceder a esta sección.',
            404 => 'La página solicitada no existe.',
            419 => 'La sesión del formulario expiró. Vuelva a intentarlo.',
            422 => 'Los datos enviados no son válidos.',
            429 => 'Demasiados intentos. Espere un momento.',
            default => 'Ocurrió un error inesperado.',
        });
    }
}
