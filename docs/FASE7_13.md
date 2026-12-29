# Fase 7.13 · Diseños guardados y compartidos por los docentes (versión 0.19.0)

## 1. Alcance

La biblioteca de diseños de la versión 0.17.0 contenía solo los 10 diseños revisados de RAM LAB. Desde esta versión, cada docente o investigador puede guardar la configuración de un experimento suyo como diseño propio, reutilizarlo y compartirlo con los demás docentes de la instalación. Es el punto «biblioteca de experimentos» de la Fase 7, ahora abierto a los usuarios.

## 2. Cómo funciona

- **Guardar.** En la página de un experimento propio, «Guardar como diseño» pide:
  - título y pregunta que responde (obligatorios);
  - resumen, qué se espera observar, participantes recomendados, recomendaciones y referencias (opcionales);
  - visibilidad: privada o compartida.
  
  Se copian el juego, los parámetros del juego y del motor (incluida la población de agentes) y todas las condiciones con sus pesos y diferencias. No se copian sesiones, datos, cuestionarios ni consentimiento.
- **Ver.** «Diseños» se organiza en tres secciones:
  - **Mis diseños:** privados o compartidos, con el número de veces que se usaron.
  - **Compartidos por otros docentes:** con el nombre del autor.
  - **Biblioteca de RAM LAB:** los diseños revisados.
  
  Los diseños de docentes llevan la marca «Aportado por un docente: RAM LAB no revisó su contenido», y la sección advierte que conviene verificar sus referencias antes de usarlos en investigación.
- **Usar.** Funciona igual que con los diseños de la biblioteca: crea un borrador de docencia con todas las condiciones, a nombre de quien lo usa, y la descripción cita al autor del diseño. El uso se cuenta.
- **Administrar.** Solo el autor (o un administrador) puede compartir, dejar de compartir o eliminar un diseño. Eliminarlo no afecta a los experimentos creados con él. Un diseño privado no es visible para otros docentes (404). Cada acción queda en la auditoría.
- **Lectura más clara.** La página de cada diseño muestra ahora los parámetros con sus nombres en español («Integrantes por grupo: 4», «Número de rondas: 10», «Población de agentes: … %») en lugar de las claves internas.

## 3. Base de datos

La migración 0022 crea `user_designs` (39 tablas en total). Cada fila guarda el autor, el experimento de origen (que pasa a nulo si el experimento se elimina), la clave de la publicación del juego, el título, el diseño en JSON con la misma estructura que los archivos de `library/designs/`, la visibilidad y el contador de usos.

## 4. Pruebas

| Suite | Pruebas | Resultado |
|---|---|---|
| `tests/designs.php` (14 pruebas nuevas, 123 en total) | 123 | Sin fallas |
| Resto de las suites | 1.473 | Sin fallas |
| Navegador: crear un experimento desde un diseño, guardarlo como diseño propio, compartirlo, usarlo y eliminarlo | — | Sin errores de JavaScript |
| Actualización 0.18.0 → 0.19.0 desde el panel | — | Correcta |

La suite verifica, entre otros puntos:
- la validación de la pregunta;
- la privacidad: otro docente no ve ni abre un diseño privado, y el administrador sí;
- que al compartirlo aparezca con su autor;
- que la copia creada por otro docente tenga exactamente las mismas condiciones, diferencias, parámetros del juego y del motor y población de agentes que el experimento original;
- el contador de usos;
- que eliminar el diseño no afecte a los experimentos derivados.

También se corrigió una nota del diseño «Bienes públicos con y sin castigo»: ese juego no admite la modalidad individual, de modo que con pocas personas son los agentes los que completan los grupos.

## 5. Próximo paso de la Fase 7

Interfaz en inglés: la arquitectura de idiomas prevista desde el documento maestro.
