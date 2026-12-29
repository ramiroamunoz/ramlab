| Campo | Contenido |
| --- | --- |
| Nombre | Mercado con Información Asimétrica y Certificación |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Simulación didáctica inspirada en conceptos teóricos |
| Familia mecánica | F8. Subastas y mercados por eventos |
| Participantes | 3 vendedores y 4 compradores por mercado (configurable) |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 20 a 35 minutos |
| Complejidad | 3 de 4 |
| Tipo de interacción | Secuencial (ofertas simultáneas y compras por turno), repetida |

## Descripción

Es el mercado de los limones con una herramienta adicional: cada vendedor puede pagar una certificación que hace visible la calidad de su oferta. La pregunta es si una fuente de información verificable, aunque tenga un costo, basta para que reaparezca la calidad media y el mercado recupere eficiencia.

## Objetivos de aprendizaje

- Distinguir información verificable de afirmaciones que no se pueden comprobar.
- Calcular cuándo le conviene a un vendedor pagar la certificación.
- Discutir el papel de terceros certificadores, sellos de calidad y normas técnicas.

## Fundamento teórico

La selección adversa (Akerlof, 1970) surge porque el comprador no puede verificar la calidad. Una certificación pagada por el vendedor elimina esa asimetría para la oferta certificada. Con los valores por defecto, certificar la calidad media cuesta 5, y el vendedor puede cobrar hasta 88 por una unidad que le cuesta 46: la certificación se paga con holgura. Sin certificación, el comprador debería suponer la calidad baja. El diseño del mercado sigue la versión de aula de Holt y Sherman (1999); la certificación es una extensión didáctica de RAM LAB y no reproduce un protocolo experimental publicado.

## Reglas implementadas

1. Igual que el mercado de los limones (n.º 33), con calidad oculta salvo certificación.
2. Al publicar su oferta, el vendedor decide si la certifica. Si lo hace, paga el costo de certificación aunque no venda.
3. Los compradores ven el precio de todas las ofertas y la calidad solo de las certificadas, marcadas como tales.

## Variantes disponibles

Costo de certificación, número de vendedores y compradores, unidades por vendedor, precio máximo y revelación posterior de la calidad. Puede compararse con el mercado n.º 33 con calidad oculta o visible.

## Agentes programados

Racional (vendedor: calidad media certificada; comprador: supone calidad baja si no hay certificación), confiado y aleatorio.

## Variables registradas

`is_seller`, `grade`, `price`, `certified`, `units_sold`, `bought`, `buy_order`, `info_hidden`, `mean_grade_offered`, `efficiency_pct`, `payoff`, `round`, `rt_ms`.

## Indicadores de resultados

Calidad media ofrecida, porcentaje de compras, eficiencia y, en la exportación, proporción de ofertas certificadas por calidad.

## Preguntas para la discusión en clase

- ¿Qué calidades conviene certificar y cuáles no?
- ¿Qué pasaría si la certificación costara más que la diferencia entre el valor de la calidad media y el de la baja?
- ¿Quién debería pagar la certificación en un mercado real, y por qué?

## Referencias

Akerlof, G. A. (1970). The market for «lemons»: Quality uncertainty and the market mechanism. *The Quarterly Journal of Economics, 84*(3), 488–500. https://doi.org/10.2307/1879431

Holt, C. A., & Sherman, R. (1999). Classroom games: A market for lemons. *Journal of Economic Perspectives, 13*(1), 205–214. https://doi.org/10.1257/jep.13.1.205
