| Campo | Contenido |
| --- | --- |
| Nombre | Juego del Ultimátum (*Ultimatum Game*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F3. Diádico secuencial |
| Participantes | 2 por grupo; sin límite de grupos en paralelo (objetivo de la versión: 50 por sesión) |
| Modalidades | Entre participantes (con agente si el número es impar) · Individual contra agente programado |
| Duración estimada | 5 a 10 minutos para 1 a 3 rondas, más la discusión |
| Complejidad | 2 de 4 |
| Tipo de interacción | Secuencial (respuesta directa) o simultánea (método de estrategia) |

## Descripción

Dos personas deben repartir una suma de dinero. El proponente sugiere cómo dividirla y el respondente decide si acepta. Si acepta, cada uno recibe lo propuesto; si rechaza, ambos se quedan sin nada. El juego enfrenta el interés monetario inmediato con las normas de equidad y con la disposición a castigar un trato que se percibe injusto, aunque castigar tenga un costo propio.

## Objetivos de aprendizaje

- Contrastar la predicción del equilibrio perfecto en subjuegos con la conducta observada.
- Reconocer la equidad, la aversión a la desigualdad y la reciprocidad negativa como motivos de decisión.
- Distinguir entre la generosidad genuina y la anticipación estratégica de un rechazo (en comparación con el Juego del Dictador).
- Interpretar el efecto del encuadre (reparto frente a compraventa) y del método de respuesta.

## Fundamento teórico

Con jugadores que solo maximizan su ganancia, el respondente debería aceptar cualquier monto positivo; anticipándolo, el proponente debería ofrecer el mínimo posible. Esta es la solución por inducción hacia atrás. Güth, Schmittberger y Schwarze (1982) mostraron que la conducta real se aparta de ella: muchas ofertas se acercan a la mitad y las ofertas bajas se rechazan con frecuencia.

La literatura posterior confirmó el patrón. En su síntesis, Camerer (2003) describe ofertas medias de entre el 30 % y el 40 % de la dotación, con modas cercanas a la mitad, y rechazos frecuentes cuando la oferta queda por debajo del 20 %. El metaanálisis de Oosterbeek, Sloof y van de Kuilen (2004) estima una oferta media cercana al 40 % y una tasa de rechazo de alrededor del 16 %, con diferencias entre regiones. Los estudios en sociedades de pequeña escala mostraron, además, que las ofertas varían con las normas de cooperación e intercambio de cada comunidad (Henrich et al., 2001).

Dos familias de modelos explican estos resultados mediante preferencias sociales: la aversión a la desigualdad (Fehr & Schmidt, 1999) y el modelo de equidad, reciprocidad y competencia (Bolton & Ockenfels, 2000). En ambos, el respondente rechaza una oferta muy desigual porque la desutilidad de la desigualdad supera el valor del monto ofrecido.

## Reglas implementadas

1. El sistema forma parejas y asigna los roles de proponente y respondente.
2. El proponente elige cuánto ofrecer, entre 0 y la dotación, en múltiplos del incremento configurado.
3. **Respuesta directa:** el respondente ve la oferta y acepta o rechaza.
4. **Método de estrategia:** sin conocer la oferta, el respondente declara el mínimo que aceptaría; la oferta se acepta si lo alcanza (Selten, 1967). La revisión de Brandts y Charness (2011) concluye que este método no suele cambiar los efectos de tratamiento, aunque puede alterar algunos niveles de conducta; el metaanálisis de Oosterbeek et al. (2004) encontró que los respondentes aceptan con menos facilidad cuando se usa este método, por lo que conviene no mezclar ambos procedimientos al comparar grupos.
5. Pagos: si hay aceptación, el proponente recibe dotación − oferta y el respondente recibe la oferta; si hay rechazo, ambos reciben 0.

## Variantes disponibles

- **Encuadre de compraventa:** el proponente actúa como vendedor y fija un precio; el respondente, como comprador, recibe dotación − precio si compra. Es matemáticamente equivalente y permite estudiar el efecto del marco de intercambio documentado por Hoffman, McCabe, Shachat y Smith (1994).
- **Sin veto:** convierte el juego en el Juego del Dictador (ficha propia).
- **Rondas y emparejamiento:** pareja fija, extraños o extraños perfectos; roles aleatorios, fijos o rotativos.
- **Plazo de decisión** con política de vencimiento configurable (agente sustituto, acción por defecto o exclusión). La acción por defecto es ofrecer la mitad y aceptar.

## Agentes programados

| Perfil | Regla |
| --- | --- |
| Equitativo | Ofrece la mitad y acepta ofertas iguales o superiores al 40 %. |
| Racional | Ofrece el menor monto positivo y acepta cualquier oferta mayor que cero (predicción del equilibrio perfecto en subjuegos). |
| Umbral configurable | Ofrece y acepta según los porcentajes que fija el docente. |
| Aleatorio | Ofrece un monto al azar; acepta con probabilidad oferta ÷ (mitad de la dotación), con tope de 1. |

Las reglas de los agentes son una herramienta didáctica: no reproducen la distribución empírica de ninguna población.

## Variables registradas

`offer`, `offer_pct`, `price` (encuadre de compraventa), `accepted`, `threshold` (método de estrategia), `payoff`, `role`, `round`, `group`, `decision_origin` (persona, agente o vencimiento), `rt_ms`, además de las variables de diseño (`endowment`, `elicitation`, `frame`, `veto`). El diccionario completo se descarga desde la página de resultados.

## Indicadores de resultados

- Oferta media, mediana y desviación estándar, como porcentaje de la dotación.
- Distribución de ofertas por tramos de 10 % y tasa de aceptación en cada tramo.
- Tasa global de aceptación y evolución por ronda.
- Mínimo aceptable declarado (método de estrategia).
- Pagos medios por rol y mediana del tiempo de respuesta.

## Preguntas para la discusión en clase

- ¿Por qué alguien rechazaría dinero que recibiría gratis?
- ¿Las ofertas generosas reflejan altruismo o miedo al rechazo? ¿Qué cambiaría en el Juego del Dictador?
- ¿Cambió la conducta entre rondas? ¿Influyó volver a encontrar a la misma pareja?
- ¿Qué implicaciones tiene el resultado para una negociación de precios o salarios?

## Referencias

Bolton, G. E., & Ockenfels, A. (2000). ERC: A theory of equity, reciprocity, and competition. *American Economic Review, 90*(1), 166–193. https://doi.org/10.1257/aer.90.1.166

Brandts, J., & Charness, G. (2011). The strategy versus the direct-response method: A first survey of experimental comparisons. *Experimental Economics, 14*(3), 375–398. https://doi.org/10.1007/s10683-011-9272-x

Camerer, C. F. (2003). *Behavioral game theory: Experiments in strategic interaction*. Princeton University Press.

Fehr, E., & Schmidt, K. M. (1999). A theory of fairness, competition, and cooperation. *The Quarterly Journal of Economics, 114*(3), 817–868. https://doi.org/10.1162/003355399556151

Güth, W., Schmittberger, R., & Schwarze, B. (1982). An experimental analysis of ultimatum bargaining. *Journal of Economic Behavior & Organization, 3*(4), 367–388. https://doi.org/10.1016/0167-2681(82)90011-7

Henrich, J., Boyd, R., Bowles, S., Camerer, C., Fehr, E., Gintis, H., & McElreath, R. (2001). In search of homo economicus: Behavioral experiments in 15 small-scale societies. *American Economic Review, 91*(2), 73–78. https://doi.org/10.1257/aer.91.2.73

Hoffman, E., McCabe, K., Shachat, K., & Smith, V. (1994). Preferences, property rights, and anonymity in bargaining games. *Games and Economic Behavior, 7*(3), 346–380.

Oosterbeek, H., Sloof, R., & van de Kuilen, G. (2004). Cultural differences in ultimatum game experiments: Evidence from a meta-analysis. *Experimental Economics, 7*(2), 171–188. https://doi.org/10.1023/B:EXEC.0000026978.14316.74

Selten, R. (1967). Die Strategiemethode zur Erforschung des eingeschränkt rationalen Verhaltens im Rahmen eines Oligopolexperimentes. En H. Sauermann (Ed.), *Beiträge zur experimentellen Wirtschaftsforschung* (pp. 136–168). J. C. B. Mohr.
