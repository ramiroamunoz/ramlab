| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Cooperación Intergrupal (dilema del prisionero intergrupal) |
| Categoría | D. Psicología social y comportamiento colectivo |
| Tipo | Experimento clásico documentado (versión lineal con valores propios) |
| Familia mecánica | F5. Contribución grupal |
| Participantes | 6 por grupo (dos equipos de 3) o 3 en el control de un solo equipo |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 10 a 20 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, de una ronda o repetida |

## Descripción

Dos equipos compiten. Cada integrante decide si aporta a su equipo, lo que le cuesta su dotación. Cada aporte beneficia a todos los compañeros y perjudica, en la misma medida, a cada integrante del otro equipo. Individualmente conviene no aportar; para el equipo conviene que todos aporten; y si aportan todos en ambos equipos, todos terminan peor que si nadie aporta. Una condición de control elimina el equipo rival.

## Objetivos de aprendizaje

- Explicar cómo un conflicto entre grupos puede aumentar la cooperación dentro de cada grupo.
- Identificar el costo colectivo de esa cooperación cuando los dos grupos compiten.
- Comparar el dilema dentro de un grupo con el mismo dilema inserto en una competencia.

## Fundamento teórico

Bornstein y Ben-Yossef (1994) compararon un dilema del prisionero intergrupal con un dilema de un solo grupo que tenía la misma estructura de incentivos dentro del grupo. En la jugada única, la cooperación fue mayor en el dilema intergrupal, aunque allí cooperar era colectivamente ineficiente. RAM LAB implementa una versión lineal con valores propios (no los del artículo) que cumple las tres propiedades del dilema intergrupal: no aportar es dominante (k < E), el equipo gana si todos aportan (n · k > E) y la cooperación de ambos equipos se anula entre sí. El pago por ronda es base + (1 − c) · E + k · (aportantes propios − aportantes rivales); en el control, base + (1 − c) · E + k · aportantes propios.

## Reglas implementadas

1. Se forman dos equipos de n personas (o uno solo en el control).
2. Cada persona decide en simultáneo si aporta.
3. Se calcula el pago con la fórmula indicada; cada persona ve cuántos aportaron en cada equipo.

## Variantes disponibles

Estructura (dos equipos o un equipo), integrantes por equipo (2 a 5), dotación, efecto k, monto fijo, rondas y emparejamiento. La configuración valida que se cumplan las condiciones del dilema.

## Agentes programados

Condicional (aporta si la mayoría de su equipo aportó la ronda anterior), leal al equipo, individualista y aleatorio.

## Variables registradas

`structure`, `team`, `contribute`, `team_contributors`, `rival_contributors`, `team_size`, `rt_ms`.

## Indicadores de resultados

Porcentaje de aportes por estructura y por ronda.

## Preguntas para la discusión en clase

- ¿Aportó más cuando había un equipo rival? ¿Por qué?
- ¿Quién gana, en términos colectivos, cuando los dos equipos aportan?
- ¿Qué conflictos reales (empresas, partidos, áreas de una organización) tienen esta estructura?

## Referencias

Bornstein, G., & Ben-Yossef, M. (1994). Cooperation in intergroup and single-group social dilemmas. *Journal of Experimental Social Psychology, 30*(1), 52–67. https://doi.org/10.1006/jesp.1994.1003
