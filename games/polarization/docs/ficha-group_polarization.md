| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Polarización de Grupo (decisiones antes y después de discutir) |
| Categoría | D. Psicología social y comportamiento colectivo |
| Tipo | Experimento clásico documentado (formato de dilemas de elección con ítems propios) |
| Familia mecánica | F5. Interacción grupal con conversación |
| Participantes | 3 a 6 por grupo (4 por defecto) |
| Modalidades | Entre participantes (requiere personas reales; los agentes no conversan) |
| Duración estimada | 15 a 20 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Respuesta individual, discusión por chat y nueva respuesta individual |

## Descripción

Cada persona lee cuatro situaciones en las que alguien debe elegir entre una opción segura y otra más atractiva pero arriesgada, e indica la probabilidad mínima de éxito que exigiría para recomendar la arriesgada (1, 3, 5, 7 o 9 de 10, o «solo si es segura»). Luego el grupo conversa por chat durante un tiempo limitado y cada persona vuelve a responder sola.

## Objetivos de aprendizaje

- Distinguir el «desplazamiento hacia el riesgo» de la polarización de grupo.
- Explicar los dos mecanismos clásicos: argumentos persuasivos y comparación social.
- Reconocer la polarización en contextos actuales (comités, redes sociales, equipos de trabajo).

## Fundamento teórico

Los primeros estudios, iniciados por Stoner en 1961, observaron que las decisiones tomadas después de discutir en grupo eran más arriesgadas que las individuales: el llamado desplazamiento hacia el riesgo (Wallach, Kogan y Bem, 1962). Moscovici y Zavalloni (1969) mostraron que el fenómeno es más general: la discusión intensifica la posición que el grupo ya tenía, hacia el riesgo o hacia la cautela. Isenberg (1986) revisó la evidencia con un metanálisis y encontró apoyo tanto para la explicación por comparación social como para la de argumentos persuasivos. RAM LAB usa el formato de los dilemas de elección con cuatro situaciones redactadas para el contexto local, por lo que no se comparan cifras con los estudios originales; se analiza la dirección del cambio.

## Reglas implementadas

1. Respuesta individual a las cuatro situaciones.
2. Discusión por chat del grupo; termina cuando todos pulsan «Terminé de conversar» o vence el plazo.
3. Nueva respuesta individual; cada persona ve lo que respondió antes.
4. Se calcula el cambio individual (después − antes) y si la persona se movió en la dirección inicial del grupo respecto del centro de la escala (5,5).

## Variantes disponibles

Tamaño del grupo y duración máxima de la discusión. Una sola ronda.

## Agentes programados

Estable: responde lo mismo antes y después y no escribe. Se recomienda jugar solo con personas.

## Variables registradas

`pre_*` y `post_*` por situación, `pre_mean`, `post_mean`, `shift`, `group_pre_mean`, `toward_group`, `rt_ms`. Los mensajes del chat se descargan aparte desde la página de la sesión (CSV con códigos anónimos).

## Indicadores de resultados

Cambio medio, porcentaje de movimientos hacia la tendencia inicial del grupo y promedios antes y después por situación.

## Preguntas para la discusión en clase

- ¿Su grupo terminó más arriesgado, más prudente o igual que al inicio?
- ¿Qué argumentos lo hicieron cambiar? ¿O cambió por ver lo que pensaban los demás?
- ¿Dónde ve hoy grupos que se vuelven más extremos al conversar entre parecidos?

## Referencias

Isenberg, D. J. (1986). Group polarization: A critical review and meta-analysis. *Journal of Personality and Social Psychology, 50*(6), 1141–1151. https://doi.org/10.1037/0022-3514.50.6.1141

Moscovici, S., & Zavalloni, M. (1969). The group as a polarizer of attitudes. *Journal of Personality and Social Psychology, 12*(2), 125–135. https://doi.org/10.1037/h0027568

Wallach, M. A., Kogan, N., & Bem, D. J. (1962). Group influence on individual risk taking. *The Journal of Abnormal and Social Psychology, 65*(2), 75–86. https://doi.org/10.1037/h0044376
