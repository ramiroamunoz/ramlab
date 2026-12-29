| Campo | Contenido |
| --- | --- |
| Nombre | Disposición a Pagar con el mecanismo BDM (*Willingness to Pay, Becker–DeGroot–Marschak*) |
| Categoría | E. Marketing y comportamiento del consumidor |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F2. Experimento de encuadre o manipulación (respuesta individual) |
| Participantes | Individual; se agregan las respuestas de toda la sala |
| Modalidades | Individual |
| Duración estimada | 5 minutos de respuesta y 15 de análisis en clase |
| Complejidad | 2 de 4 |
| Tipo de interacción | Individual |

## Descripción

Cada participante declara el precio máximo que pagaría por un producto. Después se sortea un precio al azar: si el precio sorteado no supera lo declarado, la persona compra al precio sorteado; si lo supera, no compra. Como lo declarado no influye en el precio que se paga, declarar el verdadero máximo es la mejor estrategia. Las respuestas del grupo forman una curva de demanda.

## Objetivos de aprendizaje

- Comprender por qué un mecanismo puede volver conveniente decir la verdad (compatibilidad de incentivos).
- Construir una curva de demanda y una curva de ingreso a partir de disposiciones a pagar individuales.
- Comparar esta medición con preguntas hipotéticas sobre precios.

## Fundamento teórico

Becker et al. (1964) propusieron el procedimiento para medir la utilidad de loterías: como el precio sorteado es independiente de la respuesta, quien declara menos que su valor solo arriesga perder compras convenientes, y quien declara más solo arriesga pagar de más. Wertenbroch y Skiera (2002) lo adaptaron a la medición de la disposición a pagar en el punto de venta y mostraron que permite estimar curvas de demanda con incentivos reales. El método supone que los participantes comprenden la regla; por eso conviene explicarla con un ejemplo antes de responder.

## Reglas implementadas

1. El docente define el producto, la descripción, el rango de precios y un presupuesto que cubre el precio máximo.
2. Cada participante declara un monto entero dentro del rango.
3. Se sortea un precio entero uniforme en el rango, reproducible con la semilla.
4. Si el precio sorteado es menor o igual que lo declarado, compra a ese precio y recibe presupuesto − precio; si no, recibe el presupuesto completo.
5. El docente puede indicar que el producto se entregará realmente; si no, la compra es simulada.

## Variantes disponibles

Producto, descripción, rango de precios, presupuesto y entrega real o simulada.

## Agentes programados

Respuesta típica y aleatoria, solo para sustituciones o pruebas.

## Variables registradas

`method`, `wtp`, `bdm_price`, `bought`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Disposición a pagar media, curva de demanda (porcentaje que compraría a cada precio), curva de ingreso por persona, precio que maximiza el ingreso y porcentaje que compró en el sorteo.

## Preguntas para la discusión en clase

- ¿Le convenía declarar menos que su máximo? Construya un ejemplo.
- ¿Qué precio fijaría una empresa que solo quiere maximizar ingresos con esta curva de demanda?
- ¿En qué difiere esta disposición a pagar de la respuesta a «cuánto pagaría por…»?

## Referencias

Becker, G. M., DeGroot, M. H., & Marschak, J. (1964). Measuring utility by a single-response sequential method. *Behavioral Science, 9*(3), 226–232. https://doi.org/10.1002/bs.3830090304

Wertenbroch, K., & Skiera, B. (2002). Measuring consumers' willingness to pay at the point of purchase. *Journal of Marketing Research, 39*(2), 228–241. https://doi.org/10.1509/jmkr.39.2.228.19086
