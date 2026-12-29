# Fase 7.1 · Catálogo A completo (versión 0.7.0)

## 1. Alcance

La Fase 7 (expansión) se entrega por tandas. Esta primera tanda completa la categoría A, Economía experimental y teoría de juegos. Agrega nueve títulos con siete módulos nuevos y una variante del juego de bienes públicos. El catálogo pasa de 29 a 38 juegos. La categoría A queda con sus 20 títulos cubiertos: 18 juegos propios, más el n.º 12 (intercambio de regalos), que cubre el juego de Reciprocidad, y el n.º 17 (contribución voluntaria), que cubre el de Bienes Públicos.

| Código | Juego | Módulo | Tipo | Referencia principal |
|---|---|---|---|---|
| A-08 | Halcón-Paloma | `hawk_dove` | Clásico | Maynard Smith y Price (1973); Neugebauer et al. (2008) |
| A-11 | Dilema del Viajero | `traveler` | Clásico | Basu (1994); Capra et al. (1999) |
| A-13 | Castigo a Terceros | `third_party` | Clásico | Fehr y Fischbacher (2004) |
| A-14 | Castigo Antisocial | `public_goods` (variante) | Clásico | Herrmann et al. (2008) |
| A-15 | Bienes Comunes | `commons` | Clásico | Walker et al. (1990); Ostrom et al. (1994) |
| A-16 | Recursos Compartidos (pesquería) | `fishery` | Simulación didáctica | Hardin (1968); Fischer et al. (2004) |
| A-18 | Negociación Bilateral (demanda de Nash) | `nash_demand` | Clásico | Nash (1953); Nydegger y Owen (1974) |
| A-19 | Negociación Secuencial (ofertas alternadas) | `alternating` | Clásico | Rubinstein (1982); Ochs y Roth (1989) |
| A-20 | Negociación Multilateral (legislativa) | `legislative` | Clásico | Baron y Ferejohn (1989); Fréchette et al. (2003) |

Cada juego tiene su ficha con el fundamento teórico, las reglas implementadas, las variantes, los agentes, las variables registradas y las referencias en APA 7. Las referencias se verificaron en las fuentes editoriales o en repositorios académicos.

## 2. Decisiones de diseño

- **Fidelidad a los diseños originales.** Los valores por defecto reproducen los del estudio de referencia cuando existe uno:
  - 80 a 200 en el Viajero;
  - 100/0/50 con efecto 3 en el castigo a terceros;
  - 8 personas, 25 fichas y F(X) = 23X − 0,25X² con w = 5 en bienes comunes, con Nash en X = 64 y óptimo en X = 36;
  - 4 integrantes, 20 fichas, retorno marginal per cápita de 0,4 y castigo 1:3 en el castigo antisocial.
- **Distinción de tipos.** La pesquería se clasifica como simulación didáctica: usa la dinámica logística estándar, pero sus parámetros no reproducen un estudio particular.
- **Límites de duración.** La negociación legislativa usa un máximo de votaciones, porque el modelo original tiene horizonte infinito; el equilibrio estacionario se informa como referencia. Las ofertas alternadas usan un factor de descuento común; los factores distintos por jugador de Ochs y Roth quedan como posible variante.
- **Agentes transparentes.** Cada juego tiene cuatro agentes con reglas descritas en lenguaje llano. Las reglas de comportamiento «típico» son propias de RAM LAB y no se atribuyen a los estudios.
- **Castigo antisocial.** Para cualquier experimento de bienes públicos con castigo se registran dos variables nuevas: `punish_antisocial`, los puntos dirigidos a quien aportó igual o más, y `punish_prosocial`. El informe muestra el porcentaje de castigo antisocial.
- **Etiqueta «Nuevo».** La migración 0009 agrega `games.added_version`. La biblioteca marca como nuevos los juegos que entraron en la versión instalada; en una instalación limpia no se marca ninguno.

## 3. Íconos

Se agregaron nueve íconos propios al archivo de símbolos, con el mismo trazo y cuadrícula que los anteriores: halcón, maleta, balanza, alerta, pozo, pez, apretón de manos, turnos y urna de votación.

## 4. Pruebas

| Suite | Pruebas | Resultado |
|---|---|---|
| `tests/expansion.php` (nueva) | 122 | Sin fallas |
| `tests/run.php`, `games.php`, `markets.php`, `social.php`, `research.php`, `analytics.php` | 563 | Sin fallas |
| `tests/e2e_games.py` (los 9 juegos nuevos en navegador, con teléfonos simulados) | 9 partidas | Sin errores |
| Actualización 0.6.0 → 0.7.0 desde el panel | — | «Catálogo: 9 juegos nuevos» |

