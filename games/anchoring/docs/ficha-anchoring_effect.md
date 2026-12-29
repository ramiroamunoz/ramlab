| Campo | Contenido |
| --- | --- |
| Nombre | Efecto Anclaje (*Anchoring Effect*) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F2. Experimento de encuadre o manipulación |
| Participantes | Individual; se agregan las respuestas de toda la sala |
| Modalidades | Individual |
| Duración estimada | 5 a 10 minutos de respuesta y 15 de análisis |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual |

## Descripción

Antes de estimar una cantidad, cada participante responde si el valor es mayor o menor que un número de referencia, alto o bajo, asignado al azar. Aunque ese número no aporta información, las estimaciones de quienes vieron el ancla alta tienden a ser mayores que las de quienes vieron la baja.

## Objetivos de aprendizaje

- Reconocer el anclaje y ajuste como heurística de estimación.
- Calcular e interpretar el índice de anclaje.
- Relacionar el sesgo con precios de referencia, negociaciones y estimaciones de mercado.

## Fundamento teórico

Tversky y Kahneman (1974) describieron el anclaje y ajuste insuficiente: en uno de sus ejemplos, el porcentaje de países africanos en las Naciones Unidas estimado por los participantes dependía de un número obtenido con una ruleta. Jacowitz y Kahneman (1995) formalizaron el paradigma de dos pasos (pregunta comparativa y luego estimación) y propusieron el índice de anclaje: la diferencia entre las medianas de los grupos con ancla alta y baja dividida por la diferencia entre las anclas, que vale 0 sin efecto y 1 si las estimaciones siguen por completo al ancla. Ariely et al. (2003) mostraron que incluso números arbitrarios, como los últimos dígitos de un número de identificación, influyen en la disposición a pagar por productos.

## Reglas implementadas

1. El docente define hasta seis preguntas con su unidad, un ancla baja y un ancla alta.
2. A cada participante se le asigna al azar el ancla de cada pregunta (o una misma dirección para todas), con aleatorización simple y reproducible.
3. Para cada pregunta, el participante indica si el valor es mayor o menor que el ancla y escribe su estimación.
4. El informe calcula las medianas por condición y el índice de anclaje de cada pregunta.

## Variantes disponibles

Preguntas y anclas, y asignación por pregunta o por persona. Las preguntas por defecto incluyen una adaptación del ejemplo de Tversky y Kahneman (1974), dos de conocimiento general y una de precio.

## Agentes programados

Anclado y aleatorio, solo para sustituciones o pruebas.

## Variables registradas

`assignment`, `n_items`, y por cada pregunta k: `anchor_k`, `anchor_value_k`, `above_k`, `estimate_k`; además `round` y `rt_ms`.

## Indicadores de resultados

Índice de anclaje medio y por pregunta, mediana de las estimaciones con ancla baja y alta, y descriptivos por condición.

## Preguntas para la discusión en clase

- ¿Creyó que el número de referencia le daba alguna pista?
- ¿En qué situaciones de compra o negociación aparece un ancla?
- ¿Cómo podría una empresa usar —o un consumidor protegerse de— un precio de referencia?

## Referencias

Ariely, D., Loewenstein, G., & Prelec, D. (2003). "Coherent arbitrariness": Stable demand curves without stable preferences. *The Quarterly Journal of Economics, 118*(1), 73–106. https://doi.org/10.1162/00335530360535153

Jacowitz, K. E., & Kahneman, D. (1995). Measures of anchoring in estimation tasks. *Personality and Social Psychology Bulletin, 21*(11), 1161–1166. https://doi.org/10.1177/01461672952111004

Tversky, A., & Kahneman, D. (1974). Judgment under uncertainty: Heuristics and biases. *Science, 185*(4157), 1124–1131. https://doi.org/10.1126/science.185.4157.1124
