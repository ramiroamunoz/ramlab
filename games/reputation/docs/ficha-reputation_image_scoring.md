| Campo | Contenido |
| --- | --- |
| Nombre | Reputación: puntaje de imagen y reciprocidad indirecta (*Image Scoring*) |
| Categoría | D. Psicología social y comportamiento colectivo |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F3. Diádico secuencial (con reasignación de parejas en cada ronda) |
| Participantes | De 3 a toda la sala |
| Modalidades | Entre participantes |
| Duración estimada | 15 minutos para 8 a 12 rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, repetida, con información de reputación |

## Descripción

En cada ronda, cada persona decide si ayuda a otra, asignada al azar, que nunca puede devolverle el favor directamente. Ayudar cuesta poco al donante y vale mucho para quien recibe. Antes de decidir, el donante ve la reputación del receptor: cuántas veces ayudó a otros. Si las personas ayudan más a quien tiene buena reputación, ser generoso se vuelve una inversión.

## Objetivos de aprendizaje

- Distinguir la reciprocidad directa («te ayudo porque me ayudaste») de la indirecta («ayudo a quien ayuda»).
- Analizar el papel de la reputación en la cooperación entre desconocidos.
- Relacionar el mecanismo con calificaciones de vendedores, reseñas y sistemas de reputación en plataformas.

## Fundamento teórico

Nowak y Sigmund (1998) mostraron con modelos evolutivos que la cooperación puede mantenerse sin encuentros repetidos si cada individuo tiene un puntaje de imagen visible y los demás ayudan a quienes tienen buen puntaje. Wedekind y Milinski (2000) lo pusieron a prueba con estudiantes que jugaban con seudónimos, en parejas que no se repetían: las donaciones fueron más frecuentes hacia quienes habían sido generosos antes.

## Reglas implementadas

1. En cada ronda los integrantes se ordenan al azar en un ciclo: cada uno dona a quien le sigue y recibe de quien le precede. Con tres o más integrantes, nadie dona a quien le dona en la misma ronda.
2. Ayudar cuesta c al donante y da b > c al receptor.
3. Información sobre el receptor: puntaje de imagen (veces que ayudó − veces que no ayudó), sus últimas tres decisiones o ninguna información (control).
4. Saldo inicial en la primera ronda; luego cada ronda suma b por ayuda recibida y resta c por ayuda dada.

## Variantes disponibles

Tamaño del grupo, tipo de información, beneficio, costo y saldo inicial. Con solo dos integrantes el ciclo hace que se donen entre sí; conviene usar al menos tres.

## Agentes programados

Discriminador (ayuda si el puntaje es igual o mayor que 0), siempre ayuda, nunca ayuda y aleatorio.

## Variables registradas

`info`, `gave`, `recipient_score`, `own_score`, `received`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Porcentaje de ayuda, ayuda según el puntaje del receptor (desde la segunda ronda) y ayuda por ronda.

## Preguntas para la discusión en clase

- ¿Miró el puntaje antes de decidir? ¿Por qué?
- ¿Ayudar a alguien con mal puntaje le parece justo o ingenuo?
- ¿Qué problemas tienen los sistemas de reputación reales (reseñas falsas, castigo injusto)?

## Referencias

Nowak, M. A., & Sigmund, K. (1998). Evolution of indirect reciprocity by image scoring. *Nature, 393*(6685), 573–577. https://doi.org/10.1038/31225

Wedekind, C., & Milinski, M. (2000). Cooperation through image scoring in humans. *Science, 288*(5467), 850–852. https://doi.org/10.1126/science.288.5467.850
