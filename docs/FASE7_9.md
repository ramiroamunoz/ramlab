# Fase 7.9 · Sobrecarga de opciones, escasez y una corrección de datos (versión 0.15.0)

## 1. Alcance

Esta tanda agrega dos juegos de psicología económica y corrige un error que afectaba los informes de once juegos publicados. El catálogo pasa de 81 a 83 juegos, que cubren 110 de los 125 ítems de referencia.

| Código | Juego | Módulo | Referencia principal |
|---|---|---|---|
| C-52 | Paradoja de la Elección (sobrecarga de opciones) | `choice_overload` | Iyengar y Lepper (2000); Scheibehenne, Greifeneder y Todd (2010) |
| C-53 | Efecto de Escasez (el frasco de galletas) | `scarcity` | Worchel, Lee y Adewole (1975) |

## 2. Corrección: la condición dentro del juego se perdía en los datos

Once juegos asignan a cada persona una condición propia del juego, por ejemplo, con o sin costo hundido. Estos juegos guardaban esa condición en una variable llamada `condition`, el mismo nombre que usa el motor para la condición experimental o tratamiento. Al armar cada fila de datos, el motor conservaba su propio valor («base» cuando no hay tratamientos) y descartaba el del juego. Como consecuencia, los indicadores y gráficos por condición de esos juegos aparecían vacíos y la columna exportada no distinguía las condiciones. Las decisiones originales sí estaban completas.

Juegos afectados: Costos Hundidos (C-45), Opción por Defecto (C-50), Primacía (C-54), Conformidad Social (D-62), Percepción de Valor (E-83), Preferencia de Marca (E-84), Promociones y Descuentos (E-88), Precios Psicológicos (E-89), Paquetes (E-91), Elección de Portafolio (E-92) y Decisión de Compra (E-99).

Corrección:
- La variable del juego se llama ahora `arm`, que significa condición asignada dentro del juego. La columna `condition` queda reservada al tratamiento experimental.
- Como RAM LAB calcula informes y exportaciones a partir de los registros originales, los experimentos ya jugados muestran los datos correctos al actualizar. No hace falta repetirlos. Las exportaciones descargadas antes de la actualización deben descargarse de nuevo.
- Una prueba nueva verifica que ningún juego declare una variable con el nombre de una columna del motor.

Las pruebas anteriores no detectaron el error porque verificaban los informes con filas armadas a mano, no con filas producidas por el motor. La suite nueva usa filas reales en ambos juegos de esta tanda.

## 3. Decisiones de diseño

- **Sobrecarga de opciones sin degustación.** El estudio 3 de Iyengar y Lepper (2000) usó chocolates reales que se probaban. Aquí la persona elige entre bombones descritos, con redacción propia y sabores locales, y se le pide imaginar que lo probó. La satisfacción mide entonces la expectativa sobre lo elegido. Las escalas de 1 a 7 y la compensación (una caja o dinero) siguen el original; la compensación es hipotética por defecto.
- **Evidencia mixta declarada.** La ficha y el informe citan el metaanálisis de Scheibehenne et al. (2010), que encontró un efecto medio prácticamente nulo con mucha variación entre estudios. El juego se presenta como una pregunta abierta, no como un efecto garantizado.
- **Escasez en viñeta.** El frasco se dibuja con 10 o con 2 galletas, y el cambio de frasco se muestra en dos pantallas con su explicación (demanda o accidente). Las escalas son propias, por lo que las cifras no se comparan con las del original; solo el orden esperado de las condiciones.
- **Migración 0017.** Solo marca la versión.

## 4. Pruebas

| Suite | Pruebas | Resultado |
|---|---|---|
| `tests/catalog_cons.php` (nueva) | 35 | Sin fallas |
| Suites anteriores | 1.372 | Sin fallas |
| `tests/e2e_games.py` (los 2 juegos nuevos, más Costos Hundidos y Conformidad para verificar la corrección) | 4 partidas | Sin errores |
| Actualización 0.14.0 → 0.15.0 desde el panel | — | «Catálogo: 2 juegos nuevos» |

## 5. Pendientes

Quedan 15 ítems del catálogo de referencia, cada uno con su motivo en `docs/CATALOGO.md`.

## 6. Referencias

Cialdini, R. B. (2009). *Influence: Science and practice* (5th ed.). Pearson.

Iyengar, S. S., & Lepper, M. R. (2000). When choice is demotivating: Can one desire too much of a good thing? *Journal of Personality and Social Psychology, 79*(6), 995–1006. https://doi.org/10.1037/0022-3514.79.6.995

Scheibehenne, B., Greifeneder, R., & Todd, P. M. (2010). Can there ever be too many options? A meta-analytic review of choice overload. *Journal of Consumer Research, 37*(3), 409–425. https://doi.org/10.1086/651235

Schwartz, B. (2004). *The paradox of choice: Why more is less*. Ecco.

Worchel, S., Lee, J., & Adewole, A. (1975). Effects of supply and demand on ratings of object value. *Journal of Personality and Social Psychology, 32*(5), 906–914. https://doi.org/10.1037/0022-3514.32.5.906
