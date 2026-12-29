| Campo | Contenido |
| --- | --- |
| Nombre | Sensibilidad al Precio: medidor de Van Westendorp (*Price Sensitivity Meter*) |
| Categoría | E. Marketing y comportamiento del consumidor |
| Tipo | Técnica clásica de investigación de mercados (no incentivada) |
| Familia mecánica | F2. Experimento de encuadre o manipulación (respuesta individual) |
| Participantes | Individual; se agregan las respuestas de toda la sala |
| Modalidades | Individual |
| Duración estimada | 5 minutos de respuesta y 15 de análisis en clase |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual |

## Descripción

Cada participante ve la descripción de un producto y responde cuatro preguntas: a qué precio le parecería tan barato que dudaría de su calidad, a qué precio sería una buena compra, a partir de qué precio empezaría a parecerle caro y a qué precio sería demasiado caro para comprarlo. Las respuestas del grupo se acumulan en cuatro curvas cuyas intersecciones delimitan un rango de precios aceptables.

## Objetivos de aprendizaje

- Aplicar una técnica directa de medición de la percepción del precio.
- Construir e interpretar las curvas acumuladas y sus puntos de corte.
- Discutir las limitaciones de las preguntas hipotéticas frente a métodos incentivados como el mecanismo BDM.

## Fundamento teórico

Van Westendorp (1976) propuso medir la percepción de precio con cuatro preguntas abiertas que combinan precio y calidad percibida. La práctica habitual acumula de forma inversa las respuestas «demasiado barato» y «barato» (la proporción disminuye a medida que sube el precio) y de forma directa las respuestas «caro» y «demasiado caro». La interpretación de los cruces no es uniforme en la literatura. RAM LAB informa la convención más difundida: el punto de baratura marginal (PMC) en el cruce de «demasiado barato» y «caro»; el punto de carestía marginal (PME) en el cruce de «barato» y «demasiado caro»; el precio óptimo (OPP) en el cruce de «demasiado barato» y «demasiado caro», y el precio de indiferencia (IPP) en el cruce de «barato» y «caro». El rango de precios aceptables va del PMC al PME. Al no tener incentivos, el método mide percepciones, no disposición real a pagar (Wertenbroch & Skiera, 2002).

## Reglas implementadas

1. El docente define el producto, su descripción, la moneda y el rango de precios admitido.
2. Cada participante responde las cuatro preguntas con montos enteros, en orden no decreciente (demasiado barato ≤ barato ≤ caro ≤ demasiado caro). Se admiten precios iguales entre preguntas vecinas, pero «demasiado barato» debe ser estrictamente menor que «demasiado caro»: un mismo precio no puede ser a la vez demasiado barato y demasiado caro.
3. El informe calcula las cuatro curvas sobre una rejilla de precios e interpola las intersecciones.

## Variantes disponibles

Producto, descripción, moneda y rango de respuestas. No incluye todavía la extensión de Newton, Miller y Smith con probabilidades de compra.

## Agentes programados

Respuesta típica y aleatoria, solo para sustituir a quien no responde a tiempo o para pruebas.

## Variables registradas

`method`, `too_cheap`, `cheap`, `expensive`, `too_expensive`, `round`, `rt_ms`.

## Indicadores de resultados

Rango de precios aceptables (PMC a PME), precio óptimo (OPP), precio de indiferencia (IPP), gráfico de las cuatro curvas y descriptivos de cada pregunta.

## Preguntas para la discusión en clase

- ¿El precio actual del producto en el mercado cae dentro del rango aceptable del grupo?
- ¿Por qué un precio demasiado bajo puede reducir las ventas?
- ¿Qué sesgos introduce preguntar por precios sin que haya una compra real?

## Referencias

Van Westendorp, P. H. (1976). NSS-Price Sensitivity Meter (PSM): A new approach to study consumer perception of prices. En *Proceedings of the 29th ESOMAR Congress* (pp. 139–167). ESOMAR.

Wertenbroch, K., & Skiera, B. (2002). Measuring consumers' willingness to pay at the point of purchase. *Journal of Marketing Research, 39*(2), 228–241. https://doi.org/10.1509/jmkr.39.2.228.19086
