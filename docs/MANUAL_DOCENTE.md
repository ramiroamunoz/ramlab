# RAM LAB · Manual del docente

Ramiro Muñoz-Arévalo · diciembre de 2026

Este manual explica cómo usar RAM LAB 0.20 en clase y en investigación: desde elegir un juego hasta abrir los datos en SPSS o jamovi. Está escrito para docentes e investigadores; la instalación y la administración están en `LEEME.md` y `docs/ACTUALIZACION.md` del paquete. Dentro de la plataforma, este manual está en el menú Ayuda.

## 1. Qué es RAM LAB

RAM LAB (Research, Analytics & Behavioral Laboratory) es un laboratorio web de juegos y experimentos de comportamiento. Reúne 85 juegos de economía experimental, psicología social, sesgos cognitivos, marketing, comportamiento organizacional y decisiones públicas, todos ejecutados por un mismo motor que registra cada decisión.

Los estudiantes participan desde el celular, la tablet o la computadora, sin crear cuenta: ingresan con un código de sesión. El docente configura, conduce y analiza desde su panel.

### Perfiles

| Perfil | Qué puede hacer |
| --- | --- |
| Docente | Crear experimentos de docencia, abrir y conducir sesiones, ver resultados, exportar datos, guardar y compartir diseños. |
| Investigador | Todo lo del docente, más experimentos de investigación: consentimiento informado obligatorio, semilla aleatoria propia y referencia ética. |
| Administrador | Usuarios, catálogo de juegos, auditoría, copias de seguridad y actualizaciones del sistema. |
| Participante | No tiene cuenta. Ingresa con el código, lee las instrucciones, decide y, si corresponde, responde cuestionarios. |

### Cinco conceptos

- **Juego**: las reglas de un experimento o simulación (por ejemplo, el Juego del Ultimátum). Cada juego tiene una ficha con su fundamento teórico, variables y referencias en APA 7.
- **Experimento**: un juego con una configuración concreta (dotación, rondas, tiempo para decidir, agentes). Se congela cuando se abre la primera sesión, para que todos los datos respondan a las mismas reglas.
- **Condición (o tratamiento)**: una variante del experimento que cambia uno o más parámetros del juego. Con dos o más condiciones, RAM LAB asigna a cada participante a una de ellas.
- **Sesión**: una aplicación del experimento con un grupo de personas, con su propio código de acceso. Un experimento puede tener varias sesiones (por ejemplo, una por paralelo).
- **Agente programado**: un jugador simulado con reglas transparentes. Completa grupos incompletos, juega contra cada estudiante en la modalidad individual y reemplaza a quien no decide a tiempo.

### Menú principal

**Panel** (sesiones activas y resumen) · **Biblioteca** (los 85 juegos y sus fichas) · **Diseños** (experimentos listos para usar) · **Experimentos** (los suyos) · **Cuestionarios**. El administrador ve además Usuarios, Catálogo, Auditoría y Sistema.

## 2. Primeros pasos

1. Ingrese a la dirección de RAM LAB de su institución y pulse **Ingresar**. Use el correo y la contraseña que le dio el administrador.
2. Abra **Biblioteca**. Los juegos están agrupados en siete categorías, cada una con su color e ícono: A. Economía experimental y teoría de juegos · B. Mercados, competencia y subastas · C. Psicología económica y sesgos cognitivos · D. Psicología social · E. Marketing y comportamiento del consumidor · F. Comportamiento organizacional y negociación · G. Investigación social y decisiones públicas.
3. Busque por nombre, por número (26 o B-26) o por tema, o filtre por categoría con los botones de la parte superior.
4. Abra la **ficha** del juego antes de usarlo en clase. Resume en una página qué se aprende, el fundamento teórico, las reglas implementadas, las variantes, los agentes programados, las variables que se registran, las preguntas para la discusión y las referencias.

Cada tarjeta indica si el juego es un **experimento clásico documentado** (reproduce un estudio publicado y su ficha compara con esos resultados) o una **simulación didáctica** (reglas propias para enseñar un concepto, sin comparación con un estudio). La etiqueta **Nuevo** marca los juegos agregados en la última actualización.

Si la ficha tiene diseños listos para usar, aparecen en la columna derecha: suelen ser la forma más rápida de preparar una clase (sección 8).

## 3. Crear un experimento

Hay dos caminos: **desde un diseño** (Diseños › elegir › *Crear experimento con este diseño*), que trae el juego, los parámetros y las condiciones ya cargados, o **desde la biblioteca** (*Crear experimento* en la tarjeta o en la ficha), que abre el formulario con los valores del diseño original del juego. En ambos casos el resultado es un borrador que puede revisar antes de usarlo.

