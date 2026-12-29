| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Cooperación bajo Incertidumbre (dilema del prisionero repetido con errores) |
| Categoría | D. Psicología social y comportamiento colectivo |
| Tipo | Experimento clásico documentado (parámetros de Fudenberg, Rand y Dreber, 2012) |
| Familia mecánica | F4. Matriz simultánea |
| Participantes | 2 por grupo |
| Modalidades | Entre participantes · Individual contra agente |
| Duración estimada | 15 a 25 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, repetida con horizonte aleatorio |

## Descripción

Es el dilema del prisionero repetido, con un ingrediente que cambia todo: cada decisión se ejecuta al revés con una probabilidad conocida (por defecto, 12,5 %). Quien quiso cooperar puede aparecer como no cooperador, y su compañero no sabe si fue intención o error. El juego sirve para discutir por qué la reciprocidad estricta se rompe con ruido y por qué conviene ser indulgente.

## Objetivos de aprendizaje

- Distinguir entre la intención de una acción y su resultado observado.
- Explicar por qué «ojo por ojo» genera ciclos de represalias cuando hay errores.
- Comparar estrategias indulgentes (perdonar un error aislado) con estrategias estrictas.

## Fundamento teórico

Fudenberg, Rand y Dreber (2012) estudiaron el dilema del prisionero repetido con una probabilidad de continuar de 7/8 y una probabilidad de error de 1/8 en la ejecución de cada acción. Encontraron que, con ruido, buena parte de los participantes sostiene la cooperación con estrategias indulgentes, que no castigan la primera no cooperación, y que tienden a perdonar y volver a cooperar después de un castigo. La versión por defecto de RAM LAB usa ese horizonte aleatorio (88 %) y ese error (12,5 %), con pagos de un dilema de donación: cooperar cuesta 10 y le da 40 al otro (R = 30, T = 40, P = 0, S = −10).

## Reglas implementadas

1. Cada ronda, ambos eligen cooperar o no cooperar sin ver la elección del otro.
2. Cada elección se invierte con la probabilidad de error configurada; los pagos se calculan con las acciones ejecutadas.
3. Cada persona ve su intención y lo que se ejecutó; del otro solo ve lo ejecutado.
4. Después de cada ronda, el juego continúa con la probabilidad configurada.

## Variantes disponibles

Probabilidad de error (0 a 40 %), horizonte fijo o aleatorio, pagos R, T, P y S, etiquetas y emparejamiento. Con error 0 se obtiene el dilema repetido estándar.

## Agentes programados

Ojo por ojo, ojo por dos ojos (castiga solo después de dos no cooperaciones seguidas), siempre coopera, nunca coopera, gatillo y aleatorio.

## Variables registradas

`action` (intención), `realized_action`, `partner_action`, `error`, `noise`, `outcome_type`, `horizon`, `delta`, `rt_ms`.

## Indicadores de resultados

Cooperación intencional por ronda, número de errores ocurridos y tipos de resultado.

## Preguntas para la discusión en clase

- ¿Qué hizo cuando su compañero «no cooperó»? ¿Pensó que fue un error?
- ¿Por qué perdonar puede pagar más que castigar cuando hay ruido?
- ¿Qué situaciones de la vida organizacional se parecen a este juego?

## Referencias

Fudenberg, D., Rand, D. G., & Dreber, A. (2012). Slow to anger and fast to forgive: Cooperation in an uncertain world. *American Economic Review, 102*(2), 720–749. https://doi.org/10.1257/aer.102.2.720
