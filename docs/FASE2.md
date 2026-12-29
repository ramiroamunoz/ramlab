# RAM LAB · Informe de la Fase 2 (primer catálogo)

Fecha: 8 de diciembre de 2026 · Versión 0.2.0

## Qué incluye

### Ocho juegos nuevos

| Juego | Diseño de referencia | Variantes configurables | Agentes |
| --- | --- | --- | --- |
| Elección bajo Riesgo | Lista de loterías de Holt y Laury (2002) | Escala de premios; pago de una fila sorteada | Neutral al riesgo, averso, propenso, aleatorio |
| Dilema del Prisionero | Matriz R, T, P, S con T > R > P > S y 2R > T + S | Horizonte conocido o aleatorio con probabilidad de continuación δ (Dal Bó, 2005); etiquetas neutras o «cooperar/no cooperar»; historial visible | Ojo por ojo, siempre coopera, nunca coopera, gatillo, aleatorio |
| Confianza | Berg, Dickhaut y McCabe (1995) | Dotaciones, multiplicador | Equitativo, recíproco, egoísta, aleatorio |
| Bienes Públicos | Aporte voluntario con MPCR = m/N (Isaac y Walker, 1988) | Tamaño de grupo, multiplicador, información, castigo entre pares (Fehr y Gächter, 2000) con costo e impacto | Cooperador condicional, aprovechado, cooperador incondicional, aleatorio |
| Concurso de Belleza | Nagel (1995) | p = 2/3, 1/2 o 4/3; media o mediana; grupo o sala completa | Nivel 0, nivel 1, nivel 2, equilibrio |
| Coordinación de Esfuerzo Mínimo | Van Huyck, Battalio y Beil (1990) | Coeficientes a, b, c; retroalimentación del mínimo o de todos los esfuerzos | Seguidor del mínimo, seguro, eficiente, aleatorio |
| Dilema del Voluntario | Diekmann (1985) | Beneficio U, costo K, tamaño de grupo | Equilibrio mixto, siempre voluntario, nunca voluntario, aleatorio |
| Ciempiés | McKelvey y Palfrey (1992) | 4 o 6 turnos, tamaño de pilas, factor de crecimiento, decisión directa o método de estrategia | Inducción hacia atrás, toma tarde, siempre pasa, aleatorio |

Cada juego tiene su ficha científica en `games/<juego>/docs/` con fundamento teórico, predicción de equilibrio, resultados empíricos típicos, variables registradas y referencias en APA 7. Los resultados de cada juego muestran indicadores propios (por ejemplo, número de elecciones seguras e intervalo de CRRA en Holt-Laury, tasa de cooperación por ronda en el Prisionero, proporción devuelta en Confianza, nivel de razonamiento estimado en Belleza).

### Cuestionarios previos y posteriores

- Constructor con seis tipos de pregunta: selección única, selección múltiple, Likert, matriz Likert, número y texto abierto.
- Preguntas condicionales (se muestran según una respuesta anterior) y orden aleatorio de alternativas, reproducible por participante.
- Cada pregunta tiene un código de variable que aparece como columna en el CSV y en el diccionario de datos, en la misma fila que las decisiones del participante.
- Un cuestionario se bloquea en cuanto un experimento que lo usa deja de ser borrador, para que los datos de investigación no cambien a mitad de una recolección.

### Actualización y respaldos desde el panel

- **Administración › Sistema** aplica migraciones con respaldo automático previo, sin SSH ni phpMyAdmin.
- Mientras hay migraciones pendientes, el sitio muestra una página de mantenimiento a participantes y docentes.
- Respaldos manuales de la base, descargables, en una carpeta protegida.

## Verificación realizada

| Prueba | Resultado |
| --- | --- |
| Pruebas automáticas del motor y de integración (`tests/run.php`) | 64 correctas, 0 fallas |
| Pruebas de cálculo y partidas completas de los 10 juegos, y de cuestionarios (`tests/games.php`) | 146 correctas, 0 fallas |
| Recorrido en navegador real de los 8 juegos nuevos: docente + teléfonos simulados, 2 rondas cada uno (`tests/e2e_games.py`) | 38 de 38 participantes terminaron; 0 errores de consola |
| Actualización desde 0.1.0 con datos reales | Respaldo automático, migración, 8 juegos añadidos; resultados y CSV anteriores intactos |
| Restauración del respaldo en una base vacía | Correcta |

## Correcciones hechas durante las pruebas

1. **Ingreso de muchos teléfonos desde la misma red.** El límite de intentos de ingreso contaba todos los ingresos por dirección IP. En un aula, todos los teléfonos conectados al wifi salen a internet con la misma IP, de modo que a partir del ingreso 31 en cinco minutos el sistema rechazaba a los estudiantes. Ahora solo cuentan los códigos incorrectos (hasta 40 en cinco minutos por red). Este cambio también corrige la versión 0.1.0, que habría fallado en un aula con más de 30 estudiantes.
2. **Ciempiés.** Un jugador que decide dos veces en la misma ronda chocaba con la protección contra decisiones duplicadas; cada turno tiene ahora su propio tipo de acción.
3. **Pantallas en teléfono.** La lista de Holt-Laury pasó de una tabla de cuatro columnas a una fila por decisión con botones A/B; la matriz de pagos de Coordinación y la tabla del Ciempiés se compactaron para verse completas en 360 px.
4. **Compatibilidad con MySQL del hosting.** El registro inalterable de la configuración ya no usa `JSON_ARRAYAGG`, que no existe en algunas versiones de MySQL/MariaDB.

## Cambios en el contrato del motor

- `GameModule::continues()` permite horizontes aleatorios (Prisionero con δ).
- `GameModule::report()` entrega los indicadores, gráficos y tablas propios de cada juego; el panel de resultados los presenta sin código específico por juego.
- Los pagos admiten dos decimales.
- `GroupContext` incluye el historial de rondas anteriores y un generador aleatorio con semilla, para agentes reactivos (ojo por ojo, gatillo) y sorteos reproducibles.

## Pendiente

- Prueba en HostGator y en aula con dispositivos reales (sigue pendiente desde la Fase 1).
- Fase 3: mercados y marketing (subastas, oferta y demanda, competencia de precios, entrada al mercado, sensibilidad al precio, preferencia de marca, anclaje y encuadre).
- Mejoras de interfaz menores: ocultar la asignación de roles en juegos de un solo rol y adaptar el texto de la sección de agentes en juegos individuales.
