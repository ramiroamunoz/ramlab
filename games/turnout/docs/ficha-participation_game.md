| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Participación Ciudadana (votar o abstenerse) |
| Categoría | G. Investigación social y decisiones públicas |
| Tipo | Experimento clásico documentado (valores propios) |
| Familia mecánica | F5. Interacción grupal simultánea |
| Participantes | 2 a 12 por grupo (dos grupos de 3 por defecto) |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 10 a 15 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, repetida |

## Descripción

Dos grupos de electores apoyan opciones distintas. Votar tiene un costo; el premio llega a todo el grupo ganador, incluidas las personas que no votaron. Puede jugarse con regla de mayoría (el grupo con más votos gana todo) o con regla proporcional (cada grupo recibe el premio en proporción a sus votos).

## Objetivos de aprendizaje

- Explicar la paradoja del voto y el voto como bien público dentro del grupo.
- Comparar la participación con regla de mayoría y con regla proporcional.
- Analizar el efecto del tamaño relativo de los grupos.

## Fundamento teórico

Palfrey y Rosenthal (1983) modelaron la participación electoral como un juego estratégico entre electores de dos grupos, en el que cada uno decide si vota según la probabilidad de cambiar el resultado. Schram y Sonnemans (1996) llevaron ese juego de participación al laboratorio y distinguieron dos configuraciones: elecciones en las que el ganador se lleva todo y elecciones con representación proporcional. RAM LAB implementa ambas reglas con valores propios.

## Reglas implementadas

1. Se forman dos grupos (A y B) de tamaño configurable.
2. Cada persona decide en simultáneo si vota (paga el costo) o se abstiene.
3. Mayoría: cada integrante del grupo con más votos recibe el premio (empate por sorteo). Proporcional: cada integrante recibe el premio por la proporción de votos de su grupo (la mitad si nadie vota).

## Variantes disponibles

Tamaño de cada grupo, regla, costo de votar, premio, rondas y emparejamiento.

## Agentes programados

Adaptativo, siempre vota, nunca vota y aleatorio.

## Variables registradas

`team`, `vote`, `team_votes`, `rival_votes`, `won`, `share`, `rule`, `team_size`, `rival_size`, `rt_ms`.

## Indicadores de resultados

Participación total, por ronda y según el tamaño relativo del grupo.

## Preguntas para la discusión en clase

- ¿Por qué votó, si su voto rara vez decide el resultado?
- ¿Cambia la participación con regla proporcional? ¿Por qué?
- ¿Qué hace un grupo minoritario en este juego?

## Referencias

Palfrey, T. R., & Rosenthal, H. (1983). A strategic calculus of voting. *Public Choice, 41*(1), 7–53.

Schram, A., & Sonnemans, J. (1996). Voter turnout as a participation game: An experimental investigation. *International Journal of Game Theory, 25*(3), 385–406. https://doi.org/10.1007/BF02425263
