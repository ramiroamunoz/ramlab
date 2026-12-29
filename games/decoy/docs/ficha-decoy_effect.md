| Campo | Contenido |
| --- | --- |
| Nombre | Efecto Señuelo (dominancia asimétrica) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado (estímulos propios) |
| Familia mecánica | F2. Viñeta o elección con condiciones |
| Participantes | 1 por partida; se recomiendan 30 o más |
| Modalidades | Individual (cada participante responde por su cuenta) |
| Duración estimada | 5 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, elección entre sujetos |

## Descripción

En tres situaciones de compra, la opción A tiene más calidad y mayor precio que B. Al azar, cada participante ve solo A y B, o además un señuelo: una opción peor y más cara que A (señuelo de A) o peor y más cara que B (señuelo de B). Casi nadie elige el señuelo, pero su sola presencia aumenta la elección de la opción que lo domina.

## Objetivos de aprendizaje

- Explicar el principio de regularidad y por qué el efecto señuelo lo viola.
- Identificar opciones dominadas en una oferta comercial.
- Discutir el uso ético de la arquitectura de opciones en precios y planes.

## Fundamento teórico

Huber, Payne y Puto (1982) mostraron que agregar una alternativa asimétricamente dominada aumenta la proporción que elige la alternativa dominante, lo que contradice la regularidad (agregar opciones no debería aumentar la participación de una opción existente) y la hipótesis de similitud. RAM LAB reproduce el diseño con productos y cifras propios, pensados para el contexto local. Se comprobó por programa que cada señuelo está dominado solo por su objetivo y que A y B no se dominan entre sí.

## Reglas implementadas

1. Tres productos: plan de internet, departamento en alquiler y teléfono celular.
2. Por producto se asigna al azar sin señuelo, señuelo de A o señuelo de B (o se fija la condición para usar el sistema de tratamientos). El orden de las opciones es aleatorio.
3. Se registra la condición y la elección en cada producto, y cuántas veces se eligió la opción que domina al señuelo.

## Variantes disponibles

Asignación de condiciones y moneda.

## Agentes programados

Atraído por el señuelo, preferencia estable y aleatorio.

## Variables registradas

`cond_internet`, `choice_internet`, `cond_apartment`, `choice_apartment`, `cond_phone`, `choice_phone`, `chose_dominating`, `n_with_decoy`, `rt_ms`.

## Indicadores de resultados

Porcentaje que elige A con señuelo de A y con señuelo de B, diferencia en puntos porcentuales y porcentaje que elige el señuelo.

## Preguntas para la discusión en clase

- ¿Por qué una opción que nadie elige cambia lo que elige la mayoría?
- ¿Dónde ha visto señuelos en menús, planes de telefonía o suscripciones?
- ¿Cuándo el uso de un señuelo deja de ser una estrategia legítima?

## Referencias

Huber, J., Payne, J. W., & Puto, C. (1982). Adding asymmetrically dominated alternatives: Violations of regularity and the similarity hypothesis. *Journal of Consumer Research, 9*(1), 90–98. https://doi.org/10.1086/208899
