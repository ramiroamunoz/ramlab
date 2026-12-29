| Campo | Contenido |
| --- | --- |
| Nombre | Efecto de Arrastre: el mercado cultural artificial (*Bandwagon Effect*, MusicLab) |
| Categoría | C. Psicología económica y sesgos cognitivos (también E-94, recomendaciones sociales) |
| Tipo | Experimento clásico documentado (adaptación con ideas en lugar de canciones) |
| Familia mecánica | F4. Simultáneo en grupo con información acumulada |
| Participantes | 2 a 50 por mundo (10 por defecto) |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 8 a 12 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Decisiones simultáneas que se van sumando en cada mundo |

## Descripción

Cada grupo es un «mundo» que evoluciona por separado. Sus integrantes leen 16 ideas de emprendimiento y apoyan las que prefieren. En la condición de influencia social, cada persona ve cuántas personas de su mundo ya apoyaron cada idea. En la condición independiente no ve esa información. Al comparar mundos se observa cuánto del éxito depende de la calidad de cada idea y cuánto del arrastre de quienes eligieron antes.

## Objetivos de aprendizaje

- Comprender el efecto de arrastre y la ventaja acumulativa en mercados de productos culturales y de novedades.
- Medir la desigualdad del éxito con el coeficiente de Gini y su impredecibilidad entre mundos paralelos.
- Discutir el peso de los rankings, los «más vendidos» y los contadores de popularidad en la decisión de compra.

## Fundamento teórico

Salganik, Dodds y Watts (2006) crearon un mercado de música en línea en el que 14.341 participantes escucharon y descargaron canciones desconocidas, con o sin información de lo que habían descargado otros. Los participantes con influencia social se repartieron al azar en ocho mundos independientes. En cada mundo, las descargas visibles eran solo las de ese mundo. Mostrar la popularidad aumentó la desigualdad del éxito y también su impredecibilidad: las mejores canciones rara vez fracasaban y las peores rara vez triunfaban, pero cualquier otro resultado era posible. El efecto fue mayor cuando las canciones se mostraban ordenadas por número de descargas (experimento 2) que cuando aparecían en una cuadrícula al azar con el contador visible (experimento 1). Salganik y Watts (2009) obtuvieron resultados similares en una réplica con otra población.

## Reglas implementadas

1. Un mundo es un grupo del motor, de 2 a 50 personas. Para comparar condiciones en una misma sesión se crean dos tratamientos (con y sin influencia); el motor forma los grupos por separado dentro de cada condición.
2. Dieciséis ideas de emprendimiento de redacción propia reemplazan a las canciones. La persona abre las descripciones que quiera y apoya entre 1 y 3 ideas (máximo configurable).
3. Con influencia social, los apoyos acumulados del mundo se ven y se actualizan mientras se elige. Pueden mostrarse ordenados por apoyos (experimento 2, por defecto) o en orden al azar (experimento 1). Sin influencia, el orden es al azar para cada persona.
4. El orden de llegada y la idea líder al momento de decidir se registran en el servidor.
5. Desigualdad: G = Σi Σj |mi − mj| / (2S), con mi como cuota de apoyos de cada idea y S = 16. Impredecibilidad: para cada idea, la diferencia absoluta media de su cuota entre pares de mundos de la misma condición, promediada entre ideas.
6. Adaptación declarada: en el original las personas llegaban de a una, a lo largo de semanas. En clase muchas personas eligen a la vez, por lo que quienes deciden primero ven pocos apoyos. Conviene usar mundos de al menos 8 personas y, si es posible, escalonar el ingreso.

## Agentes programados

Seguidor (combina un atractivo latente propio de cada idea con los apoyos visibles) e independiente (solo el atractivo latente). En la modalidad individual, los agentes completan el mundo y deciden antes que la persona.

## Variables registradas

`influence`, `world`, `arrival`, `supports`, `n_supported`, `n_opened`, `chose_leader`, `leader_count`, `rt_ms`.

## Indicadores de resultados

Gini medio por condición, impredecibilidad entre mundos con influencia, porcentaje que apoya a la idea líder y cuota de cada idea en cada mundo.

## Preguntas para la discusión en clase

- ¿La idea más apoyada en su mundo fue también la más apoyada en los otros? ¿Qué dice eso sobre la «calidad»?
- ¿Por qué ordenar por popularidad amplifica el efecto?
- ¿Qué implicaciones tiene para el lanzamiento de un producto nuevo y para las plataformas que muestran rankings?

## Referencias

Salganik, M. J., Dodds, P. S., & Watts, D. J. (2006). Experimental study of inequality and unpredictability in an artificial cultural market. *Science, 311*(5762), 854–856. https://doi.org/10.1126/science.1121066

Salganik, M. J., & Watts, D. J. (2009). Web-based experiments for the study of collective social dynamics in cultural markets. *Topics in Cognitive Science, 1*(3), 439–468. https://doi.org/10.1111/j.1756-8765.2009.01030.x
