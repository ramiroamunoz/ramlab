| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Castigo a Terceros (*Third-Party Punishment Game*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F3. Secuencial con roles asimétricos |
| Participantes | 3 por grupo |
| Modalidades | Entre participantes · Individual contra agentes |
| Duración estimada | 10 a 15 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Secuencial o simultánea (método de estrategia) |

## Descripción

Un juego del dictador con un observador. La Persona A reparte su dotación con la Persona B, que no tiene nada. La Persona C no se ve afectada por el reparto, pero puede renunciar a parte de su propia dotación para reducir el pago de A. Si C castiga, lo hace para hacer cumplir una norma de reparto, no para defenderse.

## Objetivos de aprendizaje

- Distinguir el castigo de segundas partes (la víctima castiga) del castigo de terceros (castiga un observador no afectado).
- Medir la norma de reparto implícita a partir de cuánto se castiga cada transferencia.
- Discutir el papel del castigo descentralizado en el sostenimiento de normas sociales.

## Fundamento teórico

Fehr y Fischbacher (2004) diseñaron el juego para estudiar si las personas castigan violaciones de normas que no las perjudican. En su diseño, el dictador recibe 100 unidades, el receptor 0 y el tercero 50; cada punto de castigo cuesta una unidad al tercero y quita tres al dictador. Encontraron que una parte importante de los terceros castiga las transferencias menores a la mitad, y que el castigo aumenta cuanto más se aleja la transferencia del reparto igualitario. El castigo de terceros resultó más débil que el de las propias víctimas, pero suficiente para revelar una norma de igualdad. El juego se usa desde entonces como herramienta para estudiar el contenido de las normas sociales.

## Reglas implementadas

1. Roles sorteados: A (dictador), B (receptor), C (tercero).
2. A transfiere 0, 10, 20, …, hasta la mitad de su dotación (el escalón es configurable).
3. C asigna de 0 a su dotación en puntos. Cada punto cuesta 1 a C y reduce el pago de A en el factor configurado (3 por defecto). El pago de A no baja de cero.
4. Método de estrategia (predeterminado, como en el diseño original): C indica los puntos para cada transferencia posible antes de conocer la real. Con la decisión directa, C decide después de ver la transferencia.

## Variantes disponibles

Dotaciones, escalón de las transferencias, efecto de cada punto y forma de decidir del tercero.

## Agentes programados

Típico (transfiere 40 % de la mitad y castiga 2 puntos por escalón faltante), egoísta (no transfiere ni castiga), igualitario (transfiere la mitad y castiga 3 puntos por escalón faltante) y aleatorio. Las reglas son propias de RAM LAB; no reproducen las frecuencias del estudio original.

## Variables registradas

`transfer`, `transfer_pct`, `points`, `deduction`, `plan_mean`, `plan_at_zero`, `payoff`, `role`, `round`, `rt_ms`.

## Indicadores de resultados

Transferencia media, porcentaje de dictadores castigados, castigo planeado ante una transferencia nula y castigo medio según la transferencia.

## Preguntas para la discusión en clase

- ¿Por qué alguien pagaría para castigar a quien no le hizo nada a él?
- ¿Qué transferencia dejó de castigarse? ¿Qué dice eso de la norma del grupo?
- ¿Qué instituciones cumplen en la sociedad el papel de la Persona C?

## Referencias

Fehr, E., & Fischbacher, U. (2004). Third-party punishment and social norms. *Evolution and Human Behavior, 25*(2), 63–87. https://doi.org/10.1016/S1090-5138(04)00005-4
