| Campo | Contenido |
| --- | --- |
| Nombre | Preferencias Declaradas frente a Reveladas (sesgo hipotético) |
| Categoría | E. Marketing y comportamiento del consumidor |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F2. Tarea individual |
| Participantes | 1 (el informe agrega el grupo) |
| Modalidades | Individual |
| Duración estimada | 5 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, dentro de sujetos (dos preguntas) |

## Descripción

Cada participante responde dos veces cuánto pagaría por el mismo producto. Una vez lo hace en una pregunta hipotética, sin consecuencias, como en una encuesta de mercado. La otra vez usa el mecanismo de Becker, DeGroot y Marschak (BDM), en el que se sortea un precio y la persona compra si ese precio no supera su máximo declarado. Con BDM, declarar el verdadero máximo es la mejor estrategia. La diferencia entre ambas respuestas es el sesgo hipotético: lo que la gente dice que pagaría frente a lo que revela cuando su respuesta cuenta.

## Objetivos de aprendizaje

- Distinguir preferencias declaradas y reveladas en la investigación de mercados.
- Comprender por qué un mecanismo compatible con incentivos produce mejores estimaciones de disposición a pagar.
- Discutir cómo calibrar las encuestas de precios y por qué conviene no tomarlas al pie de la letra.

## Fundamento teórico

Cuando la valoración es hipotética, las personas tienden a declarar más de lo que pagan en una situación real. List y Gallet (2001) analizaron 29 estudios experimentales y estimaron que, en promedio, los valores hipotéticos exceden a los reales en un factor cercano a 3. La magnitud depende del protocolo: es distinta según se mida disposición a pagar o a aceptar, el tipo de bien y el método de obtención. Murphy, Allen, Stevens y Weatherhead (2005) reanalizaron 28 estudios que usaron el mismo mecanismo en ambas condiciones. Obtuvieron una mediana del cociente hipotético / real de 1,35, con una distribución muy asimétrica, y encontraron que los mecanismos basados en elección reducen el sesgo. El mecanismo BDM (Becker et al., 1964) se usa en investigación de mercados para obtener curvas de demanda compatibles con incentivos (Wertenbroch y Skiera, 2002).

## Reglas implementadas

1. Mismo producto, presupuesto y rango de precios que el juego de disposición a pagar (E-82).
2. Pregunta hipotética: el precio máximo que pagaría si el producto estuviera a la venta, sin consecuencias.
3. Pregunta BDM: se sortea un precio uniforme en el rango; si no supera el máximo declarado, la persona compra a ese precio y conserva el resto del presupuesto.
4. Orden configurable: primero la hipotética (por defecto), primero la BDM, o al azar por participante para controlar el efecto de orden. Como cada persona responde ambas preguntas, la primera puede anclar a la segunda y achicar la diferencia. Por eso el informe separa los resultados por orden.
5. El sesgo hipotético solo puede medirse si la pregunta BDM tiene consecuencias reales. Sin producto ni dinero reales, ambas preguntas son en rigor hipotéticas. Se recomienda activar «El producto se entregará realmente» o pagar el presupuesto restante.

## Agentes programados

Típico (en la pregunta hipotética declara alrededor de un 35 % más que en la BDM) y aleatorio (declara lo mismo en ambas). Sirven para probar la sesión y no deben mezclarse con datos de personas.

## Variables registradas

`method`, `wtp_hyp`, `wtp`, `hyp_ratio`, `order`, `bdm_price`, `bought`, `payoff`, `rt_ms`.

## Indicadores de resultados

Disposición a pagar media en cada pregunta, cociente mediano hipotética / BDM, porcentaje que declara más en la hipotética, curvas de demanda superpuestas y diagrama de dispersión individual.

## Preguntas para la discusión en clase

- ¿Por qué la gente dice que pagaría más de lo que paga?
- Si una encuesta de precios dice que el 60 % compraría a 100 Bs, ¿cuántos comprarían en realidad?
- ¿Qué técnicas usaría para reducir el sesgo hipotético: recordar el presupuesto, preguntar por la certeza, usar elecciones en lugar de montos?

## Referencias

Becker, G. M., DeGroot, M. H., & Marschak, J. (1964). Measuring utility by a single-response sequential method. *Behavioral Science, 9*(3), 226–232. https://doi.org/10.1002/bs.3830090304

List, J. A., & Gallet, C. A. (2001). What experimental protocol influence disparities between actual and hypothetical stated values? *Environmental and Resource Economics, 20*(3), 241–254. https://doi.org/10.1023/A:1012791822804

Murphy, J. J., Allen, P. G., Stevens, T. H., & Weatherhead, D. (2005). A meta-analysis of hypothetical bias in stated preference valuation. *Environmental and Resource Economics, 30*(3), 313–325. https://doi.org/10.1007/s10640-004-3332-z

Wertenbroch, K., & Skiera, B. (2002). Measuring consumers' willingness to pay at the point of purchase. *Journal of Marketing Research, 39*(2), 228–241. https://doi.org/10.1509/jmkr.39.2.228.19086
