# Fase 7.4 · Categorías D y E: psicología social y marketing (versión 0.10.0)

## 1. Alcance

La cuarta tanda de la Fase 7 agrega diez títulos: tres de la categoría D (psicología social y comportamiento colectivo) y siete de la categoría E (marketing y comportamiento del consumidor). Hay tres módulos nuevos y dos variantes de módulos existentes. Además, dos juegos que ya estaban cubren ahora otros dos ítems del catálogo. El catálogo pasa de 58 a 68 juegos publicados.

| Código | Juego | Módulo | Tipo | Referencia principal |
|---|---|---|---|---|
| D-67 | Cooperación Intergrupal (dilema del prisionero entre equipos) | `intergroup` (nuevo) | Clásico, valores propios | Bornstein y Ben-Yossef (1994) |
| D-72 | Liderazgo con el ejemplo (también F-105) | `public_goods` (variante) | Clásico | Güth et al. (2007) |
| D-80 | Cooperación bajo Incertidumbre (prisionero repetido con errores) | `prisoners` (variante) | Clásico | Fudenberg, Rand y Dreber (2012) |
| E-83 | Percepción de Valor (también E-82) | `consumer` (nuevo) | Clásico, redacción propia | Thaler (1985) |
| E-85 | Elección de Productos (efecto compromiso) | `compromise` (nuevo) | Clásico, estímulos propios | Simonson (1989) |
| E-88 | Promociones y Descuentos | `consumer` | Clásico, redacción propia | Chen, Monroe y Lou (1998) |
| E-89 | Precios Psicológicos (dígito izquierdo) | `consumer` | Clásico, redacción propia | Thomas y Morwitz (2005) |
| E-91 | Paquetes y Bundling (menos es más) | `consumer` | Clásico, redacción propia | Hsee (1998) |
| E-92 | Elección de Portafolio (heurística 1/n) | `consumer` | Clásico, redacción propia | Benartzi y Thaler (2001) |
| E-99 | Decisión de Compra (contabilidad mental) | `consumer` | Clásico, redacción propia | Tversky y Kahneman (1981) |

Ítems cubiertos por juegos existentes: **D-64, Difusión de responsabilidad**, por el Dilema del Voluntario (su ficha explica el vínculo con Darley y Latané, 1968), y **E-86, Posicionamiento competitivo**, por el juego de Diferenciación de Productos de Hotelling.

Con esta tanda, la categoría D tiene cubiertos 15 de sus 20 ítems y la categoría E, 13 de 20. Quedan pendientes, con su motivo:

- **D-78, Conformidad con la autoridad.** El paradigma clásico (Milgram, 1963) no puede reproducirse por razones éticas, y las versiones atenuadas exigen un protocolo de supervisión que una plataforma web no garantiza.
- **D-74, Polarización de grupo.** El diseño clásico requiere una discusión grupal entre la respuesta individual y la grupal; RAM LAB todavía no tiene un canal de conversación entre participantes.
- **D-75 y D-76, Difusión de información y rumores.** El paradigma de reproducción en cadena necesita respuestas de texto libre que pasen de una persona a otra y una codificación posterior. Se evaluará con el constructor de juegos.
- **D-73 y E-93, Persuasión y publicidad.** Exigen mensajes validados (argumentos fuertes y débiles); sin estímulos probados en español el resultado no sería interpretable.
- **E-94 y E-95, Recomendaciones sociales y reseñas.** Requieren estímulos de reseñas con valencia y volumen controlados que aún no definimos con una fuente verificable.
- **E-96, E-97 y E-100, Lealtad, experiencia del consumidor y competencia entre marcas.** No tienen un experimento canónico; se desarrollarán como simulaciones didácticas, claramente identificadas como tales.
- **E-98, Preferencias declaradas frente a reveladas.** Se implementará cuando la plataforma pueda combinar una elección hipotética con una incentivada en la misma partida.

## 2. Decisiones de diseño

- **Variantes en lugar de módulos duplicados.** El error de ejecución del prisionero y el líder de bienes públicos son parámetros nuevos de módulos existentes, desactivados por defecto. Los experimentos ya creados no cambian.
- **Intención frente a ejecución.** Con errores, el prisionero registra la intención (`action`) y lo ejecutado (`realized_action`). Los pagos y lo que ve el compañero usan lo ejecutado; cada participante ve además su propia intención.
- **Dilema intergrupal lineal.** RAM LAB no usa los valores del artículo de Bornstein y Ben-Yossef (1994), sino una forma lineal que cumple sus tres propiedades. La configuración rechaza valores que no generan dilema.
- **Montos en bolivianos.** Las viñetas de consumo adaptan productos y montos al contexto local manteniendo la estructura de cada diseño. Cuando el estudio publica cifras comparables (Thaler, 1985; Tversky y Kahneman, 1981), el informe las muestra como referencia; cuando no se verificaron las cifras exactas (Hsee, 1998; Benartzi y Thaler, 2001), se informa solo la dirección del efecto.
- **Mediana para precios abiertos.** En la disposición a pagar se privilegia la mediana porque las respuestas abiertas tienen valores extremos.
- **Migración 0012.** Solo marca la versión; no cambia el esquema.

