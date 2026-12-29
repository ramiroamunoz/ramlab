# Fase 7.2 · Categoría B: mercados e información (versión 0.8.0)

## 1. Alcance

La segunda tanda de la Fase 7 completa casi toda la categoría B, Mercados, competencia y subastas. Agrega nueve títulos con seis módulos nuevos. El catálogo pasa de 38 a 47 juegos.

| Código | Juego | Módulo | Tipo | Referencia principal |
|---|---|---|---|---|
| B-29 | Competencia de Cantidades (Cournot) | `oligopoly` | Clásico | Cournot (1838); Huck, Normann y Oechssler (2004) |
| B-30 | Competencia con Liderazgo (Stackelberg) | `oligopoly` | Clásico | von Stackelberg (1934); Huck, Müller y Normann (2001) |
| B-31 | Competencia Monopolística (precios diferenciados) | `oligopoly` | Simulación didáctica | Chamberlin (1933); Singh y Vives (1984) |
| B-32 | Mercado con Información Asimétrica y Certificación | `lemons` | Simulación didáctica | Akerlof (1970); Holt y Sherman (1999) |
| B-33 | Mercado de los Limones (cubre también B-35, Selección Adversa) | `lemons` | Clásico | Akerlof (1970); Holt y Sherman (1999) |
| B-34 | Juego de Señalización | `signaling` | Simulación didáctica | Spence (1973); Brandts y Holt (1992) |
| B-36 | Juego de Riesgo Moral (principal y agente) | `moral_hazard` | Simulación didáctica | Holmström (1979); Keser y Willinger (2000) |
| B-37 | Diferenciación de Productos (Hotelling) | `hotelling` | Clásico | Hotelling (1929); Brown-Kruse et al. (1993); Huck et al. (2002) |
| B-38 | Formación de Precios (precios publicados) | `posted_offer` | Clásico | Plott y Smith (1978); Ketcham, Smith y Williams (1984) |

Con esta tanda, la categoría B tiene cubiertos 19 de sus 20 títulos. Queda pendiente el n.º 40, Juego de Escasez y Distribución de Recursos: no encontramos un protocolo experimental de referencia lo bastante específico para implementarlo con la exigencia del resto del catálogo, y preferimos no inventar una mecánica. Se retomará cuando se defina su diseño con una fuente verificable.

Cada juego tiene su ficha con el fundamento teórico, las reglas implementadas, las variantes, los agentes, las variables registradas y las referencias en APA 7, verificadas en fuentes editoriales o repositorios académicos. Las fichas de las simulaciones didácticas lo dicen expresamente y no atribuyen a los estudios citados resultados que no reportaron.

## 2. Decisiones de diseño

- **Un módulo, tres publicaciones.** Cournot, Stackelberg y competencia monopolística comparten el módulo `oligopoly`. La publicación fija el modo y las demás opciones siguen siendo configurables.
- **Valores iniciales por publicación.** Se agregó al motor la posibilidad de que una publicación proponga valores iniciales propios (clave `defaults` del manifiesto). La competencia monopolística parte de un costo de 10, mientras que Cournot y Stackelberg parten de 1, como en Huck et al. (2004). El docente puede cambiar ambos.
- **Fidelidad a los diseños.** Cournot usa P = max(0, 100 − Q) y costo 1, con equilibrio de 33 unidades en duopolio. El mercado de limones usa los costos y valores de Holt y Sherman (1999) multiplicados por diez; el protocolo de compra se simplificó a turnos sorteados, y así se informa en la ficha.
- **Información y certificación.** El mercado de limones admite calidad oculta o visible (control). El n.º 32 agrega la certificación voluntaria como extensión didáctica, declarada como tal.
- **Compradores simulados.** En la formación de precios, los compradores son simulados y revelan toda su demanda. La ficha explica la diferencia con el diseño de Ketcham et al. (1984), en el que compraban personas.
- **Referencias teóricas en los datos.** Cada juego exporta su predicción junto a la decisión: equilibrio y colusión (oligopolio), nivel separador (señalización), bono mínimo y compatibilidad de incentivos (riesgo moral), rango del equilibrio competitivo (precios publicados) y eficiencia (limones y precios publicados).
- **Migración 0010.** Esta tanda no cambia el esquema. La migración existe para que «Aplicar actualización» haga el respaldo, registre la versión y sincronice el catálogo.

## 3. Íconos

Nueve íconos nuevos con el mismo trazo y cuadrícula: fábrica, podio, tienda, limón, certificado, señal, contrato, regla de posiciones y etiqueta de precio. El archivo de símbolos tiene ahora 48.

## 4. Pruebas

| Suite | Pruebas | Resultado |
|---|---|---|
| `tests/catalog_b.php` (nueva) | 139 | Sin fallas |
| `tests/run.php`, `games.php`, `markets.php`, `social.php`, `research.php`, `analytics.php`, `expansion.php` | 685 | Sin fallas |
| `tests/e2e_games.py` (los 9 juegos nuevos en navegador, con teléfonos simulados) | 9 partidas | Sin errores |
| Actualización 0.7.0 → 0.8.0 desde el panel | — | «Catálogo: 9 juegos nuevos» |

