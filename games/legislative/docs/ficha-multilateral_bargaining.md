| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Negociación Multilateral (legislativa) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F3. Secuencial con votación de grupo |
| Participantes | 3 a 9 por grupo, número impar (5 por defecto) |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 15 a 25 minutos |
| Complejidad | 3 de 4 |
| Tipo de interacción | Secuencial: propuesta y votación simultánea |

## Descripción

Un comité debe repartir un presupuesto por mayoría simple. En cada votación se sortea quién propone un reparto y todos votan a favor o en contra. Si la propuesta se rechaza, se sortea a otra persona y el presupuesto puede reducirse. El juego muestra cómo surgen coaliciones mínimas ganadoras y por qué tener la iniciativa da poder.

## Objetivos de aprendizaje

- Comprender el modelo de negociación legislativa con regla cerrada y reconocimiento aleatorio.
- Identificar la coalición mínima ganadora y la ventaja de quien propone.
- Contrastar la predicción de equilibrio con repartos más igualitarios y rechazos observados.

## Fundamento teórico

Baron y Ferejohn (1989) modelaron la negociación legislativa como un juego no cooperativo con reglas formales sobre quién propone y cómo se vota. Con regla cerrada (las propuestas se votan sin enmiendas) y reconocimiento aleatorio, el equilibrio estacionario predice aprobación inmediata y una coalición mínima. Quien propone ofrece a (n − 1)/2 integrantes exactamente su valor de continuación, δ·P/n, y se queda con el resto. Fréchette, Kagel y Lehrer (2003) llevaron el modelo al laboratorio y compararon reglas cerrada y abierta. Con ambas reglas, quien propuso obtuvo más que los demás miembros de la coalición, y con regla cerrada el juego convergió hacia coaliciones mínimas ganadoras. Sin embargo, los repartos fueron más igualitarios que los que predice el modelo, y con regla abierta hubo más demoras.

## Reglas implementadas

1. En cada votación se sortea quién propone, de forma reproducible con la semilla del experimento.
2. La propuesta reparte exactamente el presupuesto vigente en montos enteros. Todos votan y se aprueba con más de la mitad de los votos.
3. Si se rechaza, el presupuesto se multiplica por δ (1 por defecto, sin reducción).
4. Para acotar la sesión hay un máximo de votaciones: si ninguna se aprueba, todos reciben cero. El modelo original tiene horizonte infinito; el equilibrio estacionario se usa como referencia.
5. Esta versión implementa la regla cerrada; la regla abierta con enmiendas queda para una versión posterior.

## Variantes disponibles

Tamaño del comité, presupuesto, fracción conservada tras cada rechazo y número máximo de votaciones.

## Agentes programados

Equilibrio estacionario, igualitario, coalición mínima exigente y aleatorio.

## Variables registradas

`passed_stage`, `share`, `was_proposer`, `proposer_share_pct`, `coalition`, `mwc`, `yes_votes`, `group_size`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Porcentaje de repartos aprobados en la primera votación, frecuencia de coaliciones mínimas ganadoras, parte media de quien propone y tamaño de las coaliciones.

## Preguntas para la discusión en clase

- ¿A quiénes incluyó en su propuesta y por qué?
- ¿Votó en contra de alguna propuesta que le daba algo? ¿Por qué?
- ¿Qué se parece a esto en la aprobación de presupuestos públicos?

## Referencias

Baron, D. P., & Ferejohn, J. A. (1989). Bargaining in legislatures. *American Political Science Review, 83*(4), 1181–1206. https://doi.org/10.2307/1961664

Fréchette, G. R., Kagel, J. H., & Lehrer, S. F. (2003). Bargaining in legislatures: An experimental investigation of open versus closed amendment rules. *American Political Science Review, 97*(2), 221–232. https://doi.org/10.1017/S0003055403000637

## Uso como Distribución de Presupuesto y de Recursos Públicos (F-110 y G-118)

Este juego cubre también los ítems F-110 y G-118. El modelo de Baron y Ferejohn (1989) se formuló precisamente para la política distributiva: un cuerpo colegiado reparte un presupuesto fijo mediante propuestas y votaciones por mayoría. En clase puede presentarse como un comité que reparte el presupuesto entre áreas de una empresa (F-110) o como un concejo que asigna fondos públicos entre distritos (G-118); las reglas y las predicciones son las mismas.
