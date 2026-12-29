| Campo | Contenido |
| --- | --- |
| Nombre | Cascadas de Información (*Information Cascades*) |
| Categoría | D. Psicología social y comportamiento colectivo |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F7. Aprendizaje social secuencial |
| Participantes | 2 a 10 por grupo (6 por defecto, como en el diseño original) |
| Modalidades | Entre participantes (se completan grupos con agentes) |
| Duración estimada | 15 a 20 minutos para 6 a 10 rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Secuencial, con observación de las decisiones anteriores |

## Descripción

El sistema elige al azar una de dos urnas. Cada integrante recibe en secreto una bola de esa urna, que funciona como una pista imperfecta, y luego, en un orden sorteado, anuncia qué urna cree que es. Cada persona ve las predicciones anteriores, pero no las pistas de los demás. Después de unas pocas predicciones coincidentes, puede ser racional ignorar la propia pista y sumarse a la mayoría: se forma una cascada, que puede estar equivocada.

## Objetivos de aprendizaje

- Explicar por qué imitar a otros puede ser racional cuando las acciones revelan información privada.
- Aplicar la regla de Bayes a una secuencia de decisiones observadas.
- Discutir la fragilidad de las cascadas y sus aplicaciones: modas, adopción de tecnologías, corridas bancarias y reseñas en línea.

## Fundamento teórico

Bikhchandani et al. (1992) mostraron que, cuando las personas deciden en secuencia y observan las acciones (no la información) de quienes decidieron antes, basta con que las dos primeras coincidan para que a las siguientes les convenga imitarlas aunque su pista indique lo contrario. Desde ese momento las acciones dejan de transmitir información y el grupo puede quedar encadenado a una respuesta errónea. Anderson y Holt (1997) llevaron el modelo al laboratorio con urnas cuya proporción de bolas del tipo correcto era 2/3, y encontraron que la mayoría de las decisiones seguía la predicción bayesiana y que se formaban cascadas con frecuencia, también algunas equivocadas.

## Reglas implementadas

1. Urna A: proporción q de bolas «a»; urna B: proporción q de bolas «b». Se elige una urna con probabilidad 1/2 en cada ronda.
2. Cada integrante recibe una bola de la urna elegida, con reposición; las bolas son reproducibles con la semilla.
3. El orden de las predicciones se sortea en cada ronda; cada persona ve las predicciones anteriores.
4. Quien acierta gana el premio; quien no, gana 0.
5. Referencia bayesiana registrada para cada decisión: mientras la diferencia de pistas inferidas a favor de A (d) esté entre −1 y 1, cada predicción revela una pista; cuando |d| ≥ 2 hay cascada. Con la propia pista se predice A si d + s > 0, B si d + s < 0 y la propia pista si hay empate, la convención de Anderson y Holt (1997).

## Variantes disponibles

Tamaño del grupo, composición de las urnas (2/3, 3/5 o 3/4) y premio. Pendiente para fases posteriores: decisión por mayoría y pagos que premian la conformidad (Hung y Plott, 2001).

## Agentes programados

Bayesiano, sigue su pista y sigue a la mayoría.

## Variables registradas

`precision`, `position`, `urn`, `signal`, `choice`, `followed_signal`, `public_diff`, `bayes_choice`, `bayes_consistent`, `cascade_situation`, `correct`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Porcentaje que sigue su pista, coincidencia con la predicción bayesiana, porcentaje que sigue la cascada cuando su pista la contradice, aciertos, y pista propia y aciertos según el turno.

## Preguntas para la discusión en clase

- ¿Ignoró alguna vez su pista? ¿Fue un error?
- ¿Por qué la información del grupo deja de acumularse después de dos predicciones iguales?
- ¿Qué cambiaría si cada persona pudiera mostrar su bola además de su predicción?

## Referencias

Anderson, L. R., & Holt, C. A. (1997). Information cascades in the laboratory. *American Economic Review, 87*(5), 847–862.

Bikhchandani, S., Hirshleifer, D., & Welch, I. (1992). A theory of fads, fashion, custom, and cultural change as informational cascades. *Journal of Political Economy, 100*(5), 992–1026. https://doi.org/10.1086/261849

Hung, A. A., & Plott, C. R. (2001). Information cascades: Replication and an extension to majority rule and conformity-rewarding institutions. *American Economic Review, 91*(5), 1508–1520. https://doi.org/10.1257/aer.91.5.1508
