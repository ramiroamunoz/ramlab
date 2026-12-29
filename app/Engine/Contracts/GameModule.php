<?php
declare(strict_types=1);

namespace RamLab\Engine\Contracts;

use RamLab\Engine\GroupContext;
use RamLab\Engine\Prng;

/**
 * Contrato entre el motor experimental y cada juego.
 *
 * Reglas obligatorias:
 *  - El módulo no escribe en la base de datos ni lee $_POST/$_SESSION.
 *  - No usa rand(), mt_rand() ni time(): recibe Prng y la hora en el contexto.
 *  - Los pagos se expresan en la unidad del juego, con hasta dos decimales.
 *  - resolveGroup() es idempotente para un mismo contexto.
 */
interface GameModule
{
    public function key(): string;

    /** Valida y normaliza los parámetros propios del juego. @return array{0: array, 1: array<string,string>} */
    public function validateConfig(array $params): array;

    /** Tamaño del grupo que necesita el juego con estos parámetros. */
    public function groupSize(array $params): int;

    /**
     * Roles del juego en orden de "posición" dentro del grupo.
     * El motor asigna las posiciones (aleatoria, fija o rotativa) y garantiza
     * que cada grupo tenga exactamente un participante por posición.
     * @return list<string>
     */
    public function roles(array $params): array;

    /** Estado inicial del grupo al comenzar la ronda. */
    public function initGroupState(array $params, array $members): array;

    /** Acciones que faltan en este momento. @return list<array{0:int,1:string}> [participant_id, action_type] */
    public function pendingActions(GroupContext $ctx): array;

    /** Valida y normaliza una acción. @return array{0: ?array, 1: ?string} [payload normalizado, error] */
    public function validateAction(GroupContext $ctx, int $pid, string $type, array $payload): array;

    /** Aplica una acción válida y devuelve el nuevo estado del grupo. */
    public function applyAction(GroupContext $ctx, int $pid, string $type, array $payload): array;

    /** ¿El grupo ya tiene todo lo necesario para resolverse? */
    public function isGroupComplete(GroupContext $ctx): bool;

    /** Acción por defecto al vencer el plazo (política "default_action"). */
    public function defaultAction(GroupContext $ctx, int $pid, string $type): array;

    /** Resuelve el grupo. @return array{payoffs: array<int,int>, outcome: array} */
    public function resolveGroup(GroupContext $ctx): array;

    /** Lo que un participante puede ver ahora (filtrado en el servidor). */
    public function viewFor(GroupContext $ctx, int $pid, ?array $outcome = null): array;

    /** Valor numérico principal de una decisión, para análisis rápido. */
    public function decisionValue(string $type, array $payload): ?float;

    /** Variables analíticas por participante para la exportación. @return array<string,scalar|null> */
    public function analyticVariables(GroupContext $ctx, int $pid, ?array $outcome): array;

    /** Diccionario de las variables propias del juego. @return list<array{code:string,label:string,scale:string,values?:array}> */
    public function variableDictionary(): array;

    /** Estrategia de agente programado para un perfil dado. */
    public function bot(string $profileKey): BotStrategy;

    /**
     * ¿Se juega otra ronda después de la ronda $roundNo? Permite horizontes aleatorios
     * (probabilidad de continuación). El motor respeta además el máximo de rondas.
     */
    public function continues(array $params, int $roundNo, Prng $prng): bool;

    /**
     * Indicadores, gráficos y descriptivos propios del juego a partir de las filas analíticas.
     * @return array{kpis: list<array>, charts: list<array>, table: list<array>}
     */
    public function report(array $rows): array;

    /**
     * Próximo instante (Unix, con decimales) en que el grupo debe reevaluarse aunque nadie decida:
     * avance de un reloj de subasta, intervención programada de un agente o cierre de un mercado.
     * null si el grupo solo avanza con decisiones.
     */
    public function wakeAt(GroupContext $ctx): ?float;
}
