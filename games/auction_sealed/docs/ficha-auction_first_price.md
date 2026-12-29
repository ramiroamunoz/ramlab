| Campo | Contenido |
| --- | --- |
| Nombre | Subasta de Primer Precio en sobre cerrado (*First-Price Sealed-Bid Auction*) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F8. Subastas y mercados por eventos |
| Participantes | 2 a 10 postores por subasta (4 por defecto) |
| Modalidades | Entre participantes (se completan subastas con agentes) |
| Duración estimada | 10 a 20 minutos para 5 a 10 rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea y grupal |

## Descripción

Cada postor conoce solo lo que el objeto vale para él (su valor privado) y entrega una oferta secreta. Gana la oferta más alta y el ganador paga exactamente lo que ofreció. Para obtener ganancia hay que ofrecer menos que el propio valor, pero cuanto más se rebaja la oferta, menos probable es ganar. El juego obliga a resolver ese equilibrio entre margen y probabilidad.

## Objetivos de aprendizaje

- Comprender el concepto de valor privado y el ajuste de la oferta por debajo del valor (*bid shading*).
- Calcular la oferta de equilibrio con neutralidad al riesgo y compararla con la conducta observada.
- Discutir por qué en el laboratorio se ofrece, en promedio, más que el equilibrio y cómo se relaciona esto con la aversión al riesgo.

## Fundamento teórico

Vickrey (1961) analizó las subastas con valores privados independientes. Con N postores neutrales al riesgo y valores uniformes en [mín, máx], la oferta de equilibrio simétrico es mín + (N − 1)/N × (valor − mín): con cuatro postores, cada uno ofrece tres cuartas partes de la distancia entre el mínimo y su valor. Los estudios de laboratorio encuentran ofertas sistemáticamente superiores a esa predicción (Coppinger et al., 1980; Cox et al., 1982). Cox et al. (1982) propusieron que la aversión al riesgo explica buena parte de esa sobreoferta, aunque la interpretación sigue en discusión (Kagel, 1995).

## Reglas implementadas

1. Cada postor recibe un valor entero sorteado de manera uniforme entre el mínimo y el máximo configurados; los valores son reproducibles con la semilla del experimento.
2. Los postores entregan una oferta entera entre 0 y el valor máximo, al mismo tiempo.
3. Gana la oferta más alta; si hay empate, se sortea el ganador entre los empatados.
4. El ganador recibe saldo + valor − su oferta; los demás reciben el saldo.

## Variantes disponibles

Número de postores, rango de valores, saldo inicial por ronda (para cubrir pérdidas) e información posterior (solo precio o todas las ofertas). La misma ficha técnica comparte módulo con la subasta de segundo precio. La subasta de oferta sellada del catálogo (n.º 25) corresponde a este mismo mecanismo.

## Agentes programados

Equilibrio con neutralidad al riesgo, ofrece su valor, sobreoferta (0,85 × valor) y aleatorio.

## Variables registradas

`format`, `n_bidders`, `value`, `bid`, `bid_value_ratio`, `eq_bid`, `won`, `price`, `efficient`, `revenue`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Cociente oferta/valor, porcentaje de ofertas superiores al valor, eficiencia de la asignación, ingreso medio del subastador, diagrama de dispersión oferta-valor con la recta de equilibrio y evolución por ronda.

## Preguntas para la discusión en clase

- ¿Cómo decidió cuánto rebajar su oferta?
- ¿Por qué el equilibrio depende del número de competidores?
- ¿Qué subastas reales funcionan con esta regla (licitaciones públicas, compras de bienes raíces)?

## Referencias

Coppinger, V. M., Smith, V. L., & Titus, J. A. (1980). Incentives and behavior in English, Dutch and sealed-bid auctions. *Economic Inquiry, 18*(1), 1–22. https://doi.org/10.1111/j.1465-7295.1980.tb00556.x

Cox, J. C., Roberson, B., & Smith, V. L. (1982). Theory and behavior of single object auctions. En V. L. Smith (Ed.), *Research in experimental economics* (Vol. 2, pp. 1–43). JAI Press.

Kagel, J. H. (1995). Auctions: A survey of experimental research. En J. H. Kagel & A. E. Roth (Eds.), *The handbook of experimental economics* (pp. 501–585). Princeton University Press.

Vickrey, W. (1961). Counterspeculation, auctions, and competitive sealed tenders. *The Journal of Finance, 16*(1), 8–37. https://doi.org/10.1111/j.1540-6261.1961.tb02789.x
