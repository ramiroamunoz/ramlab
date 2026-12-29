| Campo | Contenido |
| --- | --- |
| Nombre | Efecto Dotación (vendedores, compradores y electores) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F1. Decisión individual |
| Participantes | 1 por partida; se recomiendan 15 o más por papel |
| Modalidades | Individual (cada participante responde por su cuenta) |
| Duración estimada | 10 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Individual, lista de precios entre sujetos |

## Descripción

Al azar, algunas personas reciben un objeto (vendedores), otras pueden comprarlo (compradores) y otras eligen entre el objeto y dinero (electores). Cada una responde una lista de precios. Los electores están en la misma situación económica que los vendedores, porque terminarán con el objeto o con dinero; aun así, los vendedores suelen pedir mucho más. La diferencia se atribuye a que desprenderse de algo propio se vive como una pérdida.

## Objetivos de aprendizaje

- Distinguir disposición a pagar y disposición a aceptar.
- Relacionar el efecto dotación con la aversión a la pérdida.
- Discutir implicaciones para negociación, devoluciones, pruebas gratuitas y valoración de bienes.

## Fundamento teórico

Kahneman, Knetsch y Thaler (1990) repartieron tazas al azar y midieron valoraciones con listas de precios. En su experimento 6 (77 estudiantes), las medianas fueron 7,12 dólares para vendedores, 3,12 para electores y 2,87 para compradores, en una lista de 0 a 9,25 dólares. Que los electores se parecieran a los compradores indica que la brecha nace de la propiedad y no de restricciones de dinero.

## Reglas implementadas

1. El papel se asigna al azar entre los tres (o entre vendedor y comprador), o se fija para usar el sistema de tratamientos.
2. Lista de precios de 0,5 a 9,5 en saltos de 0,5 (configurable). Cada fila se codifica como objeto o dinero; la valoración es el punto medio del cambio.
3. Con BDM activado, se sortea un precio y se informa qué intercambio corresponde; el docente lo ejecuta fuera de la plataforma.

## Variantes disponibles

Objeto, asignación de papeles, lista de precios, BDM y unidad.

## Agentes programados

Con efecto dotación (proporciones del experimento 6), sin efecto dotación y aleatorio.

## Variables registradas

`val_role`, `valuation`, `switch_row`, `censored`, `consistent`, `bdm_price`, `trade`, `rt_ms`.

## Indicadores de resultados

Medianas por papel y razón vendedores / compradores, con la referencia publicada (2,48).

## Preguntas para la discusión en clase

- ¿Por qué el vendedor y el elector, que enfrentan la misma elección final, valoran distinto?
- ¿Cómo influye el efecto dotación en una negociación o en la venta de un auto usado?
- ¿Por qué funcionan las pruebas gratuitas y las garantías de devolución?

## Referencias

Kahneman, D., Knetsch, J. L., & Thaler, R. H. (1990). Experimental tests of the endowment effect and the Coase theorem. *Journal of Political Economy, 98*(6), 1325–1348. https://doi.org/10.1086/261737
