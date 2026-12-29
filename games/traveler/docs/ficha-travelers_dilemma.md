| Campo | Contenido |
| --- | --- |
| Nombre | Dilema del Viajero (*Traveler's Dilemma*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F1. Elección numérica simultánea |
| Participantes | 2 por grupo |
| Modalidades | Entre participantes · Individual contra agente |
| Duración estimada | 10 a 20 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, repetida |

## Descripción

Dos viajeros pierden maletas idénticas y cada uno reclama su valor sin consultar al otro. La aerolínea paga a ambos el reclamo menor, con un premio R para quien reclamó menos y una multa R para quien reclamó más. Cada uno tiene incentivos para reclamar un poco menos que el otro; razonando así hasta el final, ambos llegan al reclamo mínimo, aunque ambos ganarían mucho más reclamando alto.

## Objetivos de aprendizaje

- Aplicar la eliminación iterada de estrategias dominadas y obtener el equilibrio de Nash.
- Contrastar una predicción que no depende de R con una conducta que sí depende de R.
- Discutir los límites del razonamiento estratégico perfecto y los modelos de equilibrio con ruido.

## Fundamento teórico

Basu (1994) planteó el dilema como paradoja de la teoría de juegos: el único equilibrio de Nash es el reclamo mínimo para cualquier R mayor que 1, pero la intuición sugiere reclamos altos cuando la multa es pequeña. Capra, Goeree, Gómez y Holt (1999) lo llevaron al laboratorio con reclamos entre 80 y 200 y varios valores de R. Encontraron que, con R bajo, los reclamos se acercan al máximo, y que, con R alto, convergen hacia el mínimo. La predicción de Nash solo acierta en el segundo caso; los autores explican el efecto de R con un equilibrio logit.

## Reglas implementadas

1. Cada jugador elige un entero entre el mínimo y el máximo (por defecto, 80 y 200, como en Capra et al., 1999).
2. Si los reclamos coinciden, cada uno recibe su reclamo. Si difieren, ambos reciben el menor; quien reclamó menos suma R y quien reclamó más resta R.
3. R debe ser al menos 2 y no superar el reclamo mínimo, para que haya dilema y ningún pago sea negativo.

## Variantes disponibles

Rango de reclamos y valor de R. Para reproducir el efecto central, conviene comparar dos experimentos o dos condiciones con R bajo (por ejemplo, 5 o 10) y R alto (por ejemplo, 50 u 80).

## Agentes programados

Rebaja al anterior (reclama una unidad menos que su pareja en la ronda previa), equilibrio de Nash (mínimo), reclamo máximo y aleatorio.

## Variables registradas

`claim`, `other_claim`, `lower`, `at_min`, `reward`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Reclamo medio, porcentaje que reclama el mínimo, distribución de los reclamos y evolución por ronda.

## Preguntas para la discusión en clase

- ¿Qué reclamo hizo y por qué no eligió el mínimo?
- ¿Cómo cambiaría su decisión si R fuera 80?
- ¿Qué nos dice este juego sobre usar el equilibrio de Nash para predecir conducta real?

## Referencias

Basu, K. (1994). The traveler's dilemma: Paradoxes of rationality in game theory. *American Economic Review, 84*(2), 391–395.

Capra, C. M., Goeree, J. K., Gomez, R., & Holt, C. A. (1999). Anomalous behavior in a traveler's dilemma? *American Economic Review, 89*(3), 678–690. https://doi.org/10.1257/aer.89.3.678
