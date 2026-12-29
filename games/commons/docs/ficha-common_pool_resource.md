| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Bienes Comunes (*Common-Pool Resource Game*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F5. Contribución o extracción grupal |
| Participantes | 2 a 12 por grupo (8 en el diseño original) |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 15 a 30 minutos |
| Complejidad | 3 de 4 |
| Tipo de interacción | Simultánea, repetida |

## Descripción

Cada integrante reparte sus fichas entre un mercado seguro, de rendimiento fijo, y un recurso común, como un caladero o un acuífero. El rendimiento por ficha del recurso cae a medida que el grupo invierte más en él. A cada persona le conviene invertir más de lo que convendría al grupo, y la suma de esas decisiones disipa la renta del recurso.

## Objetivos de aprendizaje

- Distinguir un recurso de uso común (rival y de exclusión difícil) de un bien público.
- Calcular el equilibrio de Nash y el óptimo del grupo, y medir la renta que se pierde.
- Discutir las instituciones que permiten a las comunidades gestionar sus recursos comunes.

## Fundamento teórico

Walker, Gardner y Ostrom (1990) diseñaron este entorno para poner a prueba los modelos no cooperativos de recursos de acceso limitado. Ocho participantes recibían 10 o 25 fichas. El mercado 1 rendía 5 centavos por ficha y el mercado 2, el recurso, producía 23X − 0,25X², repartido en proporción a lo invertido. Ostrom, Gardner y Walker (1994) ampliaron el programa con comunicación, sanciones y reglas propias del grupo. Con 25 fichas, el equilibrio simétrico de Nash es de 8 fichas por persona (X = 64) y el óptimo es X = 36. En el equilibrio, el grupo obtiene cerca del 39,5 % de la renta máxima, según la fórmula implementada.

## Reglas implementadas

1. Cada integrante invierte de 0 a e fichas en el recurso; el resto rinde w por ficha.
2. El recurso produce F(X) = aX − bX², repartido en proporción a lo invertido; cada ficha rinde a − bX y puede rendir menos que cero si el grupo sobreexplota.
3. Equilibrio simétrico de Nash por persona: (a − w) / (b(n + 1)). Óptimo del grupo: X = (a − w) / (2b).
4. Al final de cada ronda se informa la inversión total del grupo, sin revelar las individuales (configurable).

## Variantes disponibles

Tamaño del grupo, fichas, coeficientes de la producción, rendimiento del mercado seguro e información al final de la ronda. Los valores por defecto reproducen el diseño de 25 fichas.

## Agentes programados

Equilibrio de Nash, óptimo del grupo, explotador (todo al recurso) y adaptativo (promedia su inversión anterior con la de los demás).

## Variables registradas

`invest`, `group_invest`, `return_per_token`, `rent_pct`, `nash_invest`, `optimal_invest`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Inversión media frente a Nash y al óptimo, renta obtenida como porcentaje de la máxima y evolución por ronda.

## Preguntas para la discusión en clase

- ¿Por qué el grupo invierte más de lo que le conviene?
- ¿Qué reglas aplicaría una comunidad real para evitarlo?
- ¿En qué se diferencia este problema del juego de bienes públicos?

## Referencias

Ostrom, E., Gardner, R., & Walker, J. (1994). *Rules, games, and common-pool resources*. University of Michigan Press.

Walker, J. M., Gardner, R., & Ostrom, E. (1990). Rent dissipation in a limited-access common-pool resource: Experimental evidence. *Journal of Environmental Economics and Management, 19*(3), 203–211. https://doi.org/10.1016/0095-0696(90)90069-B

## Uso como Cooperación Comunitaria (G-119)

Este juego cubre también el ítem G-119. El programa de investigación de Ostrom, Gardner y Walker (1994) estudió cómo las comunidades que comparten un recurso (pesca, riego, pastos) logran o no evitar la sobreexplotación. En clase puede presentarse como una comunidad que comparte un recurso local y discutir qué reglas propias, como la comunicación o las sanciones, ayudarían a sostenerlo.
