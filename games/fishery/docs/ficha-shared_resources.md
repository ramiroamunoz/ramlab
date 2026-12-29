| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Recursos Compartidos (pesquería) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Simulación didáctica inspirada en conceptos teóricos |
| Familia mecánica | F5. Extracción grupal con estado dinámico |
| Participantes | 2 a 10 por grupo |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 15 a 25 minutos |
| Complejidad | 3 de 4 |
| Tipo de interacción | Simultánea, repetida con grupo fijo |

## Descripción

Un grupo comparte un recurso renovable, como un lago con peces. En cada ronda cada integrante decide cuánto extraer. Lo que queda se reproduce antes de la ronda siguiente, más rápido cuando el recurso está a media capacidad y casi nada cuando está muy lleno o casi agotado. Extraer más hoy rinde más hoy, pero reduce lo que habrá mañana para todos; si el recurso se agota, ya no se recupera.

## Objetivos de aprendizaje

- Comprender la tragedia de los comunes en su dimensión temporal: el stock como estado compartido.
- Identificar el máximo rendimiento sostenible y la diferencia entre extraer del flujo y agotar el stock.
- Discutir cuotas, vedas y otras reglas de gestión de recursos naturales.

## Fundamento teórico

Hardin (1968) describió la tragedia de los comunes: cuando cada usuario obtiene todo el beneficio de extraer más y comparte el costo con los demás, el recurso tiende a sobreexplotarse. Fischer, Irlenbusch y Sadrieh (2004) estudiaron en el laboratorio recursos renovables cuyo stock depende de la explotación anterior y de una tasa de crecimiento lenta o rápida. Encontraron que los participantes no restringían su extracción lo suficiente para alcanzar el óptimo social. Este juego toma la idea del stock renovable con crecimiento logístico, la dinámica estándar de los modelos pesqueros, pero sus parámetros son configurables y no reproducen un estudio particular. Por eso se clasifica como simulación didáctica.

## Reglas implementadas

1. Stock inicial igual a la capacidad K (100 por defecto).
2. Cada integrante solicita de 0 al máximo por ronda. Si la suma supera el stock, este se reparte en proporción a lo pedido.
3. El remanente R se regenera a min(K, R + g·R·(1 − R/K)). La máxima regeneración posible, g·K/4, ocurre con R = K/2.
4. Cada unidad extraída paga el precio configurado; los pagos se acumulan en todas las rondas, con el mismo grupo.

## Variantes disponibles

Tamaño del grupo, capacidad, tasa de regeneración (lenta o rápida), extracción máxima y ganancia por unidad.

## Agentes programados

Sostenible (lleva el stock hacia la mitad de la capacidad y extrae la regeneración), extractor máximo, condicional (imita el promedio de los demás) y aleatorio.

## Variables registradas

`request`, `harvest`, `stock_start`, `group_harvest`, `stock_next`, `sustainable_share`, `collapsed`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Stock medio por ronda, extracción solicitada frente a la parte sostenible y porcentaje de grupos que agotaron el recurso.

## Preguntas para la discusión en clase

- ¿En qué ronda empezó a caer el stock de su grupo y por qué?
- ¿Qué regla habría propuesto si pudieran comunicarse?
- ¿Qué recursos de su entorno funcionan así?

## Referencias

Fischer, M.-E., Irlenbusch, B., & Sadrieh, A. (2004). An intergenerational common pool resource experiment. *Journal of Environmental Economics and Management, 48*(2), 811–836. https://doi.org/10.1016/j.jeem.2003.12.002

Hardin, G. (1968). The tragedy of the commons. *Science, 162*(3859), 1243–1248. https://doi.org/10.1126/science.162.3859.1243
