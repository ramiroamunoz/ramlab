| Campo | Contenido |
| --- | --- |
| Nombre | Aversión a la Pérdida (loterías mixtas) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F1. Decisión individual |
| Participantes | 1 por partida |
| Modalidades | Individual (cada participante responde por su cuenta) |
| Duración estimada | 5 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, aceptar o rechazar |

## Descripción

Se ofrecen seis loterías con una moneda: cara gana 6 y sello pierde entre 2 y 7. Una persona neutral ante las pérdidas aceptaría todas las loterías con valor esperado no negativo, es decir, hasta perder 6. Quien rechaza loterías favorables, por ejemplo la de perder 4 o 5, pondera las pérdidas más que las ganancias equivalentes.

## Objetivos de aprendizaje

- Definir la aversión a la pérdida y distinguirla de la aversión al riesgo.
- Estimar un coeficiente de aversión a la pérdida a partir de elecciones.
- Discutir la asimetría entre ganancias y pérdidas en decisiones de consumo y de inversión.

## Fundamento teórico

La teoría prospectiva (Kahneman y Tversky, 1979) supone que las pérdidas pesan más que las ganancias del mismo tamaño. Gächter, Johnson y Herrmann (2022) midieron esa asimetría con esta misma tarea en 660 clientes de un fabricante de automóviles: seis loterías 50/50 con ganancia fija de 6 euros y pérdidas de 2 a 7 euros. Encontraron que el 71 % rechazaba alguna lotería con pérdidas entre 2 y 5 y, por lo tanto, mostraba aversión a la pérdida. Con utilidad lineal, aceptar una lotería con pérdida k equivale a λ ≤ 6 / k, de modo que la pérdida más alta aceptada da una cota superior de λ.

## Reglas implementadas

1. Las seis loterías se presentan en orden creciente de pérdida (puede activarse el orden aleatorio).
2. La persona acepta o rechaza cada una. Se registra la pérdida más alta aceptada, si las elecciones son monótonas y la cota 6 / pérdida.
3. Se considera aversión a la pérdida rechazar la lotería con pérdida de 5 (λ > 1,2).
4. Con pago activado se sortea una lotería; el monto inicial (10 por defecto) cubre la pérdida posible.

## Variantes disponibles

Orden, pago real o hipotético, multiplicador y monto inicial.

## Agentes programados

Valor esperado (acepta hasta perder 6), teoría prospectiva (acepta hasta perder 3, λ cercano a 2) y aleatorio.

## Variables registradas

`la_accepted`, `la_max_loss`, `la_consistent`, `la_lambda_upper`, `la_averse`, `paid_item`, `paid_outcome`, `payoff`, `rt_ms`.

## Indicadores de resultados

Porcentaje con aversión a la pérdida frente a la referencia publicada, aceptación de cada lotería y monotonía de las elecciones.

## Preguntas para la discusión en clase

- ¿Por qué rechazar una lotería de ganar 6 o perder 4, si en promedio deja ganancia?
- ¿Qué diferencia hay entre aversión al riesgo y aversión a la pérdida?
- ¿Cómo se aprovecha la aversión a la pérdida en garantías de devolución o en períodos de prueba?

## Referencias

Gächter, S., Johnson, E. J., & Herrmann, A. (2022). Individual-level loss aversion in riskless and risky choices. *Theory and Decision, 92*(3–4), 599–624. https://doi.org/10.1007/s11238-021-09839-8

Kahneman, D., & Tversky, A. (1979). Prospect theory: An analysis of decision under risk. *Econometrica, 47*(2), 263–291. https://doi.org/10.2307/1914185