El formulario tiene cuatro bloques:

| Bloque | Qué se define | Recomendación |
| --- | --- | --- |
| Identificación | Título, objetivo, propósito (docencia o investigación), semilla y consentimiento | Use un título que identifique curso y fecha. Docencia salvo que vaya a publicar. |
| Reglas del juego | Los parámetros propios del juego: dotación, multiplicador, número de opciones, unidad monetaria… | Los valores por defecto son los del estudio original cuando existe. Cámbielos solo con un motivo didáctico. |
| Desarrollo de la partida | Modalidad, emparejamiento entre rondas, asignación de roles, rondas, tiempo para decidir, tiempo para ver resultados, qué pasa si vence el plazo y regla de pago | Con 1 ronda la clase es más corta; varias rondas permiten ver aprendizaje y reputación. |
| Agente programado | Perfil del agente, población de agentes (opcional) y error de ejecución | Lea la regla de cada perfil en la lista; aparece también en la página del experimento. |

### Opciones del desarrollo de la partida

- **Modalidad**: *entre participantes* (los estudiantes juegan entre sí; si faltan personas para completar un grupo, lo completa un agente) o *individual* (cada estudiante juega contra agentes). No todos los juegos admiten ambas.
- **Emparejamiento**: *pareja fija* (mismo grupo en todas las rondas), *extraños* (grupos nuevos al azar en cada ronda) o *extraños perfectos* (nunca se repite el compañero). Para estudiar reputación use pareja fija; para evitarla, extraños perfectos.
- **Tiempo para decidir**: 0 significa sin límite. Si fija un plazo, al vencer decide un agente sustituto, se aplica la acción por defecto del juego o se excluye al grupo. La decisión queda marcada con su origen en los datos.
- **Regla de pago**: suma de todas las rondas, una ronda sorteada (reduce los efectos de lo ya ganado sobre las decisiones siguientes) o la última ronda.

### Población de agentes y error de ejecución

En *Población de agentes* puede dar un peso de 0 a 10 a cada perfil para que los agentes no sean todos iguales; el formulario muestra la composición esperada (por ejemplo, 75 % cooperadores condicionales y 25 % aprovechados). El *error de ejecución* (0 a 50 %) es la probabilidad de que un agente, en una decisión, actúe con otro perfil; sirve para que no sea perfectamente predecible. Ambos se reproducen igual con la misma semilla y quedan registrados en los datos.

### Borrador y configuración congelada

Al guardar, el experimento queda como **borrador editable**: puede agregar condiciones, cuestionarios y consentimiento. Cuando abre la **primera sesión**, la configuración se congela y se registra con su hash. Para cambiarla después, use **Duplicar**: crea una copia editable con una semilla nueva.

## 4. Condiciones, cuestionarios y consentimiento

Estas tres piezas se agregan en la página del experimento mientras es un borrador.

### Tratamientos y asignación

1. En **Tratamientos y asignación**, pulse **Agregar condición**.
2. Escriba un código corto en minúsculas (por ejemplo, `con_castigo`), un rótulo legible y un peso de 1 a 10.
3. Cambie solo los parámetros del juego que definen el tratamiento. La tabla de condiciones muestra en la columna *Qué cambia* la diferencia con la configuración base.

Una condición no puede cambiar el número de rondas, los tiempos, el tamaño del grupo ni los roles: así las condiciones difieren solo en la variable manipulada. Si necesita comparar, por ejemplo, grupos de 3 contra grupos de 6, cree dos experimentos.

La **asignación** decide cómo se reparte a las personas:

- **Bloques permutados** (recomendada): mantiene las condiciones equilibradas a medida que ingresan las personas, según sus pesos.
- **Simple ponderada**: cada persona se sortea de forma independiente.
- **Una condición por sesión**: usted elige la condición al abrir cada sesión; útil cuando cada paralelo recibe un tratamiento.

Las personas de condiciones distintas nunca juegan en el mismo grupo. En experimentos de investigación puede registrar aquí la referencia del comité de ética.

### Cuestionarios

En el menú **Cuestionarios** cree un cuestionario y agregue preguntas de selección única, selección múltiple, escala Likert, matriz de ítems, respuesta numérica o respuesta abierta. Con *Vista previa* lo ve como lo verá el estudiante. Después, en la página del experimento, adjúntelo **antes del juego** (por ejemplo, datos sociodemográficos) o **al final** (percepciones, escalas). Las respuestas se exportan en la misma fila que las decisiones de cada participante.

### Consentimiento informado

