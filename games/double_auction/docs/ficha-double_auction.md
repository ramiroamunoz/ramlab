| Campo | Contenido |
| --- | --- |
| Nombre | Doble Subasta Continua: oferta y demanda (*Continuous Double Auction*) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F8. Subastas y mercados por eventos |
| Participantes | De 2 a toda la sala en un mercado; los roles se alternan entre comprador y vendedor |
| Modalidades | Entre participantes (se completan mercados con operadores programados) |
| Duración estimada | 20 a 40 minutos para 3 a 5 períodos |
| Complejidad | 4 de 4 |
| Tipo de interacción | En tiempo real, por eventos, con libro de órdenes |

## Descripción

Compradores y vendedores negocian en un mercado abierto. Cada comprador conoce el valor que tienen para él sus unidades; cada vendedor, el costo de las suyas. Durante un período de tiempo, todos pueden publicar ofertas de compra y de venta, y cualquiera puede aceptar la mejor oferta del otro lado. Nadie conoce la oferta ni la demanda del mercado; aun así, los precios suelen acercarse con rapidez al equilibrio competitivo.

## Objetivos de aprendizaje

- Construir las curvas de oferta y demanda a partir de valores y costos individuales.
- Observar la convergencia de precios y cantidades hacia el equilibrio competitivo con información privada y dispersa.
- Medir la eficiencia del mercado (excedente obtenido sobre el excedente máximo) y discutir de dónde provienen las pérdidas de eficiencia.

## Fundamento teórico

Smith (1962) mostró en el laboratorio que una doble subasta oral con pocos participantes, que solo conocen sus propios valores o costos, converge hacia el precio y la cantidad de equilibrio competitivo, con una eficiencia cercana al máximo. Gode y Sunder (1993) encontraron que incluso operadores programados que proponen precios al azar, con la única restricción de no operar con pérdida, alcanzan eficiencias muy altas, lo que atribuye buena parte del resultado a las reglas del mercado y no solo a la racionalidad individual. Smith (1962) propuso el coeficiente α, la raíz del error cuadrático medio de los precios respecto del equilibrio expresada como porcentaje del precio de equilibrio, para medir la convergencia.

## Reglas implementadas

1. Cada comprador tiene entre 1 y 3 unidades con valores decrecientes; cada vendedor, unidades con costos crecientes. Se sortean de manera uniforme en los rangos configurados y son reproducibles con la semilla; pueden mantenerse o renovarse en cada período.
2. Regla de mejora: una nueva oferta de compra debe superar la mejor vigente y una nueva oferta de venta debe ser menor que la mejor vigente.
3. Aceptar la mejor oferta del otro lado, o publicar una que la iguale o la cruce, cierra una operación a ese precio. Tras cada operación se borran las ofertas vigentes.
4. Opcionalmente se impiden las operaciones con pérdida (comprar por encima del valor o vender por debajo del costo de la unidad siguiente).
5. Ganancia: comprador, valor − precio; vendedor, precio − costo. Las unidades no intercambiadas no generan ganancia ni pérdida.
6. El período termina al vencer el tiempo o cuando ya no quedan compradores y vendedores con unidades. Los operadores programados intervienen de a uno, a intervalos configurables, para no saturar el mercado.
7. Cada oferta y aceptación queda registrada con su hora, de modo que el libro de órdenes completo puede reconstruirse.

## Variantes disponibles

Tamaño del mercado (o toda la sala), unidades por persona, rangos de valores y costos, duración del período, renovación de valores por período, restricción de pérdidas y ritmo de los operadores programados.

## Agentes programados

Inteligencia cero con restricción presupuestaria (Gode y Sunder, 1993), margen moderado (10 %) y negociador duro (25 %).

## Variables registradas

`units`, `unit_values`, `units_traded`, `my_mean_price`, `n_orders`, `market_trades`, `market_mean_price`, `market_prices`, `eq_price_low`, `eq_price_high`, `eq_quantity`, `efficiency`, `smith_alpha`, `payoff`, `round`, además del registro completo de órdenes en la tabla de decisiones.

## Indicadores de resultados

Eficiencia, precio medio frente al rango de equilibrio, operaciones frente a la cantidad de equilibrio, coeficiente α, curvas de oferta y demanda inducidas, secuencia de precios por período y eficiencia por período.

## Preguntas para la discusión en clase

- ¿Sabía usted cuál era el precio «correcto»? ¿Cómo lo fue descubriendo?
- ¿Por qué los precios se concentran cerca del cruce de oferta y demanda si nadie conoce esas curvas?
- ¿Qué unidades no se intercambiaron y por qué? ¿Qué pérdida de eficiencia produjo eso?

## Referencias

Gode, D. K., & Sunder, S. (1993). Allocative efficiency of markets with zero-intelligence traders: Market as a partial substitute for individual rationality. *Journal of Political Economy, 101*(1), 119–137. https://doi.org/10.1086/261868

Smith, V. L. (1962). An experimental study of competitive market behavior. *Journal of Political Economy, 70*(2), 111–137. https://doi.org/10.1086/258609
