| Campo | Contenido |
| --- | --- |
| Nombre | Competencia Monopolística (precios con productos diferenciados) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Simulación didáctica inspirada en conceptos teóricos |
| Familia mecánica | F9. Competencia oligopólica multirronda |
| Participantes | 2 a 6 empresas por mercado |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 15 a 30 minutos |
| Complejidad | 3 de 4 |
| Tipo de interacción | Simultánea, repetida |

## Descripción

Cada empresa vende una variante propia de un producto y fija su precio. Si sube el precio pierde clientes, pero no todos, porque su producto no es idéntico al de las demás. Si las rivales suben sus precios, parte de su clientela se pasa a ella. El juego muestra que, con productos diferenciados, el precio de equilibrio queda por encima del costo y que todas las empresas ganarían más si coludieran.

## Objetivos de aprendizaje

- Relacionar la diferenciación de productos con el poder de mercado.
- Calcular el precio de equilibrio y el colusivo con una demanda lineal diferenciada.
- Discutir la diferencia entre competir en precios con productos idénticos y con productos diferenciados.

## Fundamento teórico

Chamberlin (1933) propuso la competencia monopolística para describir mercados con muchos vendedores de productos parecidos pero no idénticos. La versión implementada usa una demanda lineal del tipo estudiado por Singh y Vives (1984): las ventas de la empresa i son q_i = max(0, α − β·p_i + γ·p̄), donde p̄ es el precio promedio de las demás y 0 ≤ γ < β. El equilibrio simétrico es p* = (α + βc) / (2β − γ) y el precio colusivo es p^m = (α + (β − γ)c) / (2(β − γ)). Con los valores por defecto (α = 60, β = 2, γ = 1, c = 10), el equilibrio es 26,67 y el precio colusivo 35.

Esta es una simulación didáctica: no reproduce el protocolo de un experimento publicado en particular, sino que traslada al aula un modelo teórico estándar. El modelo de Chamberlin con entrada libre (ganancia nula a largo plazo) no se implementa; el número de empresas es fijo.

## Reglas implementadas

1. Cada empresa fija un precio entre 0 y el máximo configurado (que debe ser al menos el de equilibrio).
2. Sus ventas son α − β × su precio + γ × el precio promedio de las demás, nunca menores que cero.
3. Ganancia: (precio − costo) × ventas.
4. Al final de la ronda se informa el precio promedio del mercado, las ventas y, si se configura, el precio de cada empresa.

## Variantes disponibles

Número de empresas, parámetros de la demanda (α, β, γ), costo, precio máximo e información posterior.

## Agentes programados

Equilibrio, mejor respuesta al precio promedio de la ronda anterior, colusivo e imitador.

## Variables registradas

`choice` (precio), `market_total` (precio promedio del mercado), `market_price`, `sales`, `nash_choice`, `collusive_choice`, `is_price`, `group_size`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Precio medio por ronda frente al equilibrio y a la colusión, ventas y ganancia media.

## Preguntas para la discusión en clase

- ¿Qué pasaría con el precio si γ se acercara a β, es decir, si los productos fueran casi idénticos?
- ¿Por qué cuesta sostener el precio colusivo?
- ¿Qué estrategias de marketing buscan reducir γ?

## Referencias

Chamberlin, E. H. (1933). *The theory of monopolistic competition*. Harvard University Press.

Singh, N., & Vives, X. (1984). Price and quantity competition in a differentiated duopoly. *The RAND Journal of Economics, 15*(4), 546–554.
