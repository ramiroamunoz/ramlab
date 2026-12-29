| Campo | Contenido |
| --- | --- |
| Nombre | Reciprocidad: Intercambio de Regalos (*Gift Exchange Game*) |
| Categoría | D. Psicología social y comportamiento colectivo (también A, n.º 12, y F) |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F3. Diádico secuencial |
| Participantes | Parejas: Empresa y Trabajador |
| Modalidades | Entre participantes o individual contra un agente |
| Duración estimada | 15 a 20 minutos para 6 a 10 rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Secuencial y diádica |

## Descripción

Una empresa ofrece un salario y, opcionalmente, pide un nivel de esfuerzo que no puede exigir. El trabajador decide cuánto esfuerzo entrega: más esfuerzo le cuesta más a él y le rinde más a la empresa. Si ambos fueran egoístas, la empresa pagaría el mínimo y el trabajador daría el mínimo; el juego muestra cuánto pesa la reciprocidad.

## Objetivos de aprendizaje

- Comprender la hipótesis del intercambio de regalos y los salarios de eficiencia.
- Medir la reciprocidad positiva como relación entre salario y esfuerzo.
- Discutir sus consecuencias para la gestión de personas: incentivos, contratos incompletos y clima laboral.

## Fundamento teórico

Akerlof (1982) propuso que los contratos laborales funcionan en parte como un intercambio de regalos: la empresa paga más que el salario de mercado y los trabajadores responden con más esfuerzo que el mínimo exigible. Fehr et al. (1993) lo pusieron a prueba en mercados experimentales: los trabajadores respondieron a salarios más altos con más esfuerzo y las empresas pagaron salarios por encima del nivel que vaciaba el mercado. RAM LAB usa los parámetros de ese diseño, tal como los reproducen Hannan et al. (2002): ganancia de la empresa (v − w)·e con v = 120, ganancia del trabajador w − c(e) − 20 y la escala de costos del esfuerzo de 0 a 18.

## Reglas implementadas

1. La Empresa ofrece un salario entero entre el mínimo (20 por defecto) y v, y, si está activado, un esfuerzo deseado no vinculante.
2. El Trabajador elige el esfuerzo entre 0,1 y 1, en pasos de 0,1. Costos: 0, 1, 2, 4, 6, 8, 10, 12, 15 y 18.
3. Empresa: (v − salario) × esfuerzo. Trabajador: salario − costo del esfuerzo − costo fijo.

## Variantes disponibles

Valor del trabajo (v), salario mínimo, costo fijo y esfuerzo deseado. Es una versión bilateral: no incluye el mercado con exceso de trabajadores del estudio original.

## Agentes programados

Recíproco, egoísta, generoso y aleatorio.

## Variables registradas

`wage`, `desired_effort`, `effort`, `effort_cost`, `employer_payoff`, `worker_payoff`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Salario y esfuerzo medios frente al equilibrio egoísta, porcentaje de esfuerzo mínimo, pendiente descriptiva esfuerzo-salario, diagrama de dispersión y evolución por ronda.

## Preguntas para la discusión en clase

- Como Empresa, ¿por qué ofreció más que el mínimo?
- Como Trabajador, ¿qué hizo cuando el salario era bajo? ¿Y cuando era alto?
- ¿Qué pasaría si la Empresa pudiera sancionar el bajo esfuerzo?

## Referencias

Akerlof, G. A. (1982). Labor contracts as partial gift exchange. *The Quarterly Journal of Economics, 97*(4), 543–569. https://doi.org/10.2307/1885099

Fehr, E., Kirchsteiger, G., & Riedl, A. (1993). Does fairness prevent market clearing? An experimental investigation. *The Quarterly Journal of Economics, 108*(2), 437–459. https://doi.org/10.2307/2118338

Hannan, R. L., Kagel, J. H., & Moser, D. V. (2002). Partial gift exchange in an experimental labor market: Impact of subject population differences, productivity differences, and effort requests on behavior. *Journal of Labor Economics, 20*(4), 923–951. https://doi.org/10.1086/342894
