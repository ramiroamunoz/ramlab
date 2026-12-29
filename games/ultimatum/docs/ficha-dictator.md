| Campo | Contenido |
| --- | --- |
| Nombre | Juego del Dictador (*Dictator Game*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F3. Diádico secuencial (módulo compartido con el Ultimátum, sin derecho de veto) |
| Participantes | 2 por grupo; sin límite de grupos en paralelo |
| Modalidades | Entre participantes · Individual contra agente programado |
| Duración estimada | 3 a 5 minutos por ronda, más la discusión |
| Complejidad | 1 de 4 en su lógica; usa la infraestructura de un juego de nivel 2 |
| Tipo de interacción | Decisión unilateral con receptor pasivo |

## Descripción

El dictador recibe una dotación y decide cuánto entregar a un receptor anónimo. El receptor no puede rechazar ni responder: recibe lo que el dictador decida. Al eliminar la amenaza de rechazo del Ultimátum, el juego permite observar la disposición a compartir sin incentivos estratégicos.

## Objetivos de aprendizaje

- Medir la conducta prosocial cuando compartir no reporta ninguna ventaja estratégica.
- Comparar las ofertas con las del Ultimátum para separar altruismo y anticipación del rechazo.
- Discutir cómo el anonimato, el encuadre y la legitimidad de la dotación influyen en la generosidad.

## Fundamento teórico

Kahneman, Knetsch y Thaler (1986) introdujeron una versión de reparto unilateral para estudiar la equidad, y Forsythe, Horowitz, Savin y Sefton (1994) la compararon directamente con el Ultimátum. Encontraron que los dictadores entregan menos que los proponentes del Ultimátum, pero mucho más que cero: parte de la generosidad observada en el Ultimátum es estratégica y parte responde a preferencias sociales.

El metaanálisis de Engel (2011) estima que los dictadores entregan, en promedio, alrededor del 28 % de la dotación, con gran heterogeneidad según el diseño. Cuando el dictador también puede quitar dinero al receptor, las entregas disminuyen de forma marcada (List, 2007), lo que muestra la sensibilidad del juego al conjunto de opciones disponibles. Los modelos de aversión a la desigualdad (Fehr & Schmidt, 1999) predicen entregas positivas para personas con suficiente aversión a la ventaja propia.

## Reglas implementadas

1. El sistema forma parejas y asigna los roles de dictador y receptor.
2. El dictador elige cuánto entregar, entre 0 y la dotación, en múltiplos del incremento.
3. El dictador recibe dotación − entrega y el receptor, la entrega. No hay rechazo posible.

## Variantes disponibles

- Dotación, unidad e incremento configurables.
- Rondas con pareja fija, extraños o extraños perfectos; roles aleatorios, fijos o rotativos.
- Modalidad individual: el participante actúa como dictador o receptor frente a un agente programado.
- Pendiente para fases posteriores: opción de tomar (*taking*) y procedimiento doble ciego.

## Variables registradas

`offer` (monto entregado), `offer_pct`, `payoff`, `role`, `round`, `group`, `decision_origin`, `rt_ms` y las variables de diseño. El campo `veto` toma el valor 0 en este juego.

## Indicadores de resultados

- Entrega media, mediana y desviación estándar como porcentaje de la dotación.
- Distribución de las entregas por tramos de 10 %, con atención a la proporción de entregas nulas y de repartos iguales.
- Evolución por ronda y pagos medios por rol.

## Preguntas para la discusión en clase

- ¿Por qué hubo entregas positivas si el receptor no podía castigar?
- ¿Cómo se comparan estos resultados con los del Ultimátum en el mismo grupo?
- ¿La conducta cambiaría si el dinero se hubiera ganado con esfuerzo, o si el receptor fuera una organización benéfica?

## Referencias

Engel, C. (2011). Dictator games: A meta study. *Experimental Economics, 14*(4), 583–610. https://doi.org/10.1007/s10683-011-9283-7

Fehr, E., & Schmidt, K. M. (1999). A theory of fairness, competition, and cooperation. *The Quarterly Journal of Economics, 114*(3), 817–868. https://doi.org/10.1162/003355399556151

Forsythe, R., Horowitz, J. L., Savin, N. E., & Sefton, M. (1994). Fairness in simple bargaining experiments. *Games and Economic Behavior, 6*(3), 347–369. https://doi.org/10.1006/game.1994.1021

Kahneman, D., Knetsch, J. L., & Thaler, R. H. (1986). Fairness and the assumptions of economics. *The Journal of Business, 59*(4), S285–S300.

List, J. A. (2007). On the interpretation of giving in dictator games. *Journal of Political Economy, 115*(3), 482–493. https://doi.org/10.1086/519249
