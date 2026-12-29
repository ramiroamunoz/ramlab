# Fase 6 · Analítica avanzada (versión 0.6.0)

## 1. Alcance

La Fase 6 incorpora un panel de **Análisis** en cada experimento, junto al de Resultados. Cubre lo previsto en el documento de arquitectura: comparaciones entre condiciones, series por ronda, análisis longitudinal descriptivo e integración de juegos y cuestionarios. Todo el panel es descriptivo. Las pruebas de hipótesis se dejan para R, SPSS o Jamovi, donde pueden verificarse sus supuestos.

## 2. Unidad de análisis

El panel trabaja con el mismo conjunto de datos que se exporta y ofrece dos unidades:

- **Participante** (predeterminada): cada persona aporta el promedio de sus rondas. Es la unidad adecuada para comparar condiciones, porque las rondas de una misma persona no son observaciones independientes.
- **Observación**: una fila por participante y ronda. Sirve para describir lo que ocurre ronda a ronda. El panel advierte que estas filas no son independientes entre sí.

Un factor que cambia de una ronda a otra (la ronda misma o un rol rotativo) solo puede usarse con la unidad «observación». Si se intenta lo contrario, el panel lo explica en lugar de calcular una cifra sin sentido.

## 3. Vistas

| Vista | Qué muestra |
|---|---|
| Comparar grupos | n, media, desviación estándar, mínimo, cuartiles, mediana y máximo de una variable por grupo. Incluye la diferencia de medias y la d de Cohen respecto del grupo de referencia (la condición base), y un diagrama de caja. |
| Evolución por ronda | Media, desviación y error estándar por ronda y grupo. Agrega la media de la primera y de la última ronda, la pendiente lineal descriptiva (cambio medio por ronda), el cambio dentro de la persona entre la primera y la última ronda y las trayectorias individuales. |
| Tabla de contingencia | Frecuencias de dos factores con porcentajes por fila o por columna y barras apiladas. No calcula pruebas de independencia. |
| Juego y cuestionarios | Diagrama de dispersión de dos variables, r de Pearson, rho de Spearman y recta de mínimos cuadrados. Por defecto usa la unidad participante, para relacionar respuestas de cuestionario con la conducta promedio en el juego. |

Variables disponibles:

- **Resultados**: todas las variables numéricas del juego, el pago, el tiempo de respuesta, las preguntas numéricas y Likert, y un índice por cada matriz de cuestionario.
- **Factores**: condición, sesión, rol, ronda, variables categóricas del juego y preguntas de selección única o Likert con hasta 12 valores. Los niveles se rotulan con las etiquetas del cuestionario.

El índice de una matriz es el promedio de sus ítems y queda vacío si falta alguno. RAM LAB todavía no admite ítems invertidos: si una escala los tiene, recodifíquelos en R o SPSS antes de promediar.

## 4. Definiciones

Las fórmulas son las de R base, para que cualquier cifra pueda reproducirse:

- desviación estándar muestral con denominador n − 1, como `sd()`;
- cuartiles y mediana con la definición de tipo 7 de Hyndman y Fan (1996), la predeterminada de `quantile()` en R;
- d de Cohen con desviación estándar combinada (Cohen, 1988), presentada como tamaño descriptivo de la diferencia;
- Spearman como Pearson de los rangos con empates promediados, como `cor(method = "spearman")`;
- pendiente por mínimos cuadrados ordinarios, como `coef(lm(y ~ x))`.

SPSS calcula los percentiles con otra definición predeterminada, de modo que los cuartiles pueden diferir levemente de los de SPSS en muestras pequeñas. Medias, desviaciones, correlaciones y pendientes coinciden.

## 5. Reproducibilidad: el guion de R de cada vista

Cada vista muestra y permite descargar un guion de R base, sin paquetes. El guion lee `datos.csv` del paquete de análisis (Fase 5), aplica los mismos filtros de sesión y de agentes, construye la misma unidad de análisis y vuelve a calcular las cifras de la pantalla.

**Compuerta de la fase.** Toda cifra del panel de análisis se reproduce en R desde el paquete exportado.

| Verificación (tests/analytics.php) | Resultado |
|---|---|
| Definiciones estadísticas contra valores calculados en R | Coinciden |
| Seis comparaciones (por condición, por factor de cuestionario, por ronda, con y sin agrupar, por participante y por observación, con filtro de sesión) | R reproduce n, media, DE, mínimo, cuartiles, máximo, diferencia y d |
| Serie por ronda y condición, pendientes y cambio dentro de la persona | R los reproduce |
| Dos tablas de contingencia | R reproduce todas las frecuencias |
| Tres asociaciones juego–cuestionario | R reproduce n, Pearson, Spearman, intercepto y pendiente |

La tolerancia es de una millonésima relativa.

## 6. Pruebas

| Suite | Pruebas |
|---|---|
| `tests/run.php` (motor) | 64 |
| `tests/games.php` | 146 |
| `tests/markets.php` | 162 |
| `tests/social.php` | 101 |
| `tests/research.php` | 48 |
| `tests/analytics.php` (Fase 6) | 42 |

Las cuatro vistas también se verificaron en el navegador con un experimento de demostración (bienes públicos, dos condiciones, 16 personas, 4 rondas y cuestionario posterior), sin errores de JavaScript.

## 7. Límites

- El panel no ejecuta pruebas inferenciales. Para inferir con datos de varias rondas conviene usar modelos que consideren la dependencia entre observaciones (por ejemplo, modelos mixtos con participante y grupo como efectos aleatorios).
- Las trayectorias individuales muestran hasta 60 personas, y el diagrama de dispersión hasta 1000 puntos. Las tablas y estadísticos usan siempre todos los casos.

## 8. Referencias

Cohen, J. (1988). *Statistical power analysis for the behavioral sciences* (2nd ed.). Lawrence Erlbaum Associates.

Hyndman, R. J., & Fan, Y. (1996). Sample quantiles in statistical packages. *The American Statistician, 50*(4), 361–365. https://doi.org/10.1080/00031305.1996.10473566
