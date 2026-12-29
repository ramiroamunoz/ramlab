# Fase 7.12 · Población de agentes y error de ejecución (versión 0.18.0)

## 1. Alcance

Hasta ahora, todos los agentes programados de un experimento tenían el mismo perfil y ejecutaban su regla sin fallas. Esta tanda corresponde al punto «nuevos perfiles de agentes» de la Fase 7 y agrega dos opciones al motor. Funcionan con los 85 juegos sin cambiar ninguno:

| Opción | Qué hace | Para qué sirve |
|---|---|---|
| **Población de agentes** | Se asigna un peso de 0 a 10 a cada perfil del juego. Cada agente que se crea recibe un perfil sorteado con esos pesos. | Representar poblaciones heterogéneas. Por ejemplo, 75 % de cooperadores condicionales y 25 % de aprovechados en bienes públicos, o una mezcla de respondentes en el Ultimátum. Así el participante no enfrenta siempre al mismo tipo de rival. |
| **Error de ejecución (%)** | En cada decisión, con la probabilidad indicada (0 a 50 %), el agente actúa esa vez con otro perfil del juego, elegido al azar. | Introducir errores realistas y evitar que el agente sea perfectamente predecible. Es la idea del «temblor» o error de implementación de la teoría de juegos. |

## 2. Decisiones de diseño

- **Reproducible.** El sorteo de perfiles usa una semilla derivada de la semilla del experimento y de la sesión. Los errores usan una semilla propia por ronda, grupo, agente y acción, separada de la que usa el agente para decidir. Con error 0 % las decisiones de los agentes son exactamente las mismas que en versiones anteriores.
- **Transparente.** Cada agente conserva su perfil en los datos (columna `bot_profile` de las filas analíticas y de las exportaciones). Cada error queda registrado como evento `bot_tremble`, con la ronda, la acción y el perfil usado. La página del experimento muestra la composición en porcentajes y la regla de cada perfil.
- **Compatible.** Si solo un perfil tiene peso, o ninguno, se usa el agente elegido en «Agente programado», como antes. Ese agente sigue siendo el sustituto cuando alguien no decide a tiempo. Los experimentos existentes no cambian: si su configuración no tiene estos parámetros, se comportan igual que antes.
- **Sin perfiles inventados.** No se agregaron perfiles nuevos: la población combina los perfiles documentados de cada juego, cuyas reglas ya están descritas en su ficha.
- **Juegos con un solo perfil.** En esos juegos solo se ofrece el error de ejecución, que no tiene efecto porque no hay otro perfil con el cual actuar.
- **Migración 0021.** Solo marca la versión.

## 3. Pruebas

| Suite | Pruebas | Resultado |
|---|---|---|
| `tests/agents.php` (nueva) | 16 | Sin fallas |
| Suites anteriores | 1.566 | Sin fallas |
| Navegador: formulario (composición en vivo), guardado y configuración del experimento | — | Sin errores de JavaScript |
| Actualización 0.17.0 → 0.18.0 desde el panel | — | Correcta |

La suite nueva verifica:
- los campos según el número de perfiles y la validación de pesos y del error;
- que sin mezcla todos los agentes tengan el perfil elegido;
- que una mezcla 1:1 en 30 agentes produzca ambos perfiles y ningún otro;
- que la mezcla quede en la configuración congelada y que las filas analíticas indiquen el perfil;
- que con 50 % de error se registren eventos, que con 0 % no haya ninguno y que las partidas terminen.

## 4. Próximos pasos de la Fase 7

- Diseños guardados por el docente a partir de sus experimentos y compartibles con otros docentes.
- Interfaz en inglés.