## 3. Íconos

Seis íconos nuevos: dado con ruido, bandera, equipos, deslizadores, vaso y cajas. Las demás publicaciones reutilizan íconos existentes. El archivo de símbolos tiene ahora 65.

## 4. Pruebas

| Suite | Pruebas | Resultado |
|---|---|---|
| `tests/catalog_de.php` (nueva) | 146 | Sin fallas |
| Suites anteriores (`run`, `games`, `markets`, `social`, `research`, `analytics`, `expansion`, `catalog_b`, `catalog_c`) | 973 | Sin fallas |
| `tests/e2e_games.py` (los 10 juegos nuevos en navegador, con teléfonos simulados) | 10 partidas | Sin errores |
| Actualización 0.9.0 → 0.10.0 desde el panel | — | «Catálogo: 10 juegos nuevos» |

Las pruebas unitarias verifican, entre otros resultados: que sin error lo ejecutado coincide con la intención; que con 40 % de error la tasa observada en 1.200 decisiones está cerca de 0,40 y que los errores son reproducibles con la semilla; la regla de ojo por dos ojos; el orden líder-seguidores y el seguidor condicional; las tres propiedades del dilema intergrupal y sus pagos; que X, Y y Z no se dominen; la proporción relativa del efecto compromiso; la exposición a acciones de cada menú de fondos; y que los agentes respondan de forma válida en todas las condiciones.

## 5. Catálogo consolidado

Desde esta versión, `docs/CATALOGO.md` reúne en un solo archivo la información de todos los juegos publicados (código, título, tipo, resumen y ficha completa) y la lista de ítems pendientes con su motivo. Se genera con `php tools/build_catalog.php` a partir de los manifiestos y las fichas, de modo que siempre coincide con lo instalado.

## 6. Próximas tandas

| Tanda | Contenido propuesto |
|---|---|
| 7.5 | Entregada en la versión 0.11.0: ver `docs/FASE7_5.md`. |
| 7.6 | Biblioteca de experimentos y nuevos perfiles de agentes configurables desde el panel. |
| 7.7 | Constructor de juegos configurables (matrices n × n, repartos y cadenas de texto). |
| 7.8 | Interfaz en inglés. |

## 7. Referencias

Benartzi, S., & Thaler, R. H. (2001). Naive diversification strategies in defined contribution saving plans. *American Economic Review, 91*(1), 79–98. https://doi.org/10.1257/aer.91.1.79

Bornstein, G., & Ben-Yossef, M. (1994). Cooperation in intergroup and single-group social dilemmas. *Journal of Experimental Social Psychology, 30*(1), 52–67. https://doi.org/10.1006/jesp.1994.1003

Chen, S.-F. S., Monroe, K. B., & Lou, Y.-C. (1998). The effects of framing price promotion messages on consumers' perceptions and purchase intentions. *Journal of Retailing, 74*(3), 353–372.

Darley, J. M., & Latané, B. (1968). Bystander intervention in emergencies: Diffusion of responsibility. *Journal of Personality and Social Psychology, 8*(4), 377–383. https://doi.org/10.1037/h0025589

Fudenberg, D., Rand, D. G., & Dreber, A. (2012). Slow to anger and fast to forgive: Cooperation in an uncertain world. *American Economic Review, 102*(2), 720–749. https://doi.org/10.1257/aer.102.2.720

Güth, W., Levati, M. V., Sutter, M., & van der Heijden, E. (2007). Leading by example with and without exclusion power in voluntary contribution experiments. *Journal of Public Economics, 91*(5–6), 1023–1042. https://doi.org/10.1016/j.jpubeco.2006.10.007

Hsee, C. K. (1998). Less is better: When low-value options are valued more highly than high-value options. *Journal of Behavioral Decision Making, 11*(2), 107–121.

Milgram, S. (1963). Behavioral study of obedience. *The Journal of Abnormal and Social Psychology, 67*(4), 371–378. https://doi.org/10.1037/h0040525

Simonson, I. (1989). Choice based on reasons: The case of attraction and compromise effects. *Journal of Consumer Research, 16*(2), 158–174. https://doi.org/10.1086/209205

Thaler, R. (1985). Mental accounting and consumer choice. *Marketing Science, 4*(3), 199–214. https://doi.org/10.1287/mksc.4.3.199

Thomas, M., & Morwitz, V. (2005). Penny wise and pound foolish: The left-digit effect in price cognition. *Journal of Consumer Research, 32*(1), 54–64. https://doi.org/10.1086/429600

Tversky, A., & Kahneman, D. (1981). The framing of decisions and the psychology of choice. *Science, 211*(4481), 453–458. https://doi.org/10.1126/science.7455683
