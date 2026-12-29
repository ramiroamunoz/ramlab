| Campo | Contenido |
| --- | --- |
| Nombre | Concurso de Belleza: adivinanza p-media (*p-Beauty Contest*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F6. Concurso de estimación agregada |
| Participantes | Desde 2; por defecto toda la sala en un solo grupo |
| Modalidades | Entre participantes |
| Duración estimada | 5 a 15 minutos para 1 a 4 rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea y grupal |

## Descripción

Cada participante elige un número entre 0 y 100. Gana quien más se acerque a p veces el promedio del grupo (habitualmente p = 2/3). Para acertar hay que anticipar lo que elegirán los demás, que a su vez intentan anticipar lo que elegirán los otros.

## Objetivos de aprendizaje

- Comprender la eliminación iterada de estrategias dominadas y el equilibrio de Nash.
- Identificar niveles de razonamiento estratégico (nivel 0, nivel 1, nivel 2…).
- Discutir por qué conviene responder a lo que la gente efectivamente hace y no a lo que haría un jugador perfectamente racional.

## Fundamento teórico

Keynes (1936) comparó la inversión bursátil con un concurso en el que no se trata de elegir la cara más bonita, sino la que los demás creerán más bonita. Nagel (1995) llevó la idea al laboratorio: con p < 1 el único equilibrio es que todos elijan 0, pero en la primera ronda las elecciones se concentraron alrededor de pasos de razonamiento de la forma 50·pᵏ, y la repetición acercó las elecciones al equilibrio. Ho, Camerer y Weigelt (1998) estimaron que, en la primera ronda, la mediana de pasos de razonamiento iterado es de uno o dos, y documentaron la convergencia al equilibrio con la repetición.

## Reglas implementadas

1. Cada integrante elige un entero entre 0 y el máximo (100 por defecto).
2. Objetivo = p × promedio (o mediana) de las elecciones del grupo.
3. Gana quien más se acerca al objetivo; el premio se divide en partes iguales entre los empatados; los demás reciben 0.

## Variantes disponibles

p = 1/2, 2/3 o 4/3; promedio o mediana; máximo elegible; grupos de tamaño fijo o toda la sala.

## Agentes programados

Nivel 0 (al azar), nivel 1 (p × 50), nivel 2 (p² × 50) y equilibrio (0 si p < 1; el máximo si p > 1).

## Variables registradas

`guess`, `stat_value`, `target`, `distance`, `won`, `level_k` (clasificación heurística por cercanía a máximo/2 × pᵏ), `p_value`, `group_n`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Número medio elegido, objetivo medio, distribución de las elecciones, convergencia por ronda y distribución de niveles de razonamiento.

## Preguntas para la discusión en clase

- ¿Qué número eligió y por qué? ¿Cuántos «pasos» pensó?
- Si todos fueran perfectamente racionales, ¿qué número ganaría? ¿Hubiera ganado usted eligiéndolo?
- ¿Dónde aparece este razonamiento en los mercados financieros o en la fijación de precios?

## Referencias

Ho, T.-H., Camerer, C., & Weigelt, K. (1998). Iterated dominance and iterated best response in experimental "p-beauty contests". *American Economic Review, 88*(4), 947–969.

Keynes, J. M. (1936). *The general theory of employment, interest and money*. Macmillan.

Nagel, R. (1995). Unraveling in guessing games: An experimental study. *American Economic Review, 85*(5), 1313–1326.
