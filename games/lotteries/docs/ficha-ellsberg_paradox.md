| Campo | Contenido |
| --- | --- |
| Nombre | Paradoja de Ellsberg (aversión a la ambigüedad) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F1. Decisión individual |
| Participantes | 1 por partida |
| Modalidades | Individual (cada participante responde por su cuenta) |
| Duración estimada | 5 a 10 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Individual, elecciones binarias |

## Descripción

La persona apuesta sobre bolillas sacadas de urnas. Una urna tiene 50 rojas y 50 negras; otra tiene 100 bolillas rojas y negras en proporción desconocida. Muchas personas prefieren apostar en la urna conocida tanto si apuestan al rojo como si apuestan al negro. Ninguna creencia sobre la urna desconocida justifica ambas elecciones: si el rojo de la urna desconocida parece menos probable que 1/2, el negro debería parecer más probable.

## Objetivos de aprendizaje

- Distinguir riesgo (probabilidades conocidas) de ambigüedad (probabilidades desconocidas).
- Mostrar por qué la aversión a la ambigüedad es incompatible con una probabilidad subjetiva única.
- Discutir decisiones con información incompleta en negocios y políticas públicas.

## Fundamento teórico

Ellsberg (1961) propuso dos problemas: el de dos urnas y el de una urna con 30 bolillas rojas y 60 negras o amarillas en proporción desconocida. En el segundo, mucha gente prefiere apostar al rojo antes que al negro (I frente a II) y, a la vez, al negro o amarillo antes que al rojo o amarillo (IV frente a III), lo que viola el principio de la cosa segura de Savage. Ellsberg presentó estos patrones a partir de consultas a decisores informados, no como un experimento con una muestra controlada; por eso el informe de RAM LAB no muestra porcentajes de referencia.

## Reglas implementadas

1. Cuatro apuestas binarias: rojo en urna conocida o desconocida; negro en urna conocida o desconocida; I o II; III o IV.
2. La composición de las urnas desconocidas se sortea con la semilla del experimento y es la misma para todos los participantes.
3. Con pago activado se sortea una apuesta, se saca una bolilla y se paga el premio si gana.

## Variantes disponibles

Orden, pago real o hipotético, premio, multiplicador y monto inicial.

## Agentes programados

Valor esperado (elecciones coherentes con probabilidades 1/2 y 1/3), teoría prospectiva (prefiere siempre la opción conocida) y aleatorio.

## Variables registradas

`ell_red_known`, `ell_black_known`, `ambiguity_averse`, `ambiguity_seeking`, `ell3_red`, `ell4_black_yellow`, `ellsberg_pattern`, `paid_item`, `paid_outcome`, `payoff`, `rt_ms`.

## Indicadores de resultados

Porcentajes de aversión a la ambigüedad, de búsqueda de ambigüedad y de patrón de Ellsberg con tres colores.

## Preguntas para la discusión en clase

- ¿Qué tendría que creer alguien para preferir la urna conocida en las dos apuestas?
- ¿En qué decisiones reales enfrenta ambigüedad y no solo riesgo?
- ¿Cómo influye la transparencia de la información en la confianza de los consumidores?

## Referencias

Ellsberg, D. (1961). Risk, ambiguity, and the Savage axioms. *The Quarterly Journal of Economics, 75*(4), 643–669. https://doi.org/10.2307/1884324
