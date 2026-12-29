| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Decisión de Compra (contabilidad mental) |
| Categoría | E. Marketing y comportamiento del consumidor |
| Tipo | Experimento clásico documentado (redacción propia, montos en bolivianos) |
| Familia mecánica | F2. Viñeta o elección con condiciones |
| Participantes | 1 por partida; se recomiendan 60 o más |
| Modalidades | Individual |
| Duración estimada | 4 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, condiciones entre sujetos |

## Descripción

Dos situaciones con condiciones independientes. En la primera, la persona iba a un concierto y perdió un billete del mismo valor que la entrada, o perdió la entrada ya comprada: ¿pagaría por una entrada? En la segunda, puede viajar 20 minutos para ahorrar Bs 35 en una calculadora barata (Bs 100) o en una cara (Bs 850), mientras compra también una chaqueta; el gasto total es igual en ambas versiones.

## Objetivos de aprendizaje

- Explicar la contabilidad mental y la asignación de gastos a cuentas.
- Reconocer la evaluación relativa de ahorros (el mismo monto pesa distinto según el precio).
- Aplicar ambos conceptos a decisiones de precio y promoción.

## Fundamento teórico

Tversky y Kahneman (1981) presentaron estos problemas para mostrar que las personas organizan sus decisiones en cuentas mentales. Comprarían otra entrada después de perder un billete (88 %), pero no tanto después de perder la entrada (46 %), porque en el segundo caso el gasto se carga a la misma cuenta y el concierto «costaría el doble». En el problema de la calculadora, 68 % viajaría para ahorrar 5 dólares en una de 15, pero solo 29 % lo haría en una de 125: el ahorro se evalúa en relación con el precio. RAM LAB adapta los montos a bolivianos manteniendo la estructura.

## Reglas implementadas

1. Al azar, cada participante recibe una combinación de condiciones (billete o entrada; calculadora barata o cara).
2. Responde sí o no en cada situación.

## Variantes disponibles

Asignación de la condición y moneda.

## Agentes programados

Sesgado (no compra tras perder la entrada y no viaja por la calculadora cara), normativo y aleatorio.

## Variables registradas

`arm`, `lost`, `buy_ticket`, `calc_price`, `travel`, `rt_ms`.

## Indicadores de resultados

Porcentaje que compra la entrada según lo perdido y porcentaje que viaja según el precio de la calculadora, con las referencias publicadas.

## Preguntas para la discusión en clase

- ¿Por qué perder la entrada parece distinto de perder el mismo dinero?
- ¿Vale lo mismo un ahorro de Bs 35 en cualquier compra?
- ¿Cómo aprovechan los vendedores la evaluación relativa de los ahorros?

## Referencias

Tversky, A., & Kahneman, D. (1981). The framing of decisions and the psychology of choice. *Science, 211*(4481), 453–458. https://doi.org/10.1126/science.7455683
