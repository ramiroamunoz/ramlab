| Campo | Contenido |
| --- | --- |
| Nombre | Competencia de Precios de Bertrand (*Bertrand Price Competition*) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F9. Competencia oligopólica multirronda |
| Participantes | 2 a 6 empresas por mercado (2 por defecto) |
| Modalidades | Entre participantes o individual contra agentes |
| Duración estimada | 10 a 20 minutos para 10 rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea y grupal, repetida |

## Descripción

Varias empresas venden un producto idéntico y fijan su precio al mismo tiempo. Los consumidores compran solo a la empresa más barata; si varias empatan, se reparten las ventas. Cada empresa quisiera cobrar caro, pero siempre puede robar todo el mercado bajando un poco el precio.

## Objetivos de aprendizaje

- Comprender el modelo de Bertrand y su predicción de precios iguales al costo incluso con dos empresas.
- Contrastar esa predicción, conocida como paradoja de Bertrand, con la conducta observada.
- Analizar cómo cambian los precios con el número de competidores y con la repetición.

## Fundamento teórico

Bertrand (1883) criticó el modelo de Cournot proponiendo que las empresas compiten en precios: con productos homogéneos, cualquier precio por encima del costo invita a ser rebajado, y el único equilibrio de Nash es fijar el menor precio sin pérdida. Dufwenberg y Gneezy (2000) pusieron a prueba un juego con esta estructura: con dos competidores los precios quedaron lejos del equilibrio, mientras que con tres o cuatro se acercaron a él después de algunas rondas de aprendizaje.

## Reglas implementadas

1. Cada empresa fija un precio entero entre el mínimo y el máximo permitidos.
2. Los consumidores compran D unidades a la empresa con el menor precio; en caso de empate, las unidades se reparten en partes iguales.
3. Ganancia = (precio − costo unitario) × unidades vendidas.
4. Al final de cada ronda se informa el precio ganador o todos los precios del mercado, sin identificar a las empresas.

## Variantes disponibles

Número de empresas, costo unitario, rango de precios, unidades demandadas, información posterior y emparejamiento entre rondas.

## Agentes programados

Equilibrio de Nash, colusorio (precio máximo), socava al rival (un paso menos que el precio ganador anterior) y aleatorio.

## Variables registradas

`n_firms`, `price`, `market_price`, `won`, `share`, `nash_price`, `monopoly_price`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Precio medio fijado, precio ganador medio, referencias de Nash y de monopolio, porcentaje de empates, evolución por ronda y precio ganador según el número de empresas.

## Preguntas para la discusión en clase

- ¿Intentó coordinar tácitamente un precio alto? ¿Funcionó?
- ¿Por qué con más empresas el precio baja más rápido?
- ¿Qué características de los mercados reales (diferenciación, capacidad limitada, costos de búsqueda) debilitan la paradoja?

## Referencias

Bertrand, J. (1883). [Reseña de los libros *Théorie mathématique de la richesse sociale*, de L. Walras, y *Recherches sur les principes mathématiques de la théorie des richesses*, de A. Cournot]. *Journal des Savants, 67*, 499–508.

Dufwenberg, M., & Gneezy, U. (2000). Price competition and market concentration: An experimental study. *International Journal of Industrial Organization, 18*(1), 7–22. https://doi.org/10.1016/S0167-7187(99)00031-4
