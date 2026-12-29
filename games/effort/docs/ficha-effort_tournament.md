| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Esfuerzo y Recompensa (torneo por desempeño relativo) |
| Categoría | F. Comportamiento organizacional y negociación (también F-113, evaluación del desempeño) |
| Tipo | Experimento clásico documentado (con tarea real en lugar de esfuerzo elegido) |
| Familia mecánica | F2. Tarea con competencia en parejas |
| Participantes | 2 por grupo |
| Modalidades | Entre participantes · Individual contra agente |
| Duración estimada | 5 a 10 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, en parejas |

## Descripción

Dos personas cuentan ceros en tablas durante el mismo tiempo. Quien resuelve más recibe el premio mayor y quien resuelve menos, el menor; un empate se sortea. El pago depende solo del orden, no de cuánto se resolvió: es la lógica de los ascensos y de la evaluación del desempeño relativa.

## Objetivos de aprendizaje

- Explicar la teoría de torneos y la diferencia entre premiar el rango y premiar el resultado.
- Relacionar la diferencia entre premios con el esfuerzo.
- Discutir ventajas y riesgos de la evaluación del desempeño relativa (comparación forzada, sabotaje, desaliento).

## Fundamento teórico

Lazear y Rosen (1981) mostraron que un esquema que paga según el orden de llegada puede generar los mismos incentivos que un pago por pieza, y que el esfuerzo depende de la diferencia entre el premio del ganador y el del perdedor. Bull, Schotter y Weigelt (1987) lo llevaron al laboratorio con esfuerzo elegido (un número costoso): el esfuerzo medio en los torneos se acercó a la predicción, pero con mucha más variación entre parejas que con pago por pieza. RAM LAB usa una tarea real (contar ceros) en lugar del esfuerzo elegido, por lo que no hay una predicción numérica de equilibrio.

## Reglas implementadas

1. Se forman parejas; ambas personas trabajan al mismo tiempo con tablas distintas generadas con la semilla.
2. Gana quien resuelve más tablas correctas; el empate se sortea.
3. Cada persona ve su resultado, el del rival y su pago.

## Variantes disponibles

Duración, premio del ganador y del perdedor, rondas y emparejamiento. En modalidad individual, el rival es un agente con rendimiento medio, alto o bajo.

## Agentes programados

Rendimiento medio (8 a 12 tablas), alto (13 a 17) y bajo (4 a 7).

## Variables registradas

`scheme`, `score`, `attempted`, `errors`, `rival_score`, `won`, `duration`, `late`, `rt_ms`.

## Indicadores de resultados

Tablas correctas medias y su distribución.

## Preguntas para la discusión en clase

- ¿Se esforzó más por ganar que por el pago en sí?
- ¿Qué pasa con el esfuerzo si el rival es claramente mejor?
- ¿Qué riesgos tiene evaluar al personal solo por comparación con sus pares?

## Referencias

Bull, C., Schotter, A., & Weigelt, K. (1987). Tournaments and piece rates: An experimental study. *Journal of Political Economy, 95*(1), 1–33. https://doi.org/10.1086/261439

Lazear, E. P., & Rosen, S. (1981). Rank-order tournaments as optimum labor contracts. *Journal of Political Economy, 89*(5), 841–864.
