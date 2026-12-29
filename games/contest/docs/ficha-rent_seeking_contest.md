| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Conflicto Organizacional (concurso de Tullock por un premio) |
| Categoría | F. Comportamiento organizacional y negociación |
| Tipo | Experimento clásico documentado (valores propios) |
| Familia mecánica | F5. Interacción grupal simultánea |
| Participantes | 2 a 6 por grupo (4 por defecto) |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 10 a 15 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, repetida |

## Descripción

Varias áreas compiten por un premio, como un presupuesto adicional o un ascenso. Cada una decide cuánto gastar en la disputa (cabildeo, horas de preparación, recursos). La probabilidad de ganar es el gasto propio sobre el gasto total; lo gastado se pierde, gane o no.

## Objetivos de aprendizaje

- Explicar el concurso de búsqueda de rentas y la disipación de la renta.
- Calcular el gasto de equilibrio (n − 1) · V / n².
- Discutir el costo organizacional de la competencia interna por recursos.

## Fundamento teórico

Tullock (1980) formalizó la búsqueda de rentas como un concurso en el que la probabilidad de ganar es proporcional al gasto. Con n competidores neutrales al riesgo y un premio V, el equilibrio simétrico predice un gasto individual de (n − 1) · V / n², de modo que el grupo disipa una parte del premio que crece con n. Sheremeta (2013) revisó 30 experimentos con esta regla y encontró que el gasto medio fue 72 % mayor que el de equilibrio, con gran variación entre personas: algunas gastan mucho más que el equilibrio y otras casi nada. Con los valores por defecto de RAM LAB (cuatro competidores, premio 60, dotación 80), el equilibrio es 11,25 por persona.

## Reglas implementadas

1. Cada persona elige un gasto entero entre 0 y su dotación.
2. Se sortea el ganador con probabilidad proporcional al gasto; si nadie gasta, al azar.
3. Pago = dotación − gasto + premio si gana.

## Variantes disponibles

Competidores por grupo, dotación, premio, rondas y emparejamiento.

## Agentes programados

Equilibrio, agresivo (el doble del equilibrio) y aleatorio.

## Variables registradas

`bid`, `group_bids`, `win_prob`, `won`, `nash_bid`, `group_size`, `rt_ms`.

## Indicadores de resultados

Gasto medio frente al de equilibrio, sobregasto porcentual, disipación del premio y evolución por ronda.

## Preguntas para la discusión en clase

- ¿Gastó más de lo que convenía? ¿Por qué cuesta tanto no gastar?
- ¿Qué disputas internas de una organización se parecen a este juego?
- ¿Qué reglas de asignación de presupuesto reducirían el desperdicio?

## Referencias

Sheremeta, R. M. (2013). Overbidding and heterogeneous behavior in contest experiments. *Journal of Economic Surveys, 27*(3), 491–514.

Tullock, G. (1980). Efficient rent seeking. En J. M. Buchanan, R. D. Tollison, & G. Tullock (Eds.), *Toward a theory of the rent-seeking society* (pp. 97–112). Texas A&M University Press.
