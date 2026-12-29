# RAM LAB · Informe de la Fase 3 (mercados y marketing)

Fecha: 8 de diciembre de 2026 · Versión 0.3.0

## Qué incluye

### Doce juegos nuevos en nueve módulos

| Juego | Familia | Diseño de referencia | Variantes configurables |
| --- | --- | --- | --- |
| Subasta de Primer Precio | F8 | Vickrey (1961); Cox et al. (1982) | Postores, rango de valores, saldo, información posterior |
| Subasta de Segundo Precio (Vickrey) | F8 | Vickrey (1961); Kagel et al. (1987) | Ídem |
| Subasta Inglesa (reloj ascendente) | F8 | Coppinger et al. (1980) | Paso y velocidad del reloj, visibilidad de postores activos |
| Subasta Holandesa (reloj descendente) | F8 | Coppinger et al. (1980); Cox et al. (1982) | Paso y velocidad del reloj |
| Doble Subasta Continua | F8 | Smith (1962); Gode y Sunder (1993) | Tamaño del mercado o toda la sala, unidades, valores y costos, duración, renovación de valores, restricción de pérdidas |
| Competencia de Precios (Bertrand) | F9 | Dufwenberg y Gneezy (2000) | Empresas, costo, rango de precios, demanda, información |
| Entrada al Mercado | F9 | Kahneman (1988); Rapoport et al. (1998) | Capacidad fija o sorteada, pago seguro k, sensibilidad r |
| Sensibilidad al Precio (Van Westendorp) | F2 | Van Westendorp (1976) | Producto, descripción, moneda, rango |
| Disposición a Pagar (BDM) | F2 | Becker et al. (1964); Wertenbroch y Skiera (2002) | Producto, rango, presupuesto, entrega real o simulada |
| Preferencia de Marca | F2 | Allison y Uhl (1964); McClure et al. (2004) | Marcas, diseño intrasujeto o entre sujetos, escala |
| Efecto Anclaje | F2 | Tversky y Kahneman (1974); Jacowitz y Kahneman (1995) | Hasta seis preguntas con sus anclas; asignación por pregunta o por persona |
| Efecto Encuadre | F2 | Tversky y Kahneman (1981); Levin y Gaeth (1988) | Elección arriesgada, atributo de producto, descripciones |

Cada juego tiene su ficha en `games/<módulo>/docs/` con fundamento teórico, reglas implementadas, variables, indicadores, preguntas para la discusión y referencias APA 7 verificadas.

### Motor por eventos

Las subastas de reloj y la doble subasta no avanzan por turnos sino con el tiempo. El motor incorpora para ellas:

- **Despertador** (`wakeAt`): cada juego indica el próximo instante en que debe reevaluarse aunque nadie decida (un paso del reloj en que un agente actúa, el cierre del período). Funciona con el mismo *polling* de la Fase 1, sin procesos permanentes, por lo que sigue siendo compatible con hosting compartido.
- **Relojes que se detienen en la pausa**: al reanudar una sesión pausada, los relojes se desplazan lo que duró la pausa.
- **Acciones repetibles numeradas** (`act1`, `act2`…), que conservan el registro completo del libro de órdenes sin perder la protección contra decisiones duplicadas.
- **Agentes visibles para el juego**: el módulo sabe qué integrantes son agentes, para que estos registren su orden límite al inicio o intervengan de a uno en el mercado.
- **Pantallas que se actualizan sin redibujarse**: en la doble subasta, el libro de órdenes y las operaciones se refrescan sin borrar el precio que el participante está escribiendo.
- **Parámetros del motor fijados por el juego**: las subastas de reloj y el mercado no usan plazo por decisión, y el formulario ya no lo ofrece. La asignación de roles también se oculta en los juegos de un solo rol.

### Otros cambios

- Ícono nuevo: un matraz cuyo líquido forma una matriz de pagos de 2 × 2 (laboratorio y teoría de juegos). Incluye favicon, ícono para iPhone y Android y manifiesto web.
- El pie de página dice «Ramiro Muñoz-Arévalo · ramiromunoz.org», con enlace.
- Los gráficos de resultados admiten diagramas de dispersión y curvas escalonadas, y los porcentajes de los indicadores se muestran con coma decimal en todos los juegos.
- Migración `0005_phase3.sql`: índice para reconstruir en orden el libro de órdenes.

## Verificación realizada

| Prueba | Resultado |
| --- | --- |
| Motor e integración (`tests/run.php`) | 64 correctas, 0 fallas |
| Primer catálogo y cuestionarios (`tests/games.php`) | 146 correctas, 0 fallas |
| Fase 3: reglas, relojes y libro de órdenes con tiempo simulado, y partidas completas de los 12 juegos (`tests/markets.php`) | 162 correctas, 0 fallas |
| Recorrido en navegador real de los 12 juegos nuevos con teléfonos simulados (`tests/e2e_games.py`) | 48 de 48 participantes terminaron; 0 errores de consola |
| Regresión en navegador de juegos anteriores (Ultimátum, Confianza, Bienes Públicos, Ciempiés, Belleza) | Sin errores |
| **Compuerta de la Fase 3**: carga del motor por eventos, 50 participantes en una doble subasta de 90 s (`tests/load_market.py`) | 2804 solicitudes; latencia mediana 7 ms, p95 20 ms, p99 33 ms; 137 órdenes aceptadas, 0 duplicadas, 0 perdidas; suma de ganancias igual al excedente de las 39 operaciones; eficiencia del 97 % |
| Actualización 0.2.0 → 0.3.0 desde Administración › Sistema | Respaldo, migración y 12 juegos nuevos inscritos |

La prueba de carga se hizo en el servidor local. Sigue pendiente repetirla en HostGator y probar en aula con dispositivos reales, como en las fases anteriores.

## Decisiones de diseño que conviene conocer

1. **El precio de los relojes lo fija el servidor** con la hora en que recibe la decisión. Con conexiones lentas puede diferir en un paso del que el participante vio en pantalla; las instrucciones lo advierten.
2. **Los agentes de las subastas de reloj** registran al inicio el precio al que actuarán. El motor los activa en ese momento, de modo que su conducta es transparente y reproducible.
3. **En la doble subasta** los agentes intervienen de a uno, a intervalos configurables, para no cerrar el mercado antes de que actúen las personas.
4. **La sensibilidad al precio no tiene incentivos** y lo dice la ficha. Para medir disposición a pagar con incentivos está el juego BDM.
5. **La asignación a condiciones** (marca, anclaje, encuadre) usa por ahora aleatorización simple por participante, reproducible con la semilla. La aleatorización por bloques llegará con el constructor de tratamientos de la Fase 5.
6. **El medidor de Van Westendorp** informa la convención más difundida para PMC, OPP, IPP y PME. La ficha advierte que la literatura no es uniforme en la interpretación de los cruces.

## Pendiente

- Prueba en HostGator y en aula con dispositivos reales (sigue pendiente desde la Fase 1).
- Fase 4: psicología social (conformidad, cascadas de información, reciprocidad, identidad grupal, reputación e influencia social).
