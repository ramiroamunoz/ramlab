| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Bienes Públicos (*Public Goods Game*, mecanismo de contribución voluntaria) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F5. Contribución grupal |
| Participantes | 2 a 10 por grupo (4 por defecto) |
| Modalidades | Entre participantes (se completan grupos con agentes) |
| Duración estimada | 15 a 25 minutos para 10 rondas |
| Complejidad | 3 de 4 |
| Tipo de interacción | Simultánea y grupal, con etapa secuencial opcional de castigo |

## Descripción

Cada integrante de un grupo reparte su dotación entre una cuenta privada y un fondo común. El fondo se multiplica por un factor menor que el número de integrantes y se reparte por igual. Cada unidad aportada rinde menos de lo que cuesta a quien la aporta, pero más de lo que cuesta al grupo: no aportar es lo individualmente conveniente y aportar todo es lo socialmente óptimo.

## Objetivos de aprendizaje

- Comprender el problema del aprovechamiento gratuito (*free riding*) en la provisión de bienes públicos.
- Observar la evolución de la cooperación con la repetición y el papel de la cooperación condicional.
- Evaluar cómo el castigo entre pares sostiene normas de cooperación y cuánto cuesta.

## Fundamento teórico

El retorno marginal per cápita (MPCR = multiplicador ÷ integrantes) resume el dilema: si es menor que 1, no aportar es estrategia dominante. Isaac y Walker (1988) estudiaron el efecto del tamaño del grupo y del MPCR, y encontraron que un MPCR mayor eleva los aportes. En la literatura experimental, los aportes suelen comenzar en niveles intermedios y disminuir con la repetición; el metaanálisis de Zelmer (2003) confirma la influencia positiva del MPCR, entre otros factores.

Fehr y Gächter (2000) añadieron una etapa en la que cada integrante, tras conocer los aportes, puede reducir con costo propio las ganancias de otros. El castigo fue frecuente, se dirigió sobre todo a quienes aportaban menos y permitió sostener aportes altos, incluso con grupos que cambiaban en cada ronda. Estudios posteriores documentaron también el castigo antisocial, dirigido a quienes aportan más (Herrmann, Thöni & Gächter, 2008).

## Reglas implementadas

1. Etapa 1: cada integrante aporta cᵢ entre 0 y E. Ganancia: E − cᵢ + m·Σc/N.
2. Etapa 2 (opcional): se revelan los aportes con letras anónimas; cada integrante asigna de 0 al máximo de puntos a cada uno de los demás. Cada punto cuesta k a quien castiga y reduce en r la ganancia del castigado (por defecto 1 y 3).
3. Regla de RAM LAB: la reducción por castigo no deja la ganancia de la etapa 1 por debajo de cero; el costo de castigar se descuenta siempre.
4. El sistema rechaza multiplicadores iguales o mayores que el número de integrantes, porque eliminarían el dilema.

## Variantes disponibles

Tamaño de grupo, dotación, multiplicador, información al final de cada ronda (aportes individuales o solo el total), castigo con costo e impacto configurables, y grupos fijos o cambiantes.

## Agentes programados

Cooperador condicional (aporta el promedio que aportaron los demás en su grupo anterior y castiga a quienes aportan bastante menos que el promedio), aprovechado, cooperador incondicional y aleatorio.

## Variables registradas

`contribution`, `contribution_pct`, `group_total`, `others_avg`, `payoff_stage1`, `punish_given`, `punish_received`, `payoff`, `group_size`, `mpcr`, `punishment`, `round`, `rt_ms`.

## Indicadores de resultados

Aporte medio por ronda (la curva característica de este juego), distribución de los aportes, porcentaje de aportes nulos y totales, y castigo medio recibido.

## Preguntas para la discusión en clase

- ¿Por qué disminuyen los aportes con la repetición?
- ¿El castigo fue eficiente para el grupo, considerando lo que costó?
- ¿Qué bienes públicos de su entorno (limpieza, seguridad, información) tienen esta estructura?

## Referencias

Fehr, E., & Gächter, S. (2000). Cooperation and punishment in public goods experiments. *American Economic Review, 90*(4), 980–994. https://doi.org/10.1257/aer.90.4.980

Herrmann, B., Thöni, C., & Gächter, S. (2008). Antisocial punishment across societies. *Science, 319*(5868), 1362–1367. https://doi.org/10.1126/science.1153808

Isaac, R. M., & Walker, J. M. (1988). Group size effects in public goods provision: The voluntary contributions mechanism. *The Quarterly Journal of Economics, 103*(1), 179–199. https://doi.org/10.2307/1882648

Zelmer, J. (2003). Linear public goods experiments: A meta-analysis. *Experimental Economics, 6*(3), 299–310.

## Uso como Dilemas Sociales (G-125)

El juego de bienes públicos es el dilema social de referencia en la economía experimental y cubre también el ítem G-125: el interés individual (conservar la dotación) choca con el interés colectivo (que todos aporten). Para un recorrido más amplio por los dilemas sociales pueden combinarse en una misma sesión este juego, el dilema del prisionero, los bienes comunes y el dilema del voluntario.
