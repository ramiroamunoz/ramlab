| Campo | Contenido |
| --- | --- |
| Nombre | Competencia con Liderazgo (*Stackelberg Leadership*) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F9. Competencia oligopólica multirronda |
| Participantes | 2 a 6 empresas por mercado (una líder) |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 15 a 30 minutos |
| Complejidad | 3 de 4 |
| Tipo de interacción | Secuencial (líder y luego seguidoras), repetida |

## Descripción

Es el mercado de Cournot con un cambio en el orden de las decisiones: una empresa líder elige primero su producción y las seguidoras la observan antes de decidir. Mover primero permite comprometerse con una cantidad grande, a la que las seguidoras responden produciendo menos. La teoría predice una ventaja para la líder y una producción total mayor que en Cournot.

## Objetivos de aprendizaje

- Resolver un juego secuencial por inducción hacia atrás.
- Explicar la ventaja de mover primero y el valor del compromiso.
- Contrastar la predicción con la conducta observada de las seguidoras.

## Fundamento teórico

Von Stackelberg (1934) analizó el duopolio en el que una empresa anticipa la reacción de la otra. Con P = a − bQ y costo c, la líder produce (a − c) / (2b) y cada seguidora produce (a − c − b·qL) / (b(nF + 1)), donde nF es el número de seguidoras. Huck, Müller y Normann (2001) compararon duopolios de Stackelberg y de Cournot en el laboratorio. Con cualquier forma de emparejamiento, los mercados de Stackelberg produjeron más que los de Cournot y fueron, por tanto, más eficientes; con parejas al azar, la producción total superó incluso la del equilibrio perfecto en subjuegos. Las decisiones se apartaron considerablemente de ese equilibrio, y los autores vinculan esas desviaciones con la aversión de las seguidoras a la desigualdad desventajosa.

## Reglas implementadas

1. La líder elige su cantidad; las seguidoras esperan.
2. Las seguidoras ven la cantidad de la líder y eligen a la vez la suya.
3. El precio y las ganancias se calculan como en Cournot: P = max(0, a − b·Q) y ganancia (P − c) × cantidad.
4. Con los valores por defecto y dos empresas, el equilibrio perfecto en subjuegos es 49,5 para la líder y 24,75 para la seguidora.
5. Los papeles se asignan al formar los mercados; con rondas repetidas pueden sortearse o alternarse según la configuración del motor.

## Variantes disponibles

Número de seguidoras, demanda, costo, producción máxima e información al final de la ronda.

## Agentes programados

Equilibrio (líder: cantidad de Stackelberg; seguidora: mejor respuesta exacta a la líder), mejor respuesta, colusivo e imitador.

## Variables registradas

`choice`, `is_leader`, `market_total`, `market_price`, `sales`, `nash_choice`, `collusive_choice`, `group_size`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Cantidad media de la líder y de las seguidoras frente a sus equilibrios, colusión y ganancia media por ronda.

## Preguntas para la discusión en clase

- ¿Por qué le conviene a la líder producir más que en Cournot?
- ¿Por qué una seguidora podría producir más de lo que le conviene cuando la líder se queda con la mayor parte del mercado?
- ¿Qué ejemplos de compromiso estratégico observa en mercados reales?

## Referencias

Huck, S., Müller, W., & Normann, H.-T. (2001). Stackelberg beats Cournot: On collusion and efficiency in experimental markets. *The Economic Journal, 111*(474), 749–765.

von Stackelberg, H. (1934). *Marktform und Gleichgewicht*. Springer.
