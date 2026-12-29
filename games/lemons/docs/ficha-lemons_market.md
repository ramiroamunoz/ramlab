| Campo | Contenido |
| --- | --- |
| Nombre | Mercado de los Limones (*Market for Lemons*) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado (versión de aula) |
| Familia mecánica | F8. Subastas y mercados por eventos |
| Participantes | 3 vendedores y 4 compradores por mercado (configurable) |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 20 a 35 minutos |
| Complejidad | 3 de 4 |
| Tipo de interacción | Secuencial (ofertas simultáneas y compras por turno), repetida |
| Cubre también | N.º 35, Juego de Selección Adversa |

## Descripción

Los vendedores eligen la calidad de su producto (baja, media o alta) y su precio. Los compradores, en un orden sorteado, eligen a quién comprar. Si los compradores solo ven el precio, a los vendedores les conviene ofrecer la calidad más barata de producir, y los compradores, que lo anticipan, dejan de pagar por calidad. El mercado de calidad media, que es el que más excedente genera, desaparece. Es el problema de selección adversa descrito por Akerlof (1970).

## Objetivos de aprendizaje

- Explicar cómo la información asimétrica sobre la calidad degrada un mercado.
- Calcular el excedente de cada calidad e identificar la calidad eficiente.
- Discutir garantías, reputación, certificaciones y normas de calidad como remedios.

## Fundamento teórico

Akerlof (1970) mostró que, cuando el vendedor conoce la calidad y el comprador no, el precio refleja la calidad media esperada, lo que expulsa a los vendedores de calidad alta. Holt y Sherman (1999) convirtieron la idea en un ejercicio de aula: los vendedores eligen grado y precio, y los compradores compran. Según su resumen, cuando los compradores ven grado y precio el mercado alcanza rápidamente el nivel eficiente; cuando solo ven el precio, grados y precios caen a niveles ineficientemente bajos.

RAM LAB implementa una versión con los costos y valores multiplicados por diez: la primera unidad cuesta 14, 46 o 110 según la calidad, cada unidad adicional cuesta 10 más, y el comprador valora las calidades en 40, 88 y 136. La calidad media deja el mayor excedente (42 en la primera unidad). El protocolo de compra del aula original se simplificó a compradores que eligen por turnos sorteados.

## Reglas implementadas

1. Cada vendedor publica a la vez una calidad (1, 2 o 3) y un precio entre 0 y el máximo; puede vender hasta dos unidades al mismo precio.
2. Los compradores eligen por turnos, en orden sorteado: compran una unidad a un vendedor con existencias o no compran.
3. Pagos: el vendedor gana el precio menos el costo de cada unidad vendida; el comprador gana el valor de la calidad recibida menos el precio (puede ser negativo); quien no comercia gana 0.
4. Información: solo precio (calidad oculta) o precio y calidad (tratamiento de control). Al final de la ronda el comprador puede conocer la calidad que recibió.

## Variantes disponibles

Tratamiento de información, número de vendedores y compradores, unidades por vendedor, precio máximo y revelación posterior de la calidad. La publicación n.º 32 agrega la certificación voluntaria.

## Agentes programados

Racional (vendedor: calidad baja si no se ve; comprador: supone calidad baja), confiado (vendedor: calidad media a precio justo; comprador: supone calidad media) y aleatorio.

## Variables registradas

`is_seller`, `grade`, `price`, `certified`, `units_sold`, `bought`, `buy_order`, `info_hidden`, `mean_grade_offered`, `efficiency_pct`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Calidad media ofrecida por ronda, porcentaje de compradores que compran, eficiencia (excedente logrado sobre el máximo) y distribución de calidades.

## Preguntas para la discusión en clase

- ¿Por qué desaparece la calidad media aunque compradores y vendedores ganarían con ella?
- ¿Qué cambia entre el tratamiento de calidad oculta y el de calidad visible?
- ¿Qué mercados reales (autos usados, seguros, crédito) enfrentan este problema y cómo lo resuelven?

## Referencias

Akerlof, G. A. (1970). The market for «lemons»: Quality uncertainty and the market mechanism. *The Quarterly Journal of Economics, 84*(3), 488–500. https://doi.org/10.2307/1879431

Holt, C. A., & Sherman, R. (1999). Classroom games: A market for lemons. *Journal of Economic Perspectives, 13*(1), 205–214. https://doi.org/10.1257/jep.13.1.205
