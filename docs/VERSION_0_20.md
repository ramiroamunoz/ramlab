# Versión 0.20.0 · Exportación para SPSS y jamovi y manual del docente

## 1. Alcance

Hasta la versión 0.19.0, los datos llegaban a SPSS por un camino indirecto: el paquete traía `datos.csv` y una sintaxis (`leer_en_spss.sps`) que había que ejecutar para obtener tipos, etiquetas y niveles de medida. jamovi abría el CSV, pero sin etiquetas de valor. Esta versión agrega un archivo nativo de SPSS (`.sav`) que IBM SPSS Statistics, PSPP y jamovi abren con doble clic, y un manual de uso para docentes e investigadores dentro de la plataforma.

## 2. Archivo SAV

- **Dónde.** En *Resultados › Exportar datos*, el botón «SPSS y jamovi (SAV)» descarga `ramlab_exp{id}_{filtro}_{fecha}.sav`. El paquete de análisis (ZIP) incluye el mismo archivo como `datos.sav`, y su `LEEME.txt` explica cómo abrirlo en cada programa.
- **Contenido.** Exactamente las mismas filas, columnas, orden y valores que `datos.csv`, con el mismo filtro de agentes. Cada variable lleva su etiqueta, sus etiquetas de valor cuando las tiene en el diccionario y su nivel de medida (nominal, ordinal o escala).
- **Formato.** Archivo SAV sin comprimir, codificado en UTF-8 (registro de página de códigos 65001), con nombres de variable largos, anchos y alineación de columnas. Los números enteros usan el formato F10.0 y los decimales F14.4; las celdas vacías se escriben como valor perdido del sistema.
- **Límites del formato.** Las cadenas se recortan a 255 bytes y las etiquetas de valor de variables de texto solo se escriben para valores de hasta 8 bytes. Cuando ocurre alguna de las dos cosas, `LEEME.txt` lo avisa con una línea «Aviso:»; el texto completo sigue en `datos.csv`.
- **Implementación.** `app/Export/SavWriter.php`, sin bibliotecas externas y compatible con PHP 8.3 en hosting compartido.

## 3. Manual del docente

`docs/MANUAL_DOCENTE.md` explica en nueve secciones cómo usar la plataforma: perfiles y conceptos, biblioteca y fichas, creación de experimentos, condiciones y cuestionarios, conducción de una sesión en clase, resultados y análisis, exportación y apertura en SPSS, jamovi y R con los totales de control, diseños propios y compartidos, y buenas prácticas con un glosario. Se lee en el menú **Ayuda** (`/lab/ayuda`), que también permite descargarlo.

## 4. Base de datos

La migración 0023 no cambia el esquema (39 tablas); solo marca la versión.

## 5. Pruebas

`tests/export_sav.php` (52 pruebas) genera archivos SAV con un conjunto sintético (tildes, eñe, comillas angulares, nulos, decimales, negativos, una cadena de más de 255 bytes, nombres largos que comparten los primeros 8 caracteres) y con datos reales de cuatro diseños jugados por agentes. Cada archivo se lee con ReadStat, la biblioteca que usa jamovi para importar SPSS, y se compara variable por variable con `datos.csv`; PSPP verifica el diccionario, las medias y la suma de `payoff` frente a los totales de procedencia.

Total: 1.648 pruebas en 19 conjuntos, todas correctas.

IBM SPSS Statistics no puede ejecutarse en el entorno de desarrollo. La comprobación final en SPSS consiste en abrir `datos.sav` y comparar N, suma y media de `payoff` con los *Totales de control* de la página de resultados.
