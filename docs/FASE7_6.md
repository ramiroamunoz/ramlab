# Fase 7.6 · Canal de mensajes y colores por grupo (versión 0.12.0)

## 1. Alcance

Esta tanda agrega tres cosas:

1. **Identidad visual por grupo.** Cada una de las siete categorías del catálogo tiene un color y un ícono propios, que ahora se usan también en la portada pública, en la biblioteca, en el panel docente y en la lista de experimentos.
2. **Canal de mensajes entre participantes.** Un chat anónimo que el juego abre y cierra según su etapa, con registro completo para la investigación.
3. **Dos juegos que lo usan:** Polarización de Grupo (D-74) y Negociación Salarial (F-101).

El catálogo pasa de 75 a 77 juegos publicados, que cubren 103 de los 125 ítems de referencia.

## 2. Colores e íconos por grupo

| Grupo | Color | Ícono |
|---|---|---|
| A. Economía experimental y teoría de juegos | Azul noche `#142B4F` | Matriz |
| B. Mercados, competencia y subastas | Violeta `#6B4FBB` | Tienda |
| C. Psicología económica y sesgos cognitivos | Ámbar `#9A6512` | Lupa |
| D. Psicología social y comportamiento colectivo | Rosa `#D11A5B` | Personas |
| E. Marketing y comportamiento del consumidor | Terracota `#B4420F` | Etiqueta |
| F. Comportamiento organizacional y negociación | Verde `#13603F` | Maletín |
| G. Investigación social y decisiones públicas | Petróleo `#0E6B82` | Globo |

E y G cambiaron de color (antes, vino y carmín) porque se confundían con D. La clase `cat-X` aplica el color a cualquier elemento.

- **Portada pública:** siete mosaicos de grupo con su color, ícono y número de juegos; cada mosaico lleva a la sección del grupo. Allí cada juego aparece con su ícono, su código, su título, un resumen breve y el tipo (clásico documentado o simulación didáctica).
- **Biblioteca:** encabezados de sección con ícono y color del grupo, y filtros coloreados.
- **Panel docente y lista de experimentos:** cada sesión y cada experimento muestran el ícono del juego con el color de su grupo.

## 3. Canal de mensajes

- **Cuándo se abre.** Un juego declara `"chat": true` en su manifiesto e implementa `chatChannel(GroupContext, pid)`, que devuelve el canal en que escribe cada integrante o `null` si la conversación está cerrada. Así, por ejemplo, el chat existe solo durante la discusión de la polarización o mientras la negociación sigue abierta. Un juego puede usar canales distintos dentro de un grupo (por ejemplo, uno por equipo).
- **Privacidad.** Cada persona lee solo los mensajes de su ronda, su grupo y su canal. Los mensajes muestran la letra anónima del integrante (A, B, C…) y la pantalla recuerda no escribir nombres ni datos personales.
- **Límites.** Hasta 400 caracteres por mensaje y al menos 0,8 segundos entre mensajes de una misma persona. Escribir con el chat cerrado devuelve un error 409.
- **Rendimiento.** La sala consulta el chat cada 2 segundos mientras está abierto y cada 5 mientras está cerrado, y solo en los juegos que lo declaran.
- **Datos.** Tabla nueva `chat_messages` (migración 0014). El docente descarga los mensajes de cada sesión en CSV (sesión, ronda, grupo, canal, código anónimo del participante, hora y texto) desde la página de la sesión; cada descarga queda en la auditoría.

## 4. Juegos nuevos

| Código | Juego | Módulo | Referencia principal |
|---|---|---|---|
| D-74 | Polarización de Grupo (dilemas de elección antes y después de discutir) | `polarization` | Moscovici y Zavalloni (1969); Isenberg (1986) |
| F-101 | Negociación Salarial (la primera oferta como ancla) | `salary` | Galinsky y Mussweiler (2001) |

- **Polarización.** Usa el formato de los dilemas de elección con cuatro situaciones propias. La discusión termina cuando todos la cierran o vence el plazo, sin necesidad de que nadie actúe: el motor despierta el grupo al vencer el plazo.
- **Negociación salarial.** Combina chat libre y ofertas formales numeradas. Los límites son privados y puede asignarse quién hace la primera oferta (empleadora, candidato o al azar por pareja). La negociación termina con una aceptación o al vencer el plazo, sin acuerdo y con 0 para ambos.

## 5. Pruebas

| Suite | Pruebas | Resultado |
|---|---|---|
| `tests/catalog_chat.php` (nueva) | 43 | Sin fallas |
| Suites anteriores | 1.237 | Sin fallas |
| `tests/e2e_games.py` (los 2 juegos nuevos en navegador, con mensajes reales) | 2 partidas | Sin errores |
| Actualización 0.11.0 → 0.12.0 desde el panel | — | «Catálogo: 2 juegos nuevos» |

La suite nueva verifica, entre otros puntos:
- que el chat esté cerrado fuera de las etapas previstas y que escribir entonces devuelva 409;
- que cada integrante vea los mensajes de los demás con letra anónima y los propios marcados;
- la lectura incremental;
- los límites de longitud y de frecuencia;
- el cierre del chat al terminar la discusión o al aceptar una oferta;
- la exportación con códigos anónimos;
- la regla de primera oferta y los pagos de la negociación;
- el cierre por plazo sin acuerdo.

## 6. Próximas tandas

| Tanda | Contenido propuesto |
|---|---|
| 7.7 | Entregada en la versión 0.13.0: ver `docs/FASE7_7.md`. |
| 7.8 | Biblioteca de experimentos y nuevos perfiles de agentes configurables desde el panel. |
| 7.9 | Constructor de juegos configurables (matrices n × n, repartos y cadenas de texto). |
| 7.10 | Interfaz en inglés. |

## 7. Referencias

Galinsky, A. D., & Mussweiler, T. (2001). First offers as anchors: The role of perspective-taking and negotiator focus. *Journal of Personality and Social Psychology, 81*(4), 657–669. https://doi.org/10.1037/0022-3514.81.4.657

Isenberg, D. J. (1986). Group polarization: A critical review and meta-analysis. *Journal of Personality and Social Psychology, 50*(6), 1141–1151. https://doi.org/10.1037/0022-3514.50.6.1141

Moscovici, S., & Zavalloni, M. (1969). The group as a polarizer of attitudes. *Journal of Personality and Social Psychology, 12*(2), 125–135. https://doi.org/10.1037/h0027568

Wallach, M. A., Kogan, N., & Bem, D. J. (1962). Group influence on individual risk taking. *The Journal of Abnormal and Social Psychology, 65*(2), 75–86. https://doi.org/10.1037/h0044376
