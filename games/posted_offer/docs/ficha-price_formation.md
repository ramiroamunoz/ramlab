| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Formación de Precios (mercado de precios publicados) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F9. Competencia oligopólica multirronda |
| Participantes | 2 a 6 vendedores por mercado; compradores simulados |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 15 a 30 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, repetida |

## Descripción

Es la forma en que se venden la mayoría de los productos de consumo: el vendedor fija un precio y el comprador lo toma o lo deja. Cada vendedor tiene costos crecientes y publica un precio y la cantidad máxima que vende a ese precio. Luego, compradores simulados que conocen su valoración compran primero a los precios más bajos. El juego permite comparar los precios que surgen con el precio de equilibrio competitivo y medir cuánto excedente se pierde.

## Objetivos de aprendizaje

- Construir las curvas de oferta y demanda a partir de costos y valores unitarios.
- Encontrar el precio y la cantidad de equilibrio competitivo, y el excedente máximo.
- Comparar instituciones de mercado (precios publicados frente a subasta doble).

## Fundamento teórico

Plott y Smith (1978) compararon en el laboratorio el mercado de precios publicados con el de ofertas orales. Ketcham, Smith y Williams (1984) compararon el mercado de precios publicados con la subasta doble y encontraron que, con precios publicados, los precios tienden a ser más altos y la eficiencia más baja. En RAM LAB, la subasta doble está disponible como juego aparte, de modo que ambas instituciones pueden compararse con la misma oferta y demanda.

Con los valores por defecto (tres vendedores con costos 20, 40 y 60, desplazados en 5 por vendedor, y doce unidades demandadas con valores de 100 a 20), el equilibrio competitivo es de 6 unidades a un precio entre 56 y 60, con un excedente máximo de 281. En el diseño de Ketcham et al. (1984), los vendedores publican sus precios y luego compradores humanos, en orden aleatorio, deciden cuánto comprar. En RAM LAB los compradores son simulados y revelan toda su demanda: no retienen compras para presionar los precios, por lo que el juego aísla la conducta de los vendedores.

## Reglas implementadas

1. Cada vendedor publica a la vez un precio entero y la cantidad máxima de unidades que vende a ese precio.
2. Los compradores simulados, de mayor a menor valor, compran una unidad al precio publicado más bajo con existencias, si su valor lo cubre. Los empates entre vendedores se sortean.
3. Cada vendedor vende primero sus unidades más baratas y solo paga el costo de las unidades vendidas.
4. Ganancia: suma de (precio − costo) de las unidades vendidas.
5. Al final de la ronda se informa lo vendido, el precio medio de venta y, si se configura, el precio de cada vendedor.

## Variantes disponibles

Número de vendedores, unidades por vendedor, costos (primera unidad, aumento por unidad y diferencia entre vendedores), unidades demandadas, valores máximo y mínimo, precio máximo e información posterior.

## Agentes programados

Competitivo (punto medio del equilibrio), con margen (15 por encima), rebaja (una unidad menos que el rival más barato de la ronda anterior, sin bajar de su primer costo) y aleatorio.

## Variables registradas

`price`, `qty_offered`, `units_sold`, `ce_price_low`, `ce_price_high`, `price_dev_ce`, `market_mean_price`, `market_units`, `efficiency_pct`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Precio publicado medio y precio medio de venta por ronda frente al rango de equilibrio, desvío respecto del equilibrio y eficiencia del mercado.

## Preguntas para la discusión en clase

- ¿Los precios convergen al equilibrio competitivo? ¿Desde arriba o desde abajo?
- ¿Por qué publicar precios podría favorecer a los vendedores frente a una subasta doble?
- ¿Qué pasaría con los precios si hubiera solo dos vendedores?

## Referencias

Ketcham, J., Smith, V. L., & Williams, A. W. (1984). A comparison of posted-offer and double-auction pricing institutions. *The Review of Economic Studies, 51*(4), 595–614. https://doi.org/10.2307/2297781

Plott, C. R., & Smith, V. L. (1978). An experimental examination of two exchange institutions. *The Review of Economic Studies, 45*(1), 133–153. https://doi.org/10.2307/2297090
