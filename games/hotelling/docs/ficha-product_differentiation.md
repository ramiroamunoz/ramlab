| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Diferenciación de Productos (localización de Hotelling) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F9. Competencia oligopólica multirronda |
| Participantes | 2 a 6 empresas por mercado |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 10 a 20 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, repetida |

## Descripción

Los gustos de los consumidores se reparten de forma pareja en una línea de 0 a 100. Cada empresa elige dónde ubicar su producto, con el precio fijo, y cada consumidor compra a la más cercana. Con dos empresas, a cada una le conviene acercarse al centro para quitarle clientes a la otra, y ambas terminan juntas en 50: es el principio de diferenciación mínima. La línea puede leerse como una calle, un rango de precios o de atributos de producto, o un espectro político.

## Objetivos de aprendizaje

- Representar el posicionamiento de productos como una elección de localización.
- Encontrar la mejor respuesta y el equilibrio con dos y con cuatro empresas.
- Discutir por qué el resultado de equilibrio no es el mejor para los consumidores.

## Fundamento teórico

Hotelling (1929) mostró que dos vendedores en una línea tienden a ubicarse juntos en el centro, y extendió la idea a la semejanza de productos y a las plataformas de los partidos políticos. Con precios fijos, el único equilibrio con dos empresas es (50, 50); con cuatro, las empresas forman dos parejas en 25 y 75. Ese resultado depende de que el precio no compita: d'Aspremont, Gabszewicz y Thisse (1979) mostraron que, cuando las empresas también eligen precios, el principio de diferenciación mínima deja de valer en el modelo original.

Brown-Kruse, Cronshaw y Schenk (1993) estudiaron duopolios que eligen ubicación a la vez, con demanda elástica y un final incierto: observaron resultados competitivos y colusivos, y la comunicación no vinculante llevó a la colusión. Huck, Müller y Vriend (2002) estudiaron el juego de cuatro empresas con demanda inelástica, como el implementado aquí, y encontraron tres agrupamientos: cerca de cada una de las dos ubicaciones de equilibrio y en el punto medio.

## Reglas implementadas

1. Cada empresa elige una ubicación entera entre 0 y 100.
2. Cada consumidor (distribución uniforme continua) compra a la empresa más cercana; las empresas en el mismo punto se reparten su tramo en partes iguales.
3. Ganancia: participación de mercado × número de consumidores × ganancia por consumidor.
4. Al final de la ronda se muestra la participación propia y, si se configura, la ubicación de cada empresa en un esquema de la línea.

## Variantes disponibles

Número de empresas, número de consumidores, ganancia por consumidor e información posterior. La demanda es inelástica (todos los consumidores compran).

## Agentes programados

Centro, mejor respuesta a la ronda anterior, disperso (reparto del mercado en partes iguales) y aleatorio.

## Variables registradas

`location`, `dist_center`, `share_pct`, `market_spread`, `mean_travel`, `group_size`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Distancia media al centro, proporción de ubicaciones entre 40 y 60, separación entre las empresas de los extremos, recorrido medio de los consumidores y distribución de las ubicaciones.

## Preguntas para la discusión en clase

- ¿Por qué dos empresas terminan en el mismo punto aunque eso no sea lo mejor para los consumidores?
- ¿Qué cambia con cuatro empresas?
- ¿En qué mercados o campañas observa esta tendencia, y cuándo la frenaría la competencia en precios?

## Referencias

Brown-Kruse, J., Cronshaw, M. B., & Schenk, D. J. (1993). Theory and experiments on spatial competition. *Economic Inquiry, 31*(1), 139–165. https://doi.org/10.1111/j.1465-7295.1993.tb00872.x

d'Aspremont, C., Gabszewicz, J. J., & Thisse, J.-F. (1979). On Hotelling's «Stability in competition». *Econometrica, 47*(5), 1145–1150.

Hotelling, H. (1929). Stability in competition. *The Economic Journal, 39*(153), 41–57. https://doi.org/10.2307/2224214

Huck, S., Müller, W., & Vriend, N. J. (2002). The East End, the West End, and King's Cross: On clustering in the four-player Hotelling game. *Economic Inquiry, 40*(2), 231–240.

## Uso como Posicionamiento Competitivo (E-86)

Este juego cubre también el ítem E-86 del catálogo. La elección de una ubicación sobre la línea de Hotelling es una representación directa del posicionamiento: cada empresa elige qué lugar ocupar en la mente de un mercado distribuido a lo largo de un atributo. La discusión puede orientarse a la tensión entre ubicarse cerca del competidor para disputar el centro del mercado o alejarse para reducir la competencia en precios.
