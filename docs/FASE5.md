# Fase 5 · Herramientas de investigación (versión 0.5.0)

## 1. Alcance

La Fase 5 convierte RAM LAB en un instrumento apto para la investigación con diseño entre sujetos. Incorpora el constructor de tratamientos, la aleatorización por bloques, el consentimiento versionado, la separación formal entre datos de docencia y de investigación, el registro detallado y las exportaciones en XLSX, JSON y PDF (este último generado por el navegador), además de los guiones de lectura para SPSS y R. También agrega la numeración e identificación visual del catálogo que se pidió para la biblioteca.

## 2. Biblioteca numerada

Cada juego publicado lleva el número que tiene en el catálogo maestro de 125 títulos y se muestra con la letra de su categoría: «B-26» es la Doble Subasta Continua, n.º 26 de la categoría B. Cuando un módulo cubre más de un título del catálogo, la ficha lo indica («también n.º 39», oferta y demanda). Los números viven en el manifiesto (`publishes[].no`, `.also`) y se copian a la tabla `games` al sincronizar el catálogo.

Los 29 íconos son de diseño propio, dibujados con trazo uniforme sobre una cuadrícula de 24 × 24 y reunidos en un único archivo de símbolos (`public/assets/img/icons.svg`). Cada categoría tiene un color. La biblioteca incorpora un buscador que admite nombre, tema o número (un número solo coincide con números completos: «2» no devuelve el 26) y filtros por categoría.

## 3. Tratamientos

Una condición experimental modifica únicamente parámetros del juego, nunca los del motor (rondas, emparejamiento, tiempos, regla de pago). Así las condiciones solo difieren en la variable manipulada. Tampoco puede cambiar el tamaño del grupo ni los roles; para esas comparaciones se crean experimentos separados. Se guarda solo lo que difiere de la configuración base, y cada condición tiene un peso entero entre 1 y 10.

El motor forma los grupos por separado dentro de cada condición, de modo que nunca juntan personas de tratamientos distintos. Si una condición no completa un grupo, lo completan agentes programados, que heredan esa condición. Cada grupo guarda su condición y sus parámetros; el contexto del juego los combina con la configuración base. Las instrucciones que ve cada participante ya muestran los valores de su condición.

## 4. Asignación aleatoria

| Modo | Funcionamiento | Cuándo usarlo |
|---|---|---|
| Bloques permutados (predeterminado) | Cada bloque contiene cada condición tantas veces como su peso y se baraja con una semilla derivada del experimento y la sesión. El n-ésimo ingreso recibe la posición correspondiente del bloque. | Diseños entre sujetos en el aula: mantiene los tamaños equilibrados a medida que llegan las personas. |
| Simple ponderada | Sorteo independiente para cada ingreso, con probabilidad proporcional al peso. | Cuando se prefiere la imprevisibilidad total, aceptando tamaños desiguales. |
| Una condición por sesión | Al abrir la sesión se elige la condición; todos sus participantes la reciben. | Cuando el tratamiento no puede convivir en la misma sala (por ejemplo, instrucciones leídas en voz alta). |

La aleatorización por bloques permutados es el procedimiento estándar para equilibrar el tamaño de los grupos en ensayos con reclutamiento secuencial (Altman & Bland, 1999; Schulz & Grimes, 2002). Como toda la secuencia se deriva de la semilla, puede reconstruirse para auditar la asignación. Una limitación conocida es que, con bloques pequeños, quien conozca el tamaño del bloque podría anticipar la última asignación de cada bloque. En el aula esto es poco relevante, porque los participantes no conocen el orden de ingreso de los demás ni el tamaño del bloque.

## 5. Consentimiento versionado

Cada texto de consentimiento es una versión numerada con su huella SHA-256, su fecha y su autor. Publicar una versión nueva no borra las anteriores. Esto se admite incluso después de congelar la configuración, porque una enmienda del comité de ética no debería obligar a rehacer el estudio. Cada participante queda vinculado a la versión exacta que tuvo en pantalla: el formulario envía su identificador, y el servidor verifica que esa versión pertenezca al experimento.

## 6. Separación entre docencia e investigación

- El propósito se fija al crear el experimento. Solo el perfil investigador puede elegir «Investigación», y en ese caso el consentimiento es obligatorio.
- Las exportaciones de docencia declaran en su procedencia, en el LEEME y en el informe que no deben usarse en publicaciones ni combinarse con datos de investigación. No incluyen versiones de consentimiento ni referencia ética.
- Las exportaciones de investigación incluyen la referencia ética, las versiones del consentimiento con cuántas personas aceptaron cada una, la semilla y el hash de la configuración congelada.
- Cada exportación queda registrada con su formato, filtros, propósito, número de filas y huella SHA-256. Cuando un administrador abre o exporta datos de investigación de otra persona, el acceso queda en la auditoría.

