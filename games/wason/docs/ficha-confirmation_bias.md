| Campo | Contenido |
| --- | --- |
| Nombre | Sesgo de Confirmación (tarea 2-4-6 y tarea de selección de Wason) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F2. Tarea individual de razonamiento |
| Participantes | 1 por partida |
| Modalidades | Individual (cada participante responde por su cuenta) |
| Duración estimada | 10 a 15 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Individual, secuencial con retroalimentación |

## Descripción

En la tarea 2-4-6, la persona debe descubrir una regla sabiendo que la serie 2-4-6 la cumple. Propone series y recibe «sí» o «no». La regla es simplemente «tres números en orden creciente», pero la mayoría supone algo más específico (por ejemplo, «aumentan de 2 en 2») y prueba series que su idea predice como correctas, que siempre reciben «sí». En la tarea de selección, la persona elige qué tarjetas dar vuelta para comprobar una regla condicional; lo lógico es buscar los casos que podrían refutarla.

## Objetivos de aprendizaje

- Distinguir la búsqueda de confirmación de la búsqueda de refutación.
- Reconocer la estrategia de prueba positiva y sus límites.
- Aplicar el razonamiento a la investigación de mercados y al diagnóstico de problemas.

## Fundamento teórico

Wason (1960) creó la tarea 2-4-6 y observó que las personas rara vez intentan eliminar sus hipótesis. Wason (1968) introdujo la tarea de selección: con la regla «si hay una vocal de un lado, hay un número par del otro», la respuesta correcta es dar vuelta E y 7, pero pocas personas lo hacen y la combinación más frecuente incluye E y 4. Klayman y Ha (1987) propusieron interpretar parte de estos resultados como una estrategia general de prueba positiva, que suele ser útil pero falla cuando la hipótesis es más estrecha que la regla verdadera, como en la tarea 2-4-6.

## Reglas implementadas

1. Tarea 2-4-6: hasta el máximo configurado de series de enteros, con respuesta inmediata; la regla se anuncia una sola vez eligiendo de una lista de seis reglas en orden aleatorio.
2. Tarea de selección: tarjetas E, K, 4 y 7; se elige cualquier subconjunto no vacío.
3. Cada tarea puede activarse o desactivarse.

## Variantes disponibles

Inclusión de cada tarea y máximo de series.

## Agentes programados

Confirmador (series +2, regla +2, tarjetas E y 4), refutador (series que contradicen la hipótesis, regla correcta, E y 7) y aleatorio.

## Variables registradas

`n_tests`, `n_yes`, `n_no`, `n_plus2`, `rule_answer`, `rule_correct`, `sel_E`, `sel_K`, `sel_4`, `sel_7`, `sel_correct`, `sel_matching`, `rt_ms`.

## Indicadores de resultados

Porcentaje que anuncia la regla correcta, proporción de series con respuesta «no», distribución de reglas anunciadas, porcentaje de respuestas correctas y confirmatorias en la tarea de selección.

## Preguntas para la discusión en clase

- ¿Por qué probar 8-10-12 no ayuda a descubrir la regla?
- ¿Por qué no sirve dar vuelta la tarjeta 4?
- ¿Cómo se evita el sesgo de confirmación al validar una idea de negocio?

## Referencias

Klayman, J., & Ha, Y.-W. (1987). Confirmation, disconfirmation, and information in hypothesis testing. *Psychological Review, 94*(2), 211–228. https://doi.org/10.1037/0033-295X.94.2.211

Wason, P. C. (1960). On the failure to eliminate hypotheses in a conceptual task. *Quarterly Journal of Experimental Psychology, 12*(3), 129–140. https://doi.org/10.1080/17470216008416717

Wason, P. C. (1968). Reasoning about a rule. *Quarterly Journal of Experimental Psychology, 20*(3), 273–281. https://doi.org/10.1080/14640746808400161
