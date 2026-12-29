| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Negociación Salarial (la primera oferta como ancla) |
| Categoría | F. Comportamiento organizacional y negociación |
| Tipo | Experimento clásico documentado (negociación distributiva con valores propios) |
| Familia mecánica | F3. Negociación con conversación |
| Participantes | 2 por pareja |
| Modalidades | Entre participantes (o contra un agente de concesiones) |
| Duración estimada | 10 a 15 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Chat libre y ofertas formales hasta un acuerdo o el plazo |

## Descripción

Una persona representa a una empleadora y otra es candidata a un puesto. Negocian un sueldo mensual por chat y mediante ofertas formales. Cada parte conoce solo su propio límite (el candidato, 5.000 como mínimo; la empleadora, 7.000 como máximo, por defecto). El acuerdo se cierra cuando una parte acepta la última oferta formal de la otra; sin acuerdo antes del plazo, ambas reciben 0.

## Objetivos de aprendizaje

- Identificar la zona de posible acuerdo y el precio de reserva en una negociación distributiva.
- Analizar el efecto ancla de la primera oferta.
- Practicar estrategias para neutralizar un ancla (pensar en las alternativas y en el límite de la otra parte).

## Fundamento teórico

Galinsky y Mussweiler (2001) encontraron, en tres experimentos de compraventa, que quien hacía la primera oferta, comprador o vendedor, obtenía un mejor resultado, y que la primera oferta predecía con fuerza el precio final. El efecto desaparecía cuando la parte que recibía la primera oferta se concentraba en información contraria al ancla, como las alternativas o el precio de reserva de la otra parte, o su propio objetivo. RAM LAB permite asignar quién debe hacer la primera oferta formal (empleadora, candidato o al azar por pareja), lo que convierte el diseño en un experimento: comparar el excedente obtenido por quien ofertó primero con el de la otra parte.

## Reglas implementadas

1. Límites privados: mínimo del candidato y máximo de la empleadora (la configuración exige una zona de acuerdo positiva).
2. Chat libre durante toda la negociación; solo las ofertas formales tienen efecto.
3. Si hay regla de primera oferta, la parte designada debe hacer la primera oferta formal.
4. Máximo de ofertas formales por pareja; agotadas, solo se puede aceptar la última de la otra parte.
5. Pagos: candidato (S − mínimo)/escala; empleadora (máximo − S)/escala; sin acuerdo, 0.

## Variantes disponibles

Regla de primera oferta, minutos, máximo de ofertas, límites y escala de puntos.

## Agentes programados

Divide la diferencia: abre lejos de su límite, concede un 20 % de la distancia en cada oferta y acepta ofertas dentro de su límite que superen la mitad de la zona de acuerdo. No escribe en el chat.

## Variables registradas

`first_rule`, `first_by`, `first_offer`, `agreed`, `salary`, `offers`, `made_first`, `surplus_share`, `seconds`, `rt_ms`. Los mensajes se descargan aparte (CSV con códigos anónimos).

## Indicadores de resultados

Porcentaje de parejas con acuerdo, sueldo medio, excedente de quien ofertó primero frente a la otra parte, y diagrama de dispersión entre primera oferta y sueldo acordado.

## Preguntas para la discusión en clase

- ¿Le convino hacer la primera oferta? ¿Qué tan ambiciosa fue?
- ¿Qué hizo cuando recibió una primera oferta extrema?
- ¿Qué información le habría servido conocer de la otra parte?

## Referencias

Galinsky, A. D., & Mussweiler, T. (2001). First offers as anchors: The role of perspective-taking and negotiator focus. *Journal of Personality and Social Psychology, 81*(4), 657–669. https://doi.org/10.1037/0022-3514.81.4.657
