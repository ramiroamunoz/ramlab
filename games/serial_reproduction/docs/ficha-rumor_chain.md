| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Rumores (cadena de reproducción serial) |
| Categoría | D. Psicología social y comportamiento colectivo (también D-75, difusión de información) |
| Tipo | Experimento clásico documentado (paradigma de reproducción serial con mensajes propios) |
| Familia mecánica | F5. Interacción grupal secuencial |
| Participantes | 3 a 8 por cadena (5 por defecto) |
| Modalidades | Entre participantes |
| Duración estimada | 10 a 20 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Secuencial: cada eslabón lee la versión anterior y escribe la suya de memoria |

## Descripción

Un mensaje breve, del estilo de una noticia local, pasa de persona en persona. La primera lo lee y lo escribe de memoria; cada persona siguiente lee solo la versión anterior. Al final, todos ven el original y las versiones de cada eslabón.

## Objetivos de aprendizaje

- Describir los procesos de nivelación, acentuación y asimilación en la transmisión de rumores.
- Relacionar la pérdida y la distorsión de información con la difusión de noticias falsas y rumores en organizaciones y redes.
- Practicar la codificación de textos para medir la fidelidad de un mensaje.

## Fundamento teórico

Bartlett (1932) introdujo el método de reproducción serial para estudiar cómo el recuerdo reconstruye la información según los esquemas de quien recuerda. Allport y Postman (1947) lo aplicaron a los rumores: en sus cadenas, la mayor parte de los detalles desaparecía rápidamente; alrededor del 70 % se perdía en las primeras cinco o seis transmisiones. Describieron tres procesos: la nivelación (el relato se acorta y se simplifica), la acentuación (se retienen y destacan pocos detalles) y la asimilación (el relato se acomoda a lo que la persona espera o considera coherente). RAM LAB usa dos mensajes redactados para el contexto local, con unos 20 detalles verificables cada uno.

## Reglas implementadas

1. El orden de la cadena es el orden de los integrantes del grupo.
2. Cada eslabón lee el texto recibido hasta pulsar «Terminé de leer» o hasta que vence el tiempo; desde entonces el servidor deja de enviarle ese texto.
3. Escribe su versión (hasta 2.000 caracteres), que pasa al siguiente eslabón.
4. Si un eslabón no escribe (por desconexión), el siguiente recibe la última versión válida.

## Variantes disponibles

Largo de la cadena, tiempo de lectura y mensaje inicial (incidente en el mercado o anuncio en la universidad).

## Agentes programados

Resume: conserva aproximadamente las dos terceras partes de las oraciones que recibe. Sirve para completar una cadena corta; se recomienda jugar con personas.

## Variables registradas

`position`, `story`, `words_in`, `words_out`, `details_out`, `details_total`, `missing`, `rt_ms`. Los textos completos están en la exportación de decisiones.

## Indicadores de resultados

Palabras y porcentaje de detalles conservados en cada eslabón. La codificación de detalles es automática por palabras clave y, por tanto, aproximada: puede contar un detalle mal recordado o pasar por alto un sinónimo. Para investigación, conviene codificar a mano con los textos exportados.

## Preguntas para la discusión en clase

- ¿Qué detalles sobrevivieron hasta el final y cuáles desaparecieron primero?
- ¿Apareció algo que no estaba en el original? ¿De dónde salió?
- ¿Cómo se parece esta cadena a la forma en que circula una noticia por mensajería?

## Referencias

Allport, G. W., & Postman, L. (1947). *The psychology of rumor*. Henry Holt.

Bartlett, F. C. (1932). *Remembering: A study in experimental and social psychology*. Cambridge University Press.
