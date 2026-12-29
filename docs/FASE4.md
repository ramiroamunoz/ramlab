# RAM LAB · Informe de la Fase 4 (psicología social)

Fecha: 8 de diciembre de 2026 · Versión 0.4.0

## Qué incluye

### Siete juegos nuevos

| Juego | Familia | Diseño de referencia | Variantes configurables |
| --- | --- | --- | --- |
| Cascadas de Información | F7 | Bikhchandani et al. (1992); Anderson y Holt (1997) | Tamaño del grupo, composición de las urnas (2/3, 3/5, 3/4), premio |
| Conformidad Social (Asch) | F7 | Asch (1956); Bond y Smith (1996) | Condición (con mayoría, control o al azar), tamaño de la mayoría, ensayos y ensayos críticos |
| Influencia Social en Estimaciones | F6 | Galton (1907); Lorenz et al. (2011) | Pregunta y valor verdadero, información entre rondas (ninguna, promedio, todas), premio |
| Reciprocidad: Intercambio de Regalos | F3 | Akerlof (1982); Fehr et al. (1993); Hannan et al. (2002) | Valor del trabajo, salario mínimo, costo fijo, esfuerzo deseado |
| Identidad Grupal (grupo mínimo) | F2 | Tajfel et al. (1971); Chen y Li (2009) | Formación de grupos (por preferencia o al azar), pares de imágenes, monto a repartir |
| Reputación (puntaje de imagen) | F3 | Nowak y Sigmund (1998); Wedekind y Milinski (2000) | Información (puntaje, historial o ninguna), beneficio, costo, saldo inicial |
| Cooperación Colectiva bajo Riesgo | F5 | Milinski et al. (2008) | Tamaño del grupo, dotación, aporte máximo, meta, probabilidad de pérdida, visibilidad de aportes |

Todos los parámetros por defecto reproducen los diseños publicados cuando existen: urnas de 2/3 en las cascadas, v = 120 y la escala de costos del esfuerzo de Fehr et al. (1993), grupos de seis personas con 40 de dotación, aportes de 0, 2 o 4 y meta de 120 en el riesgo colectivo. Cada juego tiene su ficha con fundamento teórico, reglas, diferencias con el estudio original cuando las hay, variables, preguntas para la discusión y referencias APA 7 verificadas.

### Explicación posterior para experimentos con engaño

La conformidad de Asch necesita una mayoría que se equivoque a propósito. RAM LAB la simula y lo declara en el catálogo («simulación didáctica, mayoría simulada»):

- Al terminar, cada participante ve automáticamente una explicación del procedimiento (*debriefing*).
- La migración `0006_phase4.sql` agrega `participants.debriefed_at`, que registra cuándo la vio cada persona.
- La ficha detalla las consideraciones éticas: comité de ética y consentimiento adecuado si se usa en investigación, y conversación en clase después de la actividad.

Cualquier juego futuro que use engaño solo necesita declarar el texto en su manifiesto para obtener el mismo comportamiento.

### Decisiones de diseño que conviene conocer

1. **Influencia social en estimaciones.** La precisión de cada ronda se calcula, pero se acredita completa en la última ronda. Si se pagara ronda a ronda, el acumulado visible revelaría cuán cerca está cada persona de la verdad, una información no social que contaminaría la comparación entre condiciones.
2. **Riesgo colectivo.** El emparejamiento es fijo y el pago es la suma de rondas, porque el juego es una sola historia acumulativa; el formulario ya no ofrece otras opciones.
3. **Grupo mínimo.** Las pinturas de Klee y Kandinsky se reemplazan por composiciones abstractas originales generadas por RAM LAB, en dos estilos. Si todos prefieren el mismo estilo, los grupos se equilibran al azar y las instrucciones lo anticipan.
4. **Reputación.** Las parejas forman un ciclo aleatorio en cada ronda, de modo que nadie ayuda a quien lo ayuda en la misma ronda. Con solo dos integrantes eso no es posible; la ficha recomienda al menos tres.
5. **Conformidad.** La presión de una mayoría en pantalla es menor que la de cómplices presentes en la sala, de modo que cabe esperar menos conformidad que en Asch (1956). La ficha lo explica para que no se interprete como un fracaso de la réplica.

## Verificación realizada

| Prueba | Resultado |
| --- | --- |
| Motor e integración (`tests/run.php`) | 64 correctas, 0 fallas |
| Primer catálogo y cuestionarios (`tests/games.php`) | 146 correctas, 0 fallas |
| Mercados y marketing (`tests/markets.php`) | 162 correctas, 0 fallas |
| Fase 4: reglas, pagos, referencias bayesianas, estímulos de Asch, ciclos de reputación, partidas completas de los 7 juegos y registro de la explicación posterior (`tests/social.php`) | 101 correctas, 0 fallas |
| Recorrido en navegador real de los 7 juegos nuevos con teléfonos simulados | 28 de 28 participantes terminaron; 0 errores de consola |
| Regresión en navegador (Ultimátum, Preferencia de Marca, Coordinación, Subasta Inglesa, Doble Subasta) | Sin errores |
| Actualización 0.3.0 → 0.4.0 desde Administración › Sistema | Respaldo, migración 0006 y 7 juegos nuevos inscritos |

Como en las fases anteriores, todo se verificó en el servidor local. Siguen pendientes la prueba en HostGator y en aula con dispositivos reales.

## Pendiente

- Prueba en HostGator y en aula con dispositivos reales.
- Fase 5: investigación (constructor de tratamientos, aleatorización por bloques, consentimiento versionado, registro detallado, exportación XLSX, JSON y PDF, y separación formal entre datos docentes y de investigación).
