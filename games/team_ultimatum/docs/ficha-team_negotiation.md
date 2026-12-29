| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Negociación de Equipos (ultimátum entre grupos que deliberan) |
| Categoría | F. Comportamiento organizacional y negociación |
| Tipo | Experimento clásico documentado (Bornstein y Yaniv, 1998; deliberación por chat en lugar de cara a cara) |
| Familia mecánica | F3. Negociación con conversación |
| Participantes | 6 por grupo (dos equipos de 3) o 2 en el control individual |
| Modalidades | Entre participantes · Individual contra agente (control) |
| Duración estimada | 10 a 20 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Secuencial: oferta del equipo proponente y respuesta del equipo respondedor, con deliberación interna por chat |

## Descripción

Un equipo proponente decide cuánto ofrecer de una suma a un equipo respondedor, que acepta o rechaza. Si acepta, cada equipo reparte su parte en partes iguales entre sus integrantes; si rechaza, nadie recibe nada. Cada equipo conversa por su propio chat, que el otro equipo no ve, y luego cada integrante registra la decisión. El control es el mismo juego entre dos personas, sin chat.

## Objetivos de aprendizaje

- Comparar decisiones individuales y de grupo en una negociación.
- Discutir si los grupos se comportan de forma más «racional» (más cercana al interés propio) que los individuos.
- Analizar cómo un equipo llega a una postura común antes de negociar.

## Fundamento teórico

En el juego del ultimátum, la teoría basada en el interés propio predice que el proponente ofrecerá lo mínimo y que el respondedor aceptará cualquier oferta positiva. Con individuos, las ofertas suelen ser mucho mayores y las ofertas bajas se rechazan con frecuencia. Bornstein y Yaniv (1998) compararon el juego entre individuos con el mismo juego entre grupos de tres personas que deliberaban juntas, con una suma tres veces mayor para los grupos, que se repartía en partes iguales entre sus integrantes. En ambos experimentos, los grupos ofrecieron menos que los individuos; pero, a juzgar por la baja tasa de rechazos en los dos tratamientos, los grupos también estuvieron dispuestos a aceptar menos. En el original, los grupos deliberaban cara a cara. RAM LAB usa un chat por equipo y exige una decisión unánime, con intentos repetidos y una regla de desempate. Esta es una adaptación que conviene declarar al informar resultados.

## Reglas implementadas

1. La suma total es la suma por integrante multiplicada por el tamaño del equipo (o una sola vez en el control).
2. Cada integrante del equipo proponente registra una oferta. Si todas coinciden, esa es la oferta del equipo; si no, se muestran y se repite hasta el número de intentos; agotados, se usa la mediana.
3. El equipo respondedor vota aceptar o rechazar con la misma regla de unanimidad; agotados los intentos, decide la mayoría (un empate cuenta como rechazo).
4. Los chats de cada equipo están abiertos durante toda la ronda y son independientes.

## Variantes disponibles

Estructura (equipos o individuos), integrantes por equipo, suma por integrante, intentos para la unanimidad, unidad, rondas y emparejamiento.

## Agentes programados

Equitativo (ofrece 40 %, acepta desde 20 %), interesado (ofrece 20 %, acepta cualquier oferta positiva) y exigente (ofrece 50 %, rechaza menos de 35 %). Los agentes no conversan.

## Variables registradas

`structure`, `side`, `pie`, `offer`, `offer_pct`, `accepted`, `my_first`, `attempts_used`, `unanimous`, `rt_ms`. Los mensajes se descargan aparte desde la página de la sesión (CSV con códigos anónimos).

## Indicadores de resultados

Oferta media como porcentaje del total y tasa de rechazo, por estructura; porcentaje de decisiones unánimes.

## Preguntas para la discusión en clase

- ¿Su equipo ofreció más o menos de lo que usted habría ofrecido solo?
- ¿Quién influyó más en la decisión del equipo? ¿Por qué?
- ¿Qué pasa en una negociación real cuando del otro lado hay un comité y no una persona?

## Referencias

Bornstein, G., & Yaniv, I. (1998). Individual and group behavior in the ultimatum game: Are groups more "rational" players? *Experimental Economics, 1*(1), 101–108. https://doi.org/10.1023/A:1009914001822
