| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Negociación Bilateral (demanda de Nash) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F1. Elección numérica simultánea |
| Participantes | 2 por grupo |
| Modalidades | Entre participantes · Individual contra agente |
| Duración estimada | 5 a 15 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Simultánea, repetida |

## Descripción

Dos personas piden, al mismo tiempo y sin comunicarse, una parte de un monto. Si lo que piden no supera el total, cada una recibe lo que pidió; si lo supera, ambas reciben su pago de desacuerdo. Pedir mucho asegura una parte grande solo si el otro pide poco.

## Objetivos de aprendizaje

- Reconocer un juego con infinitos equilibrios (todos los pares de demandas que suman el monto).
- Comprender la solución de negociación de Nash y el papel de los puntos de desacuerdo.
- Observar el reparto igualitario como punto focal.

## Fundamento teórico

Nash (1953) propuso el juego de demanda para dar un fundamento no cooperativo a su solución axiomática de negociación (Nash, 1950). Según esa solución, cada parte obtiene su pago de desacuerdo más la mitad del excedente, lo que coincide con el reparto igualitario cuando los pagos de desacuerdo son iguales. Nydegger y Owen (1974) pusieron a prueba los axiomas de Nash con treinta parejas. Encontraron que las respuestas cumplían los axiomas de simetría y de independencia de alternativas irrelevantes, pero violaban de forma sistemática el de invariancia ante transformaciones lineales de la utilidad; los autores lo atribuyen a que los participantes intentaban comparar las ganancias de uno y otro.

## Reglas implementadas

1. Cada jugador pide un múltiplo del escalón, entre 0 y el monto.
2. Si la suma no supera el monto, cada uno recibe lo que pidió y el sobrante no se reparte. Si lo supera, cada uno recibe su pago de desacuerdo.
3. Los pagos de desacuerdo pueden ser distintos para cada jugador, lo que permite estudiar el poder de negociación.

## Variantes disponibles

Monto, escalón y pagos de desacuerdo de cada jugador.

## Agentes programados

Solución de Nash, exigente (70 %), adaptativo (pide lo que dejó libre su pareja en la ronda anterior) y aleatorio.

## Variables registradas

`demand`, `demand_pct`, `other_demand`, `agreement`, `wasted`, `nash_share`, `payoff`, `role`, `round`, `rt_ms`.

## Indicadores de resultados

Demanda media, porcentaje de acuerdos, porcentaje que pide exactamente la mitad y distribución de las demandas.

## Preguntas para la discusión en clase

- ¿Por qué tantas personas piden la mitad si cualquier reparto que sume el total es un equilibrio?
- ¿Qué cambia cuando un jugador tiene un mejor pago de desacuerdo?
- ¿Qué negociaciones reales se parecen a este juego?

## Referencias

Nash, J. F. (1950). The bargaining problem. *Econometrica, 18*(2), 155–162. https://doi.org/10.2307/1907266

Nash, J. F. (1953). Two-person cooperative games. *Econometrica, 21*(1), 128–140. https://doi.org/10.2307/1906951

Nydegger, R. V., & Owen, G. (1974). Two-person bargaining: An experimental test of the Nash axioms. *International Journal of Game Theory, 3*(4), 239–249. https://doi.org/10.1007/BF01766877
