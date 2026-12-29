| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Incentivos Laborales (salario fijo o pago por pieza) |
| Categoría | F. Comportamiento organizacional y negociación |
| Tipo | Experimento clásico documentado (tarea real de Abeler et al., 2011; esquemas de Lazear, 2000) |
| Familia mecánica | F2. Tarea individual con condiciones |
| Participantes | 1 por partida; se recomiendan 30 o más |
| Modalidades | Individual |
| Duración estimada | 5 a 10 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, condiciones entre sujetos |

## Descripción

Cada participante cuenta los ceros de tablas de 150 dígitos durante un tiempo fijo (por defecto, dos minutos). Al azar, cobra un salario fijo o un pago por cada tabla bien contada. Como la tarea es real, el número de tablas resueltas mide el esfuerzo y permite comparar la productividad bajo cada esquema.

## Objetivos de aprendizaje

- Distinguir el efecto incentivo del pago por desempeño.
- Discutir qué otros efectos aparecen en la práctica (selección de personal, variabilidad del rendimiento).
- Relacionar el diseño del esquema de pago con la medición del desempeño.

## Fundamento teórico

Lazear (2000) estudió una empresa que pasó de pagar por hora a pagar por pieza: la productividad por trabajador aumentó en torno al 44 %, en parte porque los mismos trabajadores rindieron más y en parte porque la empresa atrajo a trabajadores más productivos; también aumentó la variabilidad del rendimiento. El experimento de aula aísla solo el efecto incentivo, porque la asignación al azar elimina la selección. La tarea de contar ceros en tablas proviene de Abeler, Falk, Goette y Huffman (2011), que la usaron como tarea real de esfuerzo en el laboratorio.

## Reglas implementadas

1. Al azar, cada participante recibe el esquema de salario fijo o el de pago por pieza.
2. Las tablas se generan con la semilla del experimento; el servidor verifica cada respuesta.
3. Una tabla cuenta solo si el número de ceros es exacto. Al terminar el tiempo se envía lo respondido.
4. El plazo por decisión debe superar la duración de la tarea en 20 segundos; las entregas tardías quedan marcadas.

## Variantes disponibles

Esquema (fijo, por pieza o al azar), duración, salario fijo, pago por tabla y rondas.

## Agentes programados

Rendimiento medio, alto y bajo (solo se usan como rivales en el torneo).

## Variables registradas

`scheme`, `score`, `attempted`, `errors`, `duration`, `late`, `rt_ms`.

## Indicadores de resultados

Tablas correctas por esquema, precisión y distribución del rendimiento.

## Preguntas para la discusión en clase

- ¿Trabajó más con pago por pieza? ¿Por qué podría no ocurrir?
- ¿Qué tareas de una organización se prestan al pago por pieza y cuáles no?
- ¿Qué efecto del caso de Lazear no puede aparecer en este experimento?

## Referencias

Abeler, J., Falk, A., Goette, L., & Huffman, D. (2011). Reference points and effort provision. *American Economic Review, 101*(2), 470–492. https://doi.org/10.1257/aer.101.2.470

Lazear, E. P. (2000). Performance pay and productivity. *American Economic Review, 90*(5), 1346–1361. https://doi.org/10.1257/aer.90.5.1346
