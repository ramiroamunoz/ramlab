| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Riesgo Moral (principal y agente) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Simulación didáctica inspirada en conceptos teóricos |
| Familia mecánica | F3. Diádico secuencial de varias etapas |
| Participantes | 2 por pareja (principal y agente) |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 15 a 25 minutos |
| Complejidad | 3 de 4 |
| Tipo de interacción | Secuencial (contrato, aceptación y esfuerzo), repetida |

## Descripción

Un principal, dueño de un proyecto, ofrece a un agente un contrato con un salario fijo y un bono. El agente lo acepta o lo rechaza y, si acepta, elige su esfuerzo. El esfuerzo alto cuesta al agente pero aumenta la probabilidad de éxito del proyecto. Si el principal no observa el esfuerzo, solo puede premiar el resultado, y el bono debe ser lo bastante alto para que al agente le convenga esforzarse.

## Objetivos de aprendizaje

- Formular las restricciones de participación y de compatibilidad de incentivos de un contrato.
- Calcular el bono mínimo que induce esfuerzo alto con esfuerzo oculto y con esfuerzo observable.
- Discutir el costo de agencia y las respuestas recíprocas que no predice el modelo estándar.

## Fundamento teórico

Holmström (1979) analizó la relación principal–agente cuando las acciones del agente no son observables y mostró cómo debe usarse la información disponible para diseñar incentivos. En la versión implementada, con esfuerzo oculto el bono se paga si el proyecto tiene éxito, y el esfuerzo alto conviene si (p_H − p_L)·b ≥ c. Con los valores por defecto (éxito 0,8 con esfuerzo alto y 0,3 con bajo, costo 20), el bono mínimo es 40; el contrato más barato para el principal, con salarios no negativos, es salario 0 y bono 40, con una ganancia esperada de 48. Si el esfuerzo es observable, basta un bono de 20 por esforzarse y un salario de 10, con ganancia esperada de 50. La diferencia (2) es el costo de agencia en este ejemplo. Keser y Willinger (2000) estudiaron en el laboratorio los contratos que ofrecen los principales cuando la acción del agente está oculta y, a partir de ellos, propusieron una teoría de «oferta justa»: el principal asegura al agente contra pérdidas y le deja como máximo la mitad del excedente. En un experimento posterior, esa teoría predijo los contratos mejor que la teoría de agencia estándar, aunque su ventaja disminuía al reducirse el excedente esperado (Keser y Willinger, 2007).

Esta es una simulación didáctica con agentes neutrales al riesgo y responsabilidad limitada (salarios no negativos); no reproduce el protocolo de un experimento publicado.

## Reglas implementadas

1. El principal ofrece un salario fijo y un bono enteros, dentro de los máximos configurados.
2. El agente acepta o rechaza. Si rechaza, el agente recibe su alternativa y el principal 0.
3. Si acepta, el agente elige esfuerzo alto o bajo. El sistema sortea el éxito con la probabilidad correspondiente.
4. Principal: ingreso (si hay éxito) − salario − bono pagado. Agente: salario + bono recibido − costo del esfuerzo alto.
5. Con esfuerzo oculto, el bono se paga por éxito y el principal no ve el esfuerzo. Con esfuerzo observable, el bono se paga por esfuerzo alto.

## Variantes disponibles

Ingreso del proyecto, probabilidades de éxito, costo del esfuerzo, alternativa del agente, máximos de salario y bono, y observabilidad del esfuerzo.

## Agentes programados

Contrato óptimo (principal: el contrato más barato que induce esfuerzo si le conviene; agente: maximiza su pago esperado), recíproco (principal generoso; agente que se esfuerza si recibe al menos un tercio del excedente esperado) y aleatorio.

## Variables registradas

`is_principal`, `wage`, `bonus`, `accepted`, `effort_high`, `success`, `incentive_compatible`, `min_bonus`, `agent_expected`, `observable`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Contrato medio por ronda frente al bono mínimo, tasa de aceptación y tasa de esfuerzo alto con bono suficiente e insuficiente.

## Preguntas para la discusión en clase

- ¿Por qué un salario fijo alto no basta para inducir esfuerzo?
- ¿Cuánto vale para el principal poder observar el esfuerzo?
- ¿Por qué algunos agentes se esfuerzan aunque el bono no lo justifique?

## Referencias

Holmström, B. (1979). Moral hazard and observability. *The Bell Journal of Economics, 10*(1), 74–91.

Keser, C., & Willinger, M. (2007). Theories of behavior in principal–agent relationships with hidden action. *European Economic Review, 51*(6), 1514–1533. https://doi.org/10.1016/j.euroecorev.2006.10.007

Keser, C., & Willinger, M. (2000). Principals' principles when agents' actions are hidden. *International Journal of Industrial Organization, 18*(1), 163–185. https://doi.org/10.1016/S0167-7187(99)00038-7
