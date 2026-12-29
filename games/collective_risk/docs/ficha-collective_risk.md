| Campo | Contenido |
| --- | --- |
| Nombre | Cooperación Colectiva bajo Riesgo: dilema de riesgo colectivo (*Collective-Risk Social Dilemma*) |
| Categoría | D. Psicología social y comportamiento colectivo (también G, n.º 116 y 122) |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F5. Contribución o extracción grupal |
| Participantes | 2 a 10 por grupo (6 por defecto, como en el diseño original) |
| Modalidades | Entre participantes (se completan grupos con agentes) |
| Duración estimada | 15 a 20 minutos para 10 rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea y grupal, acumulativa |

## Descripción

Cada integrante empieza con una dotación y, ronda tras ronda, decide cuánto aportar a una cuenta común. Si al final la cuenta alcanza una meta, todos conservan lo que no aportaron; si no la alcanza, con una probabilidad alta todos lo pierden. Cada uno preferiría que los demás aporten, pero si el grupo no llega, el daño es para todos.

## Objetivos de aprendizaje

- Analizar dilemas sociales con umbral y riesgo, como el cambio climático o la prevención de desastres.
- Observar la dinámica de los aportes: aprovechamiento, compensación y aportes de último momento.
- Discutir cómo cambia la cooperación según la probabilidad de pérdida.

## Fundamento teórico

Milinski et al. (2008) formaron grupos de seis personas con 40 euros cada una, que durante diez rondas podían aportar 0, 2 o 4 euros a una cuenta para el clima. Si la cuenta reunía 120 euros, conservaban lo restante; si no, lo perdían con una probabilidad del 90 %, el 50 % o el 10 %, según el tratamiento. Con riesgo del 90 %, alrededor de la mitad de los grupos alcanzó la meta; con riesgos menores casi ninguno lo hizo. Los autores concluyeron que la cooperación aparece solo cuando el riesgo percibido es alto, e incluso entonces falla con frecuencia.

## Reglas implementadas

1. Dotación E, aportes posibles por ronda: 0, m/2 o m (por defecto 40, y 0, 2 o 4), sin superar lo que queda.
2. Meta: porcentaje configurable de la dotación total del grupo (por defecto 50 %, es decir, 120 con seis personas).
3. En la última ronda: si la cuenta común alcanza la meta, cada persona recibe lo que conservó; si no, con probabilidad p todos reciben 0. El sorteo es reproducible con la semilla.
4. En las rondas anteriores el pago registrado es 0. El emparejamiento es fijo y la regla de pago es la suma, porque el juego es una sola historia acumulativa.

## Variantes disponibles

Tamaño del grupo, dotación, aporte máximo, meta, probabilidad de pérdida y visibilidad de los aportes individuales. La cantidad de rondas se define en el desarrollo de la partida (10 en el diseño original).

## Agentes programados

Parte justa, aprovechado, generoso y aleatorio.

## Variables registradas

`contribution`, `my_total`, `group_total`, `target`, `risk`, `reached`, `disaster`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Porcentaje de grupos que alcanzan la meta, aporte medio frente a la parte justa, pérdidas ocurridas, evolución de la cuenta común frente al camino de la parte justa y aporte medio por ronda.

## Preguntas para la discusión en clase

- ¿Aportó su parte justa desde el principio o esperó a ver qué hacían los demás?
- ¿Cómo cambiaría su conducta si el riesgo de pérdida fuera del 10 %?
- ¿Qué tiene en común este juego con la negociación climática internacional?

## Referencias

Milinski, M., Sommerfeld, R. D., Krambeck, H.-J., Reed, F. A., & Marotzke, J. (2008). The collective-risk social dilemma and the prevention of simulated dangerous climate change. *Proceedings of the National Academy of Sciences, 105*(7), 2291–2294. https://doi.org/10.1073/pnas.0709546105
