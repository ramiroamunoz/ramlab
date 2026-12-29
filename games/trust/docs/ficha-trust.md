| Campo | Contenido |
| --- | --- |
| Nombre | Juego de la Confianza (*Trust Game* o *Investment Game*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F3. Diádico secuencial |
| Participantes | 2 por grupo |
| Modalidades | Entre participantes · Individual contra agente |
| Duración estimada | 5 a 10 minutos por ronda, más la discusión |
| Complejidad | 2 de 4 |
| Tipo de interacción | Secuencial |

## Descripción

El inversor recibe una dotación y decide cuánto enviar a un fideicomisario. El monto enviado se multiplica (habitualmente por tres) y el fideicomisario decide cuánto devolver. Como nada obliga a devolver, enviar dinero expresa confianza y devolverlo expresa confiabilidad.

## Objetivos de aprendizaje

- Distinguir confianza (cuánto se envía) de confiabilidad (cuánto se devuelve).
- Contrastar la predicción con preferencias egoístas (no enviar nada) con la conducta observada.
- Relacionar el juego con el capital social, los contratos incompletos y las relaciones comerciales.

## Fundamento teórico

Berg, Dickhaut y McCabe (1995) diseñaron el juego para medir confianza y reciprocidad en condiciones de anonimato. Con preferencias puramente egoístas, el fideicomisario no devolvería nada y, anticipándolo, el inversor no enviaría nada. Sus participantes, en cambio, enviaron montos positivos y muchos fideicomisarios devolvieron una parte. El metaanálisis de Johnson y Mislin (2011), con 162 juegos y más de 23 000 participantes, muestra que los montos enviados y devueltos dependen del protocolo: por ejemplo, se envía menos cuando la contraparte es simulada y se devuelve menos con multiplicadores bajos.

## Reglas implementadas

1. El inversor envía x, entre 0 y su dotación E, en múltiplos del incremento.
2. El fideicomisario recibe m·x y devuelve y, entre 0 y m·x. Si x = 0, no hay etapa de devolución.
3. Pagos: inversor E − x + y; fideicomisario E_f + m·x − y.

En el estudio original ambos participantes recibían la misma dotación inicial. RAM LAB permite fijar la dotación del fideicomisario; por defecto es 0, una variante frecuente en el aula.

## Variantes disponibles

- Multiplicador (1 a 10), dotaciones e incremento configurables.
- Pareja fija, extraños o extraños perfectos; roles aleatorios, fijos o rotativos.
- Pendiente para fases posteriores: método de estrategia para el fideicomisario e historia social visible.

## Agentes programados

Equitativo (envía la mitad; devuelve lo necesario para igualar pagos), recíproco (devuelve el porcentaje que fije el docente), egoísta y aleatorio.

## Variables registradas

`sent`, `sent_pct`, `received`, `returned`, `return_pct`, `multiplier`, `endowment`, `trustee_endowment`, `payoff`, `role`, `round`, `rt_ms`.

## Indicadores de resultados

Envío medio (% de la dotación), devolución media (% de lo recibido), porcentaje de casos en que la confianza fue rentable, devolución según el tramo de envío y evolución por ronda.

## Preguntas para la discusión en clase

- ¿Cuánto envió y qué esperaba recibir a cambio?
- ¿Quienes recibieron más devolvieron proporcionalmente más?
- ¿Qué instituciones (reputación, contratos, garantías) sustituyen a la confianza en los mercados reales?

## Referencias

Berg, J., Dickhaut, J., & McCabe, K. (1995). Trust, reciprocity, and social history. *Games and Economic Behavior, 10*(1), 122–142. https://doi.org/10.1006/game.1995.1027

Johnson, N. D., & Mislin, A. A. (2011). Trust games: A meta-analysis. *Journal of Economic Psychology, 32*(5), 865–889. https://doi.org/10.1016/j.joep.2011.05.007
