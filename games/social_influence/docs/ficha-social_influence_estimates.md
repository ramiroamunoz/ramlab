| Campo | Contenido |
| --- | --- |
| Nombre | Influencia Social en Estimaciones: sabiduría de las multitudes (*Social Influence and the Wisdom of Crowds*) |
| Categoría | D. Psicología social y comportamiento colectivo |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F6. Concurso de estimación agregada |
| Participantes | De 2 a toda la sala en un mismo grupo |
| Modalidades | Entre participantes |
| Duración estimada | 10 a 15 minutos para 5 rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, repetida, con retroalimentación social |

## Descripción

El grupo estima varias veces la misma cantidad. Entre una ronda y otra, cada persona ve, según la condición, nada, el promedio del grupo o todas las estimaciones. Permite observar si las opiniones convergen, si esa convergencia mejora la precisión del grupo y qué pasa con la diversidad de opiniones.

## Objetivos de aprendizaje

- Comprender el efecto de la sabiduría de las multitudes y por qué depende de la independencia de las estimaciones.
- Distinguir precisión individual, precisión colectiva y diversidad.
- Discutir cómo la información social (encuestas, reseñas, promedios publicados) puede reducir la diversidad sin mejorar las decisiones.

## Fundamento teórico

Galton (1907) observó que la mediana de cerca de 800 estimaciones del peso de un buey se aproximaba notablemente al valor real. Ese efecto depende de que los errores individuales se compensen, lo que exige diversidad e independencia. Lorenz et al. (2011) pidieron a 144 personas que respondieran preguntas de cantidades durante cinco rondas, sin información sobre los demás, con el promedio del grupo o con todas las estimaciones. La influencia social redujo la diversidad de las respuestas sin mejorar la precisión colectiva y aumentó la confianza de los participantes: describieron así tres formas en que la influencia social puede socavar la sabiduría de las multitudes.

## Reglas implementadas

1. El docente define la pregunta, su unidad y el valor verdadero.
2. En cada ronda, todos estiman al mismo tiempo; a partir de la segunda ven su estimación anterior y, según la condición, el promedio del grupo o todas las estimaciones ordenadas.
3. Precisión por ronda: premio × máx(0, 1 − |estimación − verdad| / verdad). Para no revelar entre rondas cuán cerca se está de la verdad, la suma de todas las rondas se acredita en la última; el valor verdadero se muestra al final.
4. Errores en escala logarítmica, |ln(estimación / verdad)|, y diversidad como desviación estándar de ln(estimación), siguiendo a Lorenz et al. (2011).

## Variantes disponibles

Pregunta, unidad, valor verdadero, condición de información y premio. La pregunta por defecto (frontera entre Bolivia y Brasil) usa 3.423 km; otras fuentes dan 3.403 km, una diferencia irrelevante para la tarea.

## Agentes programados

Se acerca al promedio y firme, solo para sustituciones o pruebas.

## Variables registradas

`info`, `estimate`, `prev_estimate`, `change_pct`, `log_error`, `group_n`, `group_mean`, `group_median`, `group_geomean`, `group_sd_log`, `truth`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Mediana inicial y final frente a la verdad, diversidad en la primera y en la última ronda, error individual medio y error de la mediana por ronda.

## Preguntas para la discusión en clase

- ¿Cambió su estimación al ver las de los demás? ¿Por qué?
- ¿El grupo se acercó a la verdad o solo se puso de acuerdo?
- ¿Qué implicaciones tiene esto para las encuestas de opinión, las reseñas o las reuniones de equipo?

## Referencias

Galton, F. (1907). Vox populi. *Nature, 75*, 450–451. https://doi.org/10.1038/075450a0

Lorenz, J., Rauhut, H., Schweitzer, F., & Helbing, D. (2011). How social influence can undermine the wisdom of crowd effect. *Proceedings of the National Academy of Sciences, 108*(22), 9020–9025. https://doi.org/10.1073/pnas.1008636108
