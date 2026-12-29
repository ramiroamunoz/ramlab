| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Percepción de Valor (la cerveza del hotel y la del almacén) |
| Categoría | E. Marketing y comportamiento del consumidor (también E-82, disposición a pagar) |
| Tipo | Experimento clásico documentado (redacción propia, montos en bolivianos) |
| Familia mecánica | F2. Viñeta o elección con condiciones |
| Participantes | 1 por partida; se recomiendan 40 o más |
| Modalidades | Individual |
| Duración estimada | 3 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, condiciones entre sujetos |

## Descripción

La persona imagina que está en la playa y que un amigo le traerá una bebida fría. Debe decir el precio máximo que pagaría. Al azar, la bebida se compra en el bar de un hotel de lujo o en un almacén de barrio. La bebida y el lugar donde se consume son idénticos; solo cambia quién la vende.

## Objetivos de aprendizaje

- Explicar la diferencia entre utilidad de adquisición y utilidad de transacción.
- Reconocer el papel del precio de referencia en la percepción de una oferta.
- Medir la disposición a pagar con una pregunta abierta.

## Fundamento teórico

Thaler (1985) propuso que el valor de una compra combina la utilidad de adquisición (el valor del bien menos su precio) y la utilidad de transacción (el precio pagado frente a un precio de referencia que se considera justo). En su encuesta, la mediana del precio máximo por la misma cerveza fue de 2,65 dólares cuando se compraba en un hotel de lujo y de 1,50 dólares cuando se compraba en un almacén pequeño. El ambiente del lugar no se disfruta, porque la bebida se toma en la playa: lo que cambia es el precio que se considera razonable para cada vendedor.

## Reglas implementadas

1. Al azar, cada participante ve la versión del hotel o la del almacén (o se fija la condición).
2. Responde un precio máximo entre 0 y 100.000 en la moneda configurada.

## Variantes disponibles

Asignación de la condición y moneda.

## Agentes programados

Sesgado (pagaría más en el hotel), normativo (igual en ambos) y aleatorio.

## Variables registradas

`arm`, `wtp`, `rt_ms`.

## Indicadores de resultados

Mediana y media del precio máximo por condición y diferencia de medianas. Se recomienda la mediana porque las respuestas abiertas de precio suelen tener valores extremos.

## Preguntas para la discusión en clase

- ¿Por qué pagaríamos más por la misma bebida según quién la vende?
- ¿Qué precio de referencia usa usted para un café, un taxi o una entrada de cine?
- ¿Cómo administran las marcas el precio de referencia de sus productos?

## Referencias

Thaler, R. (1985). Mental accounting and consumer choice. *Marketing Science, 4*(3), 199–214. https://doi.org/10.1287/mksc.4.3.199