## 7. Exportaciones

Todas parten de un mismo conjunto de datos (`App\Export\Dataset`), que se construye siempre desde los registros originales:

| Formato | Contenido |
|---|---|
| Paquete de análisis (ZIP) | `datos.csv`, `diccionario.csv`, `decisiones.csv`, `eventos.csv`, `procedencia.json`, `leer_en_spss.sps`, `leer_en_r.R` y un LEEME con las huellas SHA-256 de cada archivo. |
| Libro Excel (XLSX) | Hojas Datos, Diccionario, Decisiones, Eventos y Procedencia. Los números se guardan como celdas numéricas. Se escribe con ZipArchive, sin bibliotecas externas. |
| JSON | Procedencia, diccionario, datos, decisiones y eventos en un solo documento. |
| CSV | Datos en formato ancho (una fila por participante y ronda) o registro de decisiones en formato largo. |
| Informe (PDF) | Página imprimible en tamaño Carta con el registro del diseño, los totales de control, la comparación por condición, la estadística descriptiva del juego y el diccionario. El PDF lo genera el navegador (Imprimir › Guardar como PDF); RAM LAB no incluye un generador de PDF en el servidor. |

El diccionario declara el tipo de cada variable (numérica entera, numérica decimal o texto). Los códigos de sesión, participante y condición siempre son texto, aunque un código quede formado solo por dígitos. Los guiones no dejan que SPSS o R adivinen los tipos: los declaran, aplican etiquetas de variable y de valor, y fijan el nivel de medida.

## 8. Compuerta de la fase

Criterio: «una exportación se abre sin limpieza previa en SPSS, Jamovi y R, y reproduce los totales del panel».

| Programa | Verificación | Resultado |
|---|---|---|
| R 4.x (R base, sin paquetes) | `source("leer_en_r.R")` lee el CSV con tipos declarados y ejecuta `stopifnot` sobre filas, participantes y suma de pagos. | Superada. Con una fila eliminada, el control falla. |
| PSPP 2.0 (sintaxis de SPSS) | `leer_en_spss.sps` lee con `GET DATA`, aplica etiquetas y niveles, y calcula `rl_control` con `AGGREGATE`. | Superada («Coincide con RAM LAB»). Con una fila eliminada, informa «NO coincide». |
| LibreOffice y openpyxl | Apertura del XLSX y conversión a CSV. | Superada: tipos numéricos y suma de pagos idénticos. |
| Panel de resultados | Los totales de control del panel y los del archivo se calculan con la misma función sobre los mismos registros. | Superada: 11 participantes y 324,60 de pago total en la prueba en navegador, iguales en el panel, el paquete, R y PSPP. |

Límites de la verificación: SPSS de IBM y Jamovi no están disponibles en el entorno de pruebas. La sintaxis se validó con PSPP, que implementa el mismo lenguaje de comandos (`GET DATA`, `VARIABLE LABELS`, `VALUE LABELS`, `VARIABLE LEVEL`, `AGGREGATE`). Jamovi abre directamente CSV en UTF-8 con encabezado. Conviene confirmar ambos en la primera exportación real, y registrar en `docs/` cualquier diferencia que aparezca.

## 9. Pruebas

| Suite | Pruebas |
|---|---|
| `tests/run.php` (motor) | 64 |
| `tests/games.php` (Fase 2) | 146 |
| `tests/markets.php` (Fase 3) | 162 |
| `tests/social.php` (Fase 4) | 101 |
| `tests/research.php` (Fase 5) | 48 |
| `tests/e2e_games.py` (navegador, 29 juegos) | sin errores |

La suite de reproducibilidad del motor confirma que los experimentos con una sola condición producen exactamente los mismos grupos que en la versión 0.4.0.

## 10. Referencias

Altman, D. G., & Bland, J. M. (1999). How to randomise. *BMJ, 319*(7211), 703–704. https://doi.org/10.1136/bmj.319.7211.703

Schulz, K. F., & Grimes, D. A. (2002). Generation of allocation sequences in randomised trials: Chance, not choice. *The Lancet, 359*(9305), 515–519. https://doi.org/10.1016/S0140-6736(02)07683-3
