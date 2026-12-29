| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Señalización (educación como señal) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Simulación didáctica inspirada en conceptos teóricos |
| Familia mecánica | F3. Diádico secuencial |
| Participantes | 2 por pareja (trabajadora y empleador) |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 15 a 25 minutos |
| Complejidad | 3 de 4 |
| Tipo de interacción | Secuencial con información privada, repetida |

## Descripción

El sistema sortea la productividad de la trabajadora (alta o baja), que solo ella conoce. La trabajadora elige cuánta educación adquirir; la educación no la hace más productiva, pero le cuesta más si su productividad es baja. El empleador ve la educación y decide si le asigna el puesto calificado o el no calificado. Si la educación cuesta lo suficiente a la productividad baja, solo la alta está dispuesta a adquirirla, y la educación se vuelve una señal creíble.

## Objetivos de aprendizaje

- Explicar por qué una acción costosa puede transmitir información privada.
- Encontrar el nivel de educación que separa los tipos (condición de cruce simple).
- Distinguir equilibrios separadores y agrupadores, y discutir el costo social de la señal.

## Fundamento teórico

Spence (1973) mostró que, si el costo de la señal es menor para los trabajadores más productivos, puede existir un equilibrio en el que solo ellos adquieren educación y el empleador paga según la señal, aunque la educación no aumente la productividad. Con los valores por defecto (salario calificado 100, no calificado 40, costo por nivel 10 para la productividad alta y 25 para la baja), la productividad baja no imita un nivel de educación 3 o mayor (100 − 75 = 25 < 40), mientras que la alta todavía gana con él (100 − 30 = 70 > 40). Sin señal, al empleador le conviene el puesto no calificado (0 frente a 20 de ganancia esperada). Brandts y Holt (1992) estudiaron en el laboratorio juegos de señalización de este tipo para evaluar qué equilibrios predicen mejor la conducta.

Esta es una simulación didáctica: los parámetros son ilustrativos y no reproducen el protocolo de un experimento publicado.

## Reglas implementadas

1. Se sortea la productividad (alta con la probabilidad configurada). Solo la trabajadora la conoce.
2. La trabajadora elige un nivel de educación entero entre 0 y el máximo.
3. El empleador ve la educación y elige el puesto.
4. Pagos: cada persona recibe un monto inicial; la trabajadora suma el salario y resta el costo de la educación; el empleador suma la producción y resta el salario.
5. Al final de la ronda el empleador puede conocer la productividad real (configurable).

## Variantes disponibles

Probabilidad inicial, educación máxima, costos por tipo, salarios, producciones, monto inicial y revelación posterior. La configuración se valida para que la educación cueste más a la productividad baja.

## Agentes programados

Separador (alta: nivel separador; baja: 0; empleador: puesto calificado desde ese nivel), agrupador y aleatorio.

## Variables registradas

`is_worker`, `worker_high`, `education`, `job_qualified`, `separating_level`, `pooling_job_qualified`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Educación media por tipo y ronda, porcentaje de decisiones coherentes con la separación y probabilidad de recibir el puesto calificado según la educación observada.

## Preguntas para la discusión en clase

- ¿Por qué la educación informa aunque no aumente la productividad?
- ¿Qué pasaría si estudiar costara lo mismo a ambos tipos?
- ¿Quién paga el costo de la señal y qué consecuencias tiene para la sociedad?

## Referencias

Brandts, J., & Holt, C. A. (1992). An experimental test of equilibrium dominance in signaling games. *The American Economic Review, 82*(5), 1350–1365.

Spence, M. (1973). Job market signaling. *The Quarterly Journal of Economics, 87*(3), 355–374. https://doi.org/10.2307/1882010

## Uso como Selección de Personal (F-112)

Este juego cubre también el ítem F-112. El modelo de Spence (1973) es un modelo de contratación: el empleador no observa la productividad de quien se postula y decide el puesto según una señal costosa (la educación). La discusión puede orientarse a qué información usan las organizaciones al seleccionar personal y cuándo una credencial informa sobre la productividad y cuándo solo filtra.