Es obligatorio en los experimentos de investigación y opcional en docencia. El participante lo lee y lo acepta antes de jugar. Cada versión se guarda numerada, con su autor y su huella SHA-256, y cada participante queda vinculado a la versión que aceptó. Para corregir el texto, publique una versión nueva: las anteriores se conservan.

## 5. Conducir una sesión en clase

Una sesión de 20 estudiantes con un juego de una ronda toma unos 15 minutos, más la discusión. Conviene probarla antes con dos o tres teléfonos propios.

### Paso a paso

1. **Abrir la sesión.** En la página del experimento pulse **Abrir sesión** y, si quiere, póngale una etiqueta (por ejemplo, «Paralelo B»). RAM LAB genera un código de seis caracteres.
2. **Proyectar el código.** Pulse **Proyectar código**: se abre una pantalla grande con la dirección de ingreso (termina en `/jugar`), el código y el número de personas listas y conectadas. Llévela al proyector.
3. **Ingreso de los estudiantes.** Cada estudiante abre la dirección en su teléfono, escribe el código, lee las instrucciones del juego (y el consentimiento, si lo hay) y pulsa **Confirmar**. Desde ese momento espera en la sala.
4. **Seguir el ingreso en el monitor.** La página de la sesión muestra a cada participante con un punto verde si está conectado; el borde punteado indica que aún no confirmó las instrucciones.
5. **Iniciar la partida.** Cuando el número de confirmados le parezca suficiente, pulse **Iniciar partida**. RAM LAB forma los grupos con los confirmados y completa con agentes los grupos incompletos (en violeta en el monitor). Quien llegue después queda en espera.
6. **Seguir las rondas.** El monitor muestra la ronda en curso, los grupos resueltos y las decisiones registradas. Puede **Pausar** y **Reanudar** si necesita aclarar algo.
7. **Cuestionario final.** Si el experimento tiene uno, aparece al terminar la última ronda.
8. **Cerrar la sesión.** Pulse **Cerrar sesión** cuando todos hayan terminado. Los datos se conservan; nadie puede volver a ingresar.

### Qué ve el estudiante

- Una sola pantalla por momento: instrucciones, espera, decisión, resultado de la ronda y, al final, su resumen.
- Su rol (por ejemplo, proponente o respondente) y un reloj si la decisión tiene plazo.
- Solo la información que las reglas del juego permiten: nunca la decisión de otra persona antes de que la ronda se resuelva.
- Si se le cae la conexión o cierra el navegador, al volver a la dirección retoma donde estaba con el mismo código. Si el plazo vence mientras está desconectado, se aplica la regla de vencimiento del experimento.

Los estudiantes no ven si su compañero es una persona o un agente, salvo que las instrucciones del juego lo digan. Si desea anunciarlo, hágalo de palabra antes de empezar.

## 6. Resultados y análisis

La página **Resultados** del experimento se actualiza mientras se juega, así que puede proyectarla al cerrar la sesión para abrir la discusión.

### Página de resultados

- **Filtros**: sesión, condición y la casilla *Solo participantes humanos*, que deja fuera a los agentes programados. Para la discusión en clase conviene dejarla marcada.
- **Estadística descriptiva**: los indicadores propios del juego (por ejemplo, oferta media y tasa de rechazo en el Ultimátum), con media, mediana, desviación estándar, mínimo, máximo y n, más gráficos de barras, histogramas o evolución por ronda según el juego.
- **Comparación descriptiva por condición**: aparece cuando el experimento tiene dos o más condiciones.
- **Totales de control**: número de filas, de participantes y de decisiones, suma y media de las ganancias. Sirven para comprobar que el archivo exportado tiene los mismos datos (sección 7).

### Análisis avanzado

El botón **Análisis avanzado** abre cuatro vistas, todas descriptivas:

| Vista | Para qué sirve |
| --- | --- |
| Comparación | Una variable de resultado agrupada por condición, rol, sesión u otro factor. |
| Evolución por ronda | Cómo cambia una variable de una ronda a otra, por grupo. |
| Tabla de contingencia | Frecuencias cruzadas de dos factores (por ejemplo, condición por decisión). |
| Juego y cuestionarios | Relación entre una decisión del juego y una respuesta del cuestionario. |

En *Unidad de análisis* elija **Participante** (un valor por persona: el promedio de sus rondas) u **Observación** (una fila por participante y ronda). Para comparar grupos, la unidad correcta suele ser el participante, porque las rondas de una misma persona no son independientes.

Cada vista trae el **guion de R** que reproduce sus cifras a partir del paquete de análisis exportado (sección 7). Usa solo R base.

RAM LAB no calcula valores p. Las pruebas inferenciales se hacen en SPSS, jamovi o R, después de revisar la estructura de los datos y los supuestos de cada prueba.

