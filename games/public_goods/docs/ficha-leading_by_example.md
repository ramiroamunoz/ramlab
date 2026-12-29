| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Liderazgo (liderar con el ejemplo en bienes públicos) |
| Categoría | D. Psicología social y comportamiento colectivo (también F-105) |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F5. Contribución grupal |
| Participantes | 3 a 8 por grupo |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 15 a 25 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Secuencial: primero el líder, luego el resto en simultáneo |

## Descripción

Es el juego de bienes públicos con un líder: una persona del grupo aporta primero y los demás ven su aporte antes de decidir. El juego permite observar si el ejemplo del líder arrastra a los seguidores y si estos aportan menos que el líder.

## Objetivos de aprendizaje

- Describir el liderazgo por ejemplo como mecanismo para sostener la cooperación.
- Medir la relación entre el aporte del líder y el de los seguidores.
- Discutir los límites del ejemplo cuando los seguidores aportan sistemáticamente menos.

## Fundamento teórico

Güth, Levati, Sutter y van der Heijden (2007) compararon grupos con y sin líder en un juego de bienes públicos repetido. La presencia de un líder que aporta primero aumentó las contribuciones; los seguidores tendieron a imitar al líder, aunque por debajo de su aporte. No hubo diferencias significativas entre un líder fijo y uno rotativo. RAM LAB implementa el tratamiento básico de líder fijo, sin la facultad de excluir que los autores estudiaron en otra condición.

## Reglas implementadas

1. Al formar el grupo se designa un líder.
2. El líder decide su aporte; los demás lo ven y luego deciden en simultáneo.
3. El pago es el de bienes públicos lineal: lo que se conserva más la parte que corresponde del fondo multiplicado.

## Variantes disponibles

Tamaño del grupo, dotación, multiplicador, rondas, información de retroalimentación y emparejamiento. El castigo está desactivado en esta publicación.

## Agentes programados

Condicional (como seguidor, iguala el aporte del líder), aprovechador, aporte total y aleatorio.

## Variables registradas

`contribution`, `contribution_pct`, `is_leader`, `leader_contribution`, `group_total`, `others_avg`, `group_size`, `mpcr`, `rt_ms`.

## Indicadores de resultados

Aporte medio de líderes y seguidores, y diagrama de dispersión del aporte de cada seguidor frente al del líder.

## Preguntas para la discusión en clase

- ¿Los seguidores igualaron, superaron o quedaron por debajo del líder?
- ¿Qué pasa con el grupo cuando el líder aporta poco?
- ¿Qué tiene que hacer un líder para que su ejemplo funcione?

## Referencias

Güth, W., Levati, M. V., Sutter, M., & van der Heijden, E. (2007). Leading by example with and without exclusion power in voluntary contribution experiments. *Journal of Public Economics, 91*(5–6), 1023–1042. https://doi.org/10.1016/j.jpubeco.2006.10.007
