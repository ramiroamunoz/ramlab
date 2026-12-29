| Campo | Contenido |
| --- | --- |
| Nombre | Conformidad Social: paradigma de Asch (*Asch Conformity Paradigm*) |
| Categoría | D. Psicología social y comportamiento colectivo |
| Tipo | Simulación didáctica de un experimento clásico (mayoría simulada; incluye explicación posterior) |
| Familia mecánica | F7. Aprendizaje social secuencial |
| Participantes | Individual; se agregan los resultados de toda la sala |
| Modalidades | Individual, con asignación al azar a condición con mayoría o de control |
| Duración estimada | 10 minutos de tarea y 20 de discusión |
| Complejidad | 2 de 4 |
| Tipo de interacción | Individual, con presión social simulada |

## Descripción

En cada ensayo, el participante ve una línea de referencia y tres líneas numeradas, y debe indicar cuál mide lo mismo. En la condición con mayoría, antes de responder ve las respuestas de varios «integrantes» que en realidad son simulados por el sistema: aciertan en los ensayos neutros y eligen todos la misma línea equivocada en los ensayos críticos. En la condición de control responde solo. Al terminar, cada participante recibe una explicación del procedimiento.

## Objetivos de aprendizaje

- Distinguir la influencia normativa (querer encajar) de la informacional (creer que el grupo sabe más).
- Medir la conformidad comparando con un grupo de control y analizar las diferencias individuales.
- Reflexionar sobre la ética del engaño en investigación y la importancia de la explicación posterior.

## Fundamento teórico

Asch (1956) pidió a estudiantes que compararan longitudes de líneas en presencia de un grupo de cómplices que, en ensayos preestablecidos, respondían de forma unánime e incorrecta. Una parte importante de las respuestas críticas coincidió con la mayoría equivocada, aunque la tarea era sencilla y casi nadie se equivocaba al responder solo; además, observó grandes diferencias entre personas: algunas nunca cedieron y otras lo hicieron casi siempre. El metaanálisis de Bond y Smith (1996) confirmó el efecto en 133 estudios de 17 países y encontró que la conformidad era mayor en culturas colectivistas y que había disminuido en los Estados Unidos desde los años cincuenta.

## Diferencias con el estudio original

En el original, los cómplices estaban presentes físicamente y respondían en voz alta; aquí la mayoría es una lista de respuestas en pantalla. La presión social es más débil, por lo que cabe esperar menos conformidad que en Asch (1956). El juego es adecuado para ilustrar el fenómeno en clase y discutir su medición, no para replicar con precisión las magnitudes originales.

## Consideraciones éticas

- El procedimiento contiene engaño: la mayoría es simulada. Al final se muestra automáticamente una explicación (*debriefing*) y RAM LAB registra en `participants.debriefed_at` cuándo la vio cada persona.
- Para uso en investigación, el protocolo debe contar con la aprobación de un comité de ética y un consentimiento que mencione que algunos aspectos del estudio se explicarán al final.
- En clase, conviene dedicar tiempo a conversar sobre la experiencia y recordar que ceder a la mayoría es una respuesta humana frecuente, no un defecto personal.

## Reglas implementadas

1. Entre 6 y 18 ensayos; los dos primeros siempre son neutros y los críticos se sortean entre los restantes.
2. La línea correcta mide lo mismo que la de referencia; las otras dos difieren entre un 18 % y un 35 %, una por exceso y otra por defecto.
3. La mayoría simulada (3 a 12 integrantes) acierta en los ensayos neutros y elige de forma unánime una línea errónea en los críticos.
4. Condición: asignación aleatoria simple por participante, o todos en una misma condición.

## Agentes programados

Independiente y conformista, solo para sustituciones o pruebas.

## Variables registradas

`arm`, `n_trials`, `n_critical`, `errors_critical`, `conformed`, `conformity_rate`, `any_conformity`, `errors_neutral`, `round`, `rt_ms`; además, la fecha de la explicación posterior en `participants.debriefed_at`.

## Indicadores de resultados

Porcentaje de ensayos críticos con la línea de la mayoría en cada condición, porcentaje de personas que cedieron al menos una vez y distribución del número de conformidades.

## Preguntas para la discusión en clase

- ¿Qué pensó cuando la mayoría eligió una línea que a usted le parecía incorrecta?
- ¿Cedió por dudar de su percepción o por no querer contradecir al grupo?
- ¿Qué situaciones de la vida académica o laboral tienen esta estructura?

## Referencias

Asch, S. E. (1956). Studies of independence and conformity: I. A minority of one against a unanimous majority. *Psychological Monographs: General and Applied, 70*(9), 1–70. https://doi.org/10.1037/h0093718

Bond, R., & Smith, P. B. (1996). Culture and conformity: A meta-analysis of studies using Asch's (1952b, 1956) line judgment task. *Psychological Bulletin, 119*(1), 111–137. https://doi.org/10.1037/0033-2909.119.1.111
