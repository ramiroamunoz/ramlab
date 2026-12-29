| Campo | Contenido |
| --- | --- |
| Nombre | Juego Halcón-Paloma (*Hawk-Dove Game*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F1. Matriz simultánea |
| Participantes | 2 por grupo |
| Modalidades | Entre participantes · Individual contra agente |
| Duración estimada | 5 a 15 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Simultánea, repetida |

## Descripción

Dos personas disputan un recurso de valor V. Cada una elige, sin conocer la elección de la otra, entre pelear (halcón) o ceder (paloma). Si ambas pelean, el conflicto cuesta C, más de lo que vale el recurso. Es el ejemplo clásico de un juego de anticoordinación: a cada uno le conviene hacer lo contrario que el otro.

## Objetivos de aprendizaje

- Identificar los dos equilibrios en estrategias puras y el equilibrio simétrico en estrategias mixtas.
- Calcular la probabilidad de equilibrio V/C y contrastarla con la frecuencia observada de halcón.
- Relacionar el juego con conflictos reales: guerras de precios, disputas territoriales o negociaciones con amenazas.

## Fundamento teórico

Maynard Smith y Price (1973) propusieron el juego para explicar por qué los conflictos entre animales suelen ser ritualizados y no escalan: si el costo de pelear supera el valor del recurso, una población de solo halcones no es estable. Con C > V, el juego tiene dos equilibrios asimétricos (uno pelea y el otro cede) y un equilibrio simétrico en el que cada jugador elige halcón con probabilidad V/C. Neugebauer, Poulsen y Schram (2008) usaron el juego en el laboratorio para contrastar modelos de equidad y reciprocidad, y encontraron una conducta mayoritariamente acorde con el interés propio.

## Reglas implementadas

1. Pagos: halcón contra halcón, (V − C)/2; halcón contra paloma, V y 0; paloma contra paloma, V/2 cada uno.
2. A cada pago se suma un monto base para evitar pagos negativos. El monto base no altera los incentivos.
3. Con los valores por defecto (V = 20, C = 30, base = 10), la probabilidad de halcón en el equilibrio mixto es 2/3.

## Variantes disponibles

Valor del recurso, costo del conflicto, monto base y la opción de mostrar la elección anterior de la pareja (útil con parejas fijas para observar reciprocidad).

## Agentes programados

Equilibrio mixto (halcón con probabilidad V/C), siempre halcón, siempre paloma y recíproco (empieza con paloma y copia la última elección de su pareja).

## Variables registradas

`hawk`, `other_hawk`, `outcome`, `value`, `cost`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Porcentaje de halcón frente a V/C, frecuencia de conflictos y evolución por ronda.

## Preguntas para la discusión en clase

- ¿Por qué no conviene ser halcón siempre, si el halcón gana cuando el otro cede?
- ¿Qué cambia si el costo del conflicto aumenta?
- ¿Qué ejemplos de mercado se parecen a este juego?

## Referencias

Maynard Smith, J., & Price, G. R. (1973). The logic of animal conflict. *Nature, 246*(5427), 15–18. https://doi.org/10.1038/246015a0

Neugebauer, T., Poulsen, A., & Schram, A. (2008). Fairness and reciprocity in the Hawk–Dove game. *Journal of Economic Behavior & Organization, 66*(2), 243–250. https://doi.org/10.1016/j.jebo.2005.12.008
