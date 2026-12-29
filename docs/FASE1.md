# RAM LAB · Informe de la Fase 1 (fundamentos)

Fecha: 7 de diciembre de 2026 · Versión 0.1.0

## Qué incluye

- Núcleo MVC propio en PHP sin dependencias de servidor, con autoload PSR-4, enrutador, vistas, validación, sesiones seguras, CSRF, limitación de intentos y auditoría.
- Instalador web y migraciones SQL numeradas (36 tablas InnoDB).
- Autenticación con Argon2id, roles (administrador, docente, investigador) y control de acceso por ruta.
- Panel de administración: usuarios, catálogo de juegos sincronizado desde los manifiestos, auditoría.
- Motor experimental común: estados, rondas, emparejamiento (pareja fija, extraños, extraños perfectos), asignación de roles (aleatoria, fija, rotativa), PRNG xoshiro128** con semillas derivadas, agentes programados, plazos con resolución perezosa, pausa y reanudación, reglas de pago (acumulada, ronda sorteada, última ronda), decisiones idempotentes con bloqueo de fila.
- Juego de referencia: Ultimátum y Dictador (mismo módulo), con respuesta directa o método de estrategia, encuadre neutral o de compraventa, y cuatro perfiles de agente. Fichas científicas con referencias APA 7.
- Panel docente: biblioteca, creación y duplicación de experimentos, congelamiento con hash SHA-256, sesiones con código, monitor en vivo, vista para proyector, resultados con Chart.js, exportación CSV y diccionario de variables.
- Sala del participante adaptada a teléfonos: ingreso por código, instrucciones y consentimiento, decisión, espera, resultados por ronda y resumen final, con recuperación tras desconexión.

## Verificación realizada

| Prueba | Resultado |
| --- | --- |
| Pruebas automáticas del motor, del juego y de integración (`tests/run.php`) | 64 correctas, 0 fallas |
| Recorrido en navegador real: docente + 5 teléfonos, 2 rondas (`tests/e2e.py`) | Completo, 0 errores de consola, CSV con 12 filas |
| Carga: 50 participantes simultáneos, 3 rondas | 150 decisiones exactas, 0 duplicadas, p95 de 44 ms (servidor local) |
| Reproducibilidad: misma semilla y mismas decisiones | Emparejamientos, roles y decisiones de agentes idénticos |

La prueba de carga se hizo en un servidor local. Falta repetirla en el plan real de HostGator, que es uno de los criterios de la compuerta de la Fase 1.

## Criterios de aceptación de la Fase 1

| Criterio | Estado |
| --- | --- |
| Instalación desde cPanel sin terminal; instalador bloqueado al final | Cumplido en local; falta en HostGator |
| Roles con acceso restringido; acceso indebido devuelve 403 y queda en auditoría | Cumplido |
| Argon2id y CSRF en todos los formularios | Cumplido |
| Ingreso del participante en menos de 3 pantallas | Cumplido (código › instrucciones › sala) |
| 30 dispositivos reales, 5 rondas, sin pérdidas ni duplicados | Simulado con 50 clientes; falta la prueba con dispositivos reales en aula |
| Recuperación tras cerrar el navegador | Cumplido (token en cookie HttpOnly) |
| Política de vencimiento aplicada y marcada | Cumplido |
| Reproducibilidad con semilla | Cumplido |
| *Polling* con p95 < 300 ms con 50 clientes | Cumplido en local (44 ms); falta en HostGator |
| Ningún botón sin función | Cumplido |

## Cambios respecto del documento técnico de la Fase 0

1. La tabla `groups` se llama `exp_groups` (y `group_members`, `exp_group_members`), porque `GROUPS` es palabra reservada en MySQL 8.
2. El contrato `GameModule` reemplaza `assignRoles()` por `roles()`: el motor asigna las posiciones de rol para garantizar grupos equilibrados en todos los protocolos de emparejamiento. También trabaja por grupo (`resolveGroup`, `pendingActions`) en lugar de por ronda, porque en una misma ronda conviven muchas parejas que terminan en momentos distintos.
3. La acción por defecto del Ultimátum al vencer el plazo es «ofrecer la mitad» y «aceptar».

## Pendiente para la Fase 2

- Los ocho juegos restantes del primer catálogo.
- Constructor de cuestionarios pre y post (las tablas ya existen).
- Aplicación de migraciones desde el panel de administración para futuras actualizaciones.
- Prueba en HostGator y en aula con dispositivos reales.
