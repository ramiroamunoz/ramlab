| Campo | Contenido |
| --- | --- |
| Nombre | Subasta Holandesa con reloj descendente (*Dutch Clock Auction*) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F8. Subastas y mercados por eventos |
| Participantes | 2 a 8 postores por subasta (4 por defecto) |
| Modalidades | Entre participantes (se completan subastas con agentes) |
| Duración estimada | 10 a 20 minutos para 5 a 8 rondas |
| Complejidad | 3 de 4 |
| Tipo de interacción | En tiempo real, por eventos |

## Descripción

Un reloj baja el precio de forma automática desde un valor alto. La primera persona que pulsa «Compro» se lleva el objeto al precio que marca el reloj en ese momento. Esperar permite comprar más barato, pero aumenta el riesgo de que otro compre antes. Es el mecanismo de las subastas de flores de los Países Bajos.

## Objetivos de aprendizaje

- Relacionar la subasta holandesa con la de primer precio, con la que es estratégicamente equivalente.
- Comparar el precio observado con el de equilibrio y con el de la subasta de primer precio.
- Discutir el papel de la impaciencia, la tensión y la presión del tiempo en las decisiones de compra.

## Fundamento teórico

En la subasta holandesa, decidir a qué precio comprar equivale a escribir una oferta en sobre cerrado, de modo que la teoría predice los mismos precios que en la subasta de primer precio (Vickrey, 1961). Los experimentos no confirman esa equivalencia: Coppinger et al. (1980) y Cox et al. (1982) encontraron precios más bajos en la holandesa que en la de primer precio, y Cox et al. (1982) discutieron modelos en los que la espera tiene una utilidad o un costo propios.

## Reglas implementadas

1. Valores privados uniformes, reproducibles con la semilla.
2. Tras unos segundos de preparación, el precio baja un paso fijo en cada intervalo del reloj, desde el valor máximo hasta el mínimo.
3. Compra quien acepta primero, al precio calculado por el servidor en el momento de recibir la decisión. Los empates exactos se sortean.
4. Si el reloj llega al mínimo sin compradores, el objeto no se vende y nadie gana ni pierde.
5. Los agentes fijan al inicio el precio al que comprarán; el motor los activa en ese instante.

## Variantes disponibles

Número de postores, rango de valores, tamaño del paso, segundos por paso y saldo inicial. Comparte módulo con la subasta inglesa.

## Agentes programados

Equilibrio (compra en mín + (N − 1)/N × (valor − mín)), impaciente (0,95 × valor), cauteloso (espera hasta el 60 % de su valor) y aleatorio.

## Variables registradas

`format`, `n_bidders`, `value`, `clock_price`, `acted_after_s`, `won`, `price`, `sold`, `efficient`, `eq_price`, `payoff`, `round`.

## Indicadores de resultados

Precio medio frente al de equilibrio, porcentaje de objetos vendidos, eficiencia, segundos hasta la compra, diagrama de precio de compra según el valor del ganador y evolución del precio por ronda.

## Preguntas para la discusión en clase

- ¿Qué sintió mientras el precio bajaba? ¿Compró antes de lo planeado?
- ¿Por qué la teoría dice que esta subasta equivale a la de primer precio?
- Si fuera el vendedor, ¿preferiría la subasta holandesa o la de primer precio?

## Referencias

Coppinger, V. M., Smith, V. L., & Titus, J. A. (1980). Incentives and behavior in English, Dutch and sealed-bid auctions. *Economic Inquiry, 18*(1), 1–22. https://doi.org/10.1111/j.1465-7295.1980.tb00556.x

Cox, J. C., Roberson, B., & Smith, V. L. (1982). Theory and behavior of single object auctions. En V. L. Smith (Ed.), *Research in experimental economics* (Vol. 2, pp. 1–43). JAI Press.

Vickrey, W. (1961). Counterspeculation, auctions, and competitive sealed tenders. *The Journal of Finance, 16*(1), 8–37. https://doi.org/10.1111/j.1540-6261.1961.tb02789.x
