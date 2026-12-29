| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Negociación Secuencial (ofertas alternadas) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F3. Diádico secuencial de varias etapas |
| Participantes | 2 por grupo |
| Modalidades | Entre participantes · Individual contra agente |
| Duración estimada | 10 a 20 minutos |
| Complejidad | 3 de 4 |
| Tipo de interacción | Secuencial (propuesta y respuesta alternadas) |

## Descripción

Dos personas se turnan para proponer cómo repartir un monto que se reduce cada vez que se rechaza una propuesta. Rechazar permite hacer una contrapropuesta, pero sobre un monto menor. La impaciencia, representada por esa reducción, determina el poder de negociación de cada parte.

## Objetivos de aprendizaje

- Resolver por inducción hacia atrás un juego de negociación con horizonte finito.
- Comprender cómo el costo de esperar determina la ventaja de quien propone primero.
- Contrastar la predicción con la evidencia de laboratorio: ofertas igualitarias, rechazos y contraofertas desventajosas.

## Fundamento teórico

Rubinstein (1982) caracterizó el equilibrio perfecto en subjuegos de la negociación por ofertas alternadas: el acuerdo es inmediato y el reparto depende de los factores de descuento. Binmore, Shaked y Sutton (1985) hicieron una primera prueba experimental con dos etapas. Ochs y Roth (1989) estudiaron juegos de dos y tres etapas con distintos factores de descuento. Encontraron que el equilibrio predecía mal: había una ventaja del primer proponente independiente de la predicción, muchas propuestas cercanas al reparto igualitario y, con frecuencia, rechazos seguidos de contraofertas en las que el que rechazaba pedía para sí menos de lo que le habían ofrecido. Esas contraofertas desventajosas sugieren que la utilidad de los participantes no se reducía a su pago monetario.

## Reglas implementadas

1. En la propuesta k el monto vale round(M·δ^(k−1)). Propone el Jugador 1 en las propuestas impares y el Jugador 2 en las pares.
2. Quien propone indica cuánto da al otro. Si se acepta, se reparte; si se rechaza, se pasa a la propuesta siguiente.
3. Tras el último rechazo ambos reciben cero.
4. El equilibrio perfecto se calcula por inducción hacia atrás con los montos redondeados que ven los participantes. Con M = 100, tres propuestas y δ = 0,5, la oferta inicial de equilibrio es 25.
5. Esta versión usa un factor de descuento común. Ochs y Roth (1989) también estudiaron factores distintos para cada jugador.

## Variantes disponibles

Monto inicial, número máximo de propuestas (2 a 6) y fracción conservada tras cada rechazo.

## Agentes programados

Igualitario, equilibrio perfecto, duro (ofrece 20 % y exige la mitad) y aleatorio.

## Variables registradas

`agreement`, `agreed_stage`, `first_offer`, `first_offer_pct`, `first_accepted`, `spe_offer`, `spe_offer_pct`, `disadv_counter`, `stages`, `delta`, `payoff`, `role`, `round`, `rt_ms`.

## Indicadores de resultados

Oferta inicial media frente a la de equilibrio, porcentaje de acuerdos en la primera propuesta, propuesta en que se llegó al acuerdo y porcentaje de contraofertas desventajosas.

## Preguntas para la discusión en clase

- ¿Su oferta inicial se pareció a la de equilibrio? ¿Por qué?
- ¿Tiene sentido rechazar una oferta para luego pedir menos?
- ¿Qué representa la reducción del monto en una negociación real?

## Referencias

Binmore, K., Shaked, A., & Sutton, J. (1985). Testing noncooperative bargaining theory: A preliminary study. *American Economic Review, 75*(5), 1178–1180.

Ochs, J., & Roth, A. E. (1989). An experimental study of sequential bargaining. *American Economic Review, 79*(3), 355–384.

Rubinstein, A. (1982). Perfect equilibrium in a bargaining model. *Econometrica, 50*(1), 97–109. https://doi.org/10.2307/1912531
