| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Entrada al Mercado (*Market Entry Game*) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F9. Competencia oligopólica multirronda |
| Participantes | De 3 a toda la sala en un mismo grupo |
| Modalidades | Entre participantes (se completan grupos con agentes) |
| Duración estimada | 10 a 20 minutos para 10 a 20 rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea y grupal, repetida |

## Descripción

Cada participante decide si entra a un mercado que solo puede sostener a un número limitado de empresas o si se queda fuera con un pago seguro. Entrar es rentable si entran pocos y pierde dinero si entran muchos. Nadie puede comunicarse; cada uno debe anticipar lo que harán los demás.

## Objetivos de aprendizaje

- Analizar un problema de coordinación sin comunicación con muchos equilibrios en estrategias puras.
- Comparar el número de entrantes con la capacidad del mercado, ronda a ronda.
- Discutir el exceso de entrada, el exceso de confianza y la creación de empresas.

## Fundamento teórico

Kahneman (1988) observó que, en un juego de este tipo, el número de entrantes seguía de cerca la capacidad anunciada, aunque los participantes no podían comunicarse, y describió el resultado como algo que, para un psicólogo, parecía «magia». Rapoport et al. (1998) estudiaron grupos de 20 personas con capacidades sorteadas en cada ronda y encontraron que el comportamiento agregado se ajusta muy bien al equilibrio, pese a grandes diferencias individuales. Camerer y Lovallo (1999) mostraron que, cuando el pago depende de la habilidad propia, el exceso de confianza produce entrada excesiva. Con pago seguro k y pago por entrar k + r(c − m), en equilibrio entran alrededor de c jugadores; en el equilibrio simétrico mixto cada uno entra con probabilidad (c − 1)/(N − 1).

## Reglas implementadas

1. Antes de decidir se anuncia la capacidad c, fija o sorteada entre 1 y N − 1 en cada ronda.
2. Cada participante elige en secreto entrar o quedarse fuera.
3. Quedarse fuera paga k; entrar paga k + r × (c − m), donde m es el número de entrantes.
4. Al final de la ronda se informa el número de entrantes, sin identificarlos.

## Variantes disponibles

Tamaño del grupo (o toda la sala), capacidad fija o sorteada, pago seguro k y sensibilidad r.

## Agentes programados

Equilibrio mixto, umbral (entra si la capacidad supera la mitad del grupo), siempre entra y aleatorio.

## Variables registradas

`group_n`, `capacity`, `entered`, `entrants`, `excess_entry`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Porcentaje que entra, exceso medio de entrada, correlación entre capacidad y entrantes, diagrama de entrantes según la capacidad con la recta m = c y evolución por ronda.

## Preguntas para la discusión en clase

- ¿Cómo decidió entrar o no sin saber qué harían los demás?
- ¿Por qué el grupo se acerca a la capacidad aunque las personas decidan de maneras muy distintas?
- ¿Qué relación tiene este juego con la apertura de negocios en un mismo rubro?

## Referencias

Camerer, C., & Lovallo, D. (1999). Overconfidence and excess entry: An experimental approach. *American Economic Review, 89*(1), 306–318. https://doi.org/10.1257/aer.89.1.306

Kahneman, D. (1988). Experimental economics: A psychological perspective. En R. Tietz, W. Albers & R. Selten (Eds.), *Bounded rational behavior in experimental games and markets* (pp. 11–18). Springer. https://doi.org/10.1007/978-3-642-48356-1_2

Rapoport, A., Seale, D. A., Erev, I., & Sundali, J. A. (1998). Equilibrium play in large group market entry games. *Management Science, 44*(1), 119–141. https://doi.org/10.1287/mnsc.44.1.119
