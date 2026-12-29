| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Elección de Productos (efecto compromiso) |
| Categoría | E. Marketing y comportamiento del consumidor |
| Tipo | Experimento clásico documentado (estímulos propios) |
| Familia mecánica | F2. Viñeta o elección con condiciones |
| Participantes | 1 por partida; se recomiendan 45 o más |
| Modalidades | Individual |
| Duración estimada | 5 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, elección entre sujetos |

## Descripción

En tres productos (plan de internet, departamento, celular) hay tres versiones que cambian precio por calidad: X es la más económica, Z la superior y Y queda en el medio. Al azar, en cada producto la persona ve el par X-Y, el par Y-Z o las tres. Si Y gana proporción frente a X y frente a Z cuando aparece como opción intermedia, hay efecto compromiso.

## Objetivos de aprendizaje

- Explicar el efecto compromiso y su relación con la aversión a los extremos.
- Distinguirlo del efecto señuelo (aquí ninguna opción domina a otra).
- Aplicarlo al diseño de líneas de producto y escalas de precios.

## Fundamento teórico

Simonson (1989) mostró que una alternativa gana participación cuando se convierte en la opción intermedia de un conjunto, y lo explicó por la facilidad de justificar una elección de compromiso cuando hay incertidumbre sobre qué atributo pesa más. La medida usual compara la proporción de Y frente a X en el par y en el trío (ignorando las elecciones de Z), y lo mismo frente a Z. RAM LAB usa estímulos propios en los que ninguna opción domina a otra.

## Reglas implementadas

1. Por producto se asigna al azar el par bajo, el par alto o el trío (o se fija la condición).
2. El orden de las opciones en pantalla es aleatorio.
3. Se registra la condición y la elección en cada producto.

## Variantes disponibles

Asignación de condiciones y moneda.

## Agentes programados

Busca el término medio, preferencia estable y aleatorio.

## Variables registradas

`cond_internet`, `choice_internet`, `cond_apartment`, `choice_apartment`, `cond_phone`, `choice_phone`, `chose_middle`, `n_triple`, `rt_ms`.

## Indicadores de resultados

Proporción de Y frente a X y frente a Z en el par y en el trío, y porcentaje que elige Y con tres opciones.

## Preguntas para la discusión en clase

- ¿Por qué el producto «del medio» resulta tan cómodo de elegir?
- ¿Cómo usan los restaurantes y las aerolíneas una opción premium que pocos compran?
- ¿En qué se diferencia este efecto del efecto señuelo?

## Referencias

Simonson, I. (1989). Choice based on reasons: The case of attraction and compromise effects. *Journal of Consumer Research, 16*(2), 158–174. https://doi.org/10.1086/209205
