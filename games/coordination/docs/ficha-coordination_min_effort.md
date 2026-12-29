| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Coordinación de esfuerzo mínimo (*Minimum-Effort* o *Weakest-Link Game*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F4. Matriz simultánea (grupal) |
| Participantes | 2 a 16 por grupo (4 por defecto) |
| Modalidades | Entre participantes (se completan grupos con agentes) |
| Duración estimada | 15 a 20 minutos para 10 rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea y grupal |

## Descripción

Cada integrante elige un esfuerzo del 1 al 7. El pago crece con el esfuerzo mínimo del grupo y disminuye con el propio. Si todos eligen 7, todos ganan lo máximo; pero basta con que una persona elija poco para que el esfuerzo de los demás se desperdicie.

## Objetivos de aprendizaje

- Distinguir los problemas de coordinación de los dilemas sociales: aquí no hay conflicto de intereses, sino incertidumbre estratégica.
- Comprender la selección entre equilibrios múltiples (eficiencia frente a seguridad).
- Relacionar el juego con el trabajo en equipo, las cadenas de suministro y los procesos donde manda el eslabón más débil.

## Fundamento teórico

Schelling (1960) destacó la importancia de las expectativas compartidas para coordinarse. Van Huyck, Battalio y Beil (1990) mostraron que, aunque todos los perfiles simétricos son equilibrios y el de esfuerzo máximo es el más eficiente, los grupos grandes tendieron a coordinarse en el esfuerzo mínimo después de pocas rondas, mientras que las parejas lograron niveles más altos. El fenómeno ilustra la fragilidad de la coordinación cuando cada uno teme que otro elija poco.

## Reglas implementadas

1. Esfuerzos de 1 a 7.
2. Pago: a × mínimo del grupo − b × esfuerzo propio + c, con a > b > 0. Los valores por defecto (20, 10 y 60) reproducen en centavos los pagos del estudio original (0,20; 0,10 y 0,60 dólares).
3. Al final de cada ronda se informa el mínimo del grupo o, si el docente lo elige, todos los esfuerzos de forma anónima.

## Variantes disponibles

Tamaño del grupo, coeficientes de pago, información mostrada y grupos fijos o cambiantes.

## Agentes programados

Seguidor del mínimo (elige el mínimo de la ronda anterior), seguro (1), eficiente (7) y aleatorio.

## Variables registradas

`effort`, `group_min`, `above_min`, `coordinated`, `efficient`, `group_n`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Esfuerzo medio, mínimo medio del grupo, porcentaje de coordinación eficiente, evolución por ronda y distribución de los esfuerzos.

## Preguntas para la discusión en clase

- ¿Por qué el grupo no siempre llega a 7, si a todos les conviene?
- ¿Influyó el tamaño del grupo? ¿Qué pasó tras una ronda con un mínimo bajo?
- ¿Cómo puede un líder o una regla de la organización ayudar a coordinar?

## Referencias

Schelling, T. C. (1960). *The strategy of conflict*. Harvard University Press.

Van Huyck, J. B., Battalio, R. C., & Beil, R. O. (1990). Tacit coordination games, strategic uncertainty, and coordination failure. *American Economic Review, 80*(1), 234–248.

## Uso como Cooperación entre Departamentos (F-109)

Este juego cubre también el ítem F-109. Cuando el resultado de una organización depende del área más lenta (el eslabón más débil), cada departamento enfrenta exactamente esta estructura: su esfuerzo solo rinde si los demás también se esfuerzan. Para la discusión conviene presentar a los integrantes del grupo como departamentos de una misma empresa y comparar grupos de distinto tamaño, que es la variable que más influyó en los resultados de Van Huyck, Battalio y Beil (1990).
