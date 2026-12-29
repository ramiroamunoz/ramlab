<?php
declare(strict_types=1);

namespace RamLab\Engine;

/**
 * Contexto inmutable que el motor entrega al módulo de juego para un grupo
 * (pareja o conjunto) dentro de una ronda. El módulo nunca accede a la base de datos.
 */
final class GroupContext
{
    /**
     * @param array<int,string> $members   participant_id => rol
     * @param array             $state     estado propio del juego para este grupo
     * @param array             $decisions [participant_id][action_type] => payload
     * @param array             $history   participant_id => list<array{round:int, role:string, members:array, outcome:?array, payoff:float}>
     *                                     (rondas anteriores ya resueltas, de la más antigua a la más reciente)
     * @param int|string        $seed      semilla de la instancia, para sorteos reproducibles en la resolución
     * @param int[]             $bots      participantes del grupo que son agentes programados
     */
    public function __construct(
        public readonly array $params,
        public readonly int $roundNo,
        public readonly int $groupKey,
        public readonly array $members,
        public readonly array $state,
        public readonly array $decisions,
        public readonly float $now,
        public readonly array $history = [],
        public readonly int|string $seed = 0,
        public readonly array $bots = []
    ) {
    }

    public function withState(array $state): self
    {
        return new self($this->params, $this->roundNo, $this->groupKey, $this->members, $state, $this->decisions, $this->now, $this->history, $this->seed, $this->bots);
    }

    public function withDecision(int $pid, string $type, array $payload): self
    {
        $d = $this->decisions;
        $d[$pid][$type] = $payload;
        return new self($this->params, $this->roundNo, $this->groupKey, $this->members, $this->state, $d, $this->now, $this->history, $this->seed, $this->bots);
    }

    public function isBot(int $pid): bool
    {
        return in_array($pid, $this->bots, true);
    }

    /** Miembros humanos del grupo. @return int[] */
    public function humans(): array
    {
        return array_values(array_diff($this->memberIds(), $this->bots));
    }

    public function memberWithRole(string $role): ?int
    {
        $pid = array_search($role, $this->members, true);
        return $pid === false ? null : (int) $pid;
    }

    /** @return int[] participantes en orden de posición (orden estable del grupo). */
    public function memberIds(): array
    {
        return array_map('intval', array_keys($this->members));
    }

    /** Letra anónima (A, B, C…) de un miembro dentro del grupo. */
    public function letter(int $pid): string
    {
        $i = array_search($pid, $this->memberIds(), true);
        return $i === false ? '?' : chr(65 + (int) $i);
    }

    public function decision(int $pid, string $type): ?array
    {
        return $this->decisions[$pid][$type] ?? null;
    }

    /** Última ronda resuelta del participante, o null si es su primera. */
    public function lastOf(int $pid): ?array
    {
        $h = $this->history[$pid] ?? [];
        return $h === [] ? null : $h[count($h) - 1];
    }

    /** Generador reproducible propio de este grupo y ronda. */
    public function prng(string $label): Prng
    {
        return Prng::derive($this->seed, "round:{$this->roundNo}:group:{$this->groupKey}:$label");
    }
}
