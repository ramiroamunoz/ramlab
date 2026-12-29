# Fase 7.3 · Categoría C: sesgos cognitivos (versión 0.9.0)

## 1. Alcance

La tercera tanda de la Fase 7 agrega once títulos de la categoría C, Psicología económica y sesgos cognitivos, con seis módulos nuevos. El catálogo pasa de 47 a 58 juegos.

| Código | Juego | Módulo | Tipo | Referencia principal |
|---|---|---|---|---|
| C-43 | Aversión a la Pérdida (loterías mixtas) | `lotteries` | Clásico | Gächter, Johnson y Herrmann (2022) |
| C-44 | Efecto Dotación (vendedores, compradores y electores) | `endowment` | Clásico | Kahneman, Knetsch y Thaler (1990) |
| C-45 | Costos Hundidos (viaje y proyecto) | `vignettes` | Clásico, redacción propia | Arkes y Blumer (1985) |
| C-48 | Sesgo de Confirmación (tareas 2-4-6 y de selección) | `wason` | Clásico | Wason (1960, 1968); Klayman y Ha (1987) |
| C-50 | Efecto de la Opción por Defecto | `vignettes` | Clásico, redacción propia | Johnson y Goldstein (2003) |
| C-51 | Efecto Señuelo | `decoy` | Clásico, estímulos propios | Huber, Payne y Puto (1982) |
| C-54 | Efecto de Primacía en la Formación de Impresiones | `vignettes` | Clásico, redacción propia | Asch (1946) |
| C-55 | Preferencia Intertemporal (sesgo del presente) | `discounting` | Clásico | Frederick et al. (2002); Meier y Sprenger (2010) |
| C-56 | Descuento Temporal | `discounting` | Clásico | Coller y Williams (1999) |
| C-59 | Paradoja de Allais | `lotteries` | Clásico | Allais (1953); Kahneman y Tversky (1979) |
| C-60 | Paradoja de Ellsberg | `lotteries` | Clásico | Ellsberg (1961) |

Con esta tanda, la categoría C tiene cubiertos 15 de sus 20 títulos: los once nuevos y los cuatro que ya estaban (anclaje, encuadre, elección bajo riesgo y juego de loterías, este último cubierto por el de elección bajo riesgo). Quedan pendientes:

- **C-46, Exceso de confianza.** La medición clásica (intervalos de confianza o preguntas de conocimiento general con grado de certeza) necesita un banco de preguntas con respuestas verificables y adecuadas al contexto local. Se implementará cuando el banco esté validado.
- **C-47, Sesgo de disponibilidad.** El problema clásico de Tversky y Kahneman (1973) se basa en la frecuencia de letras en palabras inglesas; traducirlo sin datos de frecuencia del español sería incorrecto.
- **C-49, Efecto de arrastre; C-52, Paradoja de la elección; C-53, Efecto de escasez.** Requieren diseños con estímulos que todavía no definimos con una fuente verificable. Los fenómenos vecinos de conformidad y cascadas de información ya están en la categoría D.

## 2. Decisiones de diseño

- **Elecciones hipotéticas por defecto.** Las tareas individuales responden como en los estudios clásicos de lápiz y papel. Las de loterías pueden pagar una elección sorteada; las de descuento temporal no, porque la plataforma no puede hacer pagos diferidos. El efecto dotación puede sortear un precio (BDM) e informar el intercambio, que el docente ejecuta con el objeto real.
- **Condiciones al azar o fijas.** Los juegos entre sujetos asignan la condición al azar por participante con la semilla del experimento. También puede fijarse una condición y usar el sistema de tratamientos para controlar la asignación por bloques.
- **Referencias publicadas en los informes.** Cuando el estudio original publica porcentajes o medianas comparables, el informe los muestra junto a los del grupo: Allais, aversión a la pérdida, dotación, costos hundidos y opción por defecto. Cuando no hay cifras comparables (Ellsberg, Asch), no se inventan.
- **Variables por tarea.** Un mismo módulo puede servir a varias publicaciones; cada partida exporta solo las variables de su tarea.
- **Redacción propia.** Las viñetas y los productos del efecto señuelo están redactados en español para RAM LAB y reproducen el diseño, no el texto, de los estudios originales.
- **Migración 0011.** Solo marca la versión; no cambia el esquema.

## 3. Íconos

Once íconos nuevos con el mismo trazo: porcentaje, tendencia a la baja, urna con signo de pregunta, reloj de arena, calendario, taza, barras con señuelo, lupa, flecha hacia abajo, interruptor y lista numerada. El archivo de símbolos tiene ahora 59.

## 4. Pruebas

