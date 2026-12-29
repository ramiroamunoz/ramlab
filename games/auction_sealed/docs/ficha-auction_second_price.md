| Campo | Contenido |
| --- | --- |
| Nombre | Subasta de Segundo Precio, o de Vickrey (*Second-Price Sealed-Bid Auction*) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F8. Subastas y mercados por eventos |
| Participantes | 2 a 10 postores por subasta (4 por defecto) |
| Modalidades | Entre participantes (se completan subastas con agentes) |
| Duración estimada | 10 a 20 minutos para 5 a 10 rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea y grupal |

## Descripción

Como en la subasta de primer precio, cada postor conoce su valor privado y entrega una oferta secreta. La diferencia es que el ganador paga la segunda oferta más alta, no la suya. Con esta regla, ofrecer exactamente el propio valor es una estrategia dominante: conviene sin importar lo que hagan los demás.

## Objetivos de aprendizaje

- Identificar una estrategia dominante y entender por qué no depende de las creencias sobre los rivales.
- Comparar el comportamiento observado con la predicción teórica y discutir la sobreoferta persistente.
- Vincular el mecanismo con la revelación veraz de preferencias y con su uso en publicidad digital y en investigación de mercados.

## Fundamento teórico

Vickrey (1961) mostró que, con valores privados, la subasta de segundo precio induce a revelar el valor verdadero: ofrecer más puede hacer ganar a un precio superior al valor, y ofrecer menos puede hacer perder una subasta que convenía ganar, sin cambiar nunca el precio pagado. En el laboratorio, sin embargo, una proporción importante ofrece más que su valor y esa conducta persiste con la experiencia (Kagel et al., 1987). La subasta inglesa es estratégicamente equivalente y, con ella, la conducta se acerca mucho más a la predicción (Coppinger et al., 1980), lo que sugiere que la transparencia del mecanismo importa.

## Reglas implementadas

1. Valores enteros uniformes entre el mínimo y el máximo, reproducibles con la semilla.
2. Ofertas enteras entre 0 y el valor máximo, simultáneas y secretas.
3. Gana la oferta más alta (empates por sorteo) y paga la segunda oferta más alta.
4. Ganancia del ganador = saldo + valor − precio; puede ser negativa si ofreció más que su valor y la segunda oferta también lo supera.

## Variantes disponibles

Número de postores, rango de valores, saldo inicial e información posterior. Comparte módulo con la subasta de primer precio.

## Agentes programados

Equilibrio (ofrece su valor), ofrece su valor, sobreoferta (1,1 × valor) y aleatorio.

## Variables registradas

`format`, `n_bidders`, `value`, `bid`, `bid_value_ratio`, `eq_bid`, `won`, `price`, `efficient`, `revenue`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Porcentaje que ofrece su valor, porcentaje de sobreofertas, cociente oferta/valor, eficiencia, ingreso medio y diagrama oferta-valor con la recta «oferta = valor».

## Preguntas para la discusión en clase

- ¿Ofreció su valor? ¿Por qué sí o por qué no?
- ¿En qué casos ofrecer más que el valor le habría hecho perder?
- ¿Por qué las plataformas de publicidad en línea usaron durante años variantes de esta regla?

## Referencias

Coppinger, V. M., Smith, V. L., & Titus, J. A. (1980). Incentives and behavior in English, Dutch and sealed-bid auctions. *Economic Inquiry, 18*(1), 1–22. https://doi.org/10.1111/j.1465-7295.1980.tb00556.x

Kagel, J. H., Harstad, R. M., & Levin, D. (1987). Information impact and allocation rules in auctions with affiliated private values: A laboratory study. *Econometrica, 55*(6), 1275–1304. https://doi.org/10.2307/1913557

Vickrey, W. (1961). Counterspeculation, auctions, and competitive sealed tenders. *The Journal of Finance, 16*(1), 8–37. https://doi.org/10.1111/j.1540-6261.1961.tb02789.x
