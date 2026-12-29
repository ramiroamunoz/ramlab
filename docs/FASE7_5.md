# Fase 7.5 · Categorías F y G: organizaciones y decisiones públicas (versión 0.11.0)

## 1. Alcance

La quinta tanda de la Fase 7 agrega siete títulos de las categorías F (comportamiento organizacional y negociación) y G (investigación social y decisiones públicas), con cuatro módulos nuevos y una variante de un módulo existente. Otros siete ítems del catálogo quedan cubiertos por juegos ya implementados. El catálogo pasa de 68 a 75 juegos publicados, que cubren 101 de los 125 ítems de referencia.

| Código | Juego | Módulo | Tipo | Referencia principal |
|---|---|---|---|---|
| F-102 | Incentivos Laborales (salario fijo o pago por pieza) | `effort` (nuevo) | Clásico, tarea real | Lazear (2000); Abeler et al. (2011) |
| F-103 | Esfuerzo y Recompensa (torneo; también F-113) | `effort` | Clásico, tarea real | Lazear y Rosen (1981); Bull, Schotter y Weigelt (1987) |
| F-106 | Conflicto Organizacional (concurso de Tullock) | `contest` (nuevo) | Clásico, valores propios | Tullock (1980); Sheremeta (2013) |
| F-114 | Motivación Intrínseca y Extrínseca | `effort` | Clásico, tarea real | Gneezy y Rustichini (2000) |
| F-115 | Decisiones Gerenciales (problema del canillita) | `newsvendor` (nuevo) | Clásico | Schweitzer y Cachon (2000) |
| G-117 | Participación Ciudadana (juego de participación electoral) | `turnout` (nuevo) | Clásico, valores propios | Palfrey y Rosenthal (1983); Schram y Sonnemans (1996) |
| G-124 | Negociación Ambiental (desigualdad y promesas) | `collective_risk` (variante) | Clásico, simplificado | Tavoni et al. (2011) |

Ítems cubiertos por juegos existentes, con una sección nueva en su ficha que explica el vínculo:

- **F-109, Cooperación entre departamentos**: juego de coordinación de esfuerzo mínimo (eslabón más débil).
- **F-110, Distribución de presupuesto, y G-118, Distribución de recursos públicos**: negociación legislativa de Baron y Ferejohn.
- **F-112, Selección de personal**: juego de señalización de Spence.
- **F-113, Evaluación del desempeño**: torneo por desempeño relativo (F-103).
- **G-119, Cooperación comunitaria**: bienes comunes de Ostrom, Gardner y Walker.
- **G-125, Dilemas sociales**: juego de bienes públicos.

Quedan pendientes en estas categorías, con su motivo:

- **F-101, Negociación salarial; F-107, Resolución de conflictos; F-108, Negociación de equipos.** Los estudios de referencia dependen de conversación o deliberación entre participantes, y la plataforma todavía no tiene un canal de mensajes. La estructura económica de la negociación ya está en los juegos A-18 y A-19.
- **F-104, Delegación.** Los diseños de referencia combinan varios papeles y castigo de terceros; se implementará cuando se fije un protocolo verificable.
- **F-111, Asignación de recursos.** No hay un experimento de referencia distinto de los ya implementados.
- **G-121, Confianza institucional.** Se mide sobre todo con encuestas; puede trabajarse con el juego de la confianza y un cuestionario posterior.

## 2. Decisiones de diseño

- **Tarea real de esfuerzo.** Contar los ceros de tablas de 150 dígitos (Abeler et al., 2011). Las tablas se generan con la semilla y el servidor verifica cada respuesta, así que el puntaje no depende de lo que declare el navegador. El reloj corre en el teléfono y envía automáticamente lo respondido; el servidor marca como tardía toda entrega que llegue después de la duración más 20 segundos.
- **Plazo por decisión ligado a la tarea.** Los juegos pueden exigir condiciones sobre los parámetros del motor (método `validateEngine`). En la tarea de esfuerzo, el tiempo para decidir debe ser 0 o superar la duración en al menos 20 segundos.
- **Valores iniciales del motor por publicación.** Además de `defaults` para el juego, una publicación puede proponer `engine_defaults` (por ejemplo, 10 rondas en el canillita o 7 en la negociación ambiental). Siguen siendo editables.
- **Promesas no vinculantes.** En la negociación ambiental, la ronda 1 tiene una etapa previa de promesas; las promesas se guardan en el resultado de esa ronda y se muestran en las siguientes.
- **Demanda común en el canillita.** Todos los participantes de una sesión enfrentan la misma demanda en cada ronda, para que las comparaciones entre personas no dependan de la suerte.
- **Migración 0013.** Solo marca la versión; no cambia el esquema.

## 3. Íconos