| Suite | Pruebas | Resultado |
|---|---|---|
| `tests/catalog_c.php` (nueva) | 149 | Sin fallas |
| Suites anteriores (`run`, `games`, `markets`, `social`, `research`, `analytics`, `expansion`, `catalog_b`) | 824 | Sin fallas |
| `tests/e2e_games.py` (los 11 juegos nuevos en navegador, con teléfonos simulados) | 11 partidas | Sin errores |
| Actualización 0.8.0 → 0.9.0 desde el panel | — | «Catálogo: 11 juegos nuevos» |

Las pruebas unitarias verifican, entre otros resultados: los valores esperados y las probabilidades de los problemas de Kahneman y Tversky (1979); la clasificación de las violaciones de consecuencia común y de razón común; la cota de aversión a la pérdida (aceptar hasta perder 3 implica λ ≤ 2); la composición fija de las urnas de Ellsberg y la frecuencia de cada color; el factor de indiferencia y la tasa anual del descuento temporal; la detección del sesgo del presente; la valoración por punto medio y la asignación equilibrada de papeles en el efecto dotación; que cada señuelo esté dominado solo por su objetivo; la regla y el flujo de la tarea 2-4-6; la respuesta correcta E y 7; y las medidas de las viñetas.

## 5. Próximas tandas

| Tanda | Contenido propuesto |
|---|---|
| 7.4 | Entregada en la versión 0.10.0: ver `docs/FASE7_4.md`. |
| 7.5 | Biblioteca de experimentos y nuevos perfiles de agentes configurables desde el panel. |
| 7.6 | Constructor de juegos configurables (matrices n × n y repartos sin programar). |
| 7.7 | Interfaz en inglés. |

## 6. Referencias

Allais, M. (1953). Le comportement de l'homme rationnel devant le risque: Critique des postulats et axiomes de l'école américaine. *Econometrica, 21*(4), 503–546.

Arkes, H. R., & Blumer, C. (1985). The psychology of sunk cost. *Organizational Behavior and Human Decision Processes, 35*(1), 124–140.

Asch, S. E. (1946). Forming impressions of personality. *The Journal of Abnormal and Social Psychology, 41*(3), 258–290. https://doi.org/10.1037/h0055756

Coller, M., & Williams, M. B. (1999). Eliciting individual discount rates. *Experimental Economics, 2*(2), 107–127. https://doi.org/10.1023/A:1009986005690

Ellsberg, D. (1961). Risk, ambiguity, and the Savage axioms. *The Quarterly Journal of Economics, 75*(4), 643–669. https://doi.org/10.2307/1884324

Frederick, S., Loewenstein, G., & O'Donoghue, T. (2002). Time discounting and time preference: A critical review. *Journal of Economic Literature, 40*(2), 351–401. https://doi.org/10.1257/002205102320161311

Gächter, S., Johnson, E. J., & Herrmann, A. (2022). Individual-level loss aversion in riskless and risky choices. *Theory and Decision, 92*(3–4), 599–624. https://doi.org/10.1007/s11238-021-09839-8

Huber, J., Payne, J. W., & Puto, C. (1982). Adding asymmetrically dominated alternatives: Violations of regularity and the similarity hypothesis. *Journal of Consumer Research, 9*(1), 90–98. https://doi.org/10.1086/208899

Johnson, E. J., & Goldstein, D. (2003). Do defaults save lives? *Science, 302*(5649), 1338–1339. https://doi.org/10.1126/science.1091721

Kahneman, D., Knetsch, J. L., & Thaler, R. H. (1990). Experimental tests of the endowment effect and the Coase theorem. *Journal of Political Economy, 98*(6), 1325–1348. https://doi.org/10.1086/261737

Kahneman, D., & Tversky, A. (1979). Prospect theory: An analysis of decision under risk. *Econometrica, 47*(2), 263–291. https://doi.org/10.2307/1914185

Klayman, J., & Ha, Y.-W. (1987). Confirmation, disconfirmation, and information in hypothesis testing. *Psychological Review, 94*(2), 211–228. https://doi.org/10.1037/0033-295X.94.2.211

Meier, S., & Sprenger, C. (2010). Present-biased preferences and credit card borrowing. *American Economic Journal: Applied Economics, 2*(1), 193–210. https://doi.org/10.1257/app.2.1.193

Tversky, A., & Kahneman, D. (1973). Availability: A heuristic for judging frequency and probability. *Cognitive Psychology, 5*(2), 207–232.

Wason, P. C. (1960). On the failure to eliminate hypotheses in a conceptual task. *Quarterly Journal of Experimental Psychology, 12*(3), 129–140. https://doi.org/10.1080/17470216008416717

Wason, P. C. (1968). Reasoning about a rule. *Quarterly Journal of Experimental Psychology, 20*(3), 273–281. https://doi.org/10.1080/14640746808400161