Las pruebas unitarias verifican:

- las matrices de pago, incluida la del Halcón-Paloma con V = 20 y C = 30;
- la mejor respuesta c − 1 en el Viajero;
- los pagos del diseño de Fehr y Fischbacher (2004);
- el equilibrio de Nash, el óptimo y el 39,5 % de renta en bienes comunes;
- la regeneración logística y el racionamiento proporcional en la pesquería;
- la solución de Nash con desacuerdos distintos;
- el equilibrio perfecto de las ofertas alternadas y la detección de contraofertas desventajosas;
- la aprobación por mayoría y la reducción del presupuesto en la negociación legislativa.

Las partidas completas verifican, para cada juego:

- que la partida termina;
- que hay un pago por participante y ronda;
- que no hay decisiones duplicadas;
- que todas las variables del diccionario aparecen en la exportación;
- que el informe es serializable.

## 5. Próximas tandas

| Tanda | Contenido propuesto |
|---|---|
| 7.2 | Entregada en la versión 0.8.0: ver `docs/FASE7_2.md`. |
| 7.3 | Categoría C (sesgos): efecto dotación, costos hundidos, exceso de confianza, efecto señuelo, preferencia intertemporal, paradojas de Allais y Ellsberg, entre otros. |
| 7.4 | Biblioteca de experimentos y nuevos perfiles de agentes configurables desde el panel. |
| 7.5 | Constructor de juegos configurables (matrices n × n y repartos sin programar). |
| 7.6 | Interfaz en inglés. |

## 6. Referencias

Baron, D. P., & Ferejohn, J. A. (1989). Bargaining in legislatures. *American Political Science Review, 83*(4), 1181–1206. https://doi.org/10.2307/1961664

Basu, K. (1994). The traveler's dilemma: Paradoxes of rationality in game theory. *American Economic Review, 84*(2), 391–395.

Capra, C. M., Goeree, J. K., Gomez, R., & Holt, C. A. (1999). Anomalous behavior in a traveler's dilemma? *American Economic Review, 89*(3), 678–690. https://doi.org/10.1257/aer.89.3.678

Fehr, E., & Fischbacher, U. (2004). Third-party punishment and social norms. *Evolution and Human Behavior, 25*(2), 63–87. https://doi.org/10.1016/S1090-5138(04)00005-4

Fischer, M.-E., Irlenbusch, B., & Sadrieh, A. (2004). An intergenerational common pool resource experiment. *Journal of Environmental Economics and Management, 48*(2), 811–836. https://doi.org/10.1016/j.jeem.2003.12.002

Fréchette, G. R., Kagel, J. H., & Lehrer, S. F. (2003). Bargaining in legislatures: An experimental investigation of open versus closed amendment rules. *American Political Science Review, 97*(2), 221–232. https://doi.org/10.1017/S0003055403000637

Hardin, G. (1968). The tragedy of the commons. *Science, 162*(3859), 1243–1248. https://doi.org/10.1126/science.162.3859.1243

Herrmann, B., Thöni, C., & Gächter, S. (2008). Antisocial punishment across societies. *Science, 319*(5868), 1362–1367. https://doi.org/10.1126/science.1153808

Maynard Smith, J., & Price, G. R. (1973). The logic of animal conflict. *Nature, 246*(5427), 15–18. https://doi.org/10.1038/246015a0

Nash, J. F. (1953). Two-person cooperative games. *Econometrica, 21*(1), 128–140. https://doi.org/10.2307/1906951

Neugebauer, T., Poulsen, A., & Schram, A. (2008). Fairness and reciprocity in the Hawk–Dove game. *Journal of Economic Behavior & Organization, 66*(2), 243–250. https://doi.org/10.1016/j.jebo.2005.12.008

Nydegger, R. V., & Owen, G. (1974). Two-person bargaining: An experimental test of the Nash axioms. *International Journal of Game Theory, 3*(4), 239–249. https://doi.org/10.1007/BF01766877

Ochs, J., & Roth, A. E. (1989). An experimental study of sequential bargaining. *American Economic Review, 79*(3), 355–384.

Ostrom, E., Gardner, R., & Walker, J. (1994). *Rules, games, and common-pool resources*. University of Michigan Press.

Rubinstein, A. (1982). Perfect equilibrium in a bargaining model. *Econometrica, 50*(1), 97–109. https://doi.org/10.2307/1912531

Walker, J. M., Gardner, R., & Ostrom, E. (1990). Rent dissipation in a limited-access common-pool resource: Experimental evidence. *Journal of Environmental Economics and Management, 19*(3), 203–211. https://doi.org/10.1016/0095-0696(90)90069-B