Cinco íconos nuevos: cronómetro, chispa, espadas cruzadas, globo con mano y periódico. El archivo de símbolos tiene ahora 70.

## 4. Pruebas

| Suite | Pruebas | Resultado |
|---|---|---|
| `tests/catalog_fg.php` (nueva) | 118 | Sin fallas |
| Suites anteriores (`run`, `games`, `markets`, `social`, `research`, `analytics`, `expansion`, `catalog_b`, `catalog_c`, `catalog_de`) | 1.119 | Sin fallas |
| `tests/e2e_games.py` (los 7 juegos nuevos en navegador, con teléfonos simulados) | 7 partidas | Sin errores |
| Actualización 0.10.0 → 0.11.0 desde el panel | — | «Catálogo: 7 juegos nuevos» |

Las pruebas unitarias verifican, entre otros resultados: que las tablas sean reproducibles y que solo cuenten las respuestas exactas; la detección de entregas tardías; los pagos de cada esquema y del torneo, con empate sorteado; los óptimos 225 y 75 del canillita, la fórmula de beneficio, los bloques de margen y la uniformidad de la demanda; el equilibrio 11,25 del concurso de Tullock y que la probabilidad de ganar sea proporcional al gasto (2.000 sorteos); las reglas de mayoría y proporcional del juego de participación; las dotaciones 40 y 28, la meta de 84 y el flujo de promesas de la negociación ambiental; y que, sin la variante, el dilema de Milinski no cambie.

## 5. Estado del catálogo

| Categoría | Ítems | Cubiertos | Pendientes |
|---|---|---|---|
| A. Economía experimental y teoría de juegos | 20 | 20 | 0 |
| B. Mercados, competencia y subastas | 20 | 19 | 1 |
| C. Psicología económica y sesgos cognitivos | 20 | 15 | 5 |
| D. Psicología social y comportamiento colectivo | 20 | 15 | 5 |
| E. Marketing y comportamiento del consumidor | 20 | 13 | 7 |
| F. Comportamiento organizacional y negociación | 15 | 10 | 5 |
| G. Investigación social y decisiones públicas | 10 | 9 | 1 |

El detalle de cada juego y de cada pendiente está en `docs/CATALOGO.md`.

## 6. Próximas tandas

| Tanda | Contenido propuesto |
|---|---|
| 7.6 | Entregada en la versión 0.12.0: ver `docs/FASE7_6.md`. |
| 7.7 | Biblioteca de experimentos y nuevos perfiles de agentes configurables desde el panel. |
| 7.8 | Constructor de juegos configurables (matrices n × n, repartos y cadenas de texto). |
| 7.9 | Interfaz en inglés. |

## 7. Referencias

Abeler, J., Falk, A., Goette, L., & Huffman, D. (2011). Reference points and effort provision. *American Economic Review, 101*(2), 470–492. https://doi.org/10.1257/aer.101.2.470

Bull, C., Schotter, A., & Weigelt, K. (1987). Tournaments and piece rates: An experimental study. *Journal of Political Economy, 95*(1), 1–33. https://doi.org/10.1086/261439

Gneezy, U., & Rustichini, A. (2000). Pay enough or don't pay at all. *The Quarterly Journal of Economics, 115*(3), 791–810. https://doi.org/10.1162/003355300554917

Lazear, E. P. (2000). Performance pay and productivity. *American Economic Review, 90*(5), 1346–1361. https://doi.org/10.1257/aer.90.5.1346

Lazear, E. P., & Rosen, S. (1981). Rank-order tournaments as optimum labor contracts. *Journal of Political Economy, 89*(5), 841–864.

Palfrey, T. R., & Rosenthal, H. (1983). A strategic calculus of voting. *Public Choice, 41*(1), 7–53.

Schram, A., & Sonnemans, J. (1996). Voter turnout as a participation game: An experimental investigation. *International Journal of Game Theory, 25*(3), 385–406. https://doi.org/10.1007/BF02425263

Schweitzer, M. E., & Cachon, G. P. (2000). Decision bias in the newsvendor problem with a known demand distribution: Experimental evidence. *Management Science, 46*(3), 404–420. https://doi.org/10.1287/mnsc.46.3.404.12070

Sheremeta, R. M. (2013). Overbidding and heterogeneous behavior in contest experiments. *Journal of Economic Surveys, 27*(3), 491–514.

Tavoni, A., Dannenberg, A., Kallis, G., & Löschel, A. (2011). Inequality, communication, and the avoidance of disastrous climate change in a public goods game. *Proceedings of the National Academy of Sciences, 108*(29), 11825–11829. https://doi.org/10.1073/pnas.1102493108

Tullock, G. (1980). Efficient rent seeking. En J. M. Buchanan, R. D. Tollison, & G. Tullock (Eds.), *Toward a theory of the rent-seeking society* (pp. 97–112). Texas A&M University Press.
