<?php
declare(strict_types=1);

namespace RamLab\Engine\Contracts;

use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

interface BotStrategy
{
    public function key(): string;

    /** Regla en lenguaje llano; se muestra en la ficha del experimento. */
    public function describe(array $params): string;

    /** Decide de forma determinista a partir del contexto y del Prng con semilla. */
    public function decide(GroupContext $ctx, int $pid, string $type, Prng $prng): array;
}
