| Campo | Contenido |
| --- | --- |
| Nombre | Preferencia Intertemporal (sesgo del presente) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F1. Decisión individual |
| Participantes | 1 por partida |
| Modalidades | Individual (cada participante responde por su cuenta) |
| Duración estimada | 5 a 10 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Individual, dos listas de elecciones |

## Descripción

La persona responde dos listas con la misma espera de 30 días entre fechas. En la primera, el monto cercano es hoy; en la segunda, ambos montos se desplazan seis meses hacia el futuro. Con descuento exponencial, la fila de cambio debería ser la misma. Exigir más para esperar cuando la espera empieza hoy revela sesgo del presente.

## Objetivos de aprendizaje

- Distinguir descuento exponencial de descuento cuasihiperbólico.
- Identificar inconsistencias temporales en las propias elecciones.
- Relacionar el sesgo del presente con la procrastinación, el ahorro y el crédito de consumo.

## Fundamento teórico

Frederick, Loewenstein y O'Donoghue (2002) documentan que las tasas de descuento implícitas suelen bajar a medida que el horizonte se aleja, una anomalía respecto del modelo de utilidad descontada. Meier y Sprenger (2010) midieron el sesgo del presente con listas de precios múltiples incentivadas en un estudio de campo y encontraron que las personas con sesgo del presente tenían más deuda en tarjetas de crédito. El diseño de RAM LAB sigue esa lógica de dos listas con espera previa, con montos y plazos propios.

## Reglas implementadas

1. Dos listas de once filas con los mismos montos; la segunda empieza dentro de la espera previa configurada (seis meses por defecto).
2. Elecciones hipotéticas.
3. Sesgo del presente: la primera fila en que elige esperar es posterior en la lista que empieza hoy. Sesgo hacia el futuro: lo contrario. Una lista sin ninguna elección de esperar se cuenta como la más impaciente.

## Variantes disponibles

Monto, espera en días, espera previa en meses y unidad.

## Agentes programados

Paciente, impaciente, sesgo del presente (20 % desde hoy, 5 % con espera previa) y aleatorio.

## Variables registradas

`switch_row`, `indiff_factor`, `rate_period`, `rate_annual`, `switch_row_future`, `indiff_factor_future`, `present_biased`, `future_biased`, `consistent`, `rt_ms`.

## Indicadores de resultados

Porcentajes con sesgo del presente y hacia el futuro, factores de indiferencia de cada lista y curvas acumuladas comparadas.

## Preguntas para la discusión en clase

- ¿Por qué esperar un mes parece más costoso hoy que dentro de seis meses?
- ¿Qué herramientas de compromiso ayudan a corregir el sesgo del presente?
- ¿Cómo se diseña un plan de ahorro teniendo en cuenta este sesgo?

## Referencias

Frederick, S., Loewenstein, G., & O'Donoghue, T. (2002). Time discounting and time preference: A critical review. *Journal of Economic Literature, 40*(2), 351–401. https://doi.org/10.1257/002205102320161311

Meier, S., & Sprenger, C. (2010). Present-biased preferences and credit card borrowing. *American Economic Journal: Applied Economics, 2*(1), 193–210. https://doi.org/10.1257/app.2.1.193
