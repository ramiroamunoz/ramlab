| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Castigo Antisocial (*Antisocial Punishment*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F5. Contribución grupal con etapa de castigo |
| Participantes | 2 a 10 por grupo (4 en el diseño original) |
| Modalidades | Entre participantes |
| Duración estimada | 20 a 30 minutos (10 rondas) |
| Complejidad | 3 de 4 |
| Tipo de interacción | Simultánea en dos etapas, repetida |

## Descripción

Es el juego de bienes públicos con castigo entre pares, con un foco distinto. Después de aportar a un fondo común, cada integrante ve los aportes de los demás y puede asignarles puntos de castigo costosos. El castigo habitual se dirige a quienes aportan poco. El castigo antisocial, en cambio, recae sobre quienes aportan igual o más que quien castiga, y puede destruir la cooperación que el castigo debería sostener.

## Objetivos de aprendizaje

- Distinguir el castigo prosocial (a quienes aportan menos) del antisocial (a quienes aportan igual o más).
- Analizar por qué la posibilidad de castigar no siempre aumenta la cooperación.
- Discutir la relación entre normas de cooperación cívica, Estado de derecho y represalias.

## Fundamento teórico

Fehr y Gächter (2000) mostraron que, cuando los integrantes pueden castigarse, los aportes al bien público aumentan y se sostienen. Herrmann, Thöni y Gächter (2008) repitieron el diseño en 16 grupos de participantes de distintas sociedades y documentaron el castigo antisocial, es decir, la sanción a quienes se comportan de forma prosocial. Encontraron que el castigo antisocial era frecuente en algunos grupos y que, donde era fuerte, eliminaba el efecto del castigo sobre la cooperación. Su intensidad se asociaba con normas débiles de cooperación cívica y con un Estado de derecho débil.

## Reglas implementadas

1. Etapa 1: cada integrante reparte su dotación entre una cuenta privada y el fondo común, que se multiplica y se reparte por igual.
2. Etapa 2 (siempre activa en esta variante): cada uno ve los aportes anónimos y asigna de 0 al máximo de puntos a cada uno de los demás. Cada punto cuesta 1 a quien castiga y resta 3 a quien lo recibe (configurables).
3. Para cada persona se registran por separado los puntos dirigidos a quienes aportaron igual o más que ella (castigo antisocial) y a quienes aportaron menos.
4. Los valores por defecto (4 integrantes, 20 fichas, retorno marginal per cápita de 0,4, hasta 10 puntos, costo 1 e impacto 3) siguen el diseño de Herrmann et al. (2008); conviene jugar 10 rondas con grupos fijos.

## Variantes disponibles

Las mismas del juego de bienes públicos: tamaño del grupo, dotación, multiplicador, información y parámetros del castigo. Para comparar con y sin castigo, cree además un experimento del juego de bienes públicos sin castigo.

## Agentes programados

Los del juego de bienes públicos: condicional, aprovechador, aporte total y aleatorio.

## Variables registradas

`contribution`, `contribution_pct`, `punish_given`, `punish_received`, `punish_antisocial`, `punish_prosocial`, `others_avg`, `payoff_stage1`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Aporte medio, castigo recibido, porcentaje de los puntos que fue antisocial y evolución de los aportes por ronda.

## Preguntas para la discusión en clase

- ¿Recibió castigo alguien que aportó mucho? ¿Por qué pudo ocurrir?
- ¿El castigo mejoró o empeoró la cooperación del grupo?
- ¿Qué condiciones de una sociedad favorecen el castigo antisocial?

## Referencias

Fehr, E., & Gächter, S. (2000). Cooperation and punishment in public goods experiments. *American Economic Review, 90*(4), 980–994. https://doi.org/10.1257/aer.90.4.980

Herrmann, B., Thöni, C., & Gächter, S. (2008). Antisocial punishment across societies. *Science, 319*(5868), 1362–1367. https://doi.org/10.1126/science.1153808
