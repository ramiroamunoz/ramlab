| Campo | Contenido |
| --- | --- |
| Nombre | Paradoja de Allais (efecto certeza) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F1. Decisión individual |
| Participantes | 1 por partida; cualquier número en la sesión |
| Modalidades | Individual (cada participante responde por su cuenta) |
| Duración estimada | 5 a 10 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, elecciones binarias |

## Descripción

La persona elige entre dos loterías en cuatro situaciones. Los pares 1 y 2 comparten una «consecuencia común» y los pares 3 y 4 mantienen la misma razón entre probabilidades. Según la utilidad esperada, quien prefiere la opción segura en el par 1 debería preferir la opción equivalente en el par 2, y lo mismo entre 3 y 4. La mayoría no lo hace: valora mucho más la certeza que una probabilidad alta.

## Objetivos de aprendizaje

- Formular el axioma de independencia y comprobar si las propias elecciones lo cumplen.
- Distinguir el efecto de consecuencia común del efecto de razón común.
- Relacionar el efecto certeza con la función de ponderación de probabilidades de la teoría prospectiva.

## Fundamento teórico

Allais (1953) presentó pares de elecciones que muchas personas razonables contestan de forma incompatible con la utilidad esperada. Kahneman y Tversky (1979) estudiaron versiones con montos más simples y las usaron para fundamentar la teoría prospectiva. RAM LAB reproduce sus problemas 1 a 4. En el problema 1 (N = 72), el 82 % prefirió 2.400 seguros a una lotería con 33 % de ganar 2.500, 66 % de ganar 2.400 y 1 % de nada; en el problema 2, el 83 % prefirió 2.500 con 33 % a 2.400 con 34 %. En el problema 3 (N = 95), el 80 % prefirió 3.000 seguros a 4.000 con 80 %, y en el problema 4 el 65 % prefirió 4.000 con 20 % a 3.000 con 25 %.

## Reglas implementadas

1. Se presentan los cuatro pares, en orden aleatorio si así se configura. Las letras A, B, C y D son las del artículo original.
2. Las elecciones son hipotéticas. Opcionalmente se sortea un par y se juega la opción elegida; el pago es el resultado multiplicado por el factor configurado (0,01 por defecto, de modo que 2.400 equivalen a 24 puntos).
3. Se registran las cuatro elecciones y dos indicadores: violación de consecuencia común (B en 1 y C en 2) y violación de razón común (B en 3 y C en 4).

## Variantes disponibles

Orden aleatorio o fijo, pago de una elección sorteada, multiplicador y monto inicial.

## Agentes programados

Valor esperado, teoría prospectiva (elecciones mayoritarias publicadas) y aleatorio.

## Variables registradas

`allais_p1_sure`, `allais_p2_d`, `allais_p3_sure`, `allais_p4_d`, `common_consequence_violation`, `common_ratio_violation`, `paid_item`, `paid_outcome`, `payoff`, `rt_ms`.

## Indicadores de resultados

Porcentaje que elige la opción segura o más probable en cada problema, con las referencias publicadas, y porcentajes de violación.

## Preguntas para la discusión en clase

- ¿Por qué el 1 % de quedarse sin nada pesa tanto en el problema 1?
- ¿Es un error cambiar de elección entre los pares, o una preferencia legítima?
- ¿Dónde aparece el efecto certeza en seguros, garantías o promociones?

## Referencias

Allais, M. (1953). Le comportement de l'homme rationnel devant le risque: Critique des postulats et axiomes de l'école américaine. *Econometrica, 21*(4), 503–546.

Kahneman, D., & Tversky, A. (1979). Prospect theory: An analysis of decision under risk. *Econometrica, 47*(2), 263–291. https://doi.org/10.2307/1914185
