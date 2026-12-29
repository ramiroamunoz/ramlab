| Campo | Contenido |
| --- | --- |
| Nombre | Exceso de Confianza: sobreestimación, sobreubicación y sobreprecisión (*Overconfidence*) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado (adaptación con preguntas propias) |
| Familia mecánica | F2. Tarea individual |
| Participantes | 1 (se compara con el resto de la sesión en el informe) |
| Modalidades | Individual |
| Duración estimada | 10 a 15 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, en tres pasos |

## Descripción

La persona da intervalos de confianza del 90 % para diez cantidades conocidas, responde un cuestionario de diez preguntas de cuatro opciones y, antes de ver su resultado, estima cuántas respondió bien y cuántas respondió bien el participante promedio. Con esos datos se separan tres formas distintas de exceso de confianza.

## Objetivos de aprendizaje

- Distinguir sobreestimación, sobreubicación y sobreprecisión, que suelen confundirse bajo el nombre de exceso de confianza.
- Experimentar la falta de calibración de los propios intervalos de confianza.
- Discutir las consecuencias del exceso de confianza en pronósticos, presupuestos, inversiones y decisiones de mercado.

## Fundamento teórico

Moore y Healy (2008) mostraron que la literatura llamaba exceso de confianza a tres fenómenos diferentes: creer que el propio desempeño es mejor de lo que es (sobreestimación), creerse mejor que los demás (sobreubicación) y estar demasiado seguro de la exactitud de las propias creencias (sobreprecisión). Los tres no se mueven juntos. En tareas difíciles las personas sobreestiman su puntaje pero se creen peores que los demás; en tareas fáciles subestiman su puntaje pero se creen mejores que el promedio. La sobreprecisión resultó la forma más persistente. La medición clásica de la sobreprecisión es el paradigma de Alpert y Raiffa (1982): cuando se piden intervalos del 90 %, la proporción que contiene el valor verdadero queda muy por debajo de ese 90 %, porque los intervalos son demasiado estrechos.

## Reglas implementadas

1. Intervalos (opcional): diez cantidades con un valor verdadero conocido; la persona escribe un límite inferior y uno superior para cada una. Un intervalo acierta si contiene el valor verdadero.
2. Cuestionario (opcional): diez preguntas de cuatro opciones, la mitad de baja dificultad y la mitad de dificultad mayor. Las preguntas son propias de RAM LAB.
3. Estimaciones: tras el cuestionario y antes de conocer el resultado, la persona estima su puntaje (entero de 0 a 10) y el puntaje medio de los demás (0 a 10, con un decimal).
4. Sobreestimación individual = puntaje estimado − puntaje real. Sobreubicación (en el informe, siguiendo a Moore y Healy, 2008) = (puntaje propio estimado − puntaje estimado de los demás) − (puntaje propio real − puntaje real medio de los demás participantes de la sesión).
5. No hay pago por desempeño. El pago registrado es el puntaje del cuestionario, solo con fines de registro.

## Variantes disponibles

Cada tarea se puede activar o desactivar. Las preguntas son fijas para que los resultados sean comparables entre sesiones.

## Agentes programados

Confiado (intervalos de ±10 % de su estimación, alrededor de 60 % de aciertos y dos aciertos más de los reales en su estimación), calibrado (intervalos de ±50 % y estimaciones sin sesgo) y aleatorio. Las reglas son propias de RAM LAB y sirven para probar la sesión; no deben mezclarse con datos de personas.

## Variables registradas

`hits`, `hit_rate`, `median_width`, `score`, `est_own`, `est_others`, `overestimation`, `placement_belief`, `payoff`, `rt_ms`.

## Indicadores de resultados

Porcentaje de intervalos que contienen el valor verdadero (frente al 90 % esperado), puntaje real medio, sobreestimación y sobreubicación medias, y el puntaje estimado según el puntaje real.

## Preguntas para la discusión en clase

- ¿Cuántos de sus intervalos contuvieron el valor verdadero? ¿Qué habría tenido que hacer para llegar a nueve?
- ¿Por qué alguien puede subestimar su puntaje y, al mismo tiempo, creerse mejor que el promedio?
- ¿Dónde aparece la sobreprecisión en el trabajo de un gerente de marketing: pronósticos de ventas, plazos de lanzamiento, estimaciones de demanda?

## Referencias

Alpert, M., & Raiffa, H. (1982). A progress report on the training of probability assessors. En D. Kahneman, P. Slovic, & A. Tversky (Eds.), *Judgment under uncertainty: Heuristics and biases* (pp. 294–305). Cambridge University Press. https://doi.org/10.1017/CBO9780511809477.022

Moore, D. A., & Healy, P. J. (2008). The trouble with overconfidence. *Psychological Review, 115*(2), 502–517. https://doi.org/10.1037/0033-295X.115.2.502
