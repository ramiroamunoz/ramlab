| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Negociación Ambiental (desigualdad y promesas) |
| Categoría | G. Investigación social y decisiones públicas |
| Tipo | Experimento clásico documentado (versión simplificada de Tavoni et al., 2011) |
| Familia mecánica | F5. Contribución grupal por rondas |
| Participantes | 6 por grupo (3 ricos y 3 pobres) |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 15 a 20 minutos |
| Complejidad | 3 de 4 |
| Tipo de interacción | Promesas iniciales y aportes simultáneos durante 7 rondas |

## Descripción

Seis países deben reunir una meta común en una cuenta climática durante siete rondas. Tres son ricos (dotación 40) y tres pobres (dotación 28). Antes de la primera ronda, cada país anuncia cuánto piensa aportar en total; las promesas son públicas y no obligan. Si al final no se alcanza la meta, todos pierden lo que conservaron con probabilidad 50 %.

## Objetivos de aprendizaje

- Analizar cómo la desigualdad afecta la provisión de un bien público con umbral.
- Evaluar el papel de la comunicación no vinculante en la coordinación.
- Discutir la distribución de cargas entre países ricos y pobres en las negociaciones climáticas.

## Fundamento teórico

Tavoni, Dannenberg, Kallis y Löschel (2011) extendieron el dilema de riesgo colectivo de Milinski et al. (2008): grupos de seis debían reunir una meta con aportes sucesivos sabiendo que, si fallaban, perderían su dinero restante con probabilidad 50 %. En los tratamientos desiguales, al entrar en la cuarta ronda los ricos tenían 40 euros y los pobres 28, porque en las tres primeras rondas la computadora había aportado de forma asimétrica por ellos. En algunos tratamientos los participantes podían comunicar las contribuciones que pensaban hacer. La desigualdad redujo las posibilidades de alcanzar la meta, pero la comunicación aumentó mucho el éxito; los grupos exitosos tendieron a eliminar la desigualdad, con jugadores ricos que señalaron temprano su disposición a redistribuir. RAM LAB empieza directamente en esa situación (40 y 28), con siete rondas y la meta restante de 84 (41 % de las dotaciones), y pide una sola promesa al inicio.

## Reglas implementadas

1. La mitad del grupo es rica (dotación E) y la otra mitad pobre (E menos la diferencia).
2. Si hay promesas, antes de la primera ronda cada integrante anuncia un aporte total entre 0 y su dotación; todos ven las promesas.
3. En cada ronda, cada integrante aporta 0, 2 o 4 a la cuenta común.
4. Al final, si la cuenta alcanza la meta, cada uno conserva lo que no aportó; si no, con la probabilidad de riesgo todos quedan en 0.

## Variantes disponibles

Desigualdad (fija en esta publicación), diferencia de dotación, promesas, dotación, aporte máximo, meta, riesgo, rondas y visibilidad de los aportes. Sin promesas se obtiene el tratamiento de desigualdad sin comunicación.

## Agentes programados

Los del dilema de riesgo colectivo; con promesas, prometen su parte justa de la meta (el aprovechador promete 0).

## Variables registradas

`contribution`, `my_total`, `group_total`, `target`, `risk`, `reached`, `disaster`, `role`, `endowment`, `pledge`, `rt_ms`.

## Indicadores de resultados

Grupos que alcanzan la meta, aporte total medio de ricos y pobres, promesa media frente al aporte total y evolución de la cuenta común.

## Preguntas para la discusión en clase

- ¿Cumplieron las promesas? ¿Quién prometió más?
- ¿Quién debe aportar más cuando la dotación es desigual? ¿Lo hicieron?
- ¿Qué parecido tiene este juego con las negociaciones climáticas internacionales?

## Referencias

Milinski, M., Sommerfeld, R. D., Krambeck, H.-J., Reed, F. A., & Marotzke, J. (2008). The collective-risk social dilemma and the prevention of simulated dangerous climate change. *Proceedings of the National Academy of Sciences, 105*(7), 2291–2294. https://doi.org/10.1073/pnas.0709546105

Tavoni, A., Dannenberg, A., Kallis, G., & Löschel, A. (2011). Inequality, communication, and the avoidance of disastrous climate change in a public goods game. *Proceedings of the National Academy of Sciences, 108*(29), 11825–11829. https://doi.org/10.1073/pnas.1102493108
