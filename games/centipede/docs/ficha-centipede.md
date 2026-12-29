| Campo | Contenido |
| --- | --- |
| Nombre | Juego del Ciempiés (*Centipede Game*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F3. Diádico secuencial de varias etapas |
| Participantes | 2 por grupo |
| Modalidades | Entre participantes · Individual contra agente |
| Duración estimada | 5 a 15 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Secuencial (turno a turno) o simultánea (método de estrategia) |

## Descripción

Dos jugadores se turnan frente a dos pilas de dinero. Quien tiene el turno puede tomar la pila mayor, lo que termina el juego, o pasar, lo que duplica ambas pilas y cede el turno. Pasar beneficia a ambos a largo plazo, pero en cada turno tomar parece lo más seguro.

## Objetivos de aprendizaje

- Aplicar la inducción hacia atrás y obtener el equilibrio perfecto en subjuegos.
- Contrastar esa predicción con la conducta observada.
- Discutir el papel de las creencias sobre la racionalidad del otro, la reputación y el altruismo.

## Fundamento teórico

Rosenthal (1981) presentó el juego para mostrar los límites de la inducción hacia atrás: el razonamiento hacia atrás desde el último turno lleva a tomar en el primero, aunque ambos ganarían más pasando. McKelvey y Palfrey (1992) lo estudiaron en el laboratorio con pilas que se duplican y encontraron que muy pocas partidas terminaron en el primer turno; explicaron los datos con un modelo en el que una pequeña fracción de jugadores es altruista y los demás lo anticipan.

## Reglas implementadas

1. En el turno k decide el Jugador 1 si k es impar y el Jugador 2 si es par.
2. Quien toma recibe la pila mayor; el otro, la menor. Cada pase multiplica ambas pilas.
3. Si nadie toma, al final la pila mayor va a quien tendría el turno siguiente.
4. Con 4 turnos y pilas iniciales 40 y 10, los pagos coinciden, en centavos, con los del juego de cuatro movimientos de McKelvey y Palfrey (0,40/0,10 hasta 6,40/1,60 dólares).
5. Método de estrategia: cada jugador indica de antemano en cuál de sus turnos tomaría (o nunca); el juego termina en el primero de esos turnos (Selten, 1967).

## Variantes disponibles

4 o 6 turnos, pilas iniciales, multiplicador (2 a 4) y forma de decidir.

## Agentes programados

Toma tarde (toma en su último turno), inducción hacia atrás (toma en su primer turno), siempre pasa y aleatorio.

## Variables registradas

`end_node`, `passes`, `taken`, `i_took`, `planned_take`, `nodes`, `payoff`, `role`, `round`, `rt_ms`.

## Indicadores de resultados

Distribución del turno de término, porcentaje que toma en el primer turno, turno medio de término y evolución por ronda.

## Preguntas para la discusión en clase

- ¿En qué turno tomó usted o su pareja? ¿Por qué no en el primero?
- ¿Qué habría pasado si ambos hubieran razonado hacia atrás?
- ¿Qué relación tiene el juego con la confianza en relaciones comerciales de varias etapas?

## Referencias

McKelvey, R. D., & Palfrey, T. R. (1992). An experimental study of the centipede game. *Econometrica, 60*(4), 803–836. https://doi.org/10.2307/2951567

Rosenthal, R. W. (1981). Games of perfect information, predatory pricing and the chain-store paradox. *Journal of Economic Theory, 25*(1), 92–100. https://doi.org/10.1016/0022-0531(81)90018-1

Selten, R. (1967). Die Strategiemethode zur Erforschung des eingeschränkt rationalen Verhaltens im Rahmen eines Oligopolexperimentes. En H. Sauermann (Ed.), *Beiträge zur experimentellen Wirtschaftsforschung* (pp. 136–168). J. C. B. Mohr.
