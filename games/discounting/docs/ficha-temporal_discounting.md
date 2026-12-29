| Campo | Contenido |
| --- | --- |
| Nombre | Descuento Temporal (lista de precios múltiples) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F1. Decisión individual |
| Participantes | 1 por partida |
| Modalidades | Individual (cada participante responde por su cuenta) |
| Duración estimada | 5 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, lista de elecciones |

## Descripción

En once filas, la persona elige entre 100 hoy y un monto mayor dentro de 30 días (de 100 a 200). La fila en la que pasa a preferir esperar indica cuánto le cuesta postergar: cuanto más tarde cambia, más impaciente es.

## Objetivos de aprendizaje

- Calcular un factor y una tasa de descuento a partir de un punto de cambio.
- Comparar las tasas implícitas con las tasas de interés del mercado.
- Discutir decisiones de ahorro, crédito y consumo.

## Fundamento teórico

La lista de precios múltiples para tasas de descuento fue difundida en economía experimental por Coller y Williams (1999): en cada fila se compara un pago cercano con uno posterior mayor. Frederick, Loewenstein y O'Donoghue (2002) revisaron la evidencia y destacaron la enorme variación de las tasas implícitas entre estudios, que suelen superar con creces las tasas de mercado. RAM LAB estima la indiferencia en el punto medio entre la última fila en que se elige el monto cercano y la primera en que se elige esperar, y la convierte en tasa por período y en tasa anual equivalente con capitalización.

## Reglas implementadas

1. Once filas con montos posteriores de 100 % a 200 % del monto cercano.
2. Las elecciones son hipotéticas: la plataforma no puede hacer pagos diferidos.
3. Se registra la fila de cambio, el factor de indiferencia, las tasas y si las elecciones son monótonas.

## Variantes disponibles

Monto, espera en días y unidad. La publicación n.º 55 agrega una segunda lista con espera previa.

## Agentes programados

Paciente (espera desde +5 %), impaciente (desde +30 %), sesgo del presente y aleatorio.

## Variables registradas

`delay_days`, `switch_row`, `indiff_factor`, `rate_period`, `rate_annual`, `never_waits`, `consistent`, `rt_ms`.

## Indicadores de resultados

Factor de indiferencia mediano, porcentaje que nunca espera, monotonía y curva acumulada de quienes eligen esperar.

## Preguntas para la discusión en clase

- ¿Qué tasa anual implica exigir 10 % más por esperar un mes?
- ¿Por qué las elecciones hipotéticas pueden diferir de las reales?
- ¿Qué relación hay entre impaciencia y endeudamiento?

## Referencias

Coller, M., & Williams, M. B. (1999). Eliciting individual discount rates. *Experimental Economics, 2*(2), 107–127. https://doi.org/10.1023/A:1009986005690

Frederick, S., Loewenstein, G., & O'Donoghue, T. (2002). Time discounting and time preference: A critical review. *Journal of Economic Literature, 40*(2), 351–401. https://doi.org/10.1257/002205102320161311
