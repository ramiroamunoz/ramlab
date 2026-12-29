| Campo | Contenido |
| --- | --- |
| Nombre | Subasta Inglesa con reloj ascendente (*English Clock Auction*) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F8. Subastas y mercados por eventos |
| Participantes | 2 a 8 postores por subasta (4 por defecto) |
| Modalidades | Entre participantes (se completan subastas con agentes) |
| Duración estimada | 10 a 20 minutos para 5 a 8 rondas |
| Complejidad | 3 de 4 |
| Tipo de interacción | En tiempo real, por eventos |

## Descripción

Un reloj eleva el precio de forma automática. Todos empiezan como compradores activos y cada uno pulsa «Me retiro» cuando ya no está dispuesto a pagar el precio vigente. Cuando queda una sola persona, el reloj se detiene: esa persona gana y paga el precio al que se retiró el penúltimo. Es la versión de reloj, o de «botón japonés», de la subasta inglesa oral.

## Objetivos de aprendizaje

- Reconocer la estrategia dominante de permanecer activo hasta que el precio alcanza el propio valor.
- Comparar la subasta inglesa con la de segundo precio, que es estratégicamente equivalente.
- Observar cómo la información sobre los retiros de los demás afecta la conducta.

## Fundamento teórico

Con valores privados, retirarse exactamente cuando el precio llega al propio valor es una estrategia dominante; por eso gana quien tiene el valor más alto y paga, aproximadamente, el segundo valor más alto, el mismo resultado esperado que la subasta de Vickrey (Vickrey, 1961). En el laboratorio, la subasta inglesa produce precios y asignaciones muy cercanos a esa predicción, a diferencia de la de segundo precio en sobre cerrado (Coppinger et al., 1980; Kagel et al., 1987). La transparencia del reloj hace evidente la estrategia dominante.

## Reglas implementadas

1. Valores privados uniformes, reproducibles con la semilla.
2. Tras unos segundos de preparación, el precio sube un paso fijo en cada intervalo del reloj, desde el valor mínimo hasta el máximo.
3. El precio de cada retiro lo calcula el servidor con la hora de recepción; con conexiones lentas puede diferir en un paso del que se vio en pantalla.
4. Cuando queda un solo postor, gana y paga el precio del último retiro. Si los últimos se retiran en el mismo instante, se sortea entre ellos. Si el precio llega al máximo con varios activos, se sortea entre ellos y se paga el máximo.
5. Los agentes fijan al inicio el precio al que se retirarán; el motor los activa en ese instante.

## Variantes disponibles

Número de postores, rango de valores, tamaño del paso, segundos por paso, visibilidad del número de postores activos y saldo inicial. Comparte módulo con la subasta holandesa.

## Agentes programados

Equilibrio (se retira en su valor), impaciente (permanece hasta 1,1 × valor), cauteloso (se retira al 80 % de su valor) y aleatorio.

## Variables registradas

`format`, `n_bidders`, `value`, `clock_price`, `acted_after_s`, `won`, `price`, `sold`, `efficient`, `eq_price`, `payoff`, `round`.

## Indicadores de resultados

Precio medio frente al precio de equilibrio (segundo valor más alto), eficiencia, diagrama de precio de retiro según el valor y evolución del precio por ronda.

## Preguntas para la discusión en clase

- ¿Se retiró antes, en o después de su valor? ¿Por qué?
- ¿Por qué esta subasta y la de segundo precio deberían dar el mismo resultado? ¿Lo dieron?
- ¿Qué cambia cuando se ve cuántos postores siguen activos?

## Referencias

Coppinger, V. M., Smith, V. L., & Titus, J. A. (1980). Incentives and behavior in English, Dutch and sealed-bid auctions. *Economic Inquiry, 18*(1), 1–22. https://doi.org/10.1111/j.1465-7295.1980.tb00556.x

Kagel, J. H., Harstad, R. M., & Levin, D. (1987). Information impact and allocation rules in auctions with affiliated private values: A laboratory study. *Econometrica, 55*(6), 1275–1304. https://doi.org/10.2307/1913557

Vickrey, W. (1961). Counterspeculation, auctions, and competitive sealed tenders. *The Journal of Finance, 16*(1), 8–37. https://doi.org/10.1111/j.1540-6261.1961.tb02789.x