### Informe imprimible

**Informe imprimible (PDF)** abre una versión para imprimir o guardar como PDF con el registro del diseño (configuración congelada y su hash, condiciones y consentimiento), los totales de control, la comparación por condición, la estadística descriptiva del juego y el diccionario de variables. Es útil como anexo de un trabajo de curso o del registro de un estudio.

## 7. Exportar y abrir en SPSS, jamovi y R

Para analizar en SPSS o jamovi, descargue **SPSS y jamovi (SAV)** o el **Paquete de análisis (ZIP)**, que incluye el mismo archivo `datos.sav`. Los botones están al final de la página de resultados, en *Exportar datos*.

Antes de descargar, decida si marca *Exportar solo participantes humanos*. El filtro se aplica a todos los formatos y queda anotado en el paquete.

### Formatos

| Botón | Qué contiene | Cuándo usarlo |
| --- | --- | --- |
| Paquete de análisis (ZIP) | Todos los archivos de la tabla siguiente | Investigación, tesis, archivo del curso |
| SPSS y jamovi (SAV) | `datos.sav` con etiquetas de variable y de valor y nivel de medida | Abrir directamente en SPSS, PSPP o jamovi |
| Libro Excel (XLSX) | Datos, diccionario, decisiones, eventos y procedencia en hojas separadas | Revisar o graficar en Excel |
| Informe imprimible (PDF) | El informe descrito en la sección 6 | Anexo de un trabajo o del registro del estudio |
| Datos (CSV) | Una fila por participante y ronda | Cualquier programa |
| Registro de decisiones (CSV) | Una fila por decisión, con origen y tiempo de respuesta | Análisis de tiempos o de decisiones por defecto |
| Todo en JSON | Datos, diccionario, decisiones, eventos y procedencia | Programadores |

### Contenido del paquete

| Archivo | Contenido |
| --- | --- |
| `datos.sav` | Los datos para SPSS, PSPP y jamovi. |
| `datos.csv` | Una fila por participante y ronda. UTF-8, coma como separador, punto decimal; celda vacía = dato faltante. |
| `diccionario.csv` | Etiqueta, escala, tipo y valores codificados de cada variable. |
| `decisiones.csv` | Una fila por decisión registrada. |
| `eventos.csv` | Bitácora del motor: ingresos, rondas, pausas, exclusiones. |
| `procedencia.json` | Semilla, hash de la configuración, condiciones, consentimientos y totales de control. |
| `leer_en_spss.sps` | Sintaxis que lee `datos.csv` con tipos y etiquetas y comprueba los totales. |
| `leer_en_r.R` | Lo mismo en R base, sin paquetes. |
| `LEEME.txt` | Guía breve, totales de control y huellas SHA-256 de cada archivo. |

### Abrir los datos

- **IBM SPSS Statistics o PSPP**: doble clic en `datos.sav`, o *Archivo › Abrir › Datos*. Las etiquetas aparecen en la *Vista de variables*.
- **jamovi**: menú (tres rayas) › *Abrir* › *Examinar* › `datos.sav`. Las etiquetas de valor y los niveles de medida se importan solos.
- **R**: abra R o RStudio en la carpeta del paquete y ejecute `source("leer_en_r.R")`. El guion deja los datos en el objeto `datos` y comprueba los totales.

### Comprobar los totales de control

Antes de analizar, verifique que el archivo tiene los mismos datos que el panel:

1. Anote los **Totales de control** de la página de resultados con el mismo filtro de agentes: filas, participantes, suma y media de `payoff`.
2. En SPSS, ejecute *Analizar › Estadísticos descriptivos › Descriptivos* sobre `payoff` con la opción *Suma*; en jamovi, *Exploración › Descriptivos* con *N*, *Media* y *Suma*.
3. El n debe coincidir con las filas, y la suma y la media con las del panel. También puede ejecutar `leer_en_spss.sps`, que hace esta comprobación solo.

### Límites del formato SAV

Un texto de más de 255 caracteres (por ejemplo, una respuesta abierta muy larga) se recorta en `datos.sav`. Si eso ocurre, `LEEME.txt` lo avisa; el texto completo sigue en `datos.csv`. Los nombres de variable largos se conservan, y las celdas vacías quedan como valor perdido del sistema.

## 8. Diseños listos, propios y compartidos

Un diseño es un experimento empaquetado para reutilizarlo: el juego, sus parámetros, las condiciones y una explicación de la pregunta que responde. La página **Diseños** los muestra en tres grupos: *Mis diseños*, *Compartidos por otros docentes* y *Biblioteca de RAM LAB*.

