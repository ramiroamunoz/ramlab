# Fase 7.10 · Preferencias declaradas y reveladas, y mercado cultural (versión 0.16.0)

## 1. Alcance

Esta tanda agrega dos juegos. El catálogo pasa de 83 a 85 juegos publicados, que cubren 113 de los 125 ítems de referencia.

| Código | Juego | Módulo | Referencia principal |
|---|---|---|---|
| E-98 | Preferencias Declaradas frente a Reveladas (sesgo hipotético) | `price_research` (método nuevo `sr`) | List y Gallet (2001); Murphy et al. (2005); Becker et al. (1964) |
| C-49 | Efecto de Arrastre: el mercado cultural artificial (también E-94, recomendaciones sociales) | `cultural_market` | Salganik, Dodds y Watts (2006); Salganik y Watts (2009) |

## 2. Decisiones de diseño

- **E-98 como tercer método del módulo de precios.** Reutiliza el producto, el presupuesto y el sorteo BDM del juego de disposición a pagar (E-82). La persona responde primero una pregunta hipotética y luego la pregunta BDM, o en el orden inverso, o en un orden al azar por participante. El informe separa la diferencia por orden porque responder primero una pregunta puede anclar la segunda.
- **Consecuencias reales.** El sesgo hipotético solo se mide bien si la pregunta BDM tiene consecuencias. La ficha y las instrucciones recomiendan entregar el producto o pagar el presupuesto restante.
- **Referencias en el informe.** El cociente mediano hipotética / BDM se muestra junto a la mediana de 1,35 de Murphy et al. (2005). La ficha agrega el factor cercano a 3 de List y Gallet (2001) y explica por qué ambas cifras difieren.
- **Un mundo por grupo.** En el mercado cultural, cada grupo del motor es un mundo independiente. Para comparar influencia social con independencia se crean dos tratamientos; el motor forma los mundos por separado dentro de cada uno.
- **Ideas en lugar de canciones.** Dieciséis ideas de emprendimiento de redacción propia reemplazan a las 48 canciones, para que puedan evaluarse leyendo en clase.
- **Apoyos en vivo sin redibujar.** Los apoyos de los demás se actualizan mientras la persona elige, sin reordenar la lista ni perder lo marcado. El orden por popularidad se fija al llegar, como en el experimento 2 del original.
- **Llegada registrada en el servidor.** El orden de llegada y la idea líder al momento de decidir se guardan en el estado del mundo; no dependen de lo que informe el navegador.
- **Medidas del original.** El informe calcula la desigualdad con el Gini de las cuotas y la impredecibilidad como la diferencia media de cuota de cada idea entre pares de mundos de la misma condición.
- **Migración 0018.** Solo marca la versión.

## 3. Pruebas

| Suite | Pruebas | Resultado |
|---|---|---|
| `tests/catalog_mkt.php` (nueva) | 45 | Sin fallas |
| Suites anteriores | 1.407 | Sin fallas |
| `tests/e2e_games.py` (los 2 juegos nuevos en navegador) | 2 partidas | Sin errores |
| Actualización 0.15.0 → 0.16.0 desde el panel | — | «Catálogo: 2 juegos nuevos» |

La suite nueva verifica, entre otros puntos:
- el orden de las dos preguntas, que el sorteo use solo la respuesta BDM, el cociente y el informe por orden;
- el Gini y la impredecibilidad con casos de valor conocido;
- la acumulación de apoyos, el orden por popularidad y el registro de la idea líder con datos reales;
- un mundo completado por agentes en la modalidad individual.

## 4. Pendientes

Quedan 12 ítems del catálogo de referencia, cada uno con su motivo en `docs/CATALOGO.md`: B-40; C-47; D-73, D-78; E-93, E-95, E-96, E-97, E-100; F-107, F-111; G-121.

## 5. Referencias

Becker, G. M., DeGroot, M. H., & Marschak, J. (1964). Measuring utility by a single-response sequential method. *Behavioral Science, 9*(3), 226–232. https://doi.org/10.1002/bs.3830090304

List, J. A., & Gallet, C. A. (2001). What experimental protocol influence disparities between actual and hypothetical stated values? *Environmental and Resource Economics, 20*(3), 241–254. https://doi.org/10.1023/A:1012791822804

Murphy, J. J., Allen, P. G., Stevens, T. H., & Weatherhead, D. (2005). A meta-analysis of hypothetical bias in stated preference valuation. *Environmental and Resource Economics, 30*(3), 313–325. https://doi.org/10.1007/s10640-004-3332-z

Salganik, M. J., Dodds, P. S., & Watts, D. J. (2006). Experimental study of inequality and unpredictability in an artificial cultural market. *Science, 311*(5762), 854–856. https://doi.org/10.1126/science.1121066

Salganik, M. J., & Watts, D. J. (2009). Web-based experiments for the study of collective social dynamics in cultural markets. *Topics in Cognitive Science, 1*(3), 439–468. https://doi.org/10.1111/j.1756-8765.2009.01030.x

## 6. Versión 0.16.1 · Correcciones de la prueba en aula

| Juego | Problema informado | Corrección |
|---|---|---|
| Sensibilidad al Precio (E-81) | El aviso decía «≤» pero se rechazaban cuatro precios iguales. | Regla única en navegador, servidor, instrucciones y ficha: orden no decreciente, con precios iguales permitidos entre preguntas vecinas; solo «demasiado barato» debe ser menor que «demasiado caro», porque un precio no puede ser ambas cosas. Los mensajes lo dicen así. |
| Todos los juegos | Tras un error del servidor, el sondeo redibujaba el formulario y se perdía lo escrito. | `play.js` ya no fuerza el redibujo tras un error: vuelve a consultar el estado y solo redibuja si la pantalla cambió en el servidor. |
| Elección de Portafolio (E-92) | Había que mover el control y volverlo al centro para elegir 50/50. | Tocar el control sin moverlo cuenta como elección y el texto lo explica. Se mantiene la exigencia de tocarlo: un 50/50 aceptado por omisión inflaría la heurística 1/n que mide el juego. |

Verificado con 5 pruebas nuevas en `tests/catalog_mkt.php` (50 en total) y una prueba en navegador del caso exacto informado (aviso, valores conservados tras varios sondeos y 50/50 con un toque).
