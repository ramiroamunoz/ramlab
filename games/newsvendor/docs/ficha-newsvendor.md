| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Decisiones Gerenciales (problema del canillita) |
| Categoría | F. Comportamiento organizacional y negociación |
| Tipo | Experimento clásico documentado (parámetros de Schweitzer y Cachon, 2000) |
| Familia mecánica | F2. Decisión individual repetida |
| Participantes | 1 por partida |
| Modalidades | Individual |
| Duración estimada | 15 a 20 minutos (10 rondas) |
| Complejidad | 2 de 4 |
| Tipo de interacción | Individual, repetida con retroalimentación |

## Descripción

El gerente decide cuántas unidades pedir de un producto perecedero antes de conocer la demanda, que es un número al azar entre 1 y 300. Cada unidad se vende a 12; el costo es 3 con margen alto y 9 con margen bajo. Lo que sobra se pierde y la demanda no atendida, también. Después de cada ronda se informa la demanda, las ventas y el beneficio.

## Objetivos de aprendizaje

- Calcular el pedido óptimo del problema del canillita con la razón crítica (p − c)/p.
- Reconocer el sesgo de atracción al centro y sus posibles explicaciones.
- Discutir decisiones de inventario bajo incertidumbre en la gestión real.

## Fundamento teórico

Schweitzer y Cachon (2000) usaron demanda uniforme entre 1 y 300, precio 12 y costos de 3 y 9, con 15 rondas en cada condición. Los pedidos óptimos son 225 (margen alto) y 75 (margen bajo), pero los participantes pidieron en promedio 176,7 y alrededor de 135: demasiado poco cuando conviene pedir mucho y demasiado cuando conviene pedir poco. Este patrón, llamado atracción al centro (pull-to-center), es compatible con anclarse en la demanda media y ajustar de forma insuficiente, y con preferir pedidos que reduzcan el error ex post entre pedido y demanda. Fue replicado muchas veces.

## Reglas implementadas

1. Demanda uniforme entera entre 1 y la demanda máxima; la misma para todos en cada ronda de la sesión (semilla y número de ronda).
2. Beneficio por ronda = precio × min(pedido, demanda) − costo × pedido; puede ser negativo.
3. Bloques de margen alto y bajo (cada uno la mitad de las rondas), con orden fijo o al azar por participante, o un solo margen.

## Variantes disponibles

Orden de los bloques, precio, costos, demanda máxima, unidad monetaria y rondas (10 por defecto).

## Agentes programados

Óptimo, atraído al centro (mitad de camino entre el óptimo y la media) y perseguidor de la demanda anterior.

## Variables registradas

`margin`, `order`, `demand`, `sales`, `optimal`, `deviation`, `toward_center`, `block_order`, `rt_ms`.

## Indicadores de resultados

Pedido medio por margen comparado con el óptimo y con las cifras publicadas, índice de atracción al centro (0 = óptimo, 1 = demanda media) y evolución por ronda.

## Preguntas para la discusión en clase

- ¿Por qué el óptimo es 225 con margen alto y no 150?
- ¿Cambió su pedido después de una ronda con mucho sobrante o con mucha demanda perdida?
- ¿En qué decisiones de su trabajo hay que comprometer cantidades antes de conocer la demanda?

## Referencias

Schweitzer, M. E., & Cachon, G. P. (2000). Decision bias in the newsvendor problem with a known demand distribution: Experimental evidence. *Management Science, 46*(3), 404–420. https://doi.org/10.1287/mnsc.46.3.404.12070
