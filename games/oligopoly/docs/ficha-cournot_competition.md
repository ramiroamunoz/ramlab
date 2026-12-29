| Campo | Contenido |
| --- | --- |
| Nombre | Competencia de Cantidades (*Cournot Competition*) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F9. Competencia oligopólica multirronda |
| Participantes | 2 a 6 empresas por mercado |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 15 a 30 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, repetida |

## Descripción

Cada participante dirige una empresa que vende un producto homogéneo. En cada ronda las empresas eligen a la vez cuánto producir, y el precio de mercado cae con la producción total. A cada empresa le conviene producir más de lo que maximizaría la ganancia conjunta, pero menos de lo que produciría un mercado competitivo. El juego permite observar dónde se ubican realmente los grupos entre la colusión, el equilibrio de Cournot y la competencia perfecta, y cómo cambia ese resultado con el número de rivales.

## Objetivos de aprendizaje

- Calcular la función de mejor respuesta y el equilibrio de Cournot con demanda lineal.
- Comparar la cantidad de equilibrio con la colusiva y con la competitiva.
- Discutir por qué la colusión tácita es más difícil cuando hay más empresas.

## Fundamento teórico

El modelo de Cournot (1838) supone empresas que eligen cantidades y toman como dada la producción de sus rivales. Con demanda P = a − bQ y costo unitario c, la cantidad de equilibrio de cada una de las n empresas es (a − c) / (b(n + 1)). Huck, Normann y Oechssler (2004) usaron precisamente p = max(100 − Q, 0) y C(q) = q, y estudiaron mercados de dos a cinco empresas. Encontraron cierta colusión en los duopolios, resultados cercanos al equilibrio con tres empresas y ningún mercado colusivo con cuatro o cinco. De ahí el título de su artículo: «dos son pocos y cuatro son muchos».

## Reglas implementadas

1. Cada empresa elige una cantidad entre 0 y la producción máxima configurada (con un decimal).
2. El precio es P = max(0, a − b·Q), donde Q es la producción total del mercado.
3. Ganancia de cada empresa: (P − c) × su cantidad. Puede ser negativa si el precio cae por debajo del costo.
4. Al final de la ronda se informa la producción total, el precio y, si se configura, la cantidad de cada empresa.
5. Los valores por defecto (a = 100, b = 1, c = 1) reproducen el diseño de Huck et al. (2004): equilibrio de 33 unidades por empresa en duopolio y 19,8 con cuatro empresas.

## Variantes disponibles

Número de empresas, parámetros de la demanda y del costo, producción máxima e información al final de cada ronda. El mismo módulo ofrece la versión con líder (Stackelberg) y la de productos diferenciados.

## Agentes programados

Equilibrio (elige siempre la cantidad de Cournot), mejor respuesta a la ronda anterior, colusivo (la mitad de la cantidad de monopolio dividida entre las empresas) e imitador (copia a la empresa que más ganó).

## Variables registradas

`choice`, `market_total`, `market_price`, `sales`, `nash_choice`, `collusive_choice`, `group_size`, `is_leader`, `is_price`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Cantidad media por ronda frente al equilibrio y a la colusión, ganancia media y producción total del mercado.

## Preguntas para la discusión en clase

- ¿Por qué no se sostiene la cantidad colusiva aunque todas las empresas ganarían más con ella?
- ¿Qué cambia cuando el mercado pasa de dos a cuatro empresas?
- ¿Qué información adicional facilitaría o dificultaría la colusión?

## Referencias

Cournot, A. A. (1838). *Recherches sur les principes mathématiques de la théorie des richesses*. Hachette.

Huck, S., Normann, H.-T., & Oechssler, J. (2004). Two are few and four are many: Number effects in experimental oligopolies. *Journal of Economic Behavior & Organization, 53*(4), 435–446. https://doi.org/10.1016/j.jebo.2002.10.002
