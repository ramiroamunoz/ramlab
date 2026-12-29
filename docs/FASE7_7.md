# Fase 7.7 · Negociación de equipos y cadena de rumores (versión 0.13.0)

## 1. Alcance

Esta tanda aprovecha el canal de mensajes de la versión 0.12.0 y agrega dos juegos que necesitan interacción entre personas. El catálogo pasa de 77 a 79 juegos publicados, que cubren 106 de los 125 ítems de referencia.

| Código | Juego | Módulo | Referencia principal |
|---|---|---|---|
| F-108 | Negociación de Equipos (ultimátum entre grupos que deliberan) | `team_ultimatum` | Bornstein y Yaniv (1998) |
| D-76 | Rumores, cadena de reproducción serial (también D-75, difusión de información) | `serial_reproduction` | Bartlett (1932); Allport y Postman (1947) |

## 2. Decisiones de diseño

- **Un chat por equipo.** En el ultimátum entre equipos, cada equipo conversa en su propio canal (`team_proposer` y `team_responder`) y no ve el del otro. El motor ya admitía varios canales por grupo; esta es su primera aplicación.
- **Decisión de equipo por unanimidad.** El original deliberaba cara a cara hasta acordar. Aquí cada integrante registra la decisión; si no coinciden, se muestran las propuestas y se repite (tres intentos por defecto). Agotados los intentos, se usa la mediana de las ofertas o la mayoría de los votos, y un empate cuenta como rechazo. Se registra si el equipo decidió por unanimidad y en cuántos intentos. Es una adaptación que conviene declarar al informar resultados.
- **Suma proporcional al equipo.** Como en el original, la suma total del equipo es la del individuo multiplicada por el tamaño del equipo, y se reparte en partes iguales dentro de cada equipo.
- **Lectura controlada por el servidor.** En la cadena de rumores, el texto solo se envía al eslabón en turno y deja de enviarse en cuanto termina la lectura, así que no puede volver a consultarse al escribir.
- **Codificación automática aproximada.** Los detalles conservados se cuentan por palabras clave. El informe y la ficha advierten que es una medida aproximada y recomiendan codificar a mano los textos exportados.
- **Migración 0015.** Solo marca la versión.

## 3. Pruebas

| Suite | Pruebas | Resultado |
|---|---|---|
| `tests/catalog_teams.php` (nueva) | 43 | Sin fallas |
| Suites anteriores | 1.280 | Sin fallas |
| `tests/e2e_games.py` (los 2 juegos nuevos en navegador) | 2 partidas | Sin errores |
| Actualización 0.12.0 → 0.13.0 desde el panel | — | «Catálogo: 2 juegos nuevos» |

La suite nueva verifica, entre otros puntos:
- los intentos sucesivos hasta la unanimidad, la mediana, la mayoría y el empate como rechazo;
- el reparto de pagos y la separación de los chats de cada equipo con datos reales;
- que solo el eslabón en turno vea el texto y que deje de verlo tras la lectura;
- el paso a la última versión válida si un eslabón no escribe;
- el conteo de palabras y detalles por eslabón.

## 4. Pendientes

Quedan 19 ítems del catálogo de referencia, cada uno con su motivo en `docs/CATALOGO.md`. Los que podrían resolverse con la infraestructura actual son:
- delegación (F-104), resuelta en la versión 0.14.0 (`docs/FASE7_8.md`);
- resolución de conflictos con mediación (F-107);
- persuasión y publicidad (D-73 y E-93), si se definen mensajes validados en español.

## 5. Referencias

Allport, G. W., & Postman, L. (1947). *The psychology of rumor*. Henry Holt.

Bartlett, F. C. (1932). *Remembering: A study in experimental and social psychology*. Cambridge University Press.

Bornstein, G., & Yaniv, I. (1998). Individual and group behavior in the ultimatum game: Are groups more "rational" players? *Experimental Economics, 1*(1), 101–108. https://doi.org/10.1023/A:1009914001822