### Diseños de la biblioteca

RAM LAB trae 10 diseños preparados a partir de estudios publicados, por ejemplo Ultimátum frente a Dictador, bienes públicos con y sin castigo, mercado cultural con mundos independientes, sobrecarga de elección o el efecto señuelo con tres conjuntos de opciones. Cada uno indica la pregunta, las condiciones y qué cambia en cada una, qué se espera observar según la literatura, cuántos participantes conviene tener, recomendaciones de uso y referencias en APA 7.

Para usarlo, abra el diseño, ajuste el título si quiere y pulse **Crear experimento con este diseño**. El resultado es un borrador normal: puede revisarlo, cambiar parámetros o agregar cuestionarios antes de abrir la primera sesión.

### Guardar un experimento propio como diseño

1. En la página de un experimento suyo, busque **Guardar como diseño**.
2. Complete el título y la pregunta que responde (obligatorios) y, si quiere, el resumen, qué se espera observar, los participantes recomendados, sus recomendaciones y las referencias.
3. Elija la visibilidad: **privado** (solo usted lo ve) o **compartido** (lo ven todos los docentes e investigadores de la plataforma).

Se guardan el juego, los parámetros y las condiciones. No se copian sesiones, datos, cuestionarios ni consentimiento, de modo que compartir un diseño nunca expone datos de participantes.

Desde la página del diseño puede cambiar la visibilidad con **Compartir con los demás docentes** o **Dejar de compartir**, y borrarlo con **Eliminar diseño**. Los experimentos ya creados con ese diseño no se ven afectados. En la lista de diseños, cada tarjeta indica cuántas veces se ha usado.

## 9. Buenas prácticas, problemas frecuentes y glosario

### Buenas prácticas

- Pruebe cada experimento antes de la clase con dos o tres teléfonos, en una sesión que luego puede ignorar en los resultados con el filtro de sesión.
- Lea las instrucciones del juego en voz alta antes de abrir la sesión, sin anticipar qué se espera observar: anticiparlo sesga las decisiones.
- Use datos de docencia para la clase y experimentos de investigación solo cuando vaya a publicar o registrar el estudio; estos exigen consentimiento.
- No cambie el experimento para la segunda sección: abra otra sesión del mismo experimento, o duplíquelo si de verdad necesita otra configuración.
- Descargue el paquete de análisis al cerrar cada aplicación importante y guárdelo junto con el informe imprimible.
- En la discusión, compare los resultados del curso con los del estudio original que cita la ficha. Una diferencia también enseña.

### Problemas frecuentes

| Situación | Qué hacer |
| --- | --- |
| Un estudiante dice que el código no funciona | Verifique que la sesión esté abierta y que escriba el código completo, sin espacios. El código no distingue mayúsculas. |
| Un estudiante se desconectó | Que vuelva a la misma dirección: retoma donde estaba. Si el plazo venció, decidió el agente o se aplicó la acción por defecto. |
| Hay más estudiantes de los previstos | Pueden ingresar antes de iniciar la partida. Quien llegue después queda en espera y no entra en la partida en curso; si quiere que juegue, abra otra sesión. |
| Un grupo quedó incompleto | Lo completa un agente programado; en los datos aparece con `is_bot = 1`. |
| La partida se detuvo porque alguien no decide | Espere el plazo o, si no hay plazo, hable con el estudiante. En la siguiente aplicación fije un tiempo para decidir. |
| No puedo editar el experimento | Ya tiene sesiones y su configuración está congelada. Use Duplicar. |
| Los totales del archivo no coinciden con el panel | Revise que el filtro de agentes y la sesión sean los mismos en el panel y en la descarga. |

### Glosario

| Término | Significado |
| --- | --- |
| Agente programado | Jugador simulado con reglas transparentes y reproducibles. |
| Condición o tratamiento | Variante del experimento que cambia uno o más parámetros del juego. |
| Configuración congelada | Versión fija de las reglas registrada al abrir la primera sesión. |
| Diseño | Experimento empaquetado para reutilizar: juego, parámetros, condiciones y explicación. |
| Emparejamiento | Forma en que se arman los grupos entre rondas: pareja fija, extraños o extraños perfectos. |
| Error de ejecución | Probabilidad de que un agente actúe, en una decisión, con otro perfil. |
| Payoff | Ganancia del participante en la ronda, en la unidad del juego. |
| Semilla | Número que fija el azar del experimento para poder reproducirlo. |
| Sesión | Aplicación del experimento con un grupo de personas y su propio código. |
| Totales de control | Cifras para comprobar que un archivo exportado contiene los mismos datos que el panel. |
