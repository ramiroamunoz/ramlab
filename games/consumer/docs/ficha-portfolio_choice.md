| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Elección de Portafolio (heurística 1/n) |
| Categoría | E. Marketing y comportamiento del consumidor |
| Tipo | Experimento clásico documentado (redacción propia, montos en bolivianos) |
| Familia mecánica | F2. Viñeta o elección con condiciones |
| Participantes | 1 por partida; se recomiendan 45 o más |
| Modalidades | Individual |
| Duración estimada | 3 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, condiciones entre sujetos |

## Descripción

La persona reparte sus aportes para la jubilación entre dos fondos. Al azar, el menú es acciones y bonos, acciones y un fondo balanceado (mitad y mitad), o bonos y un fondo balanceado. Si cada persona eligiera el nivel de riesgo que prefiere, el porcentaje total invertido en acciones no debería depender del menú.

## Objetivos de aprendizaje

- Explicar la diversificación ingenua o heurística 1/n.
- Calcular la exposición efectiva a acciones de una cartera con fondos mixtos.
- Discutir el efecto del diseño de menús en planes de ahorro y en carteras de productos.

## Fundamento teórico

Benartzi y Thaler (2001) mostraron que algunos inversionistas dividen sus aportes en partes iguales entre los fondos que se les ofrecen, y que el porcentaje invertido en acciones depende fuertemente de la proporción de fondos de acciones del plan. Lo documentaron con experimentos hipotéticos de menús de dos fondos y con datos de planes reales. RAM LAB reproduce el diseño de tres menús de dos fondos; se informa la dirección del resultado y no las cifras del artículo.

## Reglas implementadas

1. Al azar, cada participante recibe uno de los tres menús.
2. Asigna un porcentaje (de 0 a 100, de 5 en 5) al primer fondo; el resto va al segundo. El control empieza en el centro, pero no se puede enviar sin tocarlo: así el 50/50 queda registrado como una elección de la persona y no como un valor aceptado por omisión, que inflaría la heurística 1/n que el juego mide. Tocar el control sin moverlo basta para elegir 50/50.
3. Se calcula el porcentaje en acciones contando el fondo balanceado como 50 % acciones.

## Variantes disponibles

Asignación de la condición.

## Agentes programados

Sesgado (reparte 50/50), normativo (mantiene 50 % en acciones con cualquier menú) y aleatorio.

## Variables registradas

`arm`, `alloc_a`, `stock_share`, `rt_ms`.

## Indicadores de resultados

Porcentaje medio en acciones por menú, comparado con lo que predice un reparto 50/50 (50, 75 y 25 %), y porcentaje de personas que repartieron exactamente en partes iguales.

## Preguntas para la discusión en clase

- ¿Su reparto dependió de las opciones que tenía delante?
- ¿Qué pasa con la exposición al riesgo si un plan agrega más fondos de acciones?
- ¿Dónde más aparece la heurística 1/n (menús, góndolas, portafolios de marcas)?

## Referencias

Benartzi, S., & Thaler, R. H. (2001). Naive diversification strategies in defined contribution saving plans. *American Economic Review, 91*(1), 79–98. https://doi.org/10.1257/aer.91.1.79