Las pruebas unitarias verifican, entre otros resultados:

- Cournot: 33 unidades por empresa en duopolio y 19,8 con cuatro; precio 34 y ganancia 1.089 en equilibrio; la cantidad de equilibrio es mejor respuesta a sí misma.
- Stackelberg: 49,5 para la líder y 24,75 para la seguidora; la seguidora decide después de ver a la líder.
- Precios diferenciados: equilibrio 26,67 y colusión 35 con α = 60, β = 2, γ = 1 y c = 10.
- Limones: excedente máximo de 158 con tres vendedores y cuatro compradores; pagos de vendedores y compradores; el comprador no ve la calidad oculta; la certificación se descuenta.
- Señalización: nivel separador 3; la productividad baja que imita gana menos que sin estudiar.
- Riesgo moral: bono mínimo 40 (oculto) y 20 (observable); contratos óptimos con ganancia esperada 48 y 50; frecuencia de éxito cercana al 80 %.
- Hotelling: repartos del mercado, mejor respuesta y recorrido medio de los consumidores.
- Precios publicados: equilibrio competitivo de 6 unidades a un precio entre 56 y 60, con eficiencia del 100 % a ese precio.

## 5. Próximas tandas

| Tanda | Contenido propuesto |
|---|---|
| 7.3 | Entregada en la versión 0.9.0: ver `docs/FASE7_3.md`. |
| 7.4 | Biblioteca de experimentos y nuevos perfiles de agentes configurables desde el panel. |
| 7.5 | Constructor de juegos configurables (matrices n × n y repartos sin programar). |
| 7.6 | Interfaz en inglés. |

## 6. Referencias

Akerlof, G. A. (1970). The market for «lemons»: Quality uncertainty and the market mechanism. *The Quarterly Journal of Economics, 84*(3), 488–500. https://doi.org/10.2307/1879431

Brandts, J., & Holt, C. A. (1992). An experimental test of equilibrium dominance in signaling games. *The American Economic Review, 82*(5), 1350–1365.

Brown-Kruse, J., Cronshaw, M. B., & Schenk, D. J. (1993). Theory and experiments on spatial competition. *Economic Inquiry, 31*(1), 139–165. https://doi.org/10.1111/j.1465-7295.1993.tb00872.x

Chamberlin, E. H. (1933). *The theory of monopolistic competition*. Harvard University Press.

Cournot, A. A. (1838). *Recherches sur les principes mathématiques de la théorie des richesses*. Hachette.

d'Aspremont, C., Gabszewicz, J. J., & Thisse, J.-F. (1979). On Hotelling's «Stability in competition». *Econometrica, 47*(5), 1145–1150.

Holmström, B. (1979). Moral hazard and observability. *The Bell Journal of Economics, 10*(1), 74–91.

Holt, C. A., & Sherman, R. (1999). Classroom games: A market for lemons. *Journal of Economic Perspectives, 13*(1), 205–214. https://doi.org/10.1257/jep.13.1.205

Hotelling, H. (1929). Stability in competition. *The Economic Journal, 39*(153), 41–57. https://doi.org/10.2307/2224214

Huck, S., Müller, W., & Normann, H.-T. (2001). Stackelberg beats Cournot: On collusion and efficiency in experimental markets. *The Economic Journal, 111*(474), 749–765.

Huck, S., Müller, W., & Vriend, N. J. (2002). The East End, the West End, and King's Cross: On clustering in the four-player Hotelling game. *Economic Inquiry, 40*(2), 231–240.

Huck, S., Normann, H.-T., & Oechssler, J. (2004). Two are few and four are many: Number effects in experimental oligopolies. *Journal of Economic Behavior & Organization, 53*(4), 435–446. https://doi.org/10.1016/j.jebo.2002.10.002

Keser, C., & Willinger, M. (2000). Principals' principles when agents' actions are hidden. *International Journal of Industrial Organization, 18*(1), 163–185. https://doi.org/10.1016/S0167-7187(99)00038-7

Keser, C., & Willinger, M. (2007). Theories of behavior in principal–agent relationships with hidden action. *European Economic Review, 51*(6), 1514–1533. https://doi.org/10.1016/j.euroecorev.2006.10.007

Ketcham, J., Smith, V. L., & Williams, A. W. (1984). A comparison of posted-offer and double-auction pricing institutions. *The Review of Economic Studies, 51*(4), 595–614. https://doi.org/10.2307/2297781

Plott, C. R., & Smith, V. L. (1978). An experimental examination of two exchange institutions. *The Review of Economic Studies, 45*(1), 133–153. https://doi.org/10.2307/2297090

Singh, N., & Vives, X. (1984). Price and quantity competition in a differentiated duopoly. *The RAND Journal of Economics, 15*(4), 546–554.

Spence, M. (1973). Job market signaling. *The Quarterly Journal of Economics, 87*(3), 355–374. https://doi.org/10.2307/1882010

von Stackelberg, H. (1934). *Marktform und Gleichgewicht*. Springer.
