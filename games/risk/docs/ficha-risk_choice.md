| Campo | Contenido |
| --- | --- |
| Nombre | Elección bajo Riesgo: lista de precios múltiple (*Holt-Laury lottery choice*) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F1. Elección individual bajo riesgo |
| Participantes | 1 por instancia; toda la sala en paralelo |
| Modalidades | Individual |
| Duración estimada | 5 a 8 minutos, más la discusión |
| Complejidad | 1 de 4 |
| Tipo de interacción | Decisión individual; pago por fila sorteada |

## Descripción

El participante decide diez veces entre dos loterías. La Opción A es «segura» (sus dos premios están cerca: 2,00 o 1,60) y la Opción B es «arriesgada» (3,85 o 0,10). En cada fila aumenta en un décimo la probabilidad del premio mayor de ambas opciones. Quien maximiza el valor esperado elige A en las cuatro primeras filas y B desde la quinta; elegir A en más filas indica aversión al riesgo.

## Objetivos de aprendizaje

- Distinguir entre valor esperado y utilidad esperada.
- Medir la actitud ante el riesgo con una tarea incentivada y comparar al grupo con la neutralidad.
- Reconocer respuestas incoherentes (cambios múltiples o elegir A cuando B paga más con certeza) y discutir sus causas.

## Fundamento teórico

Holt y Laury (2002) propusieron esta lista para estimar la aversión al riesgo con un procedimiento sencillo e incentivado. Encontraron que la mayoría de los participantes es aversa al riesgo y que la aversión aumenta cuando los premios se multiplican por cifras altas (sus tratamientos usaron multiplicadores de hasta 90), mientras que las elecciones hipotéticas no muestran ese aumento. El número de elecciones seguras permite ubicar a cada persona en un intervalo del coeficiente de aversión relativa al riesgo, bajo el supuesto de utilidad con aversión relativa constante.

La tarea también sirve para introducir la teoría prospectiva (Kahneman & Tversky, 1979), que explica desviaciones sistemáticas de la utilidad esperada, como el peso excesivo de probabilidades pequeñas.

## Reglas implementadas

1. Diez filas; en la fila k la probabilidad del premio mayor es k/10 en ambas opciones.
2. Premios: A = 2,00 / 1,60 y B = 3,85 / 0,10, multiplicados por el factor que elija el docente.
3. Al confirmar, el sistema sortea una fila y lanza un dado de 10 caras: premio mayor si el dado es menor o igual que el número de la fila.
4. Ambos sorteos usan el generador con semilla del experimento, por lo que son reproducibles.

## Variantes disponibles

- Multiplicador de premios (1 a 100), para replicar los tratamientos de pagos altos.
- Unidad monetaria configurable.
- Pendiente para fases posteriores: versión con pérdidas y lista de precios para el descuento temporal.

## Agentes programados

Neutral (4 elecciones seguras), averso (6), propenso (2) y aleatorio. Se usan solo para sustituir a quien no decide a tiempo.

## Variables registradas

`safe_choices`, `switch_row`, `consistent`, `crra_interval`, `choices` (secuencia completa), `paid_row`, `die`, `chosen`, `payoff`, `scale_factor`, `rt_ms`.

## Indicadores de resultados

- Promedio de elecciones seguras y porcentaje de aversos al riesgo (5 o más).
- Porcentaje de patrones coherentes.
- Distribución del número de elecciones seguras y proporción que elige A en cada fila, comparada con la predicción de neutralidad.

## Preguntas para la discusión en clase

- ¿En qué fila cambió usted de A a B? ¿Qué le hizo cambiar?
- ¿Por qué nadie debería elegir A en la fila 10?
- ¿Cambiaría su elección si los premios fueran 50 veces mayores? ¿Qué encontraron Holt y Laury al probarlo?

## Referencias

Holt, C. A., & Laury, S. K. (2002). Risk aversion and incentive effects. *American Economic Review, 92*(5), 1644–1655. https://doi.org/10.1257/000282802762024700

Kahneman, D., & Tversky, A. (1979). Prospect theory: An analysis of decision under risk. *Econometrica, 47*(2), 263–291. https://doi.org/10.2307/1914185
