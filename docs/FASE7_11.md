# Fase 7.11 · Biblioteca de diseños (versión 0.17.0)

## 1. Alcance

El catálogo ya cubre 113 de los 125 ítems de referencia, y los 12 que faltan carecen de un protocolo experimental verificable o requieren estímulos que aún no existen. Por eso esta tanda pasa al siguiente punto de la Fase 7 del documento maestro: la **biblioteca de experimentos**.

Un diseño es un experimento listo para usar. Fija el juego, los parámetros comunes, dos o más condiciones con lo que cambia en cada una, el resultado que reporta la literatura, el tamaño de muestra recomendado y las referencias. Con un clic, el docente obtiene un experimento en borrador con sus tratamientos ya cargados, en lugar de crear el experimento y luego cada condición a mano.

## 2. Diseños incluidos

| Clave | Diseño | Juego | Condiciones |
|---|---|---|---|
| `ultimatum_vs_dictator` | Ultimátum frente a Dictador: ¿generosidad o estrategia? | `ultimatum` | Ultimátum (el receptor puede rechazar) / Dictador (sin rechazo) |
| `ultimatum_exchange_frame` | Ultimátum con marco neutral frente a marco de compraventa | `ultimatum` | Marco neutral (reparto) / Marco de compraventa |
| `public_goods_punishment` | Bienes públicos con y sin castigo | `public_goods` | Sin castigo / Con castigo entre pares |
| `third_party_elicitation` | Castigo de terceros: método de la estrategia frente a respuesta directa | `third_party_punishment` | Método de la estrategia / Respuesta directa |
| `delegation_punishment` | Delegación con y sin castigo | `blame_shifting` | Con castigo / Sin castigo |
| `cultural_market_worlds` | Mercado cultural: mundos con influencia social frente a un mundo independiente | `cultural_market` | Influencia social (apoyos visibles, ordenados) / Independiente (sin apoyos visibles) |
| `choice_overload_between` | Sobrecarga de opciones: 6 frente a 30 bombones | `choice_overload` | Surtido limitado (6 opciones) / Surtido extenso (30 opciones) |
| `decoy_three_sets` | Efecto señuelo: conjunto base frente a dos señuelos | `decoy_effect` | Conjunto base (A y B) / Con señuelo de A / Con señuelo de B |
| `scarcity_four_conditions` | Escasez: abundancia, escasez y dos causas de escasez | `scarcity` | Abundancia constante (10) / Escasez constante (2) / De 10 a 2 por demanda / De 10 a 2 por accidente |
| `stated_revealed_order` | Sesgo hipotético con orden contrabalanceado | `stated_revealed` | Primero la hipotética / Primero la BDM |

Todos usan referencias ya verificadas en las fichas de sus juegos, más Hoffman, McCabe y Smith (2000) para el diseño de marco de compraventa.

## 3. Cómo funciona

- **Menú «Diseños»** (`/lab/disenos`): tarjetas con la pregunta de cada diseño, sus condiciones y el color e ícono del grupo del juego.
- **Página del diseño** (`/lab/disenos/{clave}`): pregunta, condiciones con sus parámetros propios y pesos, parámetros comunes, qué se espera observar, participantes recomendados, recomendaciones y referencias en APA 7. Desde ahí se elige el título y se crea el experimento.
- **Ficha de cada juego**: si hay diseños para ese juego, aparecen enlazados en la columna lateral.
- **Creación**: `DesignLibrary::instantiate` usa los mismos servicios que los formularios (`ExperimentService::create` y `ConditionService::save`), con las mismas validaciones. La primera condición del diseño reemplaza a la condición base, para que los datos lleven el código del diseño y no «base». El experimento queda como borrador de docencia: se puede cambiar el propósito, el consentimiento, los parámetros o las condiciones antes de abrir la primera sesión.
- **Atomicidad**: si alguna condición no pasa la validación, por ejemplo porque un juego cambió sus parámetros, el borrador se descarta y se muestra el motivo. No quedan experimentos a medias.
- **Formato**: cada diseño es un archivo JSON en `library/designs/`. Agregar uno nuevo no requiere programar: basta un archivo con la misma estructura, y la suite `tests/designs.php` lo valida.

## 4. Pruebas

| Suite | Pruebas | Resultado |
|---|---|---|
| `tests/designs.php` (nueva) | 109 | Sin fallas |
| Suites anteriores | 1.457 | Sin fallas |
| Navegador: lista, detalle, creación desde el diseño y enlace en la ficha | — | Sin errores de JavaScript |
| Actualización 0.16.1 → 0.17.0 desde el panel | — | Correcta («0 juegos nuevos») |

La suite nueva verifica, entre otros puntos:
- que cada diseño tenga todos sus campos;
- que los códigos de condición sean válidos;
- que toda obra citada en «qué se espera» figure en las referencias;
- que cada parámetro exista en el juego;
- que cada condición quede con sus parámetros efectivos;
- que un diseño inválido no deje borradores;
- una partida completa en la que los participantes se reparten entre las dos condiciones y las filas analíticas llevan el código del diseño.

## 5. Próximos pasos de la Fase 7

- Agentes configurables desde la interfaz: perfiles propios con parámetros, por ejemplo la oferta mínima aceptable de un respondente programado.
- Diseños guardados por el propio docente a partir de un experimento suyo, compartibles con otros docentes.
- Interfaz en inglés.
