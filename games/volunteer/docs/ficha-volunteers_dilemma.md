| Campo | Contenido |
| --- | --- |
| Nombre | Dilema del Voluntario (*Volunteer's Dilemma*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F5. Bien colectivo binario |
| Participantes | 2 a 10 por grupo (3 por defecto) |
| Modalidades | Entre participantes (se completan grupos con agentes) |
| Duración estimada | 10 a 15 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea y grupal |

## Descripción

Un bien beneficia a todo el grupo si al menos una persona asume un costo para producirlo. Cada integrante prefiere que otro sea el voluntario, pero si todos esperan a los demás, nadie actúa y todos pierden.

## Objetivos de aprendizaje

- Analizar un dilema social en el que basta un único aporte.
- Calcular y discutir el equilibrio simétrico en estrategias mixtas.
- Relacionar el juego con la difusión de responsabilidad y el efecto espectador.

## Fundamento teórico

Diekmann (1985) formalizó el dilema: si el bien vale U para cada integrante y el voluntario paga K < U, en el equilibrio simétrico cada uno se ofrece con probabilidad 1 − (K/U)^(1/(N−1)). Esa probabilidad disminuye con el tamaño del grupo y, en ese equilibrio, también la probabilidad de que alguien se ofrezca. El resultado ofrece una explicación de teoría de juegos para la difusión de responsabilidad observada por Darley y Latané (1968): ante una emergencia, la probabilidad de que una persona ayude disminuye cuando cree que hay otros testigos.

## Reglas implementadas

1. Cada integrante decide en secreto si se ofrece.
2. Si al menos uno se ofrece, todos reciben U y cada voluntario paga K. Si nadie se ofrece, todos reciben 0.
3. Se informa el número de voluntarios, sin identificarlos.

## Variantes disponibles

Tamaño del grupo, beneficio U y costo K. Pendiente para fases posteriores: costos asimétricos.

## Agentes programados

Equilibrio mixto, siempre voluntario, nunca voluntario y aleatorio.

## Variables registradas

`volunteered`, `provided`, `n_volunteers`, `group_n`, `eq_volunteer_prob`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Porcentaje que se ofrece, porcentaje de grupos con el bien producido, comparación con la predicción del equilibrio mixto y evolución por ronda.

## Preguntas para la discusión en clase

- ¿Qué pensó que harían los demás?
- ¿Se ofrecería más o menos en un grupo de 10 personas? ¿Qué predice la teoría?
- ¿Qué situaciones cotidianas (reportar un problema, ayudar en una emergencia) tienen esta estructura?

## Referencias

Darley, J. M., & Latané, B. (1968). Bystander intervention in emergencies: Diffusion of responsibility. *Journal of Personality and Social Psychology, 8*(4), 377–383. https://doi.org/10.1037/h0025589

Diekmann, A. (1985). Volunteer's dilemma. *Journal of Conflict Resolution, 29*(4), 605–610. https://doi.org/10.1177/0022002785029004003

## Uso como Difusión de Responsabilidad (D-64)

Este mismo juego cubre el ítem D-64 del catálogo. La difusión de responsabilidad, descrita por Darley y Latané (1968) en situaciones de emergencia, tiene en el dilema del voluntario su versión estratégica: cuanto más grande es el grupo, menor es la probabilidad individual de ofrecerse como voluntario. Para trabajarla en clase conviene comparar sesiones con grupos de distinto tamaño (por ejemplo, 2 y 6). La referencia de Darley y Latané (1968) figura en la lista anterior.
