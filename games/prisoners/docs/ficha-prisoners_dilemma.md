| Campo | Contenido |
| --- | --- |
| Nombre | Dilema del Prisionero (*Prisoner's Dilemma*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F4. Matriz simultánea |
| Participantes | 2 por grupo |
| Modalidades | Entre participantes · Individual contra agente |
| Duración estimada | 10 a 20 minutos según el número de rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, de una ronda o repetida |

## Descripción

Dos personas eligen al mismo tiempo entre cooperar y no cooperar. Sea cual sea la elección del otro, no cooperar paga más individualmente (T > R y P > S); sin embargo, si ambos cooperan obtienen R, más que el P que reciben si ninguno coopera. El juego es el modelo canónico del conflicto entre interés individual y colectivo.

## Objetivos de aprendizaje

- Identificar una estrategia dominante y un equilibrio ineficiente.
- Comparar la conducta en juegos de una ronda, repetidos con final conocido y de duración indefinida.
- Analizar estrategias condicionales como ojo por ojo y gatillo, y el papel de la reciprocidad.

## Fundamento teórico

El dilema fue estudiado experimentalmente de forma sistemática por Rapoport y Chammah (1965). Axelrod (1984) mostró, mediante torneos de estrategias, el buen desempeño de reglas recíprocas y sencillas como ojo por ojo. Con un final conocido, la inducción hacia atrás predice no cooperar en todas las rondas. Cuando el juego continúa con una probabilidad δ tras cada ronda, la cooperación puede sostenerse como equilibrio si δ es suficientemente alta. Dal Bó (2005) encontró que esta «sombra del futuro» reduce de forma significativa la conducta oportunista, y Dal Bó y Fréchette (2011) mostraron que la cooperación aumenta con la experiencia solo cuando cooperar es parte de un equilibrio y además resulta lo bastante atractivo frente al riesgo de ser explotado.

## Reglas implementadas

1. Matriz configurable con T > R > P > S y 2R > T + S; el sistema rechaza matrices que no cumplen el dilema.
2. Elección simultánea; nadie ve la decisión del otro antes de que ambos decidan.
3. Duración conocida o indefinida. En la indefinida, después de cada ronda se sortea, con probabilidad δ, si hay otra; el sorteo es común para toda la sesión y el número máximo de rondas actúa como tope.

## Variantes disponibles

- Etiquetas neutrales (Opción A / B) o explícitas (Cooperar / No cooperar).
- Pareja fija, extraños o extraños perfectos.
- Historial visible de rondas anteriores.

## Agentes programados

Ojo por ojo, siempre coopera, nunca coopera, gatillo y aleatorio.

## Variables registradas

`action`, `partner_action`, `outcome_type` (CC, CD, DC, DD), `payoff`, `horizon`, `delta`, `round`, `rt_ms`.

## Indicadores de resultados

Tasa de cooperación global y por ronda, proporción de cooperación mutua y distribución de los resultados de las parejas.

## Preguntas para la discusión en clase

- ¿Por qué no cooperar es dominante y aun así muchas personas cooperan?
- ¿Cambió la cooperación cuando no se sabía cuándo terminaba el juego?
- ¿Qué situaciones de negocios (precios, publicidad, carteles) tienen esta estructura?

## Referencias

Axelrod, R. (1984). *The evolution of cooperation*. Basic Books.

Dal Bó, P. (2005). Cooperation under the shadow of the future: Experimental evidence from infinitely repeated games. *American Economic Review, 95*(5), 1591–1604. https://doi.org/10.1257/000282805775014434

Dal Bó, P., & Fréchette, G. R. (2011). The evolution of cooperation in infinitely repeated games: Experimental evidence. *American Economic Review, 101*(1), 411–429. https://doi.org/10.1257/aer.101.1.411

Rapoport, A., & Chammah, A. M. (1965). *Prisoner's dilemma: A study in conflict and cooperation*. University of Michigan Press.
