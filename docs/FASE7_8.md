# Fase 7.8 · Delegación y exceso de confianza (versión 0.14.0)

## 1. Alcance

Esta tanda agrega dos juegos con protocolos de referencia verificados. El catálogo pasa de 79 a 81 juegos publicados, que cubren 108 de los 125 ítems de referencia.

| Código | Juego | Módulo | Referencia principal |
|---|---|---|---|
| F-104 | Juego de Delegación: trasladar la culpa | `delegation` | Bartling y Fischbacher (2012); Hamman, Loewenstein y Weber (2010) |
| C-46 | Exceso de Confianza: sobreestimación, sobreubicación y sobreprecisión | `overconfidence` | Moore y Healy (2008); Alpert y Raiffa (1982) |

## 2. Decisiones de diseño

- **Valores del diseño original.** El juego de delegación usa los repartos de Bartling y Fischbacher (2012): justo (5, 5, 5, 5) e injusto (9, 9, 1, 1) para A, B, C1 y C2. El castigo también sigue el original: el receptor sorteado asigna hasta 7 puntos en total, a A, a B o al otro receptor, con un costo de 1 punto. Un multiplicador permite expresar los montos en otra escala sin cambiar las proporciones.
- **Método de la estrategia para el castigo.** Los dos receptores declaran su castigo para las cuatro situaciones posibles antes de conocer lo que ocurrió, y después se sortea cuál plan se aplica. Así se obtiene, de cada receptor, la comparación central del estudio: cuánto castiga a A cuando elige el reparto injusto y cuánto cuando delega y B lo elige.
- **Tratamiento de control.** La opción «sin castigo» reproduce el tratamiento en el que los receptores no deciden. Creando ambas condiciones en un mismo experimento se compara la tasa de delegación, que en el original fue de 56 % con castigo y de 17 % sin él.
- **Valores del original como referencia en el informe.** El gráfico del castigo previsto muestra, con línea discontinua, los promedios del estudio original. Sirven para la discusión en clase, no como criterio de validez de los datos propios.
- **Preguntas propias en el exceso de confianza.** El estudio de Moore y Healy (2008) usó cuestionarios de conocimientos en inglés. RAM LAB usa un banco propio de diez cantidades y diez preguntas de cuatro opciones, con respuestas verificables y con referencias locales. La mitad de las preguntas es fácil y la otra mitad más difícil, porque la dificultad cambia el signo de la sobreestimación y de la sobreubicación.
- **Sobreubicación calculada con la sesión.** La sobreubicación necesita el puntaje real de los demás, así que no se calcula por persona al jugar sino en el informe: (propio estimado − estimado de los demás) − (propio real − media real de los demás).
- **Migración 0016.** Solo marca la versión.

## 3. Pruebas

| Suite | Pruebas | Resultado |
|---|---|---|
| `tests/catalog_deleg.php` (nueva) | 49 | Sin fallas |
| Suites anteriores | 1.323 | Sin fallas |
| `tests/e2e_games.py` (los 2 juegos nuevos en navegador) | 2 partidas | Sin errores |
| Actualización 0.13.0 → 0.14.0 desde el panel | — | «Catálogo: 2 juegos nuevos» |

La suite nueva verifica, entre otros puntos:
- los repartos, la delegación obligatoria para B y el límite de 7 puntos por situación;
- el cálculo de pagos con castigo, costo y piso en cero, con y sin delegación;
- el tratamiento sin castigo y el multiplicador de montos;
- el conteo de intervalos que contienen el valor verdadero, el puntaje y las estimaciones;
- la sobreubicación contra el puntaje real de la sesión;
- partidas completas con base de datos, incluida la modalidad individual con agentes.

## 4. Pendientes

Quedan 17 ítems del catálogo de referencia (15 desde la versión 0.15.0, `docs/FASE7_9.md`), cada uno con su motivo en `docs/CATALOGO.md`. Los que podrían resolverse con la infraestructura actual son:
- resolución de conflictos con mediación (F-107), si se fija un protocolo de referencia verificable;
- persuasión y publicidad (D-73 y E-93), si se definen mensajes validados en español.

## 5. Referencias

Alpert, M., & Raiffa, H. (1982). A progress report on the training of probability assessors. En D. Kahneman, P. Slovic, & A. Tversky (Eds.), *Judgment under uncertainty: Heuristics and biases* (pp. 294–305). Cambridge University Press. https://doi.org/10.1017/CBO9780511809477.022

Bartling, B., & Fischbacher, U. (2012). Shifting the blame: On delegation and responsibility. *The Review of Economic Studies, 79*(1), 67–87. https://doi.org/10.1093/restud/rdr023

Hamman, J. R., Loewenstein, G., & Weber, R. A. (2010). Self-interest through delegation: An additional rationale for the principal-agent relationship. *American Economic Review, 100*(4), 1826–1846. https://doi.org/10.1257/aer.100.4.1826

Moore, D. A., & Healy, P. J. (2008). The trouble with overconfidence. *Psychological Review, 115*(2), 502–517. https://doi.org/10.1037/0033-295X.115.2.502
