# RAM LAB · Catálogo de juegos y experimentos

Versión 0.16.1 · generado el 2026-12-19 con `php tools/build_catalog.php`.

Este documento reúne en un solo archivo la información de cada juego publicado en RAM LAB: su código en el catálogo de referencia, el tipo (experimento clásico documentado o simulación didáctica), un resumen y la ficha técnica completa con objetivos de aprendizaje, fundamento teórico, reglas, variables, preguntas para la clase y referencias en formato APA 7. Al final de cada categoría se indican los ítems del catálogo de referencia que todavía no están implementados y el motivo.

**Resumen:** 85 juegos publicados que cubren 113 de los 125 ítems del catálogo de referencia (algunos juegos cubren más de un ítem).

| Categoría | Ítems | Cubiertos | Pendientes |
|---|---|---|---|
| A. Economía experimental y teoría de juegos | 20 | 20 | 0 |
| B. Mercados, competencia y subastas | 20 | 19 | 1 |
| C. Psicología económica y sesgos cognitivos | 20 | 19 | 1 |
| D. Psicología social y comportamiento colectivo | 20 | 18 | 2 |
| E. Marketing y comportamiento del consumidor | 20 | 15 | 5 |
| F. Comportamiento organizacional y negociación | 15 | 13 | 2 |
| G. Investigación social y decisiones públicas | 10 | 9 | 1 |

## Índice

**A. Economía experimental y teoría de juegos**

- [A-1 · Juego del Ultimátum](#j1)
- [A-2 · Juego del Dictador](#j2)
- [A-3 · Juego de la Confianza](#j3)
- [A-4 · Dilema del Prisionero](#j4)
- [A-5 · Juego de Bienes Públicos](#j5)
- [A-6 · Juego del Ciempiés](#j6)
- [A-7 · Dilema del Voluntario](#j7)
- [A-8 · Juego Halcón-Paloma](#j8)
- [A-9 · Juego de Coordinación (esfuerzo mínimo)](#j9)
- [A-10 · Concurso de Belleza (adivinanza p-media)](#j10)
- [A-11 · Dilema del Viajero](#j11)
- A-12 · Juego de Intercambio de Regalos → cubierto por [D-70](#j70)
- [A-13 · Juego de Castigo a Terceros](#j13)
- [A-14 · Juego de Castigo Antisocial](#j14)
- [A-15 · Juego de Bienes Comunes](#j15)
- [A-16 · Juego de Recursos Compartidos (pesquería)](#j16)
- A-17 · Juego de Contribución Voluntaria → cubierto por [A-5](#j5)
- [A-18 · Juego de Negociación Bilateral (demanda de Nash)](#j18)
- [A-19 · Juego de Negociación Secuencial (ofertas alternadas)](#j19)
- [A-20 · Juego de Negociación Multilateral (legislativa)](#j20)

**B. Mercados, competencia y subastas**

- [B-21 · Subasta Inglesa (reloj ascendente)](#j21)
- [B-22 · Subasta Holandesa (reloj descendente)](#j22)
- [B-23 · Subasta de Primer Precio (sobre cerrado)](#j23)
- [B-24 · Subasta de Segundo Precio (Vickrey)](#j24)
- B-25 · Subasta de Oferta Sellada → cubierto por [B-23](#j23)
- [B-26 · Doble Subasta Continua (oferta y demanda)](#j26)
- [B-27 · Juego de Entrada al Mercado](#j27)
- [B-28 · Competencia de Precios (Bertrand)](#j28)
- [B-29 · Competencia de Cantidades (Cournot)](#j29)
- [B-30 · Competencia con Liderazgo (Stackelberg)](#j30)
- [B-31 · Competencia Monopolística (precios con productos diferenciados)](#j31)
- [B-32 · Mercado con Información Asimétrica y Certificación](#j32)
- [B-33 · Mercado de los Limones](#j33)
- [B-34 · Juego de Señalización (educación como señal)](#j34)
- B-35 · Juego de Selección Adversa → cubierto por [B-33](#j33)
- [B-36 · Juego de Riesgo Moral (principal y agente)](#j36)
- [B-37 · Juego de Diferenciación de Productos (localización de Hotelling)](#j37)
- [B-38 · Juego de Formación de Precios (mercado de precios publicados)](#j38)
- B-39 · Juego de Oferta y Demanda → cubierto por [B-26](#j26)
- B-40 · Juego de Escasez y Distribución de Recursos · *pendiente*

**C. Psicología económica y sesgos cognitivos**

- [C-41 · Efecto Anclaje](#j41)
- [C-42 · Efecto Encuadre](#j42)
- [C-43 · Aversión a la Pérdida (loterías mixtas)](#j43)
- [C-44 · Efecto Dotación (vendedores, compradores y electores)](#j44)
- [C-45 · Costos Hundidos (viaje y proyecto)](#j45)
- [C-46 · Exceso de Confianza (sobreestimación, sobreubicación y sobreprecisión)](#j46)
- C-47 · Sesgo de Disponibilidad · *pendiente*
- [C-48 · Sesgo de Confirmación (tarea 2-4-6 y tarea de selección de Wason)](#j48)
- [C-49 · Efecto de Arrastre: el mercado cultural artificial (MusicLab)](#j49)
- [C-50 · Efecto de la Opción por Defecto (donación de órganos)](#j50)
- [C-51 · Efecto Señuelo (dominancia asimétrica)](#j51)
- [C-52 · Paradoja de la Elección (sobrecarga de opciones)](#j52)
- [C-53 · Efecto de Escasez (el frasco de galletas)](#j53)
- [C-54 · Efecto de Primacía en la Formación de Impresiones](#j54)
- [C-55 · Preferencia Intertemporal (sesgo del presente)](#j55)
- [C-56 · Descuento Temporal (lista de precios múltiples)](#j56)
- [C-57 · Elección bajo Riesgo (lista de loterías)](#j57)
- C-58 · Juego de Loterías → cubierto por [C-57](#j57)
- [C-59 · Paradoja de Allais (efecto certeza)](#j59)
- [C-60 · Paradoja de Ellsberg (aversión a la ambigüedad)](#j60)

**D. Psicología social y comportamiento colectivo**

- [D-61 · Cascadas de Información](#j61)
- [D-62 · Conformidad Social (paradigma de Asch)](#j62)
- [D-63 · Influencia Social en Estimaciones (sabiduría de las multitudes)](#j63)
- D-64 · Difusión de Responsabilidad → cubierto por [A-7](#j7)
- [D-65 · Cooperación Colectiva bajo Riesgo (dilema de riesgo colectivo)](#j65)
- [D-66 · Identidad Grupal (paradigma del grupo mínimo)](#j66)
- [D-67 · Juego de Cooperación Intergrupal (dilema del prisionero entre equipos)](#j67)
- D-68 · Juego de Confianza Social → cubierto por [A-3](#j3)
- [D-69 · Reputación (puntaje de imagen y reciprocidad indirecta)](#j69)
- [D-70 · Reciprocidad: Intercambio de Regalos](#j70)
- D-71 · Juego de Normas Sociales → cubierto por [A-13](#j13)
- [D-72 · Juego de Liderazgo (liderar con el ejemplo)](#j72)
- D-73 · Juego de Persuasión · *pendiente*
- [D-74 · Juego de Polarización de Grupo (decisiones antes y después de discutir)](#j74)
- D-75 · Juego de Difusión de Información → cubierto por [D-76](#j76)
- [D-76 · Juego de Rumores (cadena de reproducción serial)](#j76)
- D-77 · Juego de Decisiones Colectivas → cubierto por [A-20](#j20)
- D-78 · Juego de Conformidad con Autoridad · *pendiente*
- D-79 · Juego de Influencia de Expertos → cubierto por [D-63](#j63)
- [D-80 · Cooperación bajo Incertidumbre (dilema repetido con errores)](#j80)

**E. Marketing y comportamiento del consumidor**

- [E-81 · Sensibilidad al Precio (medidor de Van Westendorp)](#j81)
- [E-82 · Disposición a Pagar (mecanismo BDM)](#j82)
- [E-83 · Juego de Percepción de Valor (la cerveza del hotel y la del almacén)](#j83)
- [E-84 · Preferencia de Marca (prueba a ciegas y con marca)](#j84)
- [E-85 · Juego de Elección de Productos (efecto compromiso)](#j85)
- E-86 · Juego de Posicionamiento Competitivo → cubierto por [B-37](#j37)
- E-87 · Juego de Diferenciación de Marcas → cubierto por [E-84](#j84)
- [E-88 · Juego de Promociones y Descuentos (porcentaje o monto)](#j88)
- [E-89 · Juego de Precios Psicológicos (efecto del dígito izquierdo)](#j89)
- E-90 · Juego de Anclaje de Precios → cubierto por [C-41](#j41)
- [E-91 · Juego de Paquetes y Bundling (menos es más)](#j91)
- [E-92 · Juego de Elección de Portafolio (heurística 1/n)](#j92)
- E-93 · Juego de Publicidad y Persuasión · *pendiente*
- E-94 · Juego de Recomendaciones Sociales → cubierto por [C-49](#j49)
- E-95 · Juego de Influencia de Reseñas · *pendiente*
- E-96 · Juego de Lealtad de Marca · *pendiente*
- E-97 · Juego de Experiencia del Consumidor · *pendiente*
- [E-98 · Preferencias Declaradas frente a Reveladas (sesgo hipotético)](#j98)
- [E-99 · Juego de Decisión de Compra (contabilidad mental)](#j99)
- E-100 · Juego de Competencia entre Marcas · *pendiente*

**F. Comportamiento organizacional y negociación**

- [F-101 · Juego de Negociación Salarial (la primera oferta como ancla)](#j101)
- [F-102 · Juego de Incentivos Laborales (salario fijo o pago por pieza)](#j102)
- [F-103 · Juego de Esfuerzo y Recompensa (torneo por desempeño relativo)](#j103)
- [F-104 · Juego de Delegación (trasladar la culpa)](#j104)
- F-105 · Juego de Liderazgo (organizacional) → cubierto por [D-72](#j72)
- [F-106 · Juego de Conflicto Organizacional (concurso de Tullock por un premio)](#j106)
- F-107 · Juego de Resolución de Conflictos · *pendiente*
- [F-108 · Juego de Negociación de Equipos (ultimátum entre grupos que deliberan)](#j108)
- F-109 · Juego de Cooperación entre Departamentos → cubierto por [A-9](#j9)
- F-110 · Juego de Distribución de Presupuesto → cubierto por [A-20](#j20)
- F-111 · Juego de Asignación de Recursos · *pendiente*
- F-112 · Juego de Selección de Personal → cubierto por [B-34](#j34)
- F-113 · Juego de Evaluación del Desempeño → cubierto por [F-103](#j103)
- [F-114 · Juego de Motivación Intrínseca y Extrínseca (pague bien o no pague)](#j114)
- [F-115 · Juego de Decisiones Gerenciales (problema del canillita)](#j115)

**G. Investigación social y decisiones públicas**

- G-116 · Juego de Acción Colectiva → cubierto por [D-65](#j65)
- [G-117 · Juego de Participación Ciudadana (votar o abstenerse)](#j117)
- G-118 · Juego de Distribución de Recursos Públicos → cubierto por [A-20](#j20)
- G-119 · Juego de Cooperación Comunitaria → cubierto por [A-15](#j15)
- G-120 · Juego de Bienes Públicos Locales → cubierto por [A-5](#j5)
- G-121 · Juego de Confianza Institucional · *pendiente*
- G-122 · Juego de Decisiones Ambientales → cubierto por [D-65](#j65)
- G-123 · Juego de Recursos Naturales Compartidos → cubierto por [A-16](#j16)
- [G-124 · Juego de Negociación Ambiental (desigualdad y promesas)](#j124)
- G-125 · Juego de Dilemas Sociales → cubierto por [A-5](#j5)

---

## A. Economía experimental y teoría de juegos

<a id="j1"></a>

### A-1 · Juego del Ultimátum

*Experimento clásico documentado* · módulo `ultimatum` · clave `ultimatum`

> Un proponente ofrece repartir una dotación; si el respondente rechaza, ninguno recibe nada. Mide equidad, reciprocidad negativa y anticipación estratégica.

| Campo | Contenido |
| --- | --- |
| Nombre | Juego del Ultimátum (*Ultimatum Game*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F3. Diádico secuencial |
| Participantes | 2 por grupo; sin límite de grupos en paralelo (objetivo de la versión: 50 por sesión) |
| Modalidades | Entre participantes (con agente si el número es impar) · Individual contra agente programado |
| Duración estimada | 5 a 10 minutos para 1 a 3 rondas, más la discusión |
| Complejidad | 2 de 4 |
| Tipo de interacción | Secuencial (respuesta directa) o simultánea (método de estrategia) |

#### Descripción

Dos personas deben repartir una suma de dinero. El proponente sugiere cómo dividirla y el respondente decide si acepta. Si acepta, cada uno recibe lo propuesto; si rechaza, ambos se quedan sin nada. El juego enfrenta el interés monetario inmediato con las normas de equidad y con la disposición a castigar un trato que se percibe injusto, aunque castigar tenga un costo propio.

#### Objetivos de aprendizaje

- Contrastar la predicción del equilibrio perfecto en subjuegos con la conducta observada.
- Reconocer la equidad, la aversión a la desigualdad y la reciprocidad negativa como motivos de decisión.
- Distinguir entre la generosidad genuina y la anticipación estratégica de un rechazo (en comparación con el Juego del Dictador).
- Interpretar el efecto del encuadre (reparto frente a compraventa) y del método de respuesta.

#### Fundamento teórico

Con jugadores que solo maximizan su ganancia, el respondente debería aceptar cualquier monto positivo; anticipándolo, el proponente debería ofrecer el mínimo posible. Esta es la solución por inducción hacia atrás. Güth, Schmittberger y Schwarze (1982) mostraron que la conducta real se aparta de ella: muchas ofertas se acercan a la mitad y las ofertas bajas se rechazan con frecuencia.

La literatura posterior confirmó el patrón. En su síntesis, Camerer (2003) describe ofertas medias de entre el 30 % y el 40 % de la dotación, con modas cercanas a la mitad, y rechazos frecuentes cuando la oferta queda por debajo del 20 %. El metaanálisis de Oosterbeek, Sloof y van de Kuilen (2004) estima una oferta media cercana al 40 % y una tasa de rechazo de alrededor del 16 %, con diferencias entre regiones. Los estudios en sociedades de pequeña escala mostraron, además, que las ofertas varían con las normas de cooperación e intercambio de cada comunidad (Henrich et al., 2001).

Dos familias de modelos explican estos resultados mediante preferencias sociales: la aversión a la desigualdad (Fehr & Schmidt, 1999) y el modelo de equidad, reciprocidad y competencia (Bolton & Ockenfels, 2000). En ambos, el respondente rechaza una oferta muy desigual porque la desutilidad de la desigualdad supera el valor del monto ofrecido.

#### Reglas implementadas

1. El sistema forma parejas y asigna los roles de proponente y respondente.
2. El proponente elige cuánto ofrecer, entre 0 y la dotación, en múltiplos del incremento configurado.
3. **Respuesta directa:** el respondente ve la oferta y acepta o rechaza.
4. **Método de estrategia:** sin conocer la oferta, el respondente declara el mínimo que aceptaría; la oferta se acepta si lo alcanza (Selten, 1967). La revisión de Brandts y Charness (2011) concluye que este método no suele cambiar los efectos de tratamiento, aunque puede alterar algunos niveles de conducta; el metaanálisis de Oosterbeek et al. (2004) encontró que los respondentes aceptan con menos facilidad cuando se usa este método, por lo que conviene no mezclar ambos procedimientos al comparar grupos.
5. Pagos: si hay aceptación, el proponente recibe dotación − oferta y el respondente recibe la oferta; si hay rechazo, ambos reciben 0.

#### Variantes disponibles

- **Encuadre de compraventa:** el proponente actúa como vendedor y fija un precio; el respondente, como comprador, recibe dotación − precio si compra. Es matemáticamente equivalente y permite estudiar el efecto del marco de intercambio documentado por Hoffman, McCabe, Shachat y Smith (1994).
- **Sin veto:** convierte el juego en el Juego del Dictador (ficha propia).
- **Rondas y emparejamiento:** pareja fija, extraños o extraños perfectos; roles aleatorios, fijos o rotativos.
- **Plazo de decisión** con política de vencimiento configurable (agente sustituto, acción por defecto o exclusión). La acción por defecto es ofrecer la mitad y aceptar.

#### Agentes programados

| Perfil | Regla |
| --- | --- |
| Equitativo | Ofrece la mitad y acepta ofertas iguales o superiores al 40 %. |
| Racional | Ofrece el menor monto positivo y acepta cualquier oferta mayor que cero (predicción del equilibrio perfecto en subjuegos). |
| Umbral configurable | Ofrece y acepta según los porcentajes que fija el docente. |
| Aleatorio | Ofrece un monto al azar; acepta con probabilidad oferta ÷ (mitad de la dotación), con tope de 1. |

Las reglas de los agentes son una herramienta didáctica: no reproducen la distribución empírica de ninguna población.

#### Variables registradas

`offer`, `offer_pct`, `price` (encuadre de compraventa), `accepted`, `threshold` (método de estrategia), `payoff`, `role`, `round`, `group`, `decision_origin` (persona, agente o vencimiento), `rt_ms`, además de las variables de diseño (`endowment`, `elicitation`, `frame`, `veto`). El diccionario completo se descarga desde la página de resultados.

#### Indicadores de resultados

- Oferta media, mediana y desviación estándar, como porcentaje de la dotación.
- Distribución de ofertas por tramos de 10 % y tasa de aceptación en cada tramo.
- Tasa global de aceptación y evolución por ronda.
- Mínimo aceptable declarado (método de estrategia).
- Pagos medios por rol y mediana del tiempo de respuesta.

#### Preguntas para la discusión en clase

- ¿Por qué alguien rechazaría dinero que recibiría gratis?
- ¿Las ofertas generosas reflejan altruismo o miedo al rechazo? ¿Qué cambiaría en el Juego del Dictador?
- ¿Cambió la conducta entre rondas? ¿Influyó volver a encontrar a la misma pareja?
- ¿Qué implicaciones tiene el resultado para una negociación de precios o salarios?

#### Referencias

Bolton, G. E., & Ockenfels, A. (2000). ERC: A theory of equity, reciprocity, and competition. *American Economic Review, 90*(1), 166–193. https://doi.org/10.1257/aer.90.1.166

Brandts, J., & Charness, G. (2011). The strategy versus the direct-response method: A first survey of experimental comparisons. *Experimental Economics, 14*(3), 375–398. https://doi.org/10.1007/s10683-011-9272-x

Camerer, C. F. (2003). *Behavioral game theory: Experiments in strategic interaction*. Princeton University Press.

Fehr, E., & Schmidt, K. M. (1999). A theory of fairness, competition, and cooperation. *The Quarterly Journal of Economics, 114*(3), 817–868. https://doi.org/10.1162/003355399556151

Güth, W., Schmittberger, R., & Schwarze, B. (1982). An experimental analysis of ultimatum bargaining. *Journal of Economic Behavior & Organization, 3*(4), 367–388. https://doi.org/10.1016/0167-2681(82)90011-7

Henrich, J., Boyd, R., Bowles, S., Camerer, C., Fehr, E., Gintis, H., & McElreath, R. (2001). In search of homo economicus: Behavioral experiments in 15 small-scale societies. *American Economic Review, 91*(2), 73–78. https://doi.org/10.1257/aer.91.2.73

Hoffman, E., McCabe, K., Shachat, K., & Smith, V. (1994). Preferences, property rights, and anonymity in bargaining games. *Games and Economic Behavior, 7*(3), 346–380.

Oosterbeek, H., Sloof, R., & van de Kuilen, G. (2004). Cultural differences in ultimatum game experiments: Evidence from a meta-analysis. *Experimental Economics, 7*(2), 171–188. https://doi.org/10.1023/B:EXEC.0000026978.14316.74

Selten, R. (1967). Die Strategiemethode zur Erforschung des eingeschränkt rationalen Verhaltens im Rahmen eines Oligopolexperimentes. En H. Sauermann (Ed.), *Beiträge zur experimentellen Wirtschaftsforschung* (pp. 136–168). J. C. B. Mohr.

<a id="j2"></a>

### A-2 · Juego del Dictador

*Experimento clásico documentado* · módulo `ultimatum` · clave `dictator`

> El dictador decide cuánto entregar a un receptor pasivo, que no puede rechazar. Aísla el altruismo de la anticipación de un rechazo.

| Campo | Contenido |
| --- | --- |
| Nombre | Juego del Dictador (*Dictator Game*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F3. Diádico secuencial (módulo compartido con el Ultimátum, sin derecho de veto) |
| Participantes | 2 por grupo; sin límite de grupos en paralelo |
| Modalidades | Entre participantes · Individual contra agente programado |
| Duración estimada | 3 a 5 minutos por ronda, más la discusión |
| Complejidad | 1 de 4 en su lógica; usa la infraestructura de un juego de nivel 2 |
| Tipo de interacción | Decisión unilateral con receptor pasivo |

#### Descripción

El dictador recibe una dotación y decide cuánto entregar a un receptor anónimo. El receptor no puede rechazar ni responder: recibe lo que el dictador decida. Al eliminar la amenaza de rechazo del Ultimátum, el juego permite observar la disposición a compartir sin incentivos estratégicos.

#### Objetivos de aprendizaje

- Medir la conducta prosocial cuando compartir no reporta ninguna ventaja estratégica.
- Comparar las ofertas con las del Ultimátum para separar altruismo y anticipación del rechazo.
- Discutir cómo el anonimato, el encuadre y la legitimidad de la dotación influyen en la generosidad.

#### Fundamento teórico

Kahneman, Knetsch y Thaler (1986) introdujeron una versión de reparto unilateral para estudiar la equidad, y Forsythe, Horowitz, Savin y Sefton (1994) la compararon directamente con el Ultimátum. Encontraron que los dictadores entregan menos que los proponentes del Ultimátum, pero mucho más que cero: parte de la generosidad observada en el Ultimátum es estratégica y parte responde a preferencias sociales.

El metaanálisis de Engel (2011) estima que los dictadores entregan, en promedio, alrededor del 28 % de la dotación, con gran heterogeneidad según el diseño. Cuando el dictador también puede quitar dinero al receptor, las entregas disminuyen de forma marcada (List, 2007), lo que muestra la sensibilidad del juego al conjunto de opciones disponibles. Los modelos de aversión a la desigualdad (Fehr & Schmidt, 1999) predicen entregas positivas para personas con suficiente aversión a la ventaja propia.

#### Reglas implementadas

1. El sistema forma parejas y asigna los roles de dictador y receptor.
2. El dictador elige cuánto entregar, entre 0 y la dotación, en múltiplos del incremento.
3. El dictador recibe dotación − entrega y el receptor, la entrega. No hay rechazo posible.

#### Variantes disponibles

- Dotación, unidad e incremento configurables.
- Rondas con pareja fija, extraños o extraños perfectos; roles aleatorios, fijos o rotativos.
- Modalidad individual: el participante actúa como dictador o receptor frente a un agente programado.
- Pendiente para fases posteriores: opción de tomar (*taking*) y procedimiento doble ciego.

#### Variables registradas

`offer` (monto entregado), `offer_pct`, `payoff`, `role`, `round`, `group`, `decision_origin`, `rt_ms` y las variables de diseño. El campo `veto` toma el valor 0 en este juego.

#### Indicadores de resultados

- Entrega media, mediana y desviación estándar como porcentaje de la dotación.
- Distribución de las entregas por tramos de 10 %, con atención a la proporción de entregas nulas y de repartos iguales.
- Evolución por ronda y pagos medios por rol.

#### Preguntas para la discusión en clase

- ¿Por qué hubo entregas positivas si el receptor no podía castigar?
- ¿Cómo se comparan estos resultados con los del Ultimátum en el mismo grupo?
- ¿La conducta cambiaría si el dinero se hubiera ganado con esfuerzo, o si el receptor fuera una organización benéfica?

#### Referencias

Engel, C. (2011). Dictator games: A meta study. *Experimental Economics, 14*(4), 583–610. https://doi.org/10.1007/s10683-011-9283-7

Fehr, E., & Schmidt, K. M. (1999). A theory of fairness, competition, and cooperation. *The Quarterly Journal of Economics, 114*(3), 817–868. https://doi.org/10.1162/003355399556151

Forsythe, R., Horowitz, J. L., Savin, N. E., & Sefton, M. (1994). Fairness in simple bargaining experiments. *Games and Economic Behavior, 6*(3), 347–369. https://doi.org/10.1006/game.1994.1021

Kahneman, D., Knetsch, J. L., & Thaler, R. H. (1986). Fairness and the assumptions of economics. *The Journal of Business, 59*(4), S285–S300.

List, J. A. (2007). On the interpretation of giving in dictator games. *Journal of Political Economy, 115*(3), 482–493. https://doi.org/10.1086/519249

<a id="j3"></a>

### A-3 · Juego de la Confianza

*Experimento clásico documentado* · módulo `trust` · clave `trust` · también cubre D-68

> El inversor envía parte de su dotación; el monto se multiplica y el fideicomisario decide cuánto devolver. Mide confianza y confiabilidad sin contratos que las obliguen.

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de la Confianza (*Trust Game* o *Investment Game*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F3. Diádico secuencial |
| Participantes | 2 por grupo |
| Modalidades | Entre participantes · Individual contra agente |
| Duración estimada | 5 a 10 minutos por ronda, más la discusión |
| Complejidad | 2 de 4 |
| Tipo de interacción | Secuencial |

#### Descripción

El inversor recibe una dotación y decide cuánto enviar a un fideicomisario. El monto enviado se multiplica (habitualmente por tres) y el fideicomisario decide cuánto devolver. Como nada obliga a devolver, enviar dinero expresa confianza y devolverlo expresa confiabilidad.

#### Objetivos de aprendizaje

- Distinguir confianza (cuánto se envía) de confiabilidad (cuánto se devuelve).
- Contrastar la predicción con preferencias egoístas (no enviar nada) con la conducta observada.
- Relacionar el juego con el capital social, los contratos incompletos y las relaciones comerciales.

#### Fundamento teórico

Berg, Dickhaut y McCabe (1995) diseñaron el juego para medir confianza y reciprocidad en condiciones de anonimato. Con preferencias puramente egoístas, el fideicomisario no devolvería nada y, anticipándolo, el inversor no enviaría nada. Sus participantes, en cambio, enviaron montos positivos y muchos fideicomisarios devolvieron una parte. El metaanálisis de Johnson y Mislin (2011), con 162 juegos y más de 23 000 participantes, muestra que los montos enviados y devueltos dependen del protocolo: por ejemplo, se envía menos cuando la contraparte es simulada y se devuelve menos con multiplicadores bajos.

#### Reglas implementadas

1. El inversor envía x, entre 0 y su dotación E, en múltiplos del incremento.
2. El fideicomisario recibe m·x y devuelve y, entre 0 y m·x. Si x = 0, no hay etapa de devolución.
3. Pagos: inversor E − x + y; fideicomisario E_f + m·x − y.

En el estudio original ambos participantes recibían la misma dotación inicial. RAM LAB permite fijar la dotación del fideicomisario; por defecto es 0, una variante frecuente en el aula.

#### Variantes disponibles

- Multiplicador (1 a 10), dotaciones e incremento configurables.
- Pareja fija, extraños o extraños perfectos; roles aleatorios, fijos o rotativos.
- Pendiente para fases posteriores: método de estrategia para el fideicomisario e historia social visible.

#### Agentes programados

Equitativo (envía la mitad; devuelve lo necesario para igualar pagos), recíproco (devuelve el porcentaje que fije el docente), egoísta y aleatorio.

#### Variables registradas

`sent`, `sent_pct`, `received`, `returned`, `return_pct`, `multiplier`, `endowment`, `trustee_endowment`, `payoff`, `role`, `round`, `rt_ms`.

#### Indicadores de resultados

Envío medio (% de la dotación), devolución media (% de lo recibido), porcentaje de casos en que la confianza fue rentable, devolución según el tramo de envío y evolución por ronda.

#### Preguntas para la discusión en clase

- ¿Cuánto envió y qué esperaba recibir a cambio?
- ¿Quienes recibieron más devolvieron proporcionalmente más?
- ¿Qué instituciones (reputación, contratos, garantías) sustituyen a la confianza en los mercados reales?

#### Referencias

Berg, J., Dickhaut, J., & McCabe, K. (1995). Trust, reciprocity, and social history. *Games and Economic Behavior, 10*(1), 122–142. https://doi.org/10.1006/game.1995.1027

Johnson, N. D., & Mislin, A. A. (2011). Trust games: A meta-analysis. *Journal of Economic Psychology, 32*(5), 865–889. https://doi.org/10.1016/j.joep.2011.05.007

<a id="j4"></a>

### A-4 · Dilema del Prisionero

*Experimento clásico documentado* · módulo `prisoners` · clave `prisoners_dilemma`

> Dos personas eligen a la vez entre cooperar o no. No cooperar conviene individualmente, pero la cooperación mutua deja mejor a ambos. Con repetición permite estudiar reciprocidad y reputación.

| Campo | Contenido |
| --- | --- |
| Nombre | Dilema del Prisionero (*Prisoner's Dilemma*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F4. Matriz simultánea |
| Participantes | 2 por grupo |
| Modalidades | Entre participantes · Individual contra agente |
| Duración estimada | 10 a 20 minutos según el número de rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, de una ronda o repetida |

#### Descripción

Dos personas eligen al mismo tiempo entre cooperar y no cooperar. Sea cual sea la elección del otro, no cooperar paga más individualmente (T > R y P > S); sin embargo, si ambos cooperan obtienen R, más que el P que reciben si ninguno coopera. El juego es el modelo canónico del conflicto entre interés individual y colectivo.

#### Objetivos de aprendizaje

- Identificar una estrategia dominante y un equilibrio ineficiente.
- Comparar la conducta en juegos de una ronda, repetidos con final conocido y de duración indefinida.
- Analizar estrategias condicionales como ojo por ojo y gatillo, y el papel de la reciprocidad.

#### Fundamento teórico

El dilema fue estudiado experimentalmente de forma sistemática por Rapoport y Chammah (1965). Axelrod (1984) mostró, mediante torneos de estrategias, el buen desempeño de reglas recíprocas y sencillas como ojo por ojo. Con un final conocido, la inducción hacia atrás predice no cooperar en todas las rondas. Cuando el juego continúa con una probabilidad δ tras cada ronda, la cooperación puede sostenerse como equilibrio si δ es suficientemente alta. Dal Bó (2005) encontró que esta «sombra del futuro» reduce de forma significativa la conducta oportunista, y Dal Bó y Fréchette (2011) mostraron que la cooperación aumenta con la experiencia solo cuando cooperar es parte de un equilibrio y además resulta lo bastante atractivo frente al riesgo de ser explotado.

#### Reglas implementadas

1. Matriz configurable con T > R > P > S y 2R > T + S; el sistema rechaza matrices que no cumplen el dilema.
2. Elección simultánea; nadie ve la decisión del otro antes de que ambos decidan.
3. Duración conocida o indefinida. En la indefinida, después de cada ronda se sortea, con probabilidad δ, si hay otra; el sorteo es común para toda la sesión y el número máximo de rondas actúa como tope.

#### Variantes disponibles

- Etiquetas neutrales (Opción A / B) o explícitas (Cooperar / No cooperar).
- Pareja fija, extraños o extraños perfectos.
- Historial visible de rondas anteriores.

#### Agentes programados

Ojo por ojo, siempre coopera, nunca coopera, gatillo y aleatorio.

#### Variables registradas

`action`, `partner_action`, `outcome_type` (CC, CD, DC, DD), `payoff`, `horizon`, `delta`, `round`, `rt_ms`.

#### Indicadores de resultados

Tasa de cooperación global y por ronda, proporción de cooperación mutua y distribución de los resultados de las parejas.

#### Preguntas para la discusión en clase

- ¿Por qué no cooperar es dominante y aun así muchas personas cooperan?
- ¿Cambió la cooperación cuando no se sabía cuándo terminaba el juego?
- ¿Qué situaciones de negocios (precios, publicidad, carteles) tienen esta estructura?

#### Referencias

Axelrod, R. (1984). *The evolution of cooperation*. Basic Books.

Dal Bó, P. (2005). Cooperation under the shadow of the future: Experimental evidence from infinitely repeated games. *American Economic Review, 95*(5), 1591–1604. https://doi.org/10.1257/000282805775014434

Dal Bó, P., & Fréchette, G. R. (2011). The evolution of cooperation in infinitely repeated games: Experimental evidence. *American Economic Review, 101*(1), 411–429. https://doi.org/10.1257/aer.101.1.411

Rapoport, A., & Chammah, A. M. (1965). *Prisoner's dilemma: A study in conflict and cooperation*. University of Michigan Press.

<a id="j5"></a>

### A-5 · Juego de Bienes Públicos

*Experimento clásico documentado* · módulo `public_goods` · clave `public_goods` · también cubre A-17, G-120, G-125

> Cada integrante del grupo reparte su dotación entre una cuenta privada y un fondo común que se multiplica y se divide entre todos. Mide cooperación, aprovechamiento gratuito y, con castigo, el cumplimiento de normas.

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Bienes Públicos (*Public Goods Game*, mecanismo de contribución voluntaria) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F5. Contribución grupal |
| Participantes | 2 a 10 por grupo (4 por defecto) |
| Modalidades | Entre participantes (se completan grupos con agentes) |
| Duración estimada | 15 a 25 minutos para 10 rondas |
| Complejidad | 3 de 4 |
| Tipo de interacción | Simultánea y grupal, con etapa secuencial opcional de castigo |

#### Descripción

Cada integrante de un grupo reparte su dotación entre una cuenta privada y un fondo común. El fondo se multiplica por un factor menor que el número de integrantes y se reparte por igual. Cada unidad aportada rinde menos de lo que cuesta a quien la aporta, pero más de lo que cuesta al grupo: no aportar es lo individualmente conveniente y aportar todo es lo socialmente óptimo.

#### Objetivos de aprendizaje

- Comprender el problema del aprovechamiento gratuito (*free riding*) en la provisión de bienes públicos.
- Observar la evolución de la cooperación con la repetición y el papel de la cooperación condicional.
- Evaluar cómo el castigo entre pares sostiene normas de cooperación y cuánto cuesta.

#### Fundamento teórico

El retorno marginal per cápita (MPCR = multiplicador ÷ integrantes) resume el dilema: si es menor que 1, no aportar es estrategia dominante. Isaac y Walker (1988) estudiaron el efecto del tamaño del grupo y del MPCR, y encontraron que un MPCR mayor eleva los aportes. En la literatura experimental, los aportes suelen comenzar en niveles intermedios y disminuir con la repetición; el metaanálisis de Zelmer (2003) confirma la influencia positiva del MPCR, entre otros factores.

Fehr y Gächter (2000) añadieron una etapa en la que cada integrante, tras conocer los aportes, puede reducir con costo propio las ganancias de otros. El castigo fue frecuente, se dirigió sobre todo a quienes aportaban menos y permitió sostener aportes altos, incluso con grupos que cambiaban en cada ronda. Estudios posteriores documentaron también el castigo antisocial, dirigido a quienes aportan más (Herrmann, Thöni & Gächter, 2008).

#### Reglas implementadas

1. Etapa 1: cada integrante aporta cᵢ entre 0 y E. Ganancia: E − cᵢ + m·Σc/N.
2. Etapa 2 (opcional): se revelan los aportes con letras anónimas; cada integrante asigna de 0 al máximo de puntos a cada uno de los demás. Cada punto cuesta k a quien castiga y reduce en r la ganancia del castigado (por defecto 1 y 3).
3. Regla de RAM LAB: la reducción por castigo no deja la ganancia de la etapa 1 por debajo de cero; el costo de castigar se descuenta siempre.
4. El sistema rechaza multiplicadores iguales o mayores que el número de integrantes, porque eliminarían el dilema.

#### Variantes disponibles

Tamaño de grupo, dotación, multiplicador, información al final de cada ronda (aportes individuales o solo el total), castigo con costo e impacto configurables, y grupos fijos o cambiantes.

#### Agentes programados

Cooperador condicional (aporta el promedio que aportaron los demás en su grupo anterior y castiga a quienes aportan bastante menos que el promedio), aprovechado, cooperador incondicional y aleatorio.

#### Variables registradas

`contribution`, `contribution_pct`, `group_total`, `others_avg`, `payoff_stage1`, `punish_given`, `punish_received`, `payoff`, `group_size`, `mpcr`, `punishment`, `round`, `rt_ms`.

#### Indicadores de resultados

Aporte medio por ronda (la curva característica de este juego), distribución de los aportes, porcentaje de aportes nulos y totales, y castigo medio recibido.

#### Preguntas para la discusión en clase

- ¿Por qué disminuyen los aportes con la repetición?
- ¿El castigo fue eficiente para el grupo, considerando lo que costó?
- ¿Qué bienes públicos de su entorno (limpieza, seguridad, información) tienen esta estructura?

#### Referencias

Fehr, E., & Gächter, S. (2000). Cooperation and punishment in public goods experiments. *American Economic Review, 90*(4), 980–994. https://doi.org/10.1257/aer.90.4.980

Herrmann, B., Thöni, C., & Gächter, S. (2008). Antisocial punishment across societies. *Science, 319*(5868), 1362–1367. https://doi.org/10.1126/science.1153808

Isaac, R. M., & Walker, J. M. (1988). Group size effects in public goods provision: The voluntary contributions mechanism. *The Quarterly Journal of Economics, 103*(1), 179–199. https://doi.org/10.2307/1882648

Zelmer, J. (2003). Linear public goods experiments: A meta-analysis. *Experimental Economics, 6*(3), 299–310.

#### Uso como Dilemas Sociales (G-125)

El juego de bienes públicos es el dilema social de referencia en la economía experimental y cubre también el ítem G-125: el interés individual (conservar la dotación) choca con el interés colectivo (que todos aporten). Para un recorrido más amplio por los dilemas sociales pueden combinarse en una misma sesión este juego, el dilema del prisionero, los bienes comunes y el dilema del voluntario.

<a id="j6"></a>

### A-6 · Juego del Ciempiés

*Experimento clásico documentado* · módulo `centipede` · clave `centipede`

> Dos jugadores se turnan para tomar la pila mayor de un fondo que se duplica cada vez que alguien decide pasar. La inducción hacia atrás predice tomar de inmediato, pero las personas suelen pasar varias veces.

| Campo | Contenido |
| --- | --- |
| Nombre | Juego del Ciempiés (*Centipede Game*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F3. Diádico secuencial de varias etapas |
| Participantes | 2 por grupo |
| Modalidades | Entre participantes · Individual contra agente |
| Duración estimada | 5 a 15 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Secuencial (turno a turno) o simultánea (método de estrategia) |

#### Descripción

Dos jugadores se turnan frente a dos pilas de dinero. Quien tiene el turno puede tomar la pila mayor, lo que termina el juego, o pasar, lo que duplica ambas pilas y cede el turno. Pasar beneficia a ambos a largo plazo, pero en cada turno tomar parece lo más seguro.

#### Objetivos de aprendizaje

- Aplicar la inducción hacia atrás y obtener el equilibrio perfecto en subjuegos.
- Contrastar esa predicción con la conducta observada.
- Discutir el papel de las creencias sobre la racionalidad del otro, la reputación y el altruismo.

#### Fundamento teórico

Rosenthal (1981) presentó el juego para mostrar los límites de la inducción hacia atrás: el razonamiento hacia atrás desde el último turno lleva a tomar en el primero, aunque ambos ganarían más pasando. McKelvey y Palfrey (1992) lo estudiaron en el laboratorio con pilas que se duplican y encontraron que muy pocas partidas terminaron en el primer turno; explicaron los datos con un modelo en el que una pequeña fracción de jugadores es altruista y los demás lo anticipan.

#### Reglas implementadas

1. En el turno k decide el Jugador 1 si k es impar y el Jugador 2 si es par.
2. Quien toma recibe la pila mayor; el otro, la menor. Cada pase multiplica ambas pilas.
3. Si nadie toma, al final la pila mayor va a quien tendría el turno siguiente.
4. Con 4 turnos y pilas iniciales 40 y 10, los pagos coinciden, en centavos, con los del juego de cuatro movimientos de McKelvey y Palfrey (0,40/0,10 hasta 6,40/1,60 dólares).
5. Método de estrategia: cada jugador indica de antemano en cuál de sus turnos tomaría (o nunca); el juego termina en el primero de esos turnos (Selten, 1967).

#### Variantes disponibles

4 o 6 turnos, pilas iniciales, multiplicador (2 a 4) y forma de decidir.

#### Agentes programados

Toma tarde (toma en su último turno), inducción hacia atrás (toma en su primer turno), siempre pasa y aleatorio.

#### Variables registradas

`end_node`, `passes`, `taken`, `i_took`, `planned_take`, `nodes`, `payoff`, `role`, `round`, `rt_ms`.

#### Indicadores de resultados

Distribución del turno de término, porcentaje que toma en el primer turno, turno medio de término y evolución por ronda.

#### Preguntas para la discusión en clase

- ¿En qué turno tomó usted o su pareja? ¿Por qué no en el primero?
- ¿Qué habría pasado si ambos hubieran razonado hacia atrás?
- ¿Qué relación tiene el juego con la confianza en relaciones comerciales de varias etapas?

#### Referencias

McKelvey, R. D., & Palfrey, T. R. (1992). An experimental study of the centipede game. *Econometrica, 60*(4), 803–836. https://doi.org/10.2307/2951567

Rosenthal, R. W. (1981). Games of perfect information, predatory pricing and the chain-store paradox. *Journal of Economic Theory, 25*(1), 92–100. https://doi.org/10.1016/0022-0531(81)90018-1

Selten, R. (1967). Die Strategiemethode zur Erforschung des eingeschränkt rationalen Verhaltens im Rahmen eines Oligopolexperimentes. En H. Sauermann (Ed.), *Beiträge zur experimentellen Wirtschaftsforschung* (pp. 136–168). J. C. B. Mohr.

<a id="j7"></a>

### A-7 · Dilema del Voluntario

*Experimento clásico documentado* · módulo `volunteer` · clave `volunteers_dilemma` · también cubre D-64

> Basta con que una persona del grupo asuma un costo para que todos reciban un beneficio. Cada uno prefiere que otro se ofrezca, y la probabilidad de que nadie lo haga crece con el tamaño del grupo.

| Campo | Contenido |
| --- | --- |
| Nombre | Dilema del Voluntario (*Volunteer's Dilemma*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F5. Bien colectivo binario |
| Participantes | 2 a 10 por grupo (3 por defecto) |
| Modalidades | Entre participantes (se completan grupos con agentes) |
| Duración estimada | 10 a 15 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea y grupal |

#### Descripción

Un bien beneficia a todo el grupo si al menos una persona asume un costo para producirlo. Cada integrante prefiere que otro sea el voluntario, pero si todos esperan a los demás, nadie actúa y todos pierden.

#### Objetivos de aprendizaje

- Analizar un dilema social en el que basta un único aporte.
- Calcular y discutir el equilibrio simétrico en estrategias mixtas.
- Relacionar el juego con la difusión de responsabilidad y el efecto espectador.

#### Fundamento teórico

Diekmann (1985) formalizó el dilema: si el bien vale U para cada integrante y el voluntario paga K < U, en el equilibrio simétrico cada uno se ofrece con probabilidad 1 − (K/U)^(1/(N−1)). Esa probabilidad disminuye con el tamaño del grupo y, en ese equilibrio, también la probabilidad de que alguien se ofrezca. El resultado ofrece una explicación de teoría de juegos para la difusión de responsabilidad observada por Darley y Latané (1968): ante una emergencia, la probabilidad de que una persona ayude disminuye cuando cree que hay otros testigos.

#### Reglas implementadas

1. Cada integrante decide en secreto si se ofrece.
2. Si al menos uno se ofrece, todos reciben U y cada voluntario paga K. Si nadie se ofrece, todos reciben 0.
3. Se informa el número de voluntarios, sin identificarlos.

#### Variantes disponibles

Tamaño del grupo, beneficio U y costo K. Pendiente para fases posteriores: costos asimétricos.

#### Agentes programados

Equilibrio mixto, siempre voluntario, nunca voluntario y aleatorio.

#### Variables registradas

`volunteered`, `provided`, `n_volunteers`, `group_n`, `eq_volunteer_prob`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Porcentaje que se ofrece, porcentaje de grupos con el bien producido, comparación con la predicción del equilibrio mixto y evolución por ronda.

#### Preguntas para la discusión en clase

- ¿Qué pensó que harían los demás?
- ¿Se ofrecería más o menos en un grupo de 10 personas? ¿Qué predice la teoría?
- ¿Qué situaciones cotidianas (reportar un problema, ayudar en una emergencia) tienen esta estructura?

#### Referencias

Darley, J. M., & Latané, B. (1968). Bystander intervention in emergencies: Diffusion of responsibility. *Journal of Personality and Social Psychology, 8*(4), 377–383. https://doi.org/10.1037/h0025589

Diekmann, A. (1985). Volunteer's dilemma. *Journal of Conflict Resolution, 29*(4), 605–610. https://doi.org/10.1177/0022002785029004003

#### Uso como Difusión de Responsabilidad (D-64)

Este mismo juego cubre el ítem D-64 del catálogo. La difusión de responsabilidad, descrita por Darley y Latané (1968) en situaciones de emergencia, tiene en el dilema del voluntario su versión estratégica: cuanto más grande es el grupo, menor es la probabilidad individual de ofrecerse como voluntario. Para trabajarla en clase conviene comparar sesiones con grupos de distinto tamaño (por ejemplo, 2 y 6). La referencia de Darley y Latané (1968) figura en la lista anterior.

<a id="j8"></a>

### A-8 · Juego Halcón-Paloma

*Experimento clásico documentado* · módulo `hawk_dove` · clave `hawk_dove`

> Dos personas disputan un recurso: pueden pelear (halcón) o ceder (paloma). Si ambas pelean, el conflicto les cuesta más de lo que vale el recurso. Modela conflictos de anticoordinación, como negociaciones tensas o guerras de precios.

| Campo | Contenido |
| --- | --- |
| Nombre | Juego Halcón-Paloma (*Hawk-Dove Game*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F1. Matriz simultánea |
| Participantes | 2 por grupo |
| Modalidades | Entre participantes · Individual contra agente |
| Duración estimada | 5 a 15 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Simultánea, repetida |

#### Descripción

Dos personas disputan un recurso de valor V. Cada una elige, sin conocer la elección de la otra, entre pelear (halcón) o ceder (paloma). Si ambas pelean, el conflicto cuesta C, más de lo que vale el recurso. Es el ejemplo clásico de un juego de anticoordinación: a cada uno le conviene hacer lo contrario que el otro.

#### Objetivos de aprendizaje

- Identificar los dos equilibrios en estrategias puras y el equilibrio simétrico en estrategias mixtas.
- Calcular la probabilidad de equilibrio V/C y contrastarla con la frecuencia observada de halcón.
- Relacionar el juego con conflictos reales: guerras de precios, disputas territoriales o negociaciones con amenazas.

#### Fundamento teórico

Maynard Smith y Price (1973) propusieron el juego para explicar por qué los conflictos entre animales suelen ser ritualizados y no escalan: si el costo de pelear supera el valor del recurso, una población de solo halcones no es estable. Con C > V, el juego tiene dos equilibrios asimétricos (uno pelea y el otro cede) y un equilibrio simétrico en el que cada jugador elige halcón con probabilidad V/C. Neugebauer, Poulsen y Schram (2008) usaron el juego en el laboratorio para contrastar modelos de equidad y reciprocidad, y encontraron una conducta mayoritariamente acorde con el interés propio.

#### Reglas implementadas

1. Pagos: halcón contra halcón, (V − C)/2; halcón contra paloma, V y 0; paloma contra paloma, V/2 cada uno.
2. A cada pago se suma un monto base para evitar pagos negativos. El monto base no altera los incentivos.
3. Con los valores por defecto (V = 20, C = 30, base = 10), la probabilidad de halcón en el equilibrio mixto es 2/3.

#### Variantes disponibles

Valor del recurso, costo del conflicto, monto base y la opción de mostrar la elección anterior de la pareja (útil con parejas fijas para observar reciprocidad).

#### Agentes programados

Equilibrio mixto (halcón con probabilidad V/C), siempre halcón, siempre paloma y recíproco (empieza con paloma y copia la última elección de su pareja).

#### Variables registradas

`hawk`, `other_hawk`, `outcome`, `value`, `cost`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Porcentaje de halcón frente a V/C, frecuencia de conflictos y evolución por ronda.

#### Preguntas para la discusión en clase

- ¿Por qué no conviene ser halcón siempre, si el halcón gana cuando el otro cede?
- ¿Qué cambia si el costo del conflicto aumenta?
- ¿Qué ejemplos de mercado se parecen a este juego?

#### Referencias

Maynard Smith, J., & Price, G. R. (1973). The logic of animal conflict. *Nature, 246*(5427), 15–18. https://doi.org/10.1038/246015a0

Neugebauer, T., Poulsen, A., & Schram, A. (2008). Fairness and reciprocity in the Hawk–Dove game. *Journal of Economic Behavior & Organization, 66*(2), 243–250. https://doi.org/10.1016/j.jebo.2005.12.008

<a id="j9"></a>

### A-9 · Juego de Coordinación (esfuerzo mínimo)

*Experimento clásico documentado* · módulo `coordination` · clave `coordination_min_effort` · también cubre F-109

> Cada integrante elige un nivel de esfuerzo del 1 al 7; el pago depende del esfuerzo mínimo del grupo. Hay varios equilibrios y el grupo puede quedar atrapado en el menos eficiente.

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Coordinación de esfuerzo mínimo (*Minimum-Effort* o *Weakest-Link Game*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F4. Matriz simultánea (grupal) |
| Participantes | 2 a 16 por grupo (4 por defecto) |
| Modalidades | Entre participantes (se completan grupos con agentes) |
| Duración estimada | 15 a 20 minutos para 10 rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea y grupal |

#### Descripción

Cada integrante elige un esfuerzo del 1 al 7. El pago crece con el esfuerzo mínimo del grupo y disminuye con el propio. Si todos eligen 7, todos ganan lo máximo; pero basta con que una persona elija poco para que el esfuerzo de los demás se desperdicie.

#### Objetivos de aprendizaje

- Distinguir los problemas de coordinación de los dilemas sociales: aquí no hay conflicto de intereses, sino incertidumbre estratégica.
- Comprender la selección entre equilibrios múltiples (eficiencia frente a seguridad).
- Relacionar el juego con el trabajo en equipo, las cadenas de suministro y los procesos donde manda el eslabón más débil.

#### Fundamento teórico

Schelling (1960) destacó la importancia de las expectativas compartidas para coordinarse. Van Huyck, Battalio y Beil (1990) mostraron que, aunque todos los perfiles simétricos son equilibrios y el de esfuerzo máximo es el más eficiente, los grupos grandes tendieron a coordinarse en el esfuerzo mínimo después de pocas rondas, mientras que las parejas lograron niveles más altos. El fenómeno ilustra la fragilidad de la coordinación cuando cada uno teme que otro elija poco.

#### Reglas implementadas

1. Esfuerzos de 1 a 7.
2. Pago: a × mínimo del grupo − b × esfuerzo propio + c, con a > b > 0. Los valores por defecto (20, 10 y 60) reproducen en centavos los pagos del estudio original (0,20; 0,10 y 0,60 dólares).
3. Al final de cada ronda se informa el mínimo del grupo o, si el docente lo elige, todos los esfuerzos de forma anónima.

#### Variantes disponibles

Tamaño del grupo, coeficientes de pago, información mostrada y grupos fijos o cambiantes.

#### Agentes programados

Seguidor del mínimo (elige el mínimo de la ronda anterior), seguro (1), eficiente (7) y aleatorio.

#### Variables registradas

`effort`, `group_min`, `above_min`, `coordinated`, `efficient`, `group_n`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Esfuerzo medio, mínimo medio del grupo, porcentaje de coordinación eficiente, evolución por ronda y distribución de los esfuerzos.

#### Preguntas para la discusión en clase

- ¿Por qué el grupo no siempre llega a 7, si a todos les conviene?
- ¿Influyó el tamaño del grupo? ¿Qué pasó tras una ronda con un mínimo bajo?
- ¿Cómo puede un líder o una regla de la organización ayudar a coordinar?

#### Referencias

Schelling, T. C. (1960). *The strategy of conflict*. Harvard University Press.

Van Huyck, J. B., Battalio, R. C., & Beil, R. O. (1990). Tacit coordination games, strategic uncertainty, and coordination failure. *American Economic Review, 80*(1), 234–248.

#### Uso como Cooperación entre Departamentos (F-109)

Este juego cubre también el ítem F-109. Cuando el resultado de una organización depende del área más lenta (el eslabón más débil), cada departamento enfrenta exactamente esta estructura: su esfuerzo solo rinde si los demás también se esfuerzan. Para la discusión conviene presentar a los integrantes del grupo como departamentos de una misma empresa y comparar grupos de distinto tamaño, que es la variable que más influyó en los resultados de Van Huyck, Battalio y Beil (1990).

<a id="j10"></a>

### A-10 · Concurso de Belleza (adivinanza p-media)

*Experimento clásico documentado* · módulo `beauty` · clave `beauty_contest`

> Cada participante elige un número; gana quien más se acerque a una fracción del promedio del grupo. Permite observar cuántos pasos de razonamiento estratégico realizan las personas.

| Campo | Contenido |
| --- | --- |
| Nombre | Concurso de Belleza: adivinanza p-media (*p-Beauty Contest*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F6. Concurso de estimación agregada |
| Participantes | Desde 2; por defecto toda la sala en un solo grupo |
| Modalidades | Entre participantes |
| Duración estimada | 5 a 15 minutos para 1 a 4 rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea y grupal |

#### Descripción

Cada participante elige un número entre 0 y 100. Gana quien más se acerque a p veces el promedio del grupo (habitualmente p = 2/3). Para acertar hay que anticipar lo que elegirán los demás, que a su vez intentan anticipar lo que elegirán los otros.

#### Objetivos de aprendizaje

- Comprender la eliminación iterada de estrategias dominadas y el equilibrio de Nash.
- Identificar niveles de razonamiento estratégico (nivel 0, nivel 1, nivel 2…).
- Discutir por qué conviene responder a lo que la gente efectivamente hace y no a lo que haría un jugador perfectamente racional.

#### Fundamento teórico

Keynes (1936) comparó la inversión bursátil con un concurso en el que no se trata de elegir la cara más bonita, sino la que los demás creerán más bonita. Nagel (1995) llevó la idea al laboratorio: con p < 1 el único equilibrio es que todos elijan 0, pero en la primera ronda las elecciones se concentraron alrededor de pasos de razonamiento de la forma 50·pᵏ, y la repetición acercó las elecciones al equilibrio. Ho, Camerer y Weigelt (1998) estimaron que, en la primera ronda, la mediana de pasos de razonamiento iterado es de uno o dos, y documentaron la convergencia al equilibrio con la repetición.

#### Reglas implementadas

1. Cada integrante elige un entero entre 0 y el máximo (100 por defecto).
2. Objetivo = p × promedio (o mediana) de las elecciones del grupo.
3. Gana quien más se acerca al objetivo; el premio se divide en partes iguales entre los empatados; los demás reciben 0.

#### Variantes disponibles

p = 1/2, 2/3 o 4/3; promedio o mediana; máximo elegible; grupos de tamaño fijo o toda la sala.

#### Agentes programados

Nivel 0 (al azar), nivel 1 (p × 50), nivel 2 (p² × 50) y equilibrio (0 si p < 1; el máximo si p > 1).

#### Variables registradas

`guess`, `stat_value`, `target`, `distance`, `won`, `level_k` (clasificación heurística por cercanía a máximo/2 × pᵏ), `p_value`, `group_n`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Número medio elegido, objetivo medio, distribución de las elecciones, convergencia por ronda y distribución de niveles de razonamiento.

#### Preguntas para la discusión en clase

- ¿Qué número eligió y por qué? ¿Cuántos «pasos» pensó?
- Si todos fueran perfectamente racionales, ¿qué número ganaría? ¿Hubiera ganado usted eligiéndolo?
- ¿Dónde aparece este razonamiento en los mercados financieros o en la fijación de precios?

#### Referencias

Ho, T.-H., Camerer, C., & Weigelt, K. (1998). Iterated dominance and iterated best response in experimental "p-beauty contests". *American Economic Review, 88*(4), 947–969.

Keynes, J. M. (1936). *The general theory of employment, interest and money*. Macmillan.

Nagel, R. (1995). Unraveling in guessing games: An experimental study. *American Economic Review, 85*(5), 1313–1326.

<a id="j11"></a>

### A-11 · Dilema del Viajero

*Experimento clásico documentado* · módulo `traveler` · clave `travelers_dilemma`

> Dos viajeros reclaman el valor de una maleta perdida. Quien reclama menos recibe un premio y quien reclama más una multa. El razonamiento estratégico lleva al reclamo mínimo, pero con multas pequeñas las personas reclaman mucho más.

| Campo | Contenido |
| --- | --- |
| Nombre | Dilema del Viajero (*Traveler's Dilemma*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F1. Elección numérica simultánea |
| Participantes | 2 por grupo |
| Modalidades | Entre participantes · Individual contra agente |
| Duración estimada | 10 a 20 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, repetida |

#### Descripción

Dos viajeros pierden maletas idénticas y cada uno reclama su valor sin consultar al otro. La aerolínea paga a ambos el reclamo menor, con un premio R para quien reclamó menos y una multa R para quien reclamó más. Cada uno tiene incentivos para reclamar un poco menos que el otro; razonando así hasta el final, ambos llegan al reclamo mínimo, aunque ambos ganarían mucho más reclamando alto.

#### Objetivos de aprendizaje

- Aplicar la eliminación iterada de estrategias dominadas y obtener el equilibrio de Nash.
- Contrastar una predicción que no depende de R con una conducta que sí depende de R.
- Discutir los límites del razonamiento estratégico perfecto y los modelos de equilibrio con ruido.

#### Fundamento teórico

Basu (1994) planteó el dilema como paradoja de la teoría de juegos: el único equilibrio de Nash es el reclamo mínimo para cualquier R mayor que 1, pero la intuición sugiere reclamos altos cuando la multa es pequeña. Capra, Goeree, Gómez y Holt (1999) lo llevaron al laboratorio con reclamos entre 80 y 200 y varios valores de R. Encontraron que, con R bajo, los reclamos se acercan al máximo, y que, con R alto, convergen hacia el mínimo. La predicción de Nash solo acierta en el segundo caso; los autores explican el efecto de R con un equilibrio logit.

#### Reglas implementadas

1. Cada jugador elige un entero entre el mínimo y el máximo (por defecto, 80 y 200, como en Capra et al., 1999).
2. Si los reclamos coinciden, cada uno recibe su reclamo. Si difieren, ambos reciben el menor; quien reclamó menos suma R y quien reclamó más resta R.
3. R debe ser al menos 2 y no superar el reclamo mínimo, para que haya dilema y ningún pago sea negativo.

#### Variantes disponibles

Rango de reclamos y valor de R. Para reproducir el efecto central, conviene comparar dos experimentos o dos condiciones con R bajo (por ejemplo, 5 o 10) y R alto (por ejemplo, 50 u 80).

#### Agentes programados

Rebaja al anterior (reclama una unidad menos que su pareja en la ronda previa), equilibrio de Nash (mínimo), reclamo máximo y aleatorio.

#### Variables registradas

`claim`, `other_claim`, `lower`, `at_min`, `reward`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Reclamo medio, porcentaje que reclama el mínimo, distribución de los reclamos y evolución por ronda.

#### Preguntas para la discusión en clase

- ¿Qué reclamo hizo y por qué no eligió el mínimo?
- ¿Cómo cambiaría su decisión si R fuera 80?
- ¿Qué nos dice este juego sobre usar el equilibrio de Nash para predecir conducta real?

#### Referencias

Basu, K. (1994). The traveler's dilemma: Paradoxes of rationality in game theory. *American Economic Review, 84*(2), 391–395.

Capra, C. M., Goeree, J. K., Gomez, R., & Holt, C. A. (1999). Anomalous behavior in a traveler's dilemma? *American Economic Review, 89*(3), 678–690. https://doi.org/10.1257/aer.89.3.678

<a id="j13"></a>

### A-13 · Juego de Castigo a Terceros

*Experimento clásico documentado* · módulo `third_party` · clave `third_party_punishment` · también cubre D-71

> Un dictador reparte dinero con un receptor mientras un tercero no afectado observa y puede pagar para castigarlo. Mide la disposición a hacer cumplir normas sociales aun cuando uno no es la víctima.

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Castigo a Terceros (*Third-Party Punishment Game*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F3. Secuencial con roles asimétricos |
| Participantes | 3 por grupo |
| Modalidades | Entre participantes · Individual contra agentes |
| Duración estimada | 10 a 15 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Secuencial o simultánea (método de estrategia) |

#### Descripción

Un juego del dictador con un observador. La Persona A reparte su dotación con la Persona B, que no tiene nada. La Persona C no se ve afectada por el reparto, pero puede renunciar a parte de su propia dotación para reducir el pago de A. Si C castiga, lo hace para hacer cumplir una norma de reparto, no para defenderse.

#### Objetivos de aprendizaje

- Distinguir el castigo de segundas partes (la víctima castiga) del castigo de terceros (castiga un observador no afectado).
- Medir la norma de reparto implícita a partir de cuánto se castiga cada transferencia.
- Discutir el papel del castigo descentralizado en el sostenimiento de normas sociales.

#### Fundamento teórico

Fehr y Fischbacher (2004) diseñaron el juego para estudiar si las personas castigan violaciones de normas que no las perjudican. En su diseño, el dictador recibe 100 unidades, el receptor 0 y el tercero 50; cada punto de castigo cuesta una unidad al tercero y quita tres al dictador. Encontraron que una parte importante de los terceros castiga las transferencias menores a la mitad, y que el castigo aumenta cuanto más se aleja la transferencia del reparto igualitario. El castigo de terceros resultó más débil que el de las propias víctimas, pero suficiente para revelar una norma de igualdad. El juego se usa desde entonces como herramienta para estudiar el contenido de las normas sociales.

#### Reglas implementadas

1. Roles sorteados: A (dictador), B (receptor), C (tercero).
2. A transfiere 0, 10, 20, …, hasta la mitad de su dotación (el escalón es configurable).
3. C asigna de 0 a su dotación en puntos. Cada punto cuesta 1 a C y reduce el pago de A en el factor configurado (3 por defecto). El pago de A no baja de cero.
4. Método de estrategia (predeterminado, como en el diseño original): C indica los puntos para cada transferencia posible antes de conocer la real. Con la decisión directa, C decide después de ver la transferencia.

#### Variantes disponibles

Dotaciones, escalón de las transferencias, efecto de cada punto y forma de decidir del tercero.

#### Agentes programados

Típico (transfiere 40 % de la mitad y castiga 2 puntos por escalón faltante), egoísta (no transfiere ni castiga), igualitario (transfiere la mitad y castiga 3 puntos por escalón faltante) y aleatorio. Las reglas son propias de RAM LAB; no reproducen las frecuencias del estudio original.

#### Variables registradas

`transfer`, `transfer_pct`, `points`, `deduction`, `plan_mean`, `plan_at_zero`, `payoff`, `role`, `round`, `rt_ms`.

#### Indicadores de resultados

Transferencia media, porcentaje de dictadores castigados, castigo planeado ante una transferencia nula y castigo medio según la transferencia.

#### Preguntas para la discusión en clase

- ¿Por qué alguien pagaría para castigar a quien no le hizo nada a él?
- ¿Qué transferencia dejó de castigarse? ¿Qué dice eso de la norma del grupo?
- ¿Qué instituciones cumplen en la sociedad el papel de la Persona C?

#### Referencias

Fehr, E., & Fischbacher, U. (2004). Third-party punishment and social norms. *Evolution and Human Behavior, 25*(2), 63–87. https://doi.org/10.1016/S1090-5138(04)00005-4

<a id="j14"></a>

### A-14 · Juego de Castigo Antisocial

*Experimento clásico documentado* · módulo `public_goods` · clave `antisocial_punishment`

> Bienes públicos con castigo entre pares, en el diseño de Herrmann, Thöni y Gächter (2008). Además del castigo a quienes aportan poco, registra el castigo antisocial: el que reciben quienes aportaron igual o más que quien castiga.

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Castigo Antisocial (*Antisocial Punishment*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F5. Contribución grupal con etapa de castigo |
| Participantes | 2 a 10 por grupo (4 en el diseño original) |
| Modalidades | Entre participantes |
| Duración estimada | 20 a 30 minutos (10 rondas) |
| Complejidad | 3 de 4 |
| Tipo de interacción | Simultánea en dos etapas, repetida |

#### Descripción

Es el juego de bienes públicos con castigo entre pares, con un foco distinto. Después de aportar a un fondo común, cada integrante ve los aportes de los demás y puede asignarles puntos de castigo costosos. El castigo habitual se dirige a quienes aportan poco. El castigo antisocial, en cambio, recae sobre quienes aportan igual o más que quien castiga, y puede destruir la cooperación que el castigo debería sostener.

#### Objetivos de aprendizaje

- Distinguir el castigo prosocial (a quienes aportan menos) del antisocial (a quienes aportan igual o más).
- Analizar por qué la posibilidad de castigar no siempre aumenta la cooperación.
- Discutir la relación entre normas de cooperación cívica, Estado de derecho y represalias.

#### Fundamento teórico

Fehr y Gächter (2000) mostraron que, cuando los integrantes pueden castigarse, los aportes al bien público aumentan y se sostienen. Herrmann, Thöni y Gächter (2008) repitieron el diseño en 16 grupos de participantes de distintas sociedades y documentaron el castigo antisocial, es decir, la sanción a quienes se comportan de forma prosocial. Encontraron que el castigo antisocial era frecuente en algunos grupos y que, donde era fuerte, eliminaba el efecto del castigo sobre la cooperación. Su intensidad se asociaba con normas débiles de cooperación cívica y con un Estado de derecho débil.

#### Reglas implementadas

1. Etapa 1: cada integrante reparte su dotación entre una cuenta privada y el fondo común, que se multiplica y se reparte por igual.
2. Etapa 2 (siempre activa en esta variante): cada uno ve los aportes anónimos y asigna de 0 al máximo de puntos a cada uno de los demás. Cada punto cuesta 1 a quien castiga y resta 3 a quien lo recibe (configurables).
3. Para cada persona se registran por separado los puntos dirigidos a quienes aportaron igual o más que ella (castigo antisocial) y a quienes aportaron menos.
4. Los valores por defecto (4 integrantes, 20 fichas, retorno marginal per cápita de 0,4, hasta 10 puntos, costo 1 e impacto 3) siguen el diseño de Herrmann et al. (2008); conviene jugar 10 rondas con grupos fijos.

#### Variantes disponibles

Las mismas del juego de bienes públicos: tamaño del grupo, dotación, multiplicador, información y parámetros del castigo. Para comparar con y sin castigo, cree además un experimento del juego de bienes públicos sin castigo.

#### Agentes programados

Los del juego de bienes públicos: condicional, aprovechador, aporte total y aleatorio.

#### Variables registradas

`contribution`, `contribution_pct`, `punish_given`, `punish_received`, `punish_antisocial`, `punish_prosocial`, `others_avg`, `payoff_stage1`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Aporte medio, castigo recibido, porcentaje de los puntos que fue antisocial y evolución de los aportes por ronda.

#### Preguntas para la discusión en clase

- ¿Recibió castigo alguien que aportó mucho? ¿Por qué pudo ocurrir?
- ¿El castigo mejoró o empeoró la cooperación del grupo?
- ¿Qué condiciones de una sociedad favorecen el castigo antisocial?

#### Referencias

Fehr, E., & Gächter, S. (2000). Cooperation and punishment in public goods experiments. *American Economic Review, 90*(4), 980–994. https://doi.org/10.1257/aer.90.4.980

Herrmann, B., Thöni, C., & Gächter, S. (2008). Antisocial punishment across societies. *Science, 319*(5868), 1362–1367. https://doi.org/10.1126/science.1153808

<a id="j15"></a>

### A-15 · Juego de Bienes Comunes

*Experimento clásico documentado* · módulo `commons` · clave `common_pool_resource` · también cubre G-119

> Cada integrante reparte fichas entre un mercado seguro y un recurso común cuyo rendimiento por ficha cae cuanto más se invierte en él. Reproduce el diseño de Ostrom, Gardner y Walker: la sobreexplotación disipa la renta del recurso.

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Bienes Comunes (*Common-Pool Resource Game*) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F5. Contribución o extracción grupal |
| Participantes | 2 a 12 por grupo (8 en el diseño original) |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 15 a 30 minutos |
| Complejidad | 3 de 4 |
| Tipo de interacción | Simultánea, repetida |

#### Descripción

Cada integrante reparte sus fichas entre un mercado seguro, de rendimiento fijo, y un recurso común, como un caladero o un acuífero. El rendimiento por ficha del recurso cae a medida que el grupo invierte más en él. A cada persona le conviene invertir más de lo que convendría al grupo, y la suma de esas decisiones disipa la renta del recurso.

#### Objetivos de aprendizaje

- Distinguir un recurso de uso común (rival y de exclusión difícil) de un bien público.
- Calcular el equilibrio de Nash y el óptimo del grupo, y medir la renta que se pierde.
- Discutir las instituciones que permiten a las comunidades gestionar sus recursos comunes.

#### Fundamento teórico

Walker, Gardner y Ostrom (1990) diseñaron este entorno para poner a prueba los modelos no cooperativos de recursos de acceso limitado. Ocho participantes recibían 10 o 25 fichas. El mercado 1 rendía 5 centavos por ficha y el mercado 2, el recurso, producía 23X − 0,25X², repartido en proporción a lo invertido. Ostrom, Gardner y Walker (1994) ampliaron el programa con comunicación, sanciones y reglas propias del grupo. Con 25 fichas, el equilibrio simétrico de Nash es de 8 fichas por persona (X = 64) y el óptimo es X = 36. En el equilibrio, el grupo obtiene cerca del 39,5 % de la renta máxima, según la fórmula implementada.

#### Reglas implementadas

1. Cada integrante invierte de 0 a e fichas en el recurso; el resto rinde w por ficha.
2. El recurso produce F(X) = aX − bX², repartido en proporción a lo invertido; cada ficha rinde a − bX y puede rendir menos que cero si el grupo sobreexplota.
3. Equilibrio simétrico de Nash por persona: (a − w) / (b(n + 1)). Óptimo del grupo: X = (a − w) / (2b).
4. Al final de cada ronda se informa la inversión total del grupo, sin revelar las individuales (configurable).

#### Variantes disponibles

Tamaño del grupo, fichas, coeficientes de la producción, rendimiento del mercado seguro e información al final de la ronda. Los valores por defecto reproducen el diseño de 25 fichas.

#### Agentes programados

Equilibrio de Nash, óptimo del grupo, explotador (todo al recurso) y adaptativo (promedia su inversión anterior con la de los demás).

#### Variables registradas

`invest`, `group_invest`, `return_per_token`, `rent_pct`, `nash_invest`, `optimal_invest`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Inversión media frente a Nash y al óptimo, renta obtenida como porcentaje de la máxima y evolución por ronda.

#### Preguntas para la discusión en clase

- ¿Por qué el grupo invierte más de lo que le conviene?
- ¿Qué reglas aplicaría una comunidad real para evitarlo?
- ¿En qué se diferencia este problema del juego de bienes públicos?

#### Referencias

Ostrom, E., Gardner, R., & Walker, J. (1994). *Rules, games, and common-pool resources*. University of Michigan Press.

Walker, J. M., Gardner, R., & Ostrom, E. (1990). Rent dissipation in a limited-access common-pool resource: Experimental evidence. *Journal of Environmental Economics and Management, 19*(3), 203–211. https://doi.org/10.1016/0095-0696(90)90069-B

#### Uso como Cooperación Comunitaria (G-119)

Este juego cubre también el ítem G-119. El programa de investigación de Ostrom, Gardner y Walker (1994) estudió cómo las comunidades que comparten un recurso (pesca, riego, pastos) logran o no evitar la sobreexplotación. En clase puede presentarse como una comunidad que comparte un recurso local y discutir qué reglas propias, como la comunicación o las sanciones, ayudarían a sostenerlo.

<a id="j16"></a>

### A-16 · Juego de Recursos Compartidos (pesquería)

*Simulación didáctica* · módulo `fishery` · clave `shared_resources` · también cubre G-123

> Un grupo extrae ronda a ronda de un recurso renovable que se regenera según lo que queda. Si se extrae más de lo que el recurso repone, el stock cae y puede agotarse. Simulación didáctica de la tragedia de los comunes con dinámica de stock.

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Recursos Compartidos (pesquería) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Simulación didáctica inspirada en conceptos teóricos |
| Familia mecánica | F5. Extracción grupal con estado dinámico |
| Participantes | 2 a 10 por grupo |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 15 a 25 minutos |
| Complejidad | 3 de 4 |
| Tipo de interacción | Simultánea, repetida con grupo fijo |

#### Descripción

Un grupo comparte un recurso renovable, como un lago con peces. En cada ronda cada integrante decide cuánto extraer. Lo que queda se reproduce antes de la ronda siguiente, más rápido cuando el recurso está a media capacidad y casi nada cuando está muy lleno o casi agotado. Extraer más hoy rinde más hoy, pero reduce lo que habrá mañana para todos; si el recurso se agota, ya no se recupera.

#### Objetivos de aprendizaje

- Comprender la tragedia de los comunes en su dimensión temporal: el stock como estado compartido.
- Identificar el máximo rendimiento sostenible y la diferencia entre extraer del flujo y agotar el stock.
- Discutir cuotas, vedas y otras reglas de gestión de recursos naturales.

#### Fundamento teórico

Hardin (1968) describió la tragedia de los comunes: cuando cada usuario obtiene todo el beneficio de extraer más y comparte el costo con los demás, el recurso tiende a sobreexplotarse. Fischer, Irlenbusch y Sadrieh (2004) estudiaron en el laboratorio recursos renovables cuyo stock depende de la explotación anterior y de una tasa de crecimiento lenta o rápida. Encontraron que los participantes no restringían su extracción lo suficiente para alcanzar el óptimo social. Este juego toma la idea del stock renovable con crecimiento logístico, la dinámica estándar de los modelos pesqueros, pero sus parámetros son configurables y no reproducen un estudio particular. Por eso se clasifica como simulación didáctica.

#### Reglas implementadas

1. Stock inicial igual a la capacidad K (100 por defecto).
2. Cada integrante solicita de 0 al máximo por ronda. Si la suma supera el stock, este se reparte en proporción a lo pedido.
3. El remanente R se regenera a min(K, R + g·R·(1 − R/K)). La máxima regeneración posible, g·K/4, ocurre con R = K/2.
4. Cada unidad extraída paga el precio configurado; los pagos se acumulan en todas las rondas, con el mismo grupo.

#### Variantes disponibles

Tamaño del grupo, capacidad, tasa de regeneración (lenta o rápida), extracción máxima y ganancia por unidad.

#### Agentes programados

Sostenible (lleva el stock hacia la mitad de la capacidad y extrae la regeneración), extractor máximo, condicional (imita el promedio de los demás) y aleatorio.

#### Variables registradas

`request`, `harvest`, `stock_start`, `group_harvest`, `stock_next`, `sustainable_share`, `collapsed`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Stock medio por ronda, extracción solicitada frente a la parte sostenible y porcentaje de grupos que agotaron el recurso.

#### Preguntas para la discusión en clase

- ¿En qué ronda empezó a caer el stock de su grupo y por qué?
- ¿Qué regla habría propuesto si pudieran comunicarse?
- ¿Qué recursos de su entorno funcionan así?

#### Referencias

Fischer, M.-E., Irlenbusch, B., & Sadrieh, A. (2004). An intergenerational common pool resource experiment. *Journal of Environmental Economics and Management, 48*(2), 811–836. https://doi.org/10.1016/j.jeem.2003.12.002

Hardin, G. (1968). The tragedy of the commons. *Science, 162*(3859), 1243–1248. https://doi.org/10.1126/science.162.3859.1243

<a id="j18"></a>

### A-18 · Juego de Negociación Bilateral (demanda de Nash)

*Experimento clásico documentado* · módulo `nash_demand` · clave `bilateral_bargaining`

> Dos personas piden al mismo tiempo una parte de un monto. Si lo pedido no supera el total, cada una recibe su demanda; si lo supera, ambas reciben el pago de desacuerdo. Muestra la tensión entre pedir más y asegurar el acuerdo.

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Negociación Bilateral (demanda de Nash) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F1. Elección numérica simultánea |
| Participantes | 2 por grupo |
| Modalidades | Entre participantes · Individual contra agente |
| Duración estimada | 5 a 15 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Simultánea, repetida |

#### Descripción

Dos personas piden, al mismo tiempo y sin comunicarse, una parte de un monto. Si lo que piden no supera el total, cada una recibe lo que pidió; si lo supera, ambas reciben su pago de desacuerdo. Pedir mucho asegura una parte grande solo si el otro pide poco.

#### Objetivos de aprendizaje

- Reconocer un juego con infinitos equilibrios (todos los pares de demandas que suman el monto).
- Comprender la solución de negociación de Nash y el papel de los puntos de desacuerdo.
- Observar el reparto igualitario como punto focal.

#### Fundamento teórico

Nash (1953) propuso el juego de demanda para dar un fundamento no cooperativo a su solución axiomática de negociación (Nash, 1950). Según esa solución, cada parte obtiene su pago de desacuerdo más la mitad del excedente, lo que coincide con el reparto igualitario cuando los pagos de desacuerdo son iguales. Nydegger y Owen (1974) pusieron a prueba los axiomas de Nash con treinta parejas. Encontraron que las respuestas cumplían los axiomas de simetría y de independencia de alternativas irrelevantes, pero violaban de forma sistemática el de invariancia ante transformaciones lineales de la utilidad; los autores lo atribuyen a que los participantes intentaban comparar las ganancias de uno y otro.

#### Reglas implementadas

1. Cada jugador pide un múltiplo del escalón, entre 0 y el monto.
2. Si la suma no supera el monto, cada uno recibe lo que pidió y el sobrante no se reparte. Si lo supera, cada uno recibe su pago de desacuerdo.
3. Los pagos de desacuerdo pueden ser distintos para cada jugador, lo que permite estudiar el poder de negociación.

#### Variantes disponibles

Monto, escalón y pagos de desacuerdo de cada jugador.

#### Agentes programados

Solución de Nash, exigente (70 %), adaptativo (pide lo que dejó libre su pareja en la ronda anterior) y aleatorio.

#### Variables registradas

`demand`, `demand_pct`, `other_demand`, `agreement`, `wasted`, `nash_share`, `payoff`, `role`, `round`, `rt_ms`.

#### Indicadores de resultados

Demanda media, porcentaje de acuerdos, porcentaje que pide exactamente la mitad y distribución de las demandas.

#### Preguntas para la discusión en clase

- ¿Por qué tantas personas piden la mitad si cualquier reparto que sume el total es un equilibrio?
- ¿Qué cambia cuando un jugador tiene un mejor pago de desacuerdo?
- ¿Qué negociaciones reales se parecen a este juego?

#### Referencias

Nash, J. F. (1950). The bargaining problem. *Econometrica, 18*(2), 155–162. https://doi.org/10.2307/1907266

Nash, J. F. (1953). Two-person cooperative games. *Econometrica, 21*(1), 128–140. https://doi.org/10.2307/1906951

Nydegger, R. V., & Owen, G. (1974). Two-person bargaining: An experimental test of the Nash axioms. *International Journal of Game Theory, 3*(4), 239–249. https://doi.org/10.1007/BF01766877

<a id="j19"></a>

### A-19 · Juego de Negociación Secuencial (ofertas alternadas)

*Experimento clásico documentado* · módulo `alternating` · clave `sequential_bargaining`

> Dos personas se turnan para proponer cómo repartir un monto que se reduce con cada rechazo. La teoría predice un acuerdo inmediato que depende de cuánto se encoge el monto; en el laboratorio abundan las propuestas igualitarias y las contraofertas desventajosas.

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Negociación Secuencial (ofertas alternadas) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F3. Diádico secuencial de varias etapas |
| Participantes | 2 por grupo |
| Modalidades | Entre participantes · Individual contra agente |
| Duración estimada | 10 a 20 minutos |
| Complejidad | 3 de 4 |
| Tipo de interacción | Secuencial (propuesta y respuesta alternadas) |

#### Descripción

Dos personas se turnan para proponer cómo repartir un monto que se reduce cada vez que se rechaza una propuesta. Rechazar permite hacer una contrapropuesta, pero sobre un monto menor. La impaciencia, representada por esa reducción, determina el poder de negociación de cada parte.

#### Objetivos de aprendizaje

- Resolver por inducción hacia atrás un juego de negociación con horizonte finito.
- Comprender cómo el costo de esperar determina la ventaja de quien propone primero.
- Contrastar la predicción con la evidencia de laboratorio: ofertas igualitarias, rechazos y contraofertas desventajosas.

#### Fundamento teórico

Rubinstein (1982) caracterizó el equilibrio perfecto en subjuegos de la negociación por ofertas alternadas: el acuerdo es inmediato y el reparto depende de los factores de descuento. Binmore, Shaked y Sutton (1985) hicieron una primera prueba experimental con dos etapas. Ochs y Roth (1989) estudiaron juegos de dos y tres etapas con distintos factores de descuento. Encontraron que el equilibrio predecía mal: había una ventaja del primer proponente independiente de la predicción, muchas propuestas cercanas al reparto igualitario y, con frecuencia, rechazos seguidos de contraofertas en las que el que rechazaba pedía para sí menos de lo que le habían ofrecido. Esas contraofertas desventajosas sugieren que la utilidad de los participantes no se reducía a su pago monetario.

#### Reglas implementadas

1. En la propuesta k el monto vale round(M·δ^(k−1)). Propone el Jugador 1 en las propuestas impares y el Jugador 2 en las pares.
2. Quien propone indica cuánto da al otro. Si se acepta, se reparte; si se rechaza, se pasa a la propuesta siguiente.
3. Tras el último rechazo ambos reciben cero.
4. El equilibrio perfecto se calcula por inducción hacia atrás con los montos redondeados que ven los participantes. Con M = 100, tres propuestas y δ = 0,5, la oferta inicial de equilibrio es 25.
5. Esta versión usa un factor de descuento común. Ochs y Roth (1989) también estudiaron factores distintos para cada jugador.

#### Variantes disponibles

Monto inicial, número máximo de propuestas (2 a 6) y fracción conservada tras cada rechazo.

#### Agentes programados

Igualitario, equilibrio perfecto, duro (ofrece 20 % y exige la mitad) y aleatorio.

#### Variables registradas

`agreement`, `agreed_stage`, `first_offer`, `first_offer_pct`, `first_accepted`, `spe_offer`, `spe_offer_pct`, `disadv_counter`, `stages`, `delta`, `payoff`, `role`, `round`, `rt_ms`.

#### Indicadores de resultados

Oferta inicial media frente a la de equilibrio, porcentaje de acuerdos en la primera propuesta, propuesta en que se llegó al acuerdo y porcentaje de contraofertas desventajosas.

#### Preguntas para la discusión en clase

- ¿Su oferta inicial se pareció a la de equilibrio? ¿Por qué?
- ¿Tiene sentido rechazar una oferta para luego pedir menos?
- ¿Qué representa la reducción del monto en una negociación real?

#### Referencias

Binmore, K., Shaked, A., & Sutton, J. (1985). Testing noncooperative bargaining theory: A preliminary study. *American Economic Review, 75*(5), 1178–1180.

Ochs, J., & Roth, A. E. (1989). An experimental study of sequential bargaining. *American Economic Review, 79*(3), 355–384.

Rubinstein, A. (1982). Perfect equilibrium in a bargaining model. *Econometrica, 50*(1), 97–109. https://doi.org/10.2307/1912531

<a id="j20"></a>

### A-20 · Juego de Negociación Multilateral (legislativa)

*Experimento clásico documentado* · módulo `legislative` · clave `multilateral_bargaining` · también cubre D-77, F-110, G-118

> Un comité reparte un presupuesto por mayoría: alguien sorteado propone un reparto y todos votan. Si no se aprueba, se sortea otra persona y el presupuesto puede reducirse. Muestra coaliciones mínimas ganadoras y la ventaja de quien propone.

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Negociación Multilateral (legislativa) |
| Categoría | A. Economía experimental y teoría de juegos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F3. Secuencial con votación de grupo |
| Participantes | 3 a 9 por grupo, número impar (5 por defecto) |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 15 a 25 minutos |
| Complejidad | 3 de 4 |
| Tipo de interacción | Secuencial: propuesta y votación simultánea |

#### Descripción

Un comité debe repartir un presupuesto por mayoría simple. En cada votación se sortea quién propone un reparto y todos votan a favor o en contra. Si la propuesta se rechaza, se sortea a otra persona y el presupuesto puede reducirse. El juego muestra cómo surgen coaliciones mínimas ganadoras y por qué tener la iniciativa da poder.

#### Objetivos de aprendizaje

- Comprender el modelo de negociación legislativa con regla cerrada y reconocimiento aleatorio.
- Identificar la coalición mínima ganadora y la ventaja de quien propone.
- Contrastar la predicción de equilibrio con repartos más igualitarios y rechazos observados.

#### Fundamento teórico

Baron y Ferejohn (1989) modelaron la negociación legislativa como un juego no cooperativo con reglas formales sobre quién propone y cómo se vota. Con regla cerrada (las propuestas se votan sin enmiendas) y reconocimiento aleatorio, el equilibrio estacionario predice aprobación inmediata y una coalición mínima. Quien propone ofrece a (n − 1)/2 integrantes exactamente su valor de continuación, δ·P/n, y se queda con el resto. Fréchette, Kagel y Lehrer (2003) llevaron el modelo al laboratorio y compararon reglas cerrada y abierta. Con ambas reglas, quien propuso obtuvo más que los demás miembros de la coalición, y con regla cerrada el juego convergió hacia coaliciones mínimas ganadoras. Sin embargo, los repartos fueron más igualitarios que los que predice el modelo, y con regla abierta hubo más demoras.

#### Reglas implementadas

1. En cada votación se sortea quién propone, de forma reproducible con la semilla del experimento.
2. La propuesta reparte exactamente el presupuesto vigente en montos enteros. Todos votan y se aprueba con más de la mitad de los votos.
3. Si se rechaza, el presupuesto se multiplica por δ (1 por defecto, sin reducción).
4. Para acotar la sesión hay un máximo de votaciones: si ninguna se aprueba, todos reciben cero. El modelo original tiene horizonte infinito; el equilibrio estacionario se usa como referencia.
5. Esta versión implementa la regla cerrada; la regla abierta con enmiendas queda para una versión posterior.

#### Variantes disponibles

Tamaño del comité, presupuesto, fracción conservada tras cada rechazo y número máximo de votaciones.

#### Agentes programados

Equilibrio estacionario, igualitario, coalición mínima exigente y aleatorio.

#### Variables registradas

`passed_stage`, `share`, `was_proposer`, `proposer_share_pct`, `coalition`, `mwc`, `yes_votes`, `group_size`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Porcentaje de repartos aprobados en la primera votación, frecuencia de coaliciones mínimas ganadoras, parte media de quien propone y tamaño de las coaliciones.

#### Preguntas para la discusión en clase

- ¿A quiénes incluyó en su propuesta y por qué?
- ¿Votó en contra de alguna propuesta que le daba algo? ¿Por qué?
- ¿Qué se parece a esto en la aprobación de presupuestos públicos?

#### Referencias

Baron, D. P., & Ferejohn, J. A. (1989). Bargaining in legislatures. *American Political Science Review, 83*(4), 1181–1206. https://doi.org/10.2307/1961664

Fréchette, G. R., Kagel, J. H., & Lehrer, S. F. (2003). Bargaining in legislatures: An experimental investigation of open versus closed amendment rules. *American Political Science Review, 97*(2), 221–232. https://doi.org/10.1017/S0003055403000637

#### Uso como Distribución de Presupuesto y de Recursos Públicos (F-110 y G-118)

Este juego cubre también los ítems F-110 y G-118. El modelo de Baron y Ferejohn (1989) se formuló precisamente para la política distributiva: un cuerpo colegiado reparte un presupuesto fijo mediante propuestas y votaciones por mayoría. En clase puede presentarse como un comité que reparte el presupuesto entre áreas de una empresa (F-110) o como un concejo que asigna fondos públicos entre distritos (G-118); las reglas y las predicciones son las mismas.

---

## B. Mercados, competencia y subastas

<a id="j21"></a>

### B-21 · Subasta Inglesa (reloj ascendente)

*Experimento clásico documentado* · módulo `auction_clock` · clave `auction_english`

> El precio sube automáticamente y cada postor decide cuándo retirarse. Gana quien queda último y paga el precio al que se retiró el penúltimo. Permanecer hasta el propio valor es la estrategia dominante.

| Campo | Contenido |
| --- | --- |
| Nombre | Subasta Inglesa con reloj ascendente (*English Clock Auction*) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F8. Subastas y mercados por eventos |
| Participantes | 2 a 8 postores por subasta (4 por defecto) |
| Modalidades | Entre participantes (se completan subastas con agentes) |
| Duración estimada | 10 a 20 minutos para 5 a 8 rondas |
| Complejidad | 3 de 4 |
| Tipo de interacción | En tiempo real, por eventos |

#### Descripción

Un reloj eleva el precio de forma automática. Todos empiezan como compradores activos y cada uno pulsa «Me retiro» cuando ya no está dispuesto a pagar el precio vigente. Cuando queda una sola persona, el reloj se detiene: esa persona gana y paga el precio al que se retiró el penúltimo. Es la versión de reloj, o de «botón japonés», de la subasta inglesa oral.

#### Objetivos de aprendizaje

- Reconocer la estrategia dominante de permanecer activo hasta que el precio alcanza el propio valor.
- Comparar la subasta inglesa con la de segundo precio, que es estratégicamente equivalente.
- Observar cómo la información sobre los retiros de los demás afecta la conducta.

#### Fundamento teórico

Con valores privados, retirarse exactamente cuando el precio llega al propio valor es una estrategia dominante; por eso gana quien tiene el valor más alto y paga, aproximadamente, el segundo valor más alto, el mismo resultado esperado que la subasta de Vickrey (Vickrey, 1961). En el laboratorio, la subasta inglesa produce precios y asignaciones muy cercanos a esa predicción, a diferencia de la de segundo precio en sobre cerrado (Coppinger et al., 1980; Kagel et al., 1987). La transparencia del reloj hace evidente la estrategia dominante.

#### Reglas implementadas

1. Valores privados uniformes, reproducibles con la semilla.
2. Tras unos segundos de preparación, el precio sube un paso fijo en cada intervalo del reloj, desde el valor mínimo hasta el máximo.
3. El precio de cada retiro lo calcula el servidor con la hora de recepción; con conexiones lentas puede diferir en un paso del que se vio en pantalla.
4. Cuando queda un solo postor, gana y paga el precio del último retiro. Si los últimos se retiran en el mismo instante, se sortea entre ellos. Si el precio llega al máximo con varios activos, se sortea entre ellos y se paga el máximo.
5. Los agentes fijan al inicio el precio al que se retirarán; el motor los activa en ese instante.

#### Variantes disponibles

Número de postores, rango de valores, tamaño del paso, segundos por paso, visibilidad del número de postores activos y saldo inicial. Comparte módulo con la subasta holandesa.

#### Agentes programados

Equilibrio (se retira en su valor), impaciente (permanece hasta 1,1 × valor), cauteloso (se retira al 80 % de su valor) y aleatorio.

#### Variables registradas

`format`, `n_bidders`, `value`, `clock_price`, `acted_after_s`, `won`, `price`, `sold`, `efficient`, `eq_price`, `payoff`, `round`.

#### Indicadores de resultados

Precio medio frente al precio de equilibrio (segundo valor más alto), eficiencia, diagrama de precio de retiro según el valor y evolución del precio por ronda.

#### Preguntas para la discusión en clase

- ¿Se retiró antes, en o después de su valor? ¿Por qué?
- ¿Por qué esta subasta y la de segundo precio deberían dar el mismo resultado? ¿Lo dieron?
- ¿Qué cambia cuando se ve cuántos postores siguen activos?

#### Referencias

Coppinger, V. M., Smith, V. L., & Titus, J. A. (1980). Incentives and behavior in English, Dutch and sealed-bid auctions. *Economic Inquiry, 18*(1), 1–22. https://doi.org/10.1111/j.1465-7295.1980.tb00556.x

Kagel, J. H., Harstad, R. M., & Levin, D. (1987). Information impact and allocation rules in auctions with affiliated private values: A laboratory study. *Econometrica, 55*(6), 1275–1304. https://doi.org/10.2307/1913557

Vickrey, W. (1961). Counterspeculation, auctions, and competitive sealed tenders. *The Journal of Finance, 16*(1), 8–37. https://doi.org/10.1111/j.1540-6261.1961.tb02789.x

<a id="j22"></a>

### B-22 · Subasta Holandesa (reloj descendente)

*Experimento clásico documentado* · módulo `auction_clock` · clave `auction_dutch`

> El precio baja automáticamente y el primero que acepta compra a ese precio. Es estratégicamente equivalente a la subasta de primer precio, pero en el laboratorio suele recaudar menos.

| Campo | Contenido |
| --- | --- |
| Nombre | Subasta Holandesa con reloj descendente (*Dutch Clock Auction*) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F8. Subastas y mercados por eventos |
| Participantes | 2 a 8 postores por subasta (4 por defecto) |
| Modalidades | Entre participantes (se completan subastas con agentes) |
| Duración estimada | 10 a 20 minutos para 5 a 8 rondas |
| Complejidad | 3 de 4 |
| Tipo de interacción | En tiempo real, por eventos |

#### Descripción

Un reloj baja el precio de forma automática desde un valor alto. La primera persona que pulsa «Compro» se lleva el objeto al precio que marca el reloj en ese momento. Esperar permite comprar más barato, pero aumenta el riesgo de que otro compre antes. Es el mecanismo de las subastas de flores de los Países Bajos.

#### Objetivos de aprendizaje

- Relacionar la subasta holandesa con la de primer precio, con la que es estratégicamente equivalente.
- Comparar el precio observado con el de equilibrio y con el de la subasta de primer precio.
- Discutir el papel de la impaciencia, la tensión y la presión del tiempo en las decisiones de compra.

#### Fundamento teórico

En la subasta holandesa, decidir a qué precio comprar equivale a escribir una oferta en sobre cerrado, de modo que la teoría predice los mismos precios que en la subasta de primer precio (Vickrey, 1961). Los experimentos no confirman esa equivalencia: Coppinger et al. (1980) y Cox et al. (1982) encontraron precios más bajos en la holandesa que en la de primer precio, y Cox et al. (1982) discutieron modelos en los que la espera tiene una utilidad o un costo propios.

#### Reglas implementadas

1. Valores privados uniformes, reproducibles con la semilla.
2. Tras unos segundos de preparación, el precio baja un paso fijo en cada intervalo del reloj, desde el valor máximo hasta el mínimo.
3. Compra quien acepta primero, al precio calculado por el servidor en el momento de recibir la decisión. Los empates exactos se sortean.
4. Si el reloj llega al mínimo sin compradores, el objeto no se vende y nadie gana ni pierde.
5. Los agentes fijan al inicio el precio al que comprarán; el motor los activa en ese instante.

#### Variantes disponibles

Número de postores, rango de valores, tamaño del paso, segundos por paso y saldo inicial. Comparte módulo con la subasta inglesa.

#### Agentes programados

Equilibrio (compra en mín + (N − 1)/N × (valor − mín)), impaciente (0,95 × valor), cauteloso (espera hasta el 60 % de su valor) y aleatorio.

#### Variables registradas

`format`, `n_bidders`, `value`, `clock_price`, `acted_after_s`, `won`, `price`, `sold`, `efficient`, `eq_price`, `payoff`, `round`.

#### Indicadores de resultados

Precio medio frente al de equilibrio, porcentaje de objetos vendidos, eficiencia, segundos hasta la compra, diagrama de precio de compra según el valor del ganador y evolución del precio por ronda.

#### Preguntas para la discusión en clase

- ¿Qué sintió mientras el precio bajaba? ¿Compró antes de lo planeado?
- ¿Por qué la teoría dice que esta subasta equivale a la de primer precio?
- Si fuera el vendedor, ¿preferiría la subasta holandesa o la de primer precio?

#### Referencias

Coppinger, V. M., Smith, V. L., & Titus, J. A. (1980). Incentives and behavior in English, Dutch and sealed-bid auctions. *Economic Inquiry, 18*(1), 1–22. https://doi.org/10.1111/j.1465-7295.1980.tb00556.x

Cox, J. C., Roberson, B., & Smith, V. L. (1982). Theory and behavior of single object auctions. En V. L. Smith (Ed.), *Research in experimental economics* (Vol. 2, pp. 1–43). JAI Press.

Vickrey, W. (1961). Counterspeculation, auctions, and competitive sealed tenders. *The Journal of Finance, 16*(1), 8–37. https://doi.org/10.1111/j.1540-6261.1961.tb02789.x

<a id="j23"></a>

### B-23 · Subasta de Primer Precio (sobre cerrado)

*Experimento clásico documentado* · módulo `auction_sealed` · clave `auction_first_price` · también cubre B-25

> Cada postor conoce solo el valor privado que el objeto tiene para él y entrega una oferta secreta. Gana la oferta más alta y paga lo que ofreció. Permite estudiar el ajuste de la oferta por debajo del valor y la sobreoferta respecto del equilibrio.

| Campo | Contenido |
| --- | --- |
| Nombre | Subasta de Primer Precio en sobre cerrado (*First-Price Sealed-Bid Auction*) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F8. Subastas y mercados por eventos |
| Participantes | 2 a 10 postores por subasta (4 por defecto) |
| Modalidades | Entre participantes (se completan subastas con agentes) |
| Duración estimada | 10 a 20 minutos para 5 a 10 rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea y grupal |

#### Descripción

Cada postor conoce solo lo que el objeto vale para él (su valor privado) y entrega una oferta secreta. Gana la oferta más alta y el ganador paga exactamente lo que ofreció. Para obtener ganancia hay que ofrecer menos que el propio valor, pero cuanto más se rebaja la oferta, menos probable es ganar. El juego obliga a resolver ese equilibrio entre margen y probabilidad.

#### Objetivos de aprendizaje

- Comprender el concepto de valor privado y el ajuste de la oferta por debajo del valor (*bid shading*).
- Calcular la oferta de equilibrio con neutralidad al riesgo y compararla con la conducta observada.
- Discutir por qué en el laboratorio se ofrece, en promedio, más que el equilibrio y cómo se relaciona esto con la aversión al riesgo.

#### Fundamento teórico

Vickrey (1961) analizó las subastas con valores privados independientes. Con N postores neutrales al riesgo y valores uniformes en [mín, máx], la oferta de equilibrio simétrico es mín + (N − 1)/N × (valor − mín): con cuatro postores, cada uno ofrece tres cuartas partes de la distancia entre el mínimo y su valor. Los estudios de laboratorio encuentran ofertas sistemáticamente superiores a esa predicción (Coppinger et al., 1980; Cox et al., 1982). Cox et al. (1982) propusieron que la aversión al riesgo explica buena parte de esa sobreoferta, aunque la interpretación sigue en discusión (Kagel, 1995).

#### Reglas implementadas

1. Cada postor recibe un valor entero sorteado de manera uniforme entre el mínimo y el máximo configurados; los valores son reproducibles con la semilla del experimento.
2. Los postores entregan una oferta entera entre 0 y el valor máximo, al mismo tiempo.
3. Gana la oferta más alta; si hay empate, se sortea el ganador entre los empatados.
4. El ganador recibe saldo + valor − su oferta; los demás reciben el saldo.

#### Variantes disponibles

Número de postores, rango de valores, saldo inicial por ronda (para cubrir pérdidas) e información posterior (solo precio o todas las ofertas). La misma ficha técnica comparte módulo con la subasta de segundo precio. La subasta de oferta sellada del catálogo (n.º 25) corresponde a este mismo mecanismo.

#### Agentes programados

Equilibrio con neutralidad al riesgo, ofrece su valor, sobreoferta (0,85 × valor) y aleatorio.

#### Variables registradas

`format`, `n_bidders`, `value`, `bid`, `bid_value_ratio`, `eq_bid`, `won`, `price`, `efficient`, `revenue`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Cociente oferta/valor, porcentaje de ofertas superiores al valor, eficiencia de la asignación, ingreso medio del subastador, diagrama de dispersión oferta-valor con la recta de equilibrio y evolución por ronda.

#### Preguntas para la discusión en clase

- ¿Cómo decidió cuánto rebajar su oferta?
- ¿Por qué el equilibrio depende del número de competidores?
- ¿Qué subastas reales funcionan con esta regla (licitaciones públicas, compras de bienes raíces)?

#### Referencias

Coppinger, V. M., Smith, V. L., & Titus, J. A. (1980). Incentives and behavior in English, Dutch and sealed-bid auctions. *Economic Inquiry, 18*(1), 1–22. https://doi.org/10.1111/j.1465-7295.1980.tb00556.x

Cox, J. C., Roberson, B., & Smith, V. L. (1982). Theory and behavior of single object auctions. En V. L. Smith (Ed.), *Research in experimental economics* (Vol. 2, pp. 1–43). JAI Press.

Kagel, J. H. (1995). Auctions: A survey of experimental research. En J. H. Kagel & A. E. Roth (Eds.), *The handbook of experimental economics* (pp. 501–585). Princeton University Press.

Vickrey, W. (1961). Counterspeculation, auctions, and competitive sealed tenders. *The Journal of Finance, 16*(1), 8–37. https://doi.org/10.1111/j.1540-6261.1961.tb02789.x

<a id="j24"></a>

### B-24 · Subasta de Segundo Precio (Vickrey)

*Experimento clásico documentado* · módulo `auction_sealed` · clave `auction_second_price`

> Gana la oferta secreta más alta, pero paga la segunda oferta más alta. Ofrecer el propio valor es una estrategia dominante; el juego muestra con qué frecuencia las personas la descubren y cuánto se desvían de ella.

| Campo | Contenido |
| --- | --- |
| Nombre | Subasta de Segundo Precio, o de Vickrey (*Second-Price Sealed-Bid Auction*) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F8. Subastas y mercados por eventos |
| Participantes | 2 a 10 postores por subasta (4 por defecto) |
| Modalidades | Entre participantes (se completan subastas con agentes) |
| Duración estimada | 10 a 20 minutos para 5 a 10 rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea y grupal |

#### Descripción

Como en la subasta de primer precio, cada postor conoce su valor privado y entrega una oferta secreta. La diferencia es que el ganador paga la segunda oferta más alta, no la suya. Con esta regla, ofrecer exactamente el propio valor es una estrategia dominante: conviene sin importar lo que hagan los demás.

#### Objetivos de aprendizaje

- Identificar una estrategia dominante y entender por qué no depende de las creencias sobre los rivales.
- Comparar el comportamiento observado con la predicción teórica y discutir la sobreoferta persistente.
- Vincular el mecanismo con la revelación veraz de preferencias y con su uso en publicidad digital y en investigación de mercados.

#### Fundamento teórico

Vickrey (1961) mostró que, con valores privados, la subasta de segundo precio induce a revelar el valor verdadero: ofrecer más puede hacer ganar a un precio superior al valor, y ofrecer menos puede hacer perder una subasta que convenía ganar, sin cambiar nunca el precio pagado. En el laboratorio, sin embargo, una proporción importante ofrece más que su valor y esa conducta persiste con la experiencia (Kagel et al., 1987). La subasta inglesa es estratégicamente equivalente y, con ella, la conducta se acerca mucho más a la predicción (Coppinger et al., 1980), lo que sugiere que la transparencia del mecanismo importa.

#### Reglas implementadas

1. Valores enteros uniformes entre el mínimo y el máximo, reproducibles con la semilla.
2. Ofertas enteras entre 0 y el valor máximo, simultáneas y secretas.
3. Gana la oferta más alta (empates por sorteo) y paga la segunda oferta más alta.
4. Ganancia del ganador = saldo + valor − precio; puede ser negativa si ofreció más que su valor y la segunda oferta también lo supera.

#### Variantes disponibles

Número de postores, rango de valores, saldo inicial e información posterior. Comparte módulo con la subasta de primer precio.

#### Agentes programados

Equilibrio (ofrece su valor), ofrece su valor, sobreoferta (1,1 × valor) y aleatorio.

#### Variables registradas

`format`, `n_bidders`, `value`, `bid`, `bid_value_ratio`, `eq_bid`, `won`, `price`, `efficient`, `revenue`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Porcentaje que ofrece su valor, porcentaje de sobreofertas, cociente oferta/valor, eficiencia, ingreso medio y diagrama oferta-valor con la recta «oferta = valor».

#### Preguntas para la discusión en clase

- ¿Ofreció su valor? ¿Por qué sí o por qué no?
- ¿En qué casos ofrecer más que el valor le habría hecho perder?
- ¿Por qué las plataformas de publicidad en línea usaron durante años variantes de esta regla?

#### Referencias

Coppinger, V. M., Smith, V. L., & Titus, J. A. (1980). Incentives and behavior in English, Dutch and sealed-bid auctions. *Economic Inquiry, 18*(1), 1–22. https://doi.org/10.1111/j.1465-7295.1980.tb00556.x

Kagel, J. H., Harstad, R. M., & Levin, D. (1987). Information impact and allocation rules in auctions with affiliated private values: A laboratory study. *Econometrica, 55*(6), 1275–1304. https://doi.org/10.2307/1913557

Vickrey, W. (1961). Counterspeculation, auctions, and competitive sealed tenders. *The Journal of Finance, 16*(1), 8–37. https://doi.org/10.1111/j.1540-6261.1961.tb02789.x

<a id="j26"></a>

### B-26 · Doble Subasta Continua (oferta y demanda)

*Experimento clásico documentado* · módulo `double_auction` · clave `double_auction` · también cubre B-39

> Compradores y vendedores con valores y costos privados publican ofertas de compra y de venta en un mercado abierto. Aun con pocos participantes y sin conocer la oferta ni la demanda, los precios suelen converger al equilibrio competitivo (Smith, 1962).

| Campo | Contenido |
| --- | --- |
| Nombre | Doble Subasta Continua: oferta y demanda (*Continuous Double Auction*) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F8. Subastas y mercados por eventos |
| Participantes | De 2 a toda la sala en un mercado; los roles se alternan entre comprador y vendedor |
| Modalidades | Entre participantes (se completan mercados con operadores programados) |
| Duración estimada | 20 a 40 minutos para 3 a 5 períodos |
| Complejidad | 4 de 4 |
| Tipo de interacción | En tiempo real, por eventos, con libro de órdenes |

#### Descripción

Compradores y vendedores negocian en un mercado abierto. Cada comprador conoce el valor que tienen para él sus unidades; cada vendedor, el costo de las suyas. Durante un período de tiempo, todos pueden publicar ofertas de compra y de venta, y cualquiera puede aceptar la mejor oferta del otro lado. Nadie conoce la oferta ni la demanda del mercado; aun así, los precios suelen acercarse con rapidez al equilibrio competitivo.

#### Objetivos de aprendizaje

- Construir las curvas de oferta y demanda a partir de valores y costos individuales.
- Observar la convergencia de precios y cantidades hacia el equilibrio competitivo con información privada y dispersa.
- Medir la eficiencia del mercado (excedente obtenido sobre el excedente máximo) y discutir de dónde provienen las pérdidas de eficiencia.

#### Fundamento teórico

Smith (1962) mostró en el laboratorio que una doble subasta oral con pocos participantes, que solo conocen sus propios valores o costos, converge hacia el precio y la cantidad de equilibrio competitivo, con una eficiencia cercana al máximo. Gode y Sunder (1993) encontraron que incluso operadores programados que proponen precios al azar, con la única restricción de no operar con pérdida, alcanzan eficiencias muy altas, lo que atribuye buena parte del resultado a las reglas del mercado y no solo a la racionalidad individual. Smith (1962) propuso el coeficiente α, la raíz del error cuadrático medio de los precios respecto del equilibrio expresada como porcentaje del precio de equilibrio, para medir la convergencia.

#### Reglas implementadas

1. Cada comprador tiene entre 1 y 3 unidades con valores decrecientes; cada vendedor, unidades con costos crecientes. Se sortean de manera uniforme en los rangos configurados y son reproducibles con la semilla; pueden mantenerse o renovarse en cada período.
2. Regla de mejora: una nueva oferta de compra debe superar la mejor vigente y una nueva oferta de venta debe ser menor que la mejor vigente.
3. Aceptar la mejor oferta del otro lado, o publicar una que la iguale o la cruce, cierra una operación a ese precio. Tras cada operación se borran las ofertas vigentes.
4. Opcionalmente se impiden las operaciones con pérdida (comprar por encima del valor o vender por debajo del costo de la unidad siguiente).
5. Ganancia: comprador, valor − precio; vendedor, precio − costo. Las unidades no intercambiadas no generan ganancia ni pérdida.
6. El período termina al vencer el tiempo o cuando ya no quedan compradores y vendedores con unidades. Los operadores programados intervienen de a uno, a intervalos configurables, para no saturar el mercado.
7. Cada oferta y aceptación queda registrada con su hora, de modo que el libro de órdenes completo puede reconstruirse.

#### Variantes disponibles

Tamaño del mercado (o toda la sala), unidades por persona, rangos de valores y costos, duración del período, renovación de valores por período, restricción de pérdidas y ritmo de los operadores programados.

#### Agentes programados

Inteligencia cero con restricción presupuestaria (Gode y Sunder, 1993), margen moderado (10 %) y negociador duro (25 %).

#### Variables registradas

`units`, `unit_values`, `units_traded`, `my_mean_price`, `n_orders`, `market_trades`, `market_mean_price`, `market_prices`, `eq_price_low`, `eq_price_high`, `eq_quantity`, `efficiency`, `smith_alpha`, `payoff`, `round`, además del registro completo de órdenes en la tabla de decisiones.

#### Indicadores de resultados

Eficiencia, precio medio frente al rango de equilibrio, operaciones frente a la cantidad de equilibrio, coeficiente α, curvas de oferta y demanda inducidas, secuencia de precios por período y eficiencia por período.

#### Preguntas para la discusión en clase

- ¿Sabía usted cuál era el precio «correcto»? ¿Cómo lo fue descubriendo?
- ¿Por qué los precios se concentran cerca del cruce de oferta y demanda si nadie conoce esas curvas?
- ¿Qué unidades no se intercambiaron y por qué? ¿Qué pérdida de eficiencia produjo eso?

#### Referencias

Gode, D. K., & Sunder, S. (1993). Allocative efficiency of markets with zero-intelligence traders: Market as a partial substitute for individual rationality. *Journal of Political Economy, 101*(1), 119–137. https://doi.org/10.1086/261868

Smith, V. L. (1962). An experimental study of competitive market behavior. *Journal of Political Economy, 70*(2), 111–137. https://doi.org/10.1086/258609

<a id="j27"></a>

### B-27 · Juego de Entrada al Mercado

*Experimento clásico documentado* · módulo `market_entry` · clave `market_entry`

> Cada participante decide si entra a un mercado con capacidad limitada o se queda fuera con un pago seguro. Entrar conviene solo si entran pocos. Sin comunicarse, los grupos suelen acercarse a la capacidad del mercado, un resultado que Kahneman llamó «magia».

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Entrada al Mercado (*Market Entry Game*) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F9. Competencia oligopólica multirronda |
| Participantes | De 3 a toda la sala en un mismo grupo |
| Modalidades | Entre participantes (se completan grupos con agentes) |
| Duración estimada | 10 a 20 minutos para 10 a 20 rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea y grupal, repetida |

#### Descripción

Cada participante decide si entra a un mercado que solo puede sostener a un número limitado de empresas o si se queda fuera con un pago seguro. Entrar es rentable si entran pocos y pierde dinero si entran muchos. Nadie puede comunicarse; cada uno debe anticipar lo que harán los demás.

#### Objetivos de aprendizaje

- Analizar un problema de coordinación sin comunicación con muchos equilibrios en estrategias puras.
- Comparar el número de entrantes con la capacidad del mercado, ronda a ronda.
- Discutir el exceso de entrada, el exceso de confianza y la creación de empresas.

#### Fundamento teórico

Kahneman (1988) observó que, en un juego de este tipo, el número de entrantes seguía de cerca la capacidad anunciada, aunque los participantes no podían comunicarse, y describió el resultado como algo que, para un psicólogo, parecía «magia». Rapoport et al. (1998) estudiaron grupos de 20 personas con capacidades sorteadas en cada ronda y encontraron que el comportamiento agregado se ajusta muy bien al equilibrio, pese a grandes diferencias individuales. Camerer y Lovallo (1999) mostraron que, cuando el pago depende de la habilidad propia, el exceso de confianza produce entrada excesiva. Con pago seguro k y pago por entrar k + r(c − m), en equilibrio entran alrededor de c jugadores; en el equilibrio simétrico mixto cada uno entra con probabilidad (c − 1)/(N − 1).

#### Reglas implementadas

1. Antes de decidir se anuncia la capacidad c, fija o sorteada entre 1 y N − 1 en cada ronda.
2. Cada participante elige en secreto entrar o quedarse fuera.
3. Quedarse fuera paga k; entrar paga k + r × (c − m), donde m es el número de entrantes.
4. Al final de la ronda se informa el número de entrantes, sin identificarlos.

#### Variantes disponibles

Tamaño del grupo (o toda la sala), capacidad fija o sorteada, pago seguro k y sensibilidad r.

#### Agentes programados

Equilibrio mixto, umbral (entra si la capacidad supera la mitad del grupo), siempre entra y aleatorio.

#### Variables registradas

`group_n`, `capacity`, `entered`, `entrants`, `excess_entry`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Porcentaje que entra, exceso medio de entrada, correlación entre capacidad y entrantes, diagrama de entrantes según la capacidad con la recta m = c y evolución por ronda.

#### Preguntas para la discusión en clase

- ¿Cómo decidió entrar o no sin saber qué harían los demás?
- ¿Por qué el grupo se acerca a la capacidad aunque las personas decidan de maneras muy distintas?
- ¿Qué relación tiene este juego con la apertura de negocios en un mismo rubro?

#### Referencias

Camerer, C., & Lovallo, D. (1999). Overconfidence and excess entry: An experimental approach. *American Economic Review, 89*(1), 306–318. https://doi.org/10.1257/aer.89.1.306

Kahneman, D. (1988). Experimental economics: A psychological perspective. En R. Tietz, W. Albers & R. Selten (Eds.), *Bounded rational behavior in experimental games and markets* (pp. 11–18). Springer. https://doi.org/10.1007/978-3-642-48356-1_2

Rapoport, A., Seale, D. A., Erev, I., & Sundali, J. A. (1998). Equilibrium play in large group market entry games. *Management Science, 44*(1), 119–141. https://doi.org/10.1287/mnsc.44.1.119

<a id="j28"></a>

### B-28 · Competencia de Precios (Bertrand)

*Experimento clásico documentado* · módulo `bertrand` · clave `price_competition`

> Varias empresas venden un producto idéntico y fijan su precio al mismo tiempo; los consumidores compran a la más barata. La teoría predice precios iguales al costo incluso con dos empresas; el juego muestra cuánto se aleja la conducta real de esa predicción según el número de competidores.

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

#### Descripción

Varias empresas venden un producto idéntico y fijan su precio al mismo tiempo. Los consumidores compran solo a la empresa más barata; si varias empatan, se reparten las ventas. Cada empresa quisiera cobrar caro, pero siempre puede robar todo el mercado bajando un poco el precio.

#### Objetivos de aprendizaje

- Comprender el modelo de Bertrand y su predicción de precios iguales al costo incluso con dos empresas.
- Contrastar esa predicción, conocida como paradoja de Bertrand, con la conducta observada.
- Analizar cómo cambian los precios con el número de competidores y con la repetición.

#### Fundamento teórico

Bertrand (1883) criticó el modelo de Cournot proponiendo que las empresas compiten en precios: con productos homogéneos, cualquier precio por encima del costo invita a ser rebajado, y el único equilibrio de Nash es fijar el menor precio sin pérdida. Dufwenberg y Gneezy (2000) pusieron a prueba un juego con esta estructura: con dos competidores los precios quedaron lejos del equilibrio, mientras que con tres o cuatro se acercaron a él después de algunas rondas de aprendizaje.

#### Reglas implementadas

1. Cada empresa fija un precio entero entre el mínimo y el máximo permitidos.
2. Los consumidores compran D unidades a la empresa con el menor precio; en caso de empate, las unidades se reparten en partes iguales.
3. Ganancia = (precio − costo unitario) × unidades vendidas.
4. Al final de cada ronda se informa el precio ganador o todos los precios del mercado, sin identificar a las empresas.

#### Variantes disponibles

Número de empresas, costo unitario, rango de precios, unidades demandadas, información posterior y emparejamiento entre rondas.

#### Agentes programados

Equilibrio de Nash, colusorio (precio máximo), socava al rival (un paso menos que el precio ganador anterior) y aleatorio.

#### Variables registradas

`n_firms`, `price`, `market_price`, `won`, `share`, `nash_price`, `monopoly_price`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Precio medio fijado, precio ganador medio, referencias de Nash y de monopolio, porcentaje de empates, evolución por ronda y precio ganador según el número de empresas.

#### Preguntas para la discusión en clase

- ¿Intentó coordinar tácitamente un precio alto? ¿Funcionó?
- ¿Por qué con más empresas el precio baja más rápido?
- ¿Qué características de los mercados reales (diferenciación, capacidad limitada, costos de búsqueda) debilitan la paradoja?

#### Referencias

Bertrand, J. (1883). [Reseña de los libros *Théorie mathématique de la richesse sociale*, de L. Walras, y *Recherches sur les principes mathématiques de la théorie des richesses*, de A. Cournot]. *Journal des Savants, 67*, 499–508.

Dufwenberg, M., & Gneezy, U. (2000). Price competition and market concentration: An experimental study. *International Journal of Industrial Organization, 18*(1), 7–22. https://doi.org/10.1016/S0167-7187(99)00031-4

<a id="j29"></a>

### B-29 · Competencia de Cantidades (Cournot)

*Experimento clásico documentado* · módulo `oligopoly` · clave `cournot_competition`

> Cada empresa elige cuánto producir; el precio de mercado baja cuanto más se produce en total. Permite comparar el equilibrio de Cournot con la colusión y con la competencia perfecta, y ver cómo cambia la rivalidad con el número de empresas.

| Campo | Contenido |
| --- | --- |
| Nombre | Competencia de Cantidades (*Cournot Competition*) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F9. Competencia oligopólica multirronda |
| Participantes | 2 a 6 empresas por mercado |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 15 a 30 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, repetida |

#### Descripción

Cada participante dirige una empresa que vende un producto homogéneo. En cada ronda las empresas eligen a la vez cuánto producir, y el precio de mercado cae con la producción total. A cada empresa le conviene producir más de lo que maximizaría la ganancia conjunta, pero menos de lo que produciría un mercado competitivo. El juego permite observar dónde se ubican realmente los grupos entre la colusión, el equilibrio de Cournot y la competencia perfecta, y cómo cambia ese resultado con el número de rivales.

#### Objetivos de aprendizaje

- Calcular la función de mejor respuesta y el equilibrio de Cournot con demanda lineal.
- Comparar la cantidad de equilibrio con la colusiva y con la competitiva.
- Discutir por qué la colusión tácita es más difícil cuando hay más empresas.

#### Fundamento teórico

El modelo de Cournot (1838) supone empresas que eligen cantidades y toman como dada la producción de sus rivales. Con demanda P = a − bQ y costo unitario c, la cantidad de equilibrio de cada una de las n empresas es (a − c) / (b(n + 1)). Huck, Normann y Oechssler (2004) usaron precisamente p = max(100 − Q, 0) y C(q) = q, y estudiaron mercados de dos a cinco empresas. Encontraron cierta colusión en los duopolios, resultados cercanos al equilibrio con tres empresas y ningún mercado colusivo con cuatro o cinco. De ahí el título de su artículo: «dos son pocos y cuatro son muchos».

#### Reglas implementadas

1. Cada empresa elige una cantidad entre 0 y la producción máxima configurada (con un decimal).
2. El precio es P = max(0, a − b·Q), donde Q es la producción total del mercado.
3. Ganancia de cada empresa: (P − c) × su cantidad. Puede ser negativa si el precio cae por debajo del costo.
4. Al final de la ronda se informa la producción total, el precio y, si se configura, la cantidad de cada empresa.
5. Los valores por defecto (a = 100, b = 1, c = 1) reproducen el diseño de Huck et al. (2004): equilibrio de 33 unidades por empresa en duopolio y 19,8 con cuatro empresas.

#### Variantes disponibles

Número de empresas, parámetros de la demanda y del costo, producción máxima e información al final de cada ronda. El mismo módulo ofrece la versión con líder (Stackelberg) y la de productos diferenciados.

#### Agentes programados

Equilibrio (elige siempre la cantidad de Cournot), mejor respuesta a la ronda anterior, colusivo (la mitad de la cantidad de monopolio dividida entre las empresas) e imitador (copia a la empresa que más ganó).

#### Variables registradas

`choice`, `market_total`, `market_price`, `sales`, `nash_choice`, `collusive_choice`, `group_size`, `is_leader`, `is_price`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Cantidad media por ronda frente al equilibrio y a la colusión, ganancia media y producción total del mercado.

#### Preguntas para la discusión en clase

- ¿Por qué no se sostiene la cantidad colusiva aunque todas las empresas ganarían más con ella?
- ¿Qué cambia cuando el mercado pasa de dos a cuatro empresas?
- ¿Qué información adicional facilitaría o dificultaría la colusión?

#### Referencias

Cournot, A. A. (1838). *Recherches sur les principes mathématiques de la théorie des richesses*. Hachette.

Huck, S., Normann, H.-T., & Oechssler, J. (2004). Two are few and four are many: Number effects in experimental oligopolies. *Journal of Economic Behavior & Organization, 53*(4), 435–446. https://doi.org/10.1016/j.jebo.2002.10.002

<a id="j30"></a>

### B-30 · Competencia con Liderazgo (Stackelberg)

*Experimento clásico documentado* · módulo `oligopoly` · clave `stackelberg_leadership`

> Una empresa líder decide primero cuánto producir y las seguidoras deciden después de verla. La teoría predice una ventaja para quien mueve primero y una producción total mayor que en Cournot.

| Campo | Contenido |
| --- | --- |
| Nombre | Competencia con Liderazgo (*Stackelberg Leadership*) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F9. Competencia oligopólica multirronda |
| Participantes | 2 a 6 empresas por mercado (una líder) |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 15 a 30 minutos |
| Complejidad | 3 de 4 |
| Tipo de interacción | Secuencial (líder y luego seguidoras), repetida |

#### Descripción

Es el mercado de Cournot con un cambio en el orden de las decisiones: una empresa líder elige primero su producción y las seguidoras la observan antes de decidir. Mover primero permite comprometerse con una cantidad grande, a la que las seguidoras responden produciendo menos. La teoría predice una ventaja para la líder y una producción total mayor que en Cournot.

#### Objetivos de aprendizaje

- Resolver un juego secuencial por inducción hacia atrás.
- Explicar la ventaja de mover primero y el valor del compromiso.
- Contrastar la predicción con la conducta observada de las seguidoras.

#### Fundamento teórico

Von Stackelberg (1934) analizó el duopolio en el que una empresa anticipa la reacción de la otra. Con P = a − bQ y costo c, la líder produce (a − c) / (2b) y cada seguidora produce (a − c − b·qL) / (b(nF + 1)), donde nF es el número de seguidoras. Huck, Müller y Normann (2001) compararon duopolios de Stackelberg y de Cournot en el laboratorio. Con cualquier forma de emparejamiento, los mercados de Stackelberg produjeron más que los de Cournot y fueron, por tanto, más eficientes; con parejas al azar, la producción total superó incluso la del equilibrio perfecto en subjuegos. Las decisiones se apartaron considerablemente de ese equilibrio, y los autores vinculan esas desviaciones con la aversión de las seguidoras a la desigualdad desventajosa.

#### Reglas implementadas

1. La líder elige su cantidad; las seguidoras esperan.
2. Las seguidoras ven la cantidad de la líder y eligen a la vez la suya.
3. El precio y las ganancias se calculan como en Cournot: P = max(0, a − b·Q) y ganancia (P − c) × cantidad.
4. Con los valores por defecto y dos empresas, el equilibrio perfecto en subjuegos es 49,5 para la líder y 24,75 para la seguidora.
5. Los papeles se asignan al formar los mercados; con rondas repetidas pueden sortearse o alternarse según la configuración del motor.

#### Variantes disponibles

Número de seguidoras, demanda, costo, producción máxima e información al final de la ronda.

#### Agentes programados

Equilibrio (líder: cantidad de Stackelberg; seguidora: mejor respuesta exacta a la líder), mejor respuesta, colusivo e imitador.

#### Variables registradas

`choice`, `is_leader`, `market_total`, `market_price`, `sales`, `nash_choice`, `collusive_choice`, `group_size`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Cantidad media de la líder y de las seguidoras frente a sus equilibrios, colusión y ganancia media por ronda.

#### Preguntas para la discusión en clase

- ¿Por qué le conviene a la líder producir más que en Cournot?
- ¿Por qué una seguidora podría producir más de lo que le conviene cuando la líder se queda con la mayor parte del mercado?
- ¿Qué ejemplos de compromiso estratégico observa en mercados reales?

#### Referencias

Huck, S., Müller, W., & Normann, H.-T. (2001). Stackelberg beats Cournot: On collusion and efficiency in experimental markets. *The Economic Journal, 111*(474), 749–765.

von Stackelberg, H. (1934). *Marktform und Gleichgewicht*. Springer.

<a id="j31"></a>

### B-31 · Competencia Monopolística (precios con productos diferenciados)

*Simulación didáctica* · módulo `oligopoly` · clave `monopolistic_competition`

> Cada empresa fija el precio de un producto parecido pero no idéntico al de las demás: si cobra más, pierde parte de su clientela, pero no toda. Muestra el equilibrio de precios por encima del costo y el incentivo a coludir.

| Campo | Contenido |
| --- | --- |
| Nombre | Competencia Monopolística (precios con productos diferenciados) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Simulación didáctica inspirada en conceptos teóricos |
| Familia mecánica | F9. Competencia oligopólica multirronda |
| Participantes | 2 a 6 empresas por mercado |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 15 a 30 minutos |
| Complejidad | 3 de 4 |
| Tipo de interacción | Simultánea, repetida |

#### Descripción

Cada empresa vende una variante propia de un producto y fija su precio. Si sube el precio pierde clientes, pero no todos, porque su producto no es idéntico al de las demás. Si las rivales suben sus precios, parte de su clientela se pasa a ella. El juego muestra que, con productos diferenciados, el precio de equilibrio queda por encima del costo y que todas las empresas ganarían más si coludieran.

#### Objetivos de aprendizaje

- Relacionar la diferenciación de productos con el poder de mercado.
- Calcular el precio de equilibrio y el colusivo con una demanda lineal diferenciada.
- Discutir la diferencia entre competir en precios con productos idénticos y con productos diferenciados.

#### Fundamento teórico

Chamberlin (1933) propuso la competencia monopolística para describir mercados con muchos vendedores de productos parecidos pero no idénticos. La versión implementada usa una demanda lineal del tipo estudiado por Singh y Vives (1984): las ventas de la empresa i son q_i = max(0, α − β·p_i + γ·p̄), donde p̄ es el precio promedio de las demás y 0 ≤ γ < β. El equilibrio simétrico es p* = (α + βc) / (2β − γ) y el precio colusivo es p^m = (α + (β − γ)c) / (2(β − γ)). Con los valores por defecto (α = 60, β = 2, γ = 1, c = 10), el equilibrio es 26,67 y el precio colusivo 35.

Esta es una simulación didáctica: no reproduce el protocolo de un experimento publicado en particular, sino que traslada al aula un modelo teórico estándar. El modelo de Chamberlin con entrada libre (ganancia nula a largo plazo) no se implementa; el número de empresas es fijo.

#### Reglas implementadas

1. Cada empresa fija un precio entre 0 y el máximo configurado (que debe ser al menos el de equilibrio).
2. Sus ventas son α − β × su precio + γ × el precio promedio de las demás, nunca menores que cero.
3. Ganancia: (precio − costo) × ventas.
4. Al final de la ronda se informa el precio promedio del mercado, las ventas y, si se configura, el precio de cada empresa.

#### Variantes disponibles

Número de empresas, parámetros de la demanda (α, β, γ), costo, precio máximo e información posterior.

#### Agentes programados

Equilibrio, mejor respuesta al precio promedio de la ronda anterior, colusivo e imitador.

#### Variables registradas

`choice` (precio), `market_total` (precio promedio del mercado), `market_price`, `sales`, `nash_choice`, `collusive_choice`, `is_price`, `group_size`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Precio medio por ronda frente al equilibrio y a la colusión, ventas y ganancia media.

#### Preguntas para la discusión en clase

- ¿Qué pasaría con el precio si γ se acercara a β, es decir, si los productos fueran casi idénticos?
- ¿Por qué cuesta sostener el precio colusivo?
- ¿Qué estrategias de marketing buscan reducir γ?

#### Referencias

Chamberlin, E. H. (1933). *The theory of monopolistic competition*. Harvard University Press.

Singh, N., & Vives, X. (1984). Price and quantity competition in a differentiated duopoly. *The RAND Journal of Economics, 15*(4), 546–554.

<a id="j32"></a>

### B-32 · Mercado con Información Asimétrica y Certificación

*Simulación didáctica* · módulo `lemons` · clave `asymmetric_information_market`

> El mismo mercado de calidades ocultas, pero cada vendedor puede pagar una certificación que revela la calidad de su producto. Permite estudiar si la información verificable recupera la calidad y la eficiencia del mercado.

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

#### Descripción

Es el mercado de los limones con una herramienta adicional: cada vendedor puede pagar una certificación que hace visible la calidad de su oferta. La pregunta es si una fuente de información verificable, aunque tenga un costo, basta para que reaparezca la calidad media y el mercado recupere eficiencia.

#### Objetivos de aprendizaje

- Distinguir información verificable de afirmaciones que no se pueden comprobar.
- Calcular cuándo le conviene a un vendedor pagar la certificación.
- Discutir el papel de terceros certificadores, sellos de calidad y normas técnicas.

#### Fundamento teórico

La selección adversa (Akerlof, 1970) surge porque el comprador no puede verificar la calidad. Una certificación pagada por el vendedor elimina esa asimetría para la oferta certificada. Con los valores por defecto, certificar la calidad media cuesta 5, y el vendedor puede cobrar hasta 88 por una unidad que le cuesta 46: la certificación se paga con holgura. Sin certificación, el comprador debería suponer la calidad baja. El diseño del mercado sigue la versión de aula de Holt y Sherman (1999); la certificación es una extensión didáctica de RAM LAB y no reproduce un protocolo experimental publicado.

#### Reglas implementadas

1. Igual que el mercado de los limones (n.º 33), con calidad oculta salvo certificación.
2. Al publicar su oferta, el vendedor decide si la certifica. Si lo hace, paga el costo de certificación aunque no venda.
3. Los compradores ven el precio de todas las ofertas y la calidad solo de las certificadas, marcadas como tales.

#### Variantes disponibles

Costo de certificación, número de vendedores y compradores, unidades por vendedor, precio máximo y revelación posterior de la calidad. Puede compararse con el mercado n.º 33 con calidad oculta o visible.

#### Agentes programados

Racional (vendedor: calidad media certificada; comprador: supone calidad baja si no hay certificación), confiado y aleatorio.

#### Variables registradas

`is_seller`, `grade`, `price`, `certified`, `units_sold`, `bought`, `buy_order`, `info_hidden`, `mean_grade_offered`, `efficiency_pct`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Calidad media ofrecida, porcentaje de compras, eficiencia y, en la exportación, proporción de ofertas certificadas por calidad.

#### Preguntas para la discusión en clase

- ¿Qué calidades conviene certificar y cuáles no?
- ¿Qué pasaría si la certificación costara más que la diferencia entre el valor de la calidad media y el de la baja?
- ¿Quién debería pagar la certificación en un mercado real, y por qué?

#### Referencias

Akerlof, G. A. (1970). The market for «lemons»: Quality uncertainty and the market mechanism. *The Quarterly Journal of Economics, 84*(3), 488–500. https://doi.org/10.2307/1879431

Holt, C. A., & Sherman, R. (1999). Classroom games: A market for lemons. *Journal of Economic Perspectives, 13*(1), 205–214. https://doi.org/10.1257/jep.13.1.205

<a id="j33"></a>

### B-33 · Mercado de los Limones

*Experimento clásico documentado* · módulo `lemons` · clave `lemons_market` · también cubre B-35

> Los vendedores eligen la calidad y el precio de su producto; los compradores solo ven el precio. Muestra cómo la información oculta empuja el mercado hacia la calidad más baja (Akerlof, 1970), en la versión de aula de Holt y Sherman (1999).

| Campo | Contenido |
| --- | --- |
| Nombre | Mercado de los Limones (*Market for Lemons*) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado (versión de aula) |
| Familia mecánica | F8. Subastas y mercados por eventos |
| Participantes | 3 vendedores y 4 compradores por mercado (configurable) |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 20 a 35 minutos |
| Complejidad | 3 de 4 |
| Tipo de interacción | Secuencial (ofertas simultáneas y compras por turno), repetida |
| Cubre también | N.º 35, Juego de Selección Adversa |

#### Descripción

Los vendedores eligen la calidad de su producto (baja, media o alta) y su precio. Los compradores, en un orden sorteado, eligen a quién comprar. Si los compradores solo ven el precio, a los vendedores les conviene ofrecer la calidad más barata de producir, y los compradores, que lo anticipan, dejan de pagar por calidad. El mercado de calidad media, que es el que más excedente genera, desaparece. Es el problema de selección adversa descrito por Akerlof (1970).

#### Objetivos de aprendizaje

- Explicar cómo la información asimétrica sobre la calidad degrada un mercado.
- Calcular el excedente de cada calidad e identificar la calidad eficiente.
- Discutir garantías, reputación, certificaciones y normas de calidad como remedios.

#### Fundamento teórico

Akerlof (1970) mostró que, cuando el vendedor conoce la calidad y el comprador no, el precio refleja la calidad media esperada, lo que expulsa a los vendedores de calidad alta. Holt y Sherman (1999) convirtieron la idea en un ejercicio de aula: los vendedores eligen grado y precio, y los compradores compran. Según su resumen, cuando los compradores ven grado y precio el mercado alcanza rápidamente el nivel eficiente; cuando solo ven el precio, grados y precios caen a niveles ineficientemente bajos.

RAM LAB implementa una versión con los costos y valores multiplicados por diez: la primera unidad cuesta 14, 46 o 110 según la calidad, cada unidad adicional cuesta 10 más, y el comprador valora las calidades en 40, 88 y 136. La calidad media deja el mayor excedente (42 en la primera unidad). El protocolo de compra del aula original se simplificó a compradores que eligen por turnos sorteados.

#### Reglas implementadas

1. Cada vendedor publica a la vez una calidad (1, 2 o 3) y un precio entre 0 y el máximo; puede vender hasta dos unidades al mismo precio.
2. Los compradores eligen por turnos, en orden sorteado: compran una unidad a un vendedor con existencias o no compran.
3. Pagos: el vendedor gana el precio menos el costo de cada unidad vendida; el comprador gana el valor de la calidad recibida menos el precio (puede ser negativo); quien no comercia gana 0.
4. Información: solo precio (calidad oculta) o precio y calidad (tratamiento de control). Al final de la ronda el comprador puede conocer la calidad que recibió.

#### Variantes disponibles

Tratamiento de información, número de vendedores y compradores, unidades por vendedor, precio máximo y revelación posterior de la calidad. La publicación n.º 32 agrega la certificación voluntaria.

#### Agentes programados

Racional (vendedor: calidad baja si no se ve; comprador: supone calidad baja), confiado (vendedor: calidad media a precio justo; comprador: supone calidad media) y aleatorio.

#### Variables registradas

`is_seller`, `grade`, `price`, `certified`, `units_sold`, `bought`, `buy_order`, `info_hidden`, `mean_grade_offered`, `efficiency_pct`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Calidad media ofrecida por ronda, porcentaje de compradores que compran, eficiencia (excedente logrado sobre el máximo) y distribución de calidades.

#### Preguntas para la discusión en clase

- ¿Por qué desaparece la calidad media aunque compradores y vendedores ganarían con ella?
- ¿Qué cambia entre el tratamiento de calidad oculta y el de calidad visible?
- ¿Qué mercados reales (autos usados, seguros, crédito) enfrentan este problema y cómo lo resuelven?

#### Referencias

Akerlof, G. A. (1970). The market for «lemons»: Quality uncertainty and the market mechanism. *The Quarterly Journal of Economics, 84*(3), 488–500. https://doi.org/10.2307/1879431

Holt, C. A., & Sherman, R. (1999). Classroom games: A market for lemons. *Journal of Economic Perspectives, 13*(1), 205–214. https://doi.org/10.1257/jep.13.1.205

<a id="j34"></a>

### B-34 · Juego de Señalización (educación como señal)

*Simulación didáctica* · módulo `signaling` · clave `signaling_game` · también cubre F-112

> Una trabajadora conoce su productividad y elige cuánta educación adquirir; el empleador solo ve la educación y decide qué puesto ofrecer. La educación no aumenta la productividad, pero cuesta menos a quien es más productiva: por eso puede funcionar como señal (Spence, 1973).

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Señalización (educación como señal) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Simulación didáctica inspirada en conceptos teóricos |
| Familia mecánica | F3. Diádico secuencial |
| Participantes | 2 por pareja (trabajadora y empleador) |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 15 a 25 minutos |
| Complejidad | 3 de 4 |
| Tipo de interacción | Secuencial con información privada, repetida |

#### Descripción

El sistema sortea la productividad de la trabajadora (alta o baja), que solo ella conoce. La trabajadora elige cuánta educación adquirir; la educación no la hace más productiva, pero le cuesta más si su productividad es baja. El empleador ve la educación y decide si le asigna el puesto calificado o el no calificado. Si la educación cuesta lo suficiente a la productividad baja, solo la alta está dispuesta a adquirirla, y la educación se vuelve una señal creíble.

#### Objetivos de aprendizaje

- Explicar por qué una acción costosa puede transmitir información privada.
- Encontrar el nivel de educación que separa los tipos (condición de cruce simple).
- Distinguir equilibrios separadores y agrupadores, y discutir el costo social de la señal.

#### Fundamento teórico

Spence (1973) mostró que, si el costo de la señal es menor para los trabajadores más productivos, puede existir un equilibrio en el que solo ellos adquieren educación y el empleador paga según la señal, aunque la educación no aumente la productividad. Con los valores por defecto (salario calificado 100, no calificado 40, costo por nivel 10 para la productividad alta y 25 para la baja), la productividad baja no imita un nivel de educación 3 o mayor (100 − 75 = 25 < 40), mientras que la alta todavía gana con él (100 − 30 = 70 > 40). Sin señal, al empleador le conviene el puesto no calificado (0 frente a 20 de ganancia esperada). Brandts y Holt (1992) estudiaron en el laboratorio juegos de señalización de este tipo para evaluar qué equilibrios predicen mejor la conducta.

Esta es una simulación didáctica: los parámetros son ilustrativos y no reproducen el protocolo de un experimento publicado.

#### Reglas implementadas

1. Se sortea la productividad (alta con la probabilidad configurada). Solo la trabajadora la conoce.
2. La trabajadora elige un nivel de educación entero entre 0 y el máximo.
3. El empleador ve la educación y elige el puesto.
4. Pagos: cada persona recibe un monto inicial; la trabajadora suma el salario y resta el costo de la educación; el empleador suma la producción y resta el salario.
5. Al final de la ronda el empleador puede conocer la productividad real (configurable).

#### Variantes disponibles

Probabilidad inicial, educación máxima, costos por tipo, salarios, producciones, monto inicial y revelación posterior. La configuración se valida para que la educación cueste más a la productividad baja.

#### Agentes programados

Separador (alta: nivel separador; baja: 0; empleador: puesto calificado desde ese nivel), agrupador y aleatorio.

#### Variables registradas

`is_worker`, `worker_high`, `education`, `job_qualified`, `separating_level`, `pooling_job_qualified`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Educación media por tipo y ronda, porcentaje de decisiones coherentes con la separación y probabilidad de recibir el puesto calificado según la educación observada.

#### Preguntas para la discusión en clase

- ¿Por qué la educación informa aunque no aumente la productividad?
- ¿Qué pasaría si estudiar costara lo mismo a ambos tipos?
- ¿Quién paga el costo de la señal y qué consecuencias tiene para la sociedad?

#### Referencias

Brandts, J., & Holt, C. A. (1992). An experimental test of equilibrium dominance in signaling games. *The American Economic Review, 82*(5), 1350–1365.

Spence, M. (1973). Job market signaling. *The Quarterly Journal of Economics, 87*(3), 355–374. https://doi.org/10.2307/1882010

#### Uso como Selección de Personal (F-112)

Este juego cubre también el ítem F-112. El modelo de Spence (1973) es un modelo de contratación: el empleador no observa la productividad de quien se postula y decide el puesto según una señal costosa (la educación). La discusión puede orientarse a qué información usan las organizaciones al seleccionar personal y cuándo una credencial informa sobre la productividad y cuándo solo filtra.

<a id="j36"></a>

### B-36 · Juego de Riesgo Moral (principal y agente)

*Simulación didáctica* · módulo `moral_hazard` · clave `moral_hazard`

> Un principal ofrece un contrato con salario fijo y bono por resultado; el agente lo acepta o lo rechaza y luego elige su esfuerzo, que el principal no observa. Muestra por qué el contrato debe pagar el éxito para inducir esfuerzo (Holmström, 1979) y permite compararlo con esfuerzo observable.

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Riesgo Moral (principal y agente) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Simulación didáctica inspirada en conceptos teóricos |
| Familia mecánica | F3. Diádico secuencial de varias etapas |
| Participantes | 2 por pareja (principal y agente) |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 15 a 25 minutos |
| Complejidad | 3 de 4 |
| Tipo de interacción | Secuencial (contrato, aceptación y esfuerzo), repetida |

#### Descripción

Un principal, dueño de un proyecto, ofrece a un agente un contrato con un salario fijo y un bono. El agente lo acepta o lo rechaza y, si acepta, elige su esfuerzo. El esfuerzo alto cuesta al agente pero aumenta la probabilidad de éxito del proyecto. Si el principal no observa el esfuerzo, solo puede premiar el resultado, y el bono debe ser lo bastante alto para que al agente le convenga esforzarse.

#### Objetivos de aprendizaje

- Formular las restricciones de participación y de compatibilidad de incentivos de un contrato.
- Calcular el bono mínimo que induce esfuerzo alto con esfuerzo oculto y con esfuerzo observable.
- Discutir el costo de agencia y las respuestas recíprocas que no predice el modelo estándar.

#### Fundamento teórico

Holmström (1979) analizó la relación principal–agente cuando las acciones del agente no son observables y mostró cómo debe usarse la información disponible para diseñar incentivos. En la versión implementada, con esfuerzo oculto el bono se paga si el proyecto tiene éxito, y el esfuerzo alto conviene si (p_H − p_L)·b ≥ c. Con los valores por defecto (éxito 0,8 con esfuerzo alto y 0,3 con bajo, costo 20), el bono mínimo es 40; el contrato más barato para el principal, con salarios no negativos, es salario 0 y bono 40, con una ganancia esperada de 48. Si el esfuerzo es observable, basta un bono de 20 por esforzarse y un salario de 10, con ganancia esperada de 50. La diferencia (2) es el costo de agencia en este ejemplo. Keser y Willinger (2000) estudiaron en el laboratorio los contratos que ofrecen los principales cuando la acción del agente está oculta y, a partir de ellos, propusieron una teoría de «oferta justa»: el principal asegura al agente contra pérdidas y le deja como máximo la mitad del excedente. En un experimento posterior, esa teoría predijo los contratos mejor que la teoría de agencia estándar, aunque su ventaja disminuía al reducirse el excedente esperado (Keser y Willinger, 2007).

Esta es una simulación didáctica con agentes neutrales al riesgo y responsabilidad limitada (salarios no negativos); no reproduce el protocolo de un experimento publicado.

#### Reglas implementadas

1. El principal ofrece un salario fijo y un bono enteros, dentro de los máximos configurados.
2. El agente acepta o rechaza. Si rechaza, el agente recibe su alternativa y el principal 0.
3. Si acepta, el agente elige esfuerzo alto o bajo. El sistema sortea el éxito con la probabilidad correspondiente.
4. Principal: ingreso (si hay éxito) − salario − bono pagado. Agente: salario + bono recibido − costo del esfuerzo alto.
5. Con esfuerzo oculto, el bono se paga por éxito y el principal no ve el esfuerzo. Con esfuerzo observable, el bono se paga por esfuerzo alto.

#### Variantes disponibles

Ingreso del proyecto, probabilidades de éxito, costo del esfuerzo, alternativa del agente, máximos de salario y bono, y observabilidad del esfuerzo.

#### Agentes programados

Contrato óptimo (principal: el contrato más barato que induce esfuerzo si le conviene; agente: maximiza su pago esperado), recíproco (principal generoso; agente que se esfuerza si recibe al menos un tercio del excedente esperado) y aleatorio.

#### Variables registradas

`is_principal`, `wage`, `bonus`, `accepted`, `effort_high`, `success`, `incentive_compatible`, `min_bonus`, `agent_expected`, `observable`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Contrato medio por ronda frente al bono mínimo, tasa de aceptación y tasa de esfuerzo alto con bono suficiente e insuficiente.

#### Preguntas para la discusión en clase

- ¿Por qué un salario fijo alto no basta para inducir esfuerzo?
- ¿Cuánto vale para el principal poder observar el esfuerzo?
- ¿Por qué algunos agentes se esfuerzan aunque el bono no lo justifique?

#### Referencias

Holmström, B. (1979). Moral hazard and observability. *The Bell Journal of Economics, 10*(1), 74–91.

Keser, C., & Willinger, M. (2007). Theories of behavior in principal–agent relationships with hidden action. *European Economic Review, 51*(6), 1514–1533. https://doi.org/10.1016/j.euroecorev.2006.10.007

Keser, C., & Willinger, M. (2000). Principals' principles when agents' actions are hidden. *International Journal of Industrial Organization, 18*(1), 163–185. https://doi.org/10.1016/S0167-7187(99)00038-7

<a id="j37"></a>

### B-37 · Juego de Diferenciación de Productos (localización de Hotelling)

*Experimento clásico documentado* · módulo `hotelling` · clave `product_differentiation` · también cubre E-86

> Cada empresa elige dónde ubicar su producto en una línea de preferencias de 0 a 100; los consumidores compran a la más cercana. Con dos empresas la teoría predice que ambas se juntan en el centro (diferenciación mínima).

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Diferenciación de Productos (localización de Hotelling) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F9. Competencia oligopólica multirronda |
| Participantes | 2 a 6 empresas por mercado |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 10 a 20 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, repetida |

#### Descripción

Los gustos de los consumidores se reparten de forma pareja en una línea de 0 a 100. Cada empresa elige dónde ubicar su producto, con el precio fijo, y cada consumidor compra a la más cercana. Con dos empresas, a cada una le conviene acercarse al centro para quitarle clientes a la otra, y ambas terminan juntas en 50: es el principio de diferenciación mínima. La línea puede leerse como una calle, un rango de precios o de atributos de producto, o un espectro político.

#### Objetivos de aprendizaje

- Representar el posicionamiento de productos como una elección de localización.
- Encontrar la mejor respuesta y el equilibrio con dos y con cuatro empresas.
- Discutir por qué el resultado de equilibrio no es el mejor para los consumidores.

#### Fundamento teórico

Hotelling (1929) mostró que dos vendedores en una línea tienden a ubicarse juntos en el centro, y extendió la idea a la semejanza de productos y a las plataformas de los partidos políticos. Con precios fijos, el único equilibrio con dos empresas es (50, 50); con cuatro, las empresas forman dos parejas en 25 y 75. Ese resultado depende de que el precio no compita: d'Aspremont, Gabszewicz y Thisse (1979) mostraron que, cuando las empresas también eligen precios, el principio de diferenciación mínima deja de valer en el modelo original.

Brown-Kruse, Cronshaw y Schenk (1993) estudiaron duopolios que eligen ubicación a la vez, con demanda elástica y un final incierto: observaron resultados competitivos y colusivos, y la comunicación no vinculante llevó a la colusión. Huck, Müller y Vriend (2002) estudiaron el juego de cuatro empresas con demanda inelástica, como el implementado aquí, y encontraron tres agrupamientos: cerca de cada una de las dos ubicaciones de equilibrio y en el punto medio.

#### Reglas implementadas

1. Cada empresa elige una ubicación entera entre 0 y 100.
2. Cada consumidor (distribución uniforme continua) compra a la empresa más cercana; las empresas en el mismo punto se reparten su tramo en partes iguales.
3. Ganancia: participación de mercado × número de consumidores × ganancia por consumidor.
4. Al final de la ronda se muestra la participación propia y, si se configura, la ubicación de cada empresa en un esquema de la línea.

#### Variantes disponibles

Número de empresas, número de consumidores, ganancia por consumidor e información posterior. La demanda es inelástica (todos los consumidores compran).

#### Agentes programados

Centro, mejor respuesta a la ronda anterior, disperso (reparto del mercado en partes iguales) y aleatorio.

#### Variables registradas

`location`, `dist_center`, `share_pct`, `market_spread`, `mean_travel`, `group_size`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Distancia media al centro, proporción de ubicaciones entre 40 y 60, separación entre las empresas de los extremos, recorrido medio de los consumidores y distribución de las ubicaciones.

#### Preguntas para la discusión en clase

- ¿Por qué dos empresas terminan en el mismo punto aunque eso no sea lo mejor para los consumidores?
- ¿Qué cambia con cuatro empresas?
- ¿En qué mercados o campañas observa esta tendencia, y cuándo la frenaría la competencia en precios?

#### Referencias

Brown-Kruse, J., Cronshaw, M. B., & Schenk, D. J. (1993). Theory and experiments on spatial competition. *Economic Inquiry, 31*(1), 139–165. https://doi.org/10.1111/j.1465-7295.1993.tb00872.x

d'Aspremont, C., Gabszewicz, J. J., & Thisse, J.-F. (1979). On Hotelling's «Stability in competition». *Econometrica, 47*(5), 1145–1150.

Hotelling, H. (1929). Stability in competition. *The Economic Journal, 39*(153), 41–57. https://doi.org/10.2307/2224214

Huck, S., Müller, W., & Vriend, N. J. (2002). The East End, the West End, and King's Cross: On clustering in the four-player Hotelling game. *Economic Inquiry, 40*(2), 231–240.

#### Uso como Posicionamiento Competitivo (E-86)

Este juego cubre también el ítem E-86 del catálogo. La elección de una ubicación sobre la línea de Hotelling es una representación directa del posicionamiento: cada empresa elige qué lugar ocupar en la mente de un mercado distribuido a lo largo de un atributo. La discusión puede orientarse a la tensión entre ubicarse cerca del competidor para disputar el centro del mercado o alejarse para reducir la competencia en precios.

<a id="j38"></a>

### B-38 · Juego de Formación de Precios (mercado de precios publicados)

*Experimento clásico documentado* · módulo `posted_offer` · clave `price_formation`

> Cada vendedor publica un precio y la cantidad que está dispuesto a vender; compradores simulados compran primero a los precios más bajos. Permite comparar los precios observados con el equilibrio competitivo y medir la eficiencia del mercado (Ketcham, Smith y Williams, 1984).

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Formación de Precios (mercado de precios publicados) |
| Categoría | B. Mercados, competencia y subastas |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F9. Competencia oligopólica multirronda |
| Participantes | 2 a 6 vendedores por mercado; compradores simulados |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 15 a 30 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, repetida |

#### Descripción

Es la forma en que se venden la mayoría de los productos de consumo: el vendedor fija un precio y el comprador lo toma o lo deja. Cada vendedor tiene costos crecientes y publica un precio y la cantidad máxima que vende a ese precio. Luego, compradores simulados que conocen su valoración compran primero a los precios más bajos. El juego permite comparar los precios que surgen con el precio de equilibrio competitivo y medir cuánto excedente se pierde.

#### Objetivos de aprendizaje

- Construir las curvas de oferta y demanda a partir de costos y valores unitarios.
- Encontrar el precio y la cantidad de equilibrio competitivo, y el excedente máximo.
- Comparar instituciones de mercado (precios publicados frente a subasta doble).

#### Fundamento teórico

Plott y Smith (1978) compararon en el laboratorio el mercado de precios publicados con el de ofertas orales. Ketcham, Smith y Williams (1984) compararon el mercado de precios publicados con la subasta doble y encontraron que, con precios publicados, los precios tienden a ser más altos y la eficiencia más baja. En RAM LAB, la subasta doble está disponible como juego aparte, de modo que ambas instituciones pueden compararse con la misma oferta y demanda.

Con los valores por defecto (tres vendedores con costos 20, 40 y 60, desplazados en 5 por vendedor, y doce unidades demandadas con valores de 100 a 20), el equilibrio competitivo es de 6 unidades a un precio entre 56 y 60, con un excedente máximo de 281. En el diseño de Ketcham et al. (1984), los vendedores publican sus precios y luego compradores humanos, en orden aleatorio, deciden cuánto comprar. En RAM LAB los compradores son simulados y revelan toda su demanda: no retienen compras para presionar los precios, por lo que el juego aísla la conducta de los vendedores.

#### Reglas implementadas

1. Cada vendedor publica a la vez un precio entero y la cantidad máxima de unidades que vende a ese precio.
2. Los compradores simulados, de mayor a menor valor, compran una unidad al precio publicado más bajo con existencias, si su valor lo cubre. Los empates entre vendedores se sortean.
3. Cada vendedor vende primero sus unidades más baratas y solo paga el costo de las unidades vendidas.
4. Ganancia: suma de (precio − costo) de las unidades vendidas.
5. Al final de la ronda se informa lo vendido, el precio medio de venta y, si se configura, el precio de cada vendedor.

#### Variantes disponibles

Número de vendedores, unidades por vendedor, costos (primera unidad, aumento por unidad y diferencia entre vendedores), unidades demandadas, valores máximo y mínimo, precio máximo e información posterior.

#### Agentes programados

Competitivo (punto medio del equilibrio), con margen (15 por encima), rebaja (una unidad menos que el rival más barato de la ronda anterior, sin bajar de su primer costo) y aleatorio.

#### Variables registradas

`price`, `qty_offered`, `units_sold`, `ce_price_low`, `ce_price_high`, `price_dev_ce`, `market_mean_price`, `market_units`, `efficiency_pct`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Precio publicado medio y precio medio de venta por ronda frente al rango de equilibrio, desvío respecto del equilibrio y eficiencia del mercado.

#### Preguntas para la discusión en clase

- ¿Los precios convergen al equilibrio competitivo? ¿Desde arriba o desde abajo?
- ¿Por qué publicar precios podría favorecer a los vendedores frente a una subasta doble?
- ¿Qué pasaría con los precios si hubiera solo dos vendedores?

#### Referencias

Ketcham, J., Smith, V. L., & Williams, A. W. (1984). A comparison of posted-offer and double-auction pricing institutions. *The Review of Economic Studies, 51*(4), 595–614. https://doi.org/10.2307/2297781

Plott, C. R., & Smith, V. L. (1978). An experimental examination of two exchange institutions. *The Review of Economic Studies, 45*(1), 133–153. https://doi.org/10.2307/2297090

### Ítems pendientes de la categoría B

- **B-40 · Juego de Escasez y Distribución de Recursos.** No se encontró un protocolo experimental de referencia lo bastante específico; se retomará cuando haya una fuente verificable.

---

## C. Psicología económica y sesgos cognitivos

<a id="j41"></a>

### C-41 · Efecto Anclaje

*Experimento clásico documentado* · módulo `anchoring` · clave `anchoring_effect` · también cubre E-90

> Antes de estimar una cantidad, cada participante compara su respuesta con un número alto o bajo asignado al azar. Las estimaciones se desplazan hacia el número mostrado aunque sea irrelevante, y el índice de anclaje mide cuánto.

| Campo | Contenido |
| --- | --- |
| Nombre | Efecto Anclaje (*Anchoring Effect*) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F2. Experimento de encuadre o manipulación |
| Participantes | Individual; se agregan las respuestas de toda la sala |
| Modalidades | Individual |
| Duración estimada | 5 a 10 minutos de respuesta y 15 de análisis |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual |

#### Descripción

Antes de estimar una cantidad, cada participante responde si el valor es mayor o menor que un número de referencia, alto o bajo, asignado al azar. Aunque ese número no aporta información, las estimaciones de quienes vieron el ancla alta tienden a ser mayores que las de quienes vieron la baja.

#### Objetivos de aprendizaje

- Reconocer el anclaje y ajuste como heurística de estimación.
- Calcular e interpretar el índice de anclaje.
- Relacionar el sesgo con precios de referencia, negociaciones y estimaciones de mercado.

#### Fundamento teórico

Tversky y Kahneman (1974) describieron el anclaje y ajuste insuficiente: en uno de sus ejemplos, el porcentaje de países africanos en las Naciones Unidas estimado por los participantes dependía de un número obtenido con una ruleta. Jacowitz y Kahneman (1995) formalizaron el paradigma de dos pasos (pregunta comparativa y luego estimación) y propusieron el índice de anclaje: la diferencia entre las medianas de los grupos con ancla alta y baja dividida por la diferencia entre las anclas, que vale 0 sin efecto y 1 si las estimaciones siguen por completo al ancla. Ariely et al. (2003) mostraron que incluso números arbitrarios, como los últimos dígitos de un número de identificación, influyen en la disposición a pagar por productos.

#### Reglas implementadas

1. El docente define hasta seis preguntas con su unidad, un ancla baja y un ancla alta.
2. A cada participante se le asigna al azar el ancla de cada pregunta (o una misma dirección para todas), con aleatorización simple y reproducible.
3. Para cada pregunta, el participante indica si el valor es mayor o menor que el ancla y escribe su estimación.
4. El informe calcula las medianas por condición y el índice de anclaje de cada pregunta.

#### Variantes disponibles

Preguntas y anclas, y asignación por pregunta o por persona. Las preguntas por defecto incluyen una adaptación del ejemplo de Tversky y Kahneman (1974), dos de conocimiento general y una de precio.

#### Agentes programados

Anclado y aleatorio, solo para sustituciones o pruebas.

#### Variables registradas

`assignment`, `n_items`, y por cada pregunta k: `anchor_k`, `anchor_value_k`, `above_k`, `estimate_k`; además `round` y `rt_ms`.

#### Indicadores de resultados

Índice de anclaje medio y por pregunta, mediana de las estimaciones con ancla baja y alta, y descriptivos por condición.

#### Preguntas para la discusión en clase

- ¿Creyó que el número de referencia le daba alguna pista?
- ¿En qué situaciones de compra o negociación aparece un ancla?
- ¿Cómo podría una empresa usar —o un consumidor protegerse de— un precio de referencia?

#### Referencias

Ariely, D., Loewenstein, G., & Prelec, D. (2003). "Coherent arbitrariness": Stable demand curves without stable preferences. *The Quarterly Journal of Economics, 118*(1), 73–106. https://doi.org/10.1162/00335530360535153

Jacowitz, K. E., & Kahneman, D. (1995). Measures of anchoring in estimation tasks. *Personality and Social Psychology Bulletin, 21*(11), 1161–1166. https://doi.org/10.1177/01461672952111004

Tversky, A., & Kahneman, D. (1974). Judgment under uncertainty: Heuristics and biases. *Science, 185*(4157), 1124–1131. https://doi.org/10.1126/science.185.4157.1124

<a id="j42"></a>

### C-42 · Efecto Encuadre

*Experimento clásico documentado* · módulo `framing` · clave `framing_effect`

> La misma información se presenta en términos de ganancias o de pérdidas, de forma positiva o negativa, según la condición asignada al azar. Incluye el problema de la enfermedad asiática (elección arriesgada) y un encuadre de atributo de producto.

| Campo | Contenido |
| --- | --- |
| Nombre | Efecto Encuadre (*Framing Effect*) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F2. Experimento de encuadre o manipulación |
| Participantes | Individual; se agregan las respuestas de toda la sala |
| Modalidades | Individual |
| Duración estimada | 5 minutos de respuesta y 15 de análisis |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual |

#### Descripción

La misma información se presenta de dos maneras equivalentes y cada participante recibe una al azar. En la elección arriesgada, los programas se describen en vidas salvadas o en muertes. En el encuadre de atributo, un producto se describe en términos positivos («75 % magra») o negativos («25 % grasa»). Si las decisiones cambian con la forma de presentar los datos, hay efecto encuadre.

#### Objetivos de aprendizaje

- Distinguir el encuadre de elección arriesgada del encuadre de atributo.
- Relacionar el efecto con la teoría prospectiva: aversión al riesgo en ganancias y búsqueda de riesgo en pérdidas.
- Aplicar el concepto a la redacción de mensajes, etiquetas y promociones.

#### Fundamento teórico

Tversky y Kahneman (1981) presentaron a dos grupos el mismo problema sobre una epidemia que pondría en riesgo a 600 personas: cuando los programas se describían en vidas salvadas, el 72 % prefirió el programa seguro; cuando se describían en muertes, el 78 % prefirió el arriesgado, aunque ambos encuadres eran equivalentes. Levin y Gaeth (1988) mostraron un encuadre de atributo en productos: la carne descrita como «75 % magra» recibió mejores evaluaciones que la descrita como «25 % grasa», y el efecto se redujo, sin desaparecer, después de probarla. Levin et al. (1998) distinguieron tres tipos de encuadre con mecanismos distintos, y Kühberger (1998) confirmó en un metaanálisis la solidez del efecto en la elección arriesgada.

#### Reglas implementadas

1. El docente incluye una o ambas situaciones y puede adaptar el producto y sus dos descripciones del encuadre de atributo.
2. Cada participante recibe al azar un encuadre por situación, con aleatorización simple y reproducible.
3. Elección arriesgada: el programa seguro salva 200 de 600 personas (o deja morir a 400); el arriesgado tiene 1/3 de probabilidad de salvar a las 600 (o de que no muera nadie). La redacción en español es propia y conserva las cifras del problema original.
4. Atributo: se califica la calidad percibida y la intención de compra de 1 a 7.

#### Variantes disponibles

Inclusión de cada situación y producto con sus descripciones positiva y negativa.

#### Agentes programados

Sensible al encuadre y aleatorio, solo para sustituciones o pruebas.

#### Variables registradas

`frame_risky`, `chose_risky`, `frame_attr`, `attr_quality`, `attr_buy`, `round`, `rt_ms`.

#### Indicadores de resultados

Porcentaje que elige el programa arriesgado en cada encuadre, comparado con los porcentajes publicados por Tversky y Kahneman (1981); calidad percibida e intención de compra según la descripción.

#### Preguntas para la discusión en clase

- ¿Los dos programas son realmente distintos? Calcule sus valores esperados.
- ¿Por qué «75 % magra» suena mejor que «25 % grasa»?
- ¿Dónde aparecen encuadres en la publicidad, las etiquetas o las promociones de precio?

#### Referencias

Kühberger, A. (1998). The influence of framing on risky decisions: A meta-analysis. *Organizational Behavior and Human Decision Processes, 75*(1), 23–55. https://doi.org/10.1006/obhd.1998.2781

Levin, I. P., & Gaeth, G. J. (1988). How consumers are affected by the framing of attribute information before and after consuming the product. *Journal of Consumer Research, 15*(3), 374–378. https://doi.org/10.1086/209174

Levin, I. P., Schneider, S. L., & Gaeth, G. J. (1998). All frames are not created equal: A typology and critical analysis of framing effects. *Organizational Behavior and Human Decision Processes, 76*(2), 149–188. https://doi.org/10.1006/obhd.1998.2804

Tversky, A., & Kahneman, D. (1981). The framing of decisions and the psychology of choice. *Science, 211*(4481), 453–458. https://doi.org/10.1126/science.7455683

<a id="j43"></a>

### C-43 · Aversión a la Pérdida (loterías mixtas)

*Experimento clásico documentado* · módulo `lotteries` · clave `loss_aversion`

> Seis loterías con 50 % de ganar 6 y 50 % de perder entre 2 y 7: la persona acepta o rechaza cada una. La pérdida más alta que acepta estima su aversión a la pérdida (Gächter, Johnson y Herrmann, 2022).

| Campo | Contenido |
| --- | --- |
| Nombre | Aversión a la Pérdida (loterías mixtas) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F1. Decisión individual |
| Participantes | 1 por partida |
| Modalidades | Individual (cada participante responde por su cuenta) |
| Duración estimada | 5 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, aceptar o rechazar |

#### Descripción

Se ofrecen seis loterías con una moneda: cara gana 6 y sello pierde entre 2 y 7. Una persona neutral ante las pérdidas aceptaría todas las loterías con valor esperado no negativo, es decir, hasta perder 6. Quien rechaza loterías favorables, por ejemplo la de perder 4 o 5, pondera las pérdidas más que las ganancias equivalentes.

#### Objetivos de aprendizaje

- Definir la aversión a la pérdida y distinguirla de la aversión al riesgo.
- Estimar un coeficiente de aversión a la pérdida a partir de elecciones.
- Discutir la asimetría entre ganancias y pérdidas en decisiones de consumo y de inversión.

#### Fundamento teórico

La teoría prospectiva (Kahneman y Tversky, 1979) supone que las pérdidas pesan más que las ganancias del mismo tamaño. Gächter, Johnson y Herrmann (2022) midieron esa asimetría con esta misma tarea en 660 clientes de un fabricante de automóviles: seis loterías 50/50 con ganancia fija de 6 euros y pérdidas de 2 a 7 euros. Encontraron que el 71 % rechazaba alguna lotería con pérdidas entre 2 y 5 y, por lo tanto, mostraba aversión a la pérdida. Con utilidad lineal, aceptar una lotería con pérdida k equivale a λ ≤ 6 / k, de modo que la pérdida más alta aceptada da una cota superior de λ.

#### Reglas implementadas

1. Las seis loterías se presentan en orden creciente de pérdida (puede activarse el orden aleatorio).
2. La persona acepta o rechaza cada una. Se registra la pérdida más alta aceptada, si las elecciones son monótonas y la cota 6 / pérdida.
3. Se considera aversión a la pérdida rechazar la lotería con pérdida de 5 (λ > 1,2).
4. Con pago activado se sortea una lotería; el monto inicial (10 por defecto) cubre la pérdida posible.

#### Variantes disponibles

Orden, pago real o hipotético, multiplicador y monto inicial.

#### Agentes programados

Valor esperado (acepta hasta perder 6), teoría prospectiva (acepta hasta perder 3, λ cercano a 2) y aleatorio.

#### Variables registradas

`la_accepted`, `la_max_loss`, `la_consistent`, `la_lambda_upper`, `la_averse`, `paid_item`, `paid_outcome`, `payoff`, `rt_ms`.

#### Indicadores de resultados

Porcentaje con aversión a la pérdida frente a la referencia publicada, aceptación de cada lotería y monotonía de las elecciones.

#### Preguntas para la discusión en clase

- ¿Por qué rechazar una lotería de ganar 6 o perder 4, si en promedio deja ganancia?
- ¿Qué diferencia hay entre aversión al riesgo y aversión a la pérdida?
- ¿Cómo se aprovecha la aversión a la pérdida en garantías de devolución o en períodos de prueba?

#### Referencias

Gächter, S., Johnson, E. J., & Herrmann, A. (2022). Individual-level loss aversion in riskless and risky choices. *Theory and Decision, 92*(3–4), 599–624. https://doi.org/10.1007/s11238-021-09839-8

Kahneman, D., & Tversky, A. (1979). Prospect theory: An analysis of decision under risk. *Econometrica, 47*(2), 263–291. https://doi.org/10.2307/1914185

<a id="j44"></a>

### C-44 · Efecto Dotación (vendedores, compradores y electores)

*Experimento clásico documentado* · módulo `endowment` · clave `endowment_effect`

> Al azar, unas personas reciben un objeto y dicen a qué precio lo venderían; otras dicen cuánto pagarían por él, y otras eligen entre el objeto y dinero. Quien posee el objeto suele pedir mucho más de lo que los demás están dispuestos a pagar (Kahneman, Knetsch y Thaler, 1990).

| Campo | Contenido |
| --- | --- |
| Nombre | Efecto Dotación (vendedores, compradores y electores) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F1. Decisión individual |
| Participantes | 1 por partida; se recomiendan 15 o más por papel |
| Modalidades | Individual (cada participante responde por su cuenta) |
| Duración estimada | 10 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Individual, lista de precios entre sujetos |

#### Descripción

Al azar, algunas personas reciben un objeto (vendedores), otras pueden comprarlo (compradores) y otras eligen entre el objeto y dinero (electores). Cada una responde una lista de precios. Los electores están en la misma situación económica que los vendedores, porque terminarán con el objeto o con dinero; aun así, los vendedores suelen pedir mucho más. La diferencia se atribuye a que desprenderse de algo propio se vive como una pérdida.

#### Objetivos de aprendizaje

- Distinguir disposición a pagar y disposición a aceptar.
- Relacionar el efecto dotación con la aversión a la pérdida.
- Discutir implicaciones para negociación, devoluciones, pruebas gratuitas y valoración de bienes.

#### Fundamento teórico

Kahneman, Knetsch y Thaler (1990) repartieron tazas al azar y midieron valoraciones con listas de precios. En su experimento 6 (77 estudiantes), las medianas fueron 7,12 dólares para vendedores, 3,12 para electores y 2,87 para compradores, en una lista de 0 a 9,25 dólares. Que los electores se parecieran a los compradores indica que la brecha nace de la propiedad y no de restricciones de dinero.

#### Reglas implementadas

1. El papel se asigna al azar entre los tres (o entre vendedor y comprador), o se fija para usar el sistema de tratamientos.
2. Lista de precios de 0,5 a 9,5 en saltos de 0,5 (configurable). Cada fila se codifica como objeto o dinero; la valoración es el punto medio del cambio.
3. Con BDM activado, se sortea un precio y se informa qué intercambio corresponde; el docente lo ejecuta fuera de la plataforma.

#### Variantes disponibles

Objeto, asignación de papeles, lista de precios, BDM y unidad.

#### Agentes programados

Con efecto dotación (proporciones del experimento 6), sin efecto dotación y aleatorio.

#### Variables registradas

`val_role`, `valuation`, `switch_row`, `censored`, `consistent`, `bdm_price`, `trade`, `rt_ms`.

#### Indicadores de resultados

Medianas por papel y razón vendedores / compradores, con la referencia publicada (2,48).

#### Preguntas para la discusión en clase

- ¿Por qué el vendedor y el elector, que enfrentan la misma elección final, valoran distinto?
- ¿Cómo influye el efecto dotación en una negociación o en la venta de un auto usado?
- ¿Por qué funcionan las pruebas gratuitas y las garantías de devolución?

#### Referencias

Kahneman, D., Knetsch, J. L., & Thaler, R. H. (1990). Experimental tests of the endowment effect and the Coase theorem. *Journal of Political Economy, 98*(6), 1325–1348. https://doi.org/10.1086/261737

<a id="j45"></a>

### C-45 · Costos Hundidos (viaje y proyecto)

*Experimento clásico documentado* · módulo `vignettes` · clave `sunk_cost`

> Dos situaciones de Arkes y Blumer (1985): elegir entre dos viajes ya pagados y decidir si terminar un proyecto que ya consumió casi todo su presupuesto. El dinero gastado no debería influir en la decisión, pero suele hacerlo.

| Campo | Contenido |
| --- | --- |
| Nombre | Costos Hundidos (viaje y proyecto) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado (redacción propia) |
| Familia mecánica | F2. Viñeta con condiciones |
| Participantes | 1 por partida; se recomiendan 30 o más |
| Modalidades | Individual (cada participante responde por su cuenta) |
| Duración estimada | 5 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, viñetas entre sujetos |

#### Descripción

Dos situaciones. En la primera, la persona tiene dos viajes no reembolsables para el mismo fin de semana: uno más caro y otro más barato que disfrutaría más. En la segunda, preside una aerolínea y debe decidir si invierte en un avión cuando un rival ya ofrece uno mejor y más barato; al azar, la situación dice que ya se gastó el 90 % del presupuesto o que el proyecto no empezó. El dinero ya gastado no debería influir, pero suele hacerlo.

#### Objetivos de aprendizaje

- Definir costo hundido y explicar por qué no debe entrar en una decisión.
- Reconocer la escalada del compromiso en proyectos y negocios.
- Comparar una pregunta individual con un diseño experimental entre sujetos.

#### Fundamento teórico

Arkes y Blumer (1985) documentaron la tendencia a seguir con una inversión por lo ya gastado. En su experimento 1, 33 de 61 estudiantes (54 %) eligieron el viaje de 100 dólares aunque preferían el de 50. En su experimento 3, el 85 % (41 de 48) invertiría lo que faltaba para terminar el avión cuando ya se había gastado el 90 %, frente al 17 % (10 de 60) cuando el proyecto no había empezado. RAM LAB usa una redacción propia en español y montos del viaje en bolivianos (700 y 350, la misma proporción del original).

#### Reglas implementadas

1. Situación del viaje: igual para todos.
2. Situación del avión: con costo hundido o sin él, al azar por participante (o fija para usar tratamientos).
3. Respuestas binarias; ambas son obligatorias.

#### Variantes disponibles

Asignación de la condición y moneda del viaje.

#### Agentes programados

Sesgado, normativo y aleatorio.

#### Variables registradas

`arm`, `trip_expensive`, `invest`, `rt_ms`.

#### Indicadores de resultados

Porcentaje que elige el viaje caro y porcentaje que invierte por condición, con las referencias publicadas.

#### Preguntas para la discusión en clase

- ¿Qué información es relevante para decidir si se termina el avión?
- ¿Por qué es tan difícil abandonar un proyecto en el que ya se invirtió mucho?
- ¿Qué mecanismos usan las organizaciones para evitar la escalada del compromiso?

#### Referencias

Arkes, H. R., & Blumer, C. (1985). The psychology of sunk cost. *Organizational Behavior and Human Decision Processes, 35*(1), 124–140.

<a id="j46"></a>

### C-46 · Exceso de Confianza (sobreestimación, sobreubicación y sobreprecisión)

*Experimento clásico documentado* · módulo `overconfidence` · clave `overconfidence`

> La persona da intervalos de confianza del 90 % para diez cantidades, responde un cuestionario de conocimientos y estima su puntaje y el de los demás. Separa las tres formas de exceso de confianza que distinguen Moore y Healy (2008).

| Campo | Contenido |
| --- | --- |
| Nombre | Exceso de Confianza: sobreestimación, sobreubicación y sobreprecisión (*Overconfidence*) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado (adaptación con preguntas propias) |
| Familia mecánica | F2. Tarea individual |
| Participantes | 1 (se compara con el resto de la sesión en el informe) |
| Modalidades | Individual |
| Duración estimada | 10 a 15 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, en tres pasos |

#### Descripción

La persona da intervalos de confianza del 90 % para diez cantidades conocidas, responde un cuestionario de diez preguntas de cuatro opciones y, antes de ver su resultado, estima cuántas respondió bien y cuántas respondió bien el participante promedio. Con esos datos se separan tres formas distintas de exceso de confianza.

#### Objetivos de aprendizaje

- Distinguir sobreestimación, sobreubicación y sobreprecisión, que suelen confundirse bajo el nombre de exceso de confianza.
- Experimentar la falta de calibración de los propios intervalos de confianza.
- Discutir las consecuencias del exceso de confianza en pronósticos, presupuestos, inversiones y decisiones de mercado.

#### Fundamento teórico

Moore y Healy (2008) mostraron que la literatura llamaba exceso de confianza a tres fenómenos diferentes: creer que el propio desempeño es mejor de lo que es (sobreestimación), creerse mejor que los demás (sobreubicación) y estar demasiado seguro de la exactitud de las propias creencias (sobreprecisión). Los tres no se mueven juntos. En tareas difíciles las personas sobreestiman su puntaje pero se creen peores que los demás; en tareas fáciles subestiman su puntaje pero se creen mejores que el promedio. La sobreprecisión resultó la forma más persistente. La medición clásica de la sobreprecisión es el paradigma de Alpert y Raiffa (1982): cuando se piden intervalos del 90 %, la proporción que contiene el valor verdadero queda muy por debajo de ese 90 %, porque los intervalos son demasiado estrechos.

#### Reglas implementadas

1. Intervalos (opcional): diez cantidades con un valor verdadero conocido; la persona escribe un límite inferior y uno superior para cada una. Un intervalo acierta si contiene el valor verdadero.
2. Cuestionario (opcional): diez preguntas de cuatro opciones, la mitad de baja dificultad y la mitad de dificultad mayor. Las preguntas son propias de RAM LAB.
3. Estimaciones: tras el cuestionario y antes de conocer el resultado, la persona estima su puntaje (entero de 0 a 10) y el puntaje medio de los demás (0 a 10, con un decimal).
4. Sobreestimación individual = puntaje estimado − puntaje real. Sobreubicación (en el informe, siguiendo a Moore y Healy, 2008) = (puntaje propio estimado − puntaje estimado de los demás) − (puntaje propio real − puntaje real medio de los demás participantes de la sesión).
5. No hay pago por desempeño. El pago registrado es el puntaje del cuestionario, solo con fines de registro.

#### Variantes disponibles

Cada tarea se puede activar o desactivar. Las preguntas son fijas para que los resultados sean comparables entre sesiones.

#### Agentes programados

Confiado (intervalos de ±10 % de su estimación, alrededor de 60 % de aciertos y dos aciertos más de los reales en su estimación), calibrado (intervalos de ±50 % y estimaciones sin sesgo) y aleatorio. Las reglas son propias de RAM LAB y sirven para probar la sesión; no deben mezclarse con datos de personas.

#### Variables registradas

`hits`, `hit_rate`, `median_width`, `score`, `est_own`, `est_others`, `overestimation`, `placement_belief`, `payoff`, `rt_ms`.

#### Indicadores de resultados

Porcentaje de intervalos que contienen el valor verdadero (frente al 90 % esperado), puntaje real medio, sobreestimación y sobreubicación medias, y el puntaje estimado según el puntaje real.

#### Preguntas para la discusión en clase

- ¿Cuántos de sus intervalos contuvieron el valor verdadero? ¿Qué habría tenido que hacer para llegar a nueve?
- ¿Por qué alguien puede subestimar su puntaje y, al mismo tiempo, creerse mejor que el promedio?
- ¿Dónde aparece la sobreprecisión en el trabajo de un gerente de marketing: pronósticos de ventas, plazos de lanzamiento, estimaciones de demanda?

#### Referencias

Alpert, M., & Raiffa, H. (1982). A progress report on the training of probability assessors. En D. Kahneman, P. Slovic, & A. Tversky (Eds.), *Judgment under uncertainty: Heuristics and biases* (pp. 294–305). Cambridge University Press. https://doi.org/10.1017/CBO9780511809477.022

Moore, D. A., & Healy, P. J. (2008). The trouble with overconfidence. *Psychological Review, 115*(2), 502–517. https://doi.org/10.1037/0033-295X.115.2.502

<a id="j48"></a>

### C-48 · Sesgo de Confirmación (tarea 2-4-6 y tarea de selección de Wason)

*Experimento clásico documentado* · módulo `wason` · clave `confirmation_bias`

> La persona descubre la regla detrás de la serie 2-4-6 proponiendo sus propias series, y luego decide qué tarjetas dar vuelta para comprobar una regla. Casi todos buscan casos que confirmen su idea en lugar de casos que podrían refutarla (Wason, 1960, 1968).

| Campo | Contenido |
| --- | --- |
| Nombre | Sesgo de Confirmación (tarea 2-4-6 y tarea de selección de Wason) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F2. Tarea individual de razonamiento |
| Participantes | 1 por partida |
| Modalidades | Individual (cada participante responde por su cuenta) |
| Duración estimada | 10 a 15 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Individual, secuencial con retroalimentación |

#### Descripción

En la tarea 2-4-6, la persona debe descubrir una regla sabiendo que la serie 2-4-6 la cumple. Propone series y recibe «sí» o «no». La regla es simplemente «tres números en orden creciente», pero la mayoría supone algo más específico (por ejemplo, «aumentan de 2 en 2») y prueba series que su idea predice como correctas, que siempre reciben «sí». En la tarea de selección, la persona elige qué tarjetas dar vuelta para comprobar una regla condicional; lo lógico es buscar los casos que podrían refutarla.

#### Objetivos de aprendizaje

- Distinguir la búsqueda de confirmación de la búsqueda de refutación.
- Reconocer la estrategia de prueba positiva y sus límites.
- Aplicar el razonamiento a la investigación de mercados y al diagnóstico de problemas.

#### Fundamento teórico

Wason (1960) creó la tarea 2-4-6 y observó que las personas rara vez intentan eliminar sus hipótesis. Wason (1968) introdujo la tarea de selección: con la regla «si hay una vocal de un lado, hay un número par del otro», la respuesta correcta es dar vuelta E y 7, pero pocas personas lo hacen y la combinación más frecuente incluye E y 4. Klayman y Ha (1987) propusieron interpretar parte de estos resultados como una estrategia general de prueba positiva, que suele ser útil pero falla cuando la hipótesis es más estrecha que la regla verdadera, como en la tarea 2-4-6.

#### Reglas implementadas

1. Tarea 2-4-6: hasta el máximo configurado de series de enteros, con respuesta inmediata; la regla se anuncia una sola vez eligiendo de una lista de seis reglas en orden aleatorio.
2. Tarea de selección: tarjetas E, K, 4 y 7; se elige cualquier subconjunto no vacío.
3. Cada tarea puede activarse o desactivarse.

#### Variantes disponibles

Inclusión de cada tarea y máximo de series.

#### Agentes programados

Confirmador (series +2, regla +2, tarjetas E y 4), refutador (series que contradicen la hipótesis, regla correcta, E y 7) y aleatorio.

#### Variables registradas

`n_tests`, `n_yes`, `n_no`, `n_plus2`, `rule_answer`, `rule_correct`, `sel_E`, `sel_K`, `sel_4`, `sel_7`, `sel_correct`, `sel_matching`, `rt_ms`.

#### Indicadores de resultados

Porcentaje que anuncia la regla correcta, proporción de series con respuesta «no», distribución de reglas anunciadas, porcentaje de respuestas correctas y confirmatorias en la tarea de selección.

#### Preguntas para la discusión en clase

- ¿Por qué probar 8-10-12 no ayuda a descubrir la regla?
- ¿Por qué no sirve dar vuelta la tarjeta 4?
- ¿Cómo se evita el sesgo de confirmación al validar una idea de negocio?

#### Referencias

Klayman, J., & Ha, Y.-W. (1987). Confirmation, disconfirmation, and information in hypothesis testing. *Psychological Review, 94*(2), 211–228. https://doi.org/10.1037/0033-295X.94.2.211

Wason, P. C. (1960). On the failure to eliminate hypotheses in a conceptual task. *Quarterly Journal of Experimental Psychology, 12*(3), 129–140. https://doi.org/10.1080/17470216008416717

Wason, P. C. (1968). Reasoning about a rule. *Quarterly Journal of Experimental Psychology, 20*(3), 273–281. https://doi.org/10.1080/14640746808400161

<a id="j49"></a>

### C-49 · Efecto de Arrastre: el mercado cultural artificial (MusicLab)

*Experimento clásico documentado* · módulo `cultural_market` · clave `cultural_market` · también cubre E-94

> Cada «mundo» es un grupo que elige qué ideas de emprendimiento apoyar entre 16. En la condición de influencia social se ve cuántas personas apoyaron cada idea; en la independiente, no. Adapta el diseño de mundos múltiples de Salganik, Dodds y Watts (2006) para medir desigualdad e impredecibilidad del éxito.

| Campo | Contenido |
| --- | --- |
| Nombre | Efecto de Arrastre: el mercado cultural artificial (*Bandwagon Effect*, MusicLab) |
| Categoría | C. Psicología económica y sesgos cognitivos (también E-94, recomendaciones sociales) |
| Tipo | Experimento clásico documentado (adaptación con ideas en lugar de canciones) |
| Familia mecánica | F4. Simultáneo en grupo con información acumulada |
| Participantes | 2 a 50 por mundo (10 por defecto) |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 8 a 12 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Decisiones simultáneas que se van sumando en cada mundo |

#### Descripción

Cada grupo es un «mundo» que evoluciona por separado. Sus integrantes leen 16 ideas de emprendimiento y apoyan las que prefieren. En la condición de influencia social, cada persona ve cuántas personas de su mundo ya apoyaron cada idea. En la condición independiente no ve esa información. Al comparar mundos se observa cuánto del éxito depende de la calidad de cada idea y cuánto del arrastre de quienes eligieron antes.

#### Objetivos de aprendizaje

- Comprender el efecto de arrastre y la ventaja acumulativa en mercados de productos culturales y de novedades.
- Medir la desigualdad del éxito con el coeficiente de Gini y su impredecibilidad entre mundos paralelos.
- Discutir el peso de los rankings, los «más vendidos» y los contadores de popularidad en la decisión de compra.

#### Fundamento teórico

Salganik, Dodds y Watts (2006) crearon un mercado de música en línea en el que 14.341 participantes escucharon y descargaron canciones desconocidas, con o sin información de lo que habían descargado otros. Los participantes con influencia social se repartieron al azar en ocho mundos independientes. En cada mundo, las descargas visibles eran solo las de ese mundo. Mostrar la popularidad aumentó la desigualdad del éxito y también su impredecibilidad: las mejores canciones rara vez fracasaban y las peores rara vez triunfaban, pero cualquier otro resultado era posible. El efecto fue mayor cuando las canciones se mostraban ordenadas por número de descargas (experimento 2) que cuando aparecían en una cuadrícula al azar con el contador visible (experimento 1). Salganik y Watts (2009) obtuvieron resultados similares en una réplica con otra población.

#### Reglas implementadas

1. Un mundo es un grupo del motor, de 2 a 50 personas. Para comparar condiciones en una misma sesión se crean dos tratamientos (con y sin influencia); el motor forma los grupos por separado dentro de cada condición.
2. Dieciséis ideas de emprendimiento de redacción propia reemplazan a las canciones. La persona abre las descripciones que quiera y apoya entre 1 y 3 ideas (máximo configurable).
3. Con influencia social, los apoyos acumulados del mundo se ven y se actualizan mientras se elige. Pueden mostrarse ordenados por apoyos (experimento 2, por defecto) o en orden al azar (experimento 1). Sin influencia, el orden es al azar para cada persona.
4. El orden de llegada y la idea líder al momento de decidir se registran en el servidor.
5. Desigualdad: G = Σi Σj |mi − mj| / (2S), con mi como cuota de apoyos de cada idea y S = 16. Impredecibilidad: para cada idea, la diferencia absoluta media de su cuota entre pares de mundos de la misma condición, promediada entre ideas.
6. Adaptación declarada: en el original las personas llegaban de a una, a lo largo de semanas. En clase muchas personas eligen a la vez, por lo que quienes deciden primero ven pocos apoyos. Conviene usar mundos de al menos 8 personas y, si es posible, escalonar el ingreso.

#### Agentes programados

Seguidor (combina un atractivo latente propio de cada idea con los apoyos visibles) e independiente (solo el atractivo latente). En la modalidad individual, los agentes completan el mundo y deciden antes que la persona.

#### Variables registradas

`influence`, `world`, `arrival`, `supports`, `n_supported`, `n_opened`, `chose_leader`, `leader_count`, `rt_ms`.

#### Indicadores de resultados

Gini medio por condición, impredecibilidad entre mundos con influencia, porcentaje que apoya a la idea líder y cuota de cada idea en cada mundo.

#### Preguntas para la discusión en clase

- ¿La idea más apoyada en su mundo fue también la más apoyada en los otros? ¿Qué dice eso sobre la «calidad»?
- ¿Por qué ordenar por popularidad amplifica el efecto?
- ¿Qué implicaciones tiene para el lanzamiento de un producto nuevo y para las plataformas que muestran rankings?

#### Referencias

Salganik, M. J., Dodds, P. S., & Watts, D. J. (2006). Experimental study of inequality and unpredictability in an artificial cultural market. *Science, 311*(5762), 854–856. https://doi.org/10.1126/science.1121066

Salganik, M. J., & Watts, D. J. (2009). Web-based experiments for the study of collective social dynamics in cultural markets. *Topics in Cognitive Science, 1*(3), 439–468. https://doi.org/10.1111/j.1756-8765.2009.01030.x

<a id="j50"></a>

### C-50 · Efecto de la Opción por Defecto (donación de órganos)

*Experimento clásico documentado* · módulo `vignettes` · clave `default_effect`

> La misma decisión sobre ser donante de órganos se presenta con la opción «donante» marcada, con la opción «no donante» marcada o sin ninguna marcada. La opción preseleccionada cambia mucho la decisión final (Johnson y Goldstein, 2003).

| Campo | Contenido |
| --- | --- |
| Nombre | Efecto de la Opción por Defecto (donación de órganos) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado (redacción propia) |
| Familia mecánica | F2. Viñeta con condiciones |
| Participantes | 1 por partida; se recomiendan 45 o más |
| Modalidades | Individual (cada participante responde por su cuenta) |
| Duración estimada | 3 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, viñeta entre sujetos con tres condiciones |

#### Descripción

La persona imagina que completa el formulario de su licencia de conducir en otro país. Al azar, el formulario trae marcada la opción «No deseo ser donante», la opción «Deseo ser donante» o ninguna. Puede dejar lo marcado o cambiarlo. La decisión final depende mucho de lo que venía marcado.

#### Objetivos de aprendizaje

- Explicar por qué las opciones por defecto influyen en las decisiones.
- Distinguir sistemas de aceptación expresa, de rechazo expreso y de elección obligatoria.
- Discutir la arquitectura de decisiones en políticas públicas y en marketing.

#### Fundamento teórico

Johnson y Goldstein (2003) compararon tasas de consentimiento para la donación de órganos entre países con distintos sistemas y realizaron un experimento en línea con 161 personas. Con la opción «no donante» como predeterminada, el 42 % aceptó ser donante; con «donante» predeterminada, el 82 %; sin opción predeterminada, el 79 %. Solo la condición de aceptación expresa difirió significativamente de las otras. Entre las explicaciones se cuentan el esfuerzo de cambiar, la interpretación del valor por defecto como una recomendación y el statu quo como punto de referencia.

#### Reglas implementadas

1. Tres condiciones, asignadas al azar por participante o fijadas para usar tratamientos.
2. El formulario muestra preseleccionada la opción correspondiente; en la condición neutral hay que elegir.
3. Se registra si quedó como donante y si conservó la opción marcada.

#### Variantes disponibles

Asignación de la condición.

#### Agentes programados

Sesgado (conserva lo marcado; sin marca elige donar), normativo (dona siempre) y aleatorio.

#### Variables registradas

`arm`, `donor`, `kept_default`, `rt_ms`.

#### Indicadores de resultados

Porcentaje de donantes por condición frente a las referencias publicadas y porcentaje que conserva la opción marcada.

#### Preguntas para la discusión en clase

- ¿Es éticamente aceptable que un Estado elija la opción por defecto?
- ¿Qué opciones por defecto encuentra en contratos, aplicaciones o suscripciones?
- ¿Por qué la elección obligatoria da resultados parecidos a la opción «donante»?

#### Referencias

Johnson, E. J., & Goldstein, D. (2003). Do defaults save lives? *Science, 302*(5649), 1338–1339. https://doi.org/10.1126/science.1091721

<a id="j51"></a>

### C-51 · Efecto Señuelo (dominancia asimétrica)

*Experimento clásico documentado* · módulo `decoy` · clave `decoy_effect`

> La persona elige entre productos descritos por precio y calidad. A veces aparece una tercera opción claramente peor que una de las dos (el señuelo). Agregar el señuelo aumenta la elección de la opción que lo domina (Huber, Payne y Puto, 1982).

| Campo | Contenido |
| --- | --- |
| Nombre | Efecto Señuelo (dominancia asimétrica) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado (estímulos propios) |
| Familia mecánica | F2. Viñeta o elección con condiciones |
| Participantes | 1 por partida; se recomiendan 30 o más |
| Modalidades | Individual (cada participante responde por su cuenta) |
| Duración estimada | 5 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, elección entre sujetos |

#### Descripción

En tres situaciones de compra, la opción A tiene más calidad y mayor precio que B. Al azar, cada participante ve solo A y B, o además un señuelo: una opción peor y más cara que A (señuelo de A) o peor y más cara que B (señuelo de B). Casi nadie elige el señuelo, pero su sola presencia aumenta la elección de la opción que lo domina.

#### Objetivos de aprendizaje

- Explicar el principio de regularidad y por qué el efecto señuelo lo viola.
- Identificar opciones dominadas en una oferta comercial.
- Discutir el uso ético de la arquitectura de opciones en precios y planes.

#### Fundamento teórico

Huber, Payne y Puto (1982) mostraron que agregar una alternativa asimétricamente dominada aumenta la proporción que elige la alternativa dominante, lo que contradice la regularidad (agregar opciones no debería aumentar la participación de una opción existente) y la hipótesis de similitud. RAM LAB reproduce el diseño con productos y cifras propios, pensados para el contexto local. Se comprobó por programa que cada señuelo está dominado solo por su objetivo y que A y B no se dominan entre sí.

#### Reglas implementadas

1. Tres productos: plan de internet, departamento en alquiler y teléfono celular.
2. Por producto se asigna al azar sin señuelo, señuelo de A o señuelo de B (o se fija la condición para usar el sistema de tratamientos). El orden de las opciones es aleatorio.
3. Se registra la condición y la elección en cada producto, y cuántas veces se eligió la opción que domina al señuelo.

#### Variantes disponibles

Asignación de condiciones y moneda.

#### Agentes programados

Atraído por el señuelo, preferencia estable y aleatorio.

#### Variables registradas

`cond_internet`, `choice_internet`, `cond_apartment`, `choice_apartment`, `cond_phone`, `choice_phone`, `chose_dominating`, `n_with_decoy`, `rt_ms`.

#### Indicadores de resultados

Porcentaje que elige A con señuelo de A y con señuelo de B, diferencia en puntos porcentuales y porcentaje que elige el señuelo.

#### Preguntas para la discusión en clase

- ¿Por qué una opción que nadie elige cambia lo que elige la mayoría?
- ¿Dónde ha visto señuelos en menús, planes de telefonía o suscripciones?
- ¿Cuándo el uso de un señuelo deja de ser una estrategia legítima?

#### Referencias

Huber, J., Payne, J. W., & Puto, C. (1982). Adding asymmetrically dominated alternatives: Violations of regularity and the similarity hypothesis. *Journal of Consumer Research, 9*(1), 90–98. https://doi.org/10.1086/208899

<a id="j52"></a>

### C-52 · Paradoja de la Elección (sobrecarga de opciones)

*Experimento clásico documentado* · módulo `choice_overload` · clave `choice_overload`

> Cada persona elige un bombón entre 6 o entre 30 opciones, valora el proceso y su elección y decide entre llevarse una caja de bombones o dinero. Adapta el estudio 3 de Iyengar y Lepper (2000); el metaanálisis de Scheibehenne et al. (2010) muestra que el efecto varía mucho entre estudios.

| Campo | Contenido |
| --- | --- |
| Nombre | Paradoja de la Elección: sobrecarga de opciones (*Choice Overload*) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado (adaptación sin degustación) |
| Familia mecánica | F2. Tarea individual |
| Participantes | 1 (la comparación es entre participantes) |
| Modalidades | Individual |
| Duración estimada | 5 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, entre sujetos (6 frente a 30 opciones) |

#### Descripción

Cada persona elige un bombón de un surtido limitado (6 opciones) o extenso (30 opciones). Luego valora cuánto disfrutó la elección, qué tan difícil y frustrante le resultó, qué tan satisfecha está con lo elegido y si cree que otro le habría gustado más. Al final decide entre una caja de bombones y dinero en efectivo.

#### Objetivos de aprendizaje

- Comprender la idea de que más opciones no siempre producen más satisfacción ni más compra.
- Comparar el atractivo inicial de un surtido amplio con sus costos de decisión.
- Discutir con evidencia la amplitud del surtido, el diseño de góndolas y las páginas de producto, incluida la evidencia que no replica el efecto.

#### Fundamento teórico

Iyengar y Lepper (2000) mostraron, en el campo y en el laboratorio, que las personas compraban mermeladas o chocolates con más frecuencia cuando tenían 6 opciones que cuando tenían 24 o 30. Además, quedaban más satisfechas con lo que habían elegido. En su estudio 3, con 6 o 30 chocolates, quienes tuvieron el surtido extenso disfrutaron más el proceso de elegir, pero lo encontraron más difícil y frustrante. Cuando les ofrecieron una caja de chocolates o 5 dólares como pago, eligieron los chocolates el 48 % de quienes tuvieron 6 opciones, frente al 12 % de quienes tuvieron 30. Schwartz (2004) popularizó el fenómeno como «paradoja de la elección». El metaanálisis de Scheibehenne, Greifeneder y Todd (2010), con 50 experimentos, encontró un efecto medio prácticamente nulo pero con mucha variación entre estudios. Por eso conviene presentar el juego como una pregunta abierta y no como una ley.

#### Reglas implementadas

1. Asignación al azar por participante a 6 o a 30 opciones, o un surtido fijo para toda la sesión (también puede usarse con tratamientos).
2. El surtido extenso combina 3 coberturas y 10 rellenos, con redacción propia y sabores locales. El limitado tiene 6 bombones sorteados por participante, dos de cada cobertura y con rellenos sin repetir.
3. Escalas de 1 a 7 como en el original: disfrute, dificultad y frustración al elegir; satisfacción y duda sobre lo elegido.
4. Compensación: una caja de cuatro bombones o un monto en efectivo configurable (35 Bs por defecto). Es hipotética, salvo que el docente decida hacerla real.
5. Adaptación declarada: en el original los participantes probaban el chocolate antes de valorar la satisfacción. Aquí se pide imaginarlo, por lo que la satisfacción mide la expectativa sobre lo elegido.

#### Agentes programados

Abrumado (reproduce el patrón del original) e indiferente (sin efecto). Sirven para probar la sesión y no deben mezclarse con datos de personas.

#### Variables registradas

`assortment`, `n_options`, `choice`, `enjoyment`, `difficulty`, `frustration`, `satisfaction`, `regret`, `took_product`, `rt_ms`.

#### Indicadores de resultados

Porcentaje que prefiere la caja de bombones, medias de las cinco escalas por surtido y tabla descriptiva por condición.

#### Preguntas para la discusión en clase

- ¿Por qué un surtido amplio atrae más pero puede vender menos?
- ¿En qué condiciones crees que la sobrecarga sí aparece y en cuáles no? Piensa en la experiencia previa con el producto y en si hay una opción claramente mejor.
- ¿Cómo diseñarías la página de una tienda en línea con 300 productos para reducir el costo de elegir?

#### Referencias

Iyengar, S. S., & Lepper, M. R. (2000). When choice is demotivating: Can one desire too much of a good thing? *Journal of Personality and Social Psychology, 79*(6), 995–1006. https://doi.org/10.1037/0022-3514.79.6.995

Scheibehenne, B., Greifeneder, R., & Todd, P. M. (2010). Can there ever be too many options? A meta-analytic review of choice overload. *Journal of Consumer Research, 37*(3), 409–425. https://doi.org/10.1086/651235

Schwartz, B. (2004). *The paradox of choice: Why more is less*. Ecco.

<a id="j53"></a>

### C-53 · Efecto de Escasez (el frasco de galletas)

*Experimento clásico documentado* · módulo `scarcity` · clave `scarcity`

> Cada persona ve un frasco con 10 o con 2 galletas, a veces con un cambio de abundancia a escasez por demanda o por accidente, y valora las galletas. Adapta a viñeta el experimento de Worchel, Lee y Adewole (1975).

| Campo | Contenido |
| --- | --- |
| Nombre | Efecto de Escasez: el frasco de galletas (*Scarcity Effect*) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado (adaptación a viñeta) |
| Familia mecánica | F2. Tarea individual |
| Participantes | 1 (la comparación es entre participantes) |
| Modalidades | Individual |
| Duración estimada | 3 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, entre sujetos (cuatro condiciones) |

#### Descripción

Cada persona ve un frasco con galletas y las valora. Según la condición, el frasco tiene 10 galletas (abundancia) o 2 (escasez). En otras dos condiciones el frasco empieza con 10 y se reemplaza por uno con 2: en una porque las galletas tuvieron mucha demanda y en otra por un error. Como las galletas son las mismas, cualquier diferencia en la valoración se debe a la cantidad disponible y a la explicación de por qué escasean.

#### Objetivos de aprendizaje

- Reconocer la escasez como señal de valor en la percepción del consumidor.
- Distinguir la escasez constante de la escasez reciente y la escasez por demanda de la escasez accidental.
- Discutir el uso responsable de mensajes como «últimas unidades» o «edición limitada».

#### Fundamento teórico

Worchel, Lee y Adewole (1975) pidieron a 200 estudiantes que valoraran galletas idénticas servidas en frascos con 10 o con 2 unidades. Las galletas escasas se juzgaron más deseables que las abundantes. Cuando la escasez era reciente, es decir, cuando el frasco pasaba de 10 a 2, las galletas se valoraban más que cuando siempre habían sido escasas. Y la escasez atribuida a una alta demanda produjo valoraciones más altas que la escasez atribuida a un accidente. Los autores interpretaron estos resultados desde la teoría de la mercancía y propusieron la reactancia psicológica como proceso intermedio. Cialdini (2009) incorporó la escasez como uno de sus principios de influencia.

#### Reglas implementadas

1. Cuatro condiciones, asignadas al azar por participante o fijas para toda la sesión: abundancia constante (10), escasez constante (2), de 10 a 2 por demanda y de 10 a 2 por accidente.
2. El cambio de frasco se muestra en dos pantallas: primero el frasco inicial y después el reemplazo con su explicación.
3. Medidas: deseo de comer una galleta (1 a 7), atractivo (1 a 7) y precio que pagaría por una galleta. Las escalas y la redacción son propias de RAM LAB.
4. Adaptación declarada: en el original las galletas eran reales y se probaban; aquí la situación se presenta como viñeta con un frasco dibujado. Las cifras del original no son comparables con las de esta versión. No se incluyó la condición de aumento de 2 a 10 galletas.

#### Agentes programados

Sensible a la escasez (reproduce el orden del original) y neutral. Sirven para probar la sesión y no deben mezclarse con datos de personas.

#### Variables registradas

`supply`, `final_count`, `desire`, `attractive`, `price`, `rt_ms`.

#### Indicadores de resultados

Diferencia de deseo entre escasez y abundancia, comparación entre escasez por demanda y por accidente, precio medio por condición y medias de deseo y atractivo por condición.

#### Preguntas para la discusión en clase

- ¿Por qué la escasez reciente pesa más que la escasez permanente?
- ¿Qué cambia cuando la escasez se explica por la demanda de otras personas? ¿Qué relación tiene con la prueba social?
- ¿Cuándo un mensaje de «últimas unidades» deja de ser información útil y se vuelve una práctica engañosa?

#### Referencias

Cialdini, R. B. (2009). *Influence: Science and practice* (5th ed.). Pearson.

Worchel, S., Lee, J., & Adewole, A. (1975). Effects of supply and demand on ratings of object value. *Journal of Personality and Social Psychology, 32*(5), 906–914. https://doi.org/10.1037/0022-3514.32.5.906

<a id="j54"></a>

### C-54 · Efecto de Primacía en la Formación de Impresiones

*Experimento clásico documentado* · módulo `vignettes` · clave `primacy_recency`

> Seis rasgos de una persona se presentan con los positivos primero o con los negativos primero. Aunque la información es la misma, la impresión es más favorable cuando los rasgos positivos van al principio (Asch, 1946).

| Campo | Contenido |
| --- | --- |
| Nombre | Efecto de Primacía en la Formación de Impresiones |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado (redacción propia) |
| Familia mecánica | F2. Viñeta con condiciones |
| Participantes | 1 por partida; se recomiendan 30 o más |
| Modalidades | Individual (cada participante responde por su cuenta) |
| Duración estimada | 3 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, viñeta entre sujetos |

#### Descripción

La persona lee seis rasgos de alguien: inteligente, trabajadora, impulsiva, crítica, terca y envidiosa. Al azar, los rasgos aparecen con los positivos primero o con los negativos primero. Luego califica su impresión. Aunque la información es idéntica, la impresión suele ser más favorable cuando los rasgos positivos van al principio: lo primero orienta cómo se interpreta lo demás.

#### Objetivos de aprendizaje

- Definir el efecto de primacía en la formación de impresiones.
- Reconocer efectos de orden en entrevistas, presentaciones, encuestas y anuncios.
- Diseñar un experimento entre sujetos con materiales idénticos salvo el orden.

#### Fundamento teórico

Asch (1946) mostró que el orden de los rasgos influye en la impresión que se forma de una persona: la lista que empieza por «inteligente» produce una impresión más favorable que la misma lista en orden inverso. El efecto de recencia (más peso a lo último) aparece en otras condiciones, por ejemplo en el recuerdo inmediato de listas; esta actividad se concentra en la primacía en la formación de impresiones. RAM LAB usa una traducción propia de los rasgos y escalas de 1 a 7; el estudio original usó descripciones libres y listas de rasgos, por lo que el informe no muestra cifras de referencia.

#### Reglas implementadas

1. Dos condiciones (positivos primero o negativos primero), al azar por participante o fijas.
2. Cuatro escalas de 1 a 7: impresión general y probabilidad de que la persona sea generosa, sociable y feliz.
3. Se calcula un índice de impresión como la media de las cuatro escalas.

#### Variantes disponibles

Asignación de la condición.

#### Agentes programados

Sesgado (califica mejor con positivos primero), normativo y aleatorio.

#### Variables registradas

`arm`, `impression`, `generous`, `sociable`, `happy`, `impression_index`, `rt_ms`.

#### Indicadores de resultados

Índice medio por condición, diferencia entre condiciones y medias de cada escala.

#### Preguntas para la discusión en clase

- ¿Por qué el mismo rasgo («crítica») puede leerse de forma distinta según lo que vino antes?
- ¿Cómo influye la primera impresión en una entrevista de trabajo o en una reseña?
- ¿Qué cuidados de orden hay que tener al redactar un cuestionario?

#### Referencias

Asch, S. E. (1946). Forming impressions of personality. *The Journal of Abnormal and Social Psychology, 41*(3), 258–290. https://doi.org/10.1037/h0055756

<a id="j55"></a>

### C-55 · Preferencia Intertemporal (sesgo del presente)

*Experimento clásico documentado* · módulo `discounting` · clave `intertemporal_preference`

> Dos listas con la misma espera de un mes: una empieza hoy y la otra dentro de varios meses. Ser más impaciente cuando la espera empieza hoy revela sesgo del presente, una inconsistencia temporal (Frederick, Loewenstein y O'Donoghue, 2002; Meier y Sprenger, 2010).

| Campo | Contenido |
| --- | --- |
| Nombre | Preferencia Intertemporal (sesgo del presente) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F1. Decisión individual |
| Participantes | 1 por partida |
| Modalidades | Individual (cada participante responde por su cuenta) |
| Duración estimada | 5 a 10 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Individual, dos listas de elecciones |

#### Descripción

La persona responde dos listas con la misma espera de 30 días entre fechas. En la primera, el monto cercano es hoy; en la segunda, ambos montos se desplazan seis meses hacia el futuro. Con descuento exponencial, la fila de cambio debería ser la misma. Exigir más para esperar cuando la espera empieza hoy revela sesgo del presente.

#### Objetivos de aprendizaje

- Distinguir descuento exponencial de descuento cuasihiperbólico.
- Identificar inconsistencias temporales en las propias elecciones.
- Relacionar el sesgo del presente con la procrastinación, el ahorro y el crédito de consumo.

#### Fundamento teórico

Frederick, Loewenstein y O'Donoghue (2002) documentan que las tasas de descuento implícitas suelen bajar a medida que el horizonte se aleja, una anomalía respecto del modelo de utilidad descontada. Meier y Sprenger (2010) midieron el sesgo del presente con listas de precios múltiples incentivadas en un estudio de campo y encontraron que las personas con sesgo del presente tenían más deuda en tarjetas de crédito. El diseño de RAM LAB sigue esa lógica de dos listas con espera previa, con montos y plazos propios.

#### Reglas implementadas

1. Dos listas de once filas con los mismos montos; la segunda empieza dentro de la espera previa configurada (seis meses por defecto).
2. Elecciones hipotéticas.
3. Sesgo del presente: la primera fila en que elige esperar es posterior en la lista que empieza hoy. Sesgo hacia el futuro: lo contrario. Una lista sin ninguna elección de esperar se cuenta como la más impaciente.

#### Variantes disponibles

Monto, espera en días, espera previa en meses y unidad.

#### Agentes programados

Paciente, impaciente, sesgo del presente (20 % desde hoy, 5 % con espera previa) y aleatorio.

#### Variables registradas

`switch_row`, `indiff_factor`, `rate_period`, `rate_annual`, `switch_row_future`, `indiff_factor_future`, `present_biased`, `future_biased`, `consistent`, `rt_ms`.

#### Indicadores de resultados

Porcentajes con sesgo del presente y hacia el futuro, factores de indiferencia de cada lista y curvas acumuladas comparadas.

#### Preguntas para la discusión en clase

- ¿Por qué esperar un mes parece más costoso hoy que dentro de seis meses?
- ¿Qué herramientas de compromiso ayudan a corregir el sesgo del presente?
- ¿Cómo se diseña un plan de ahorro teniendo en cuenta este sesgo?

#### Referencias

Frederick, S., Loewenstein, G., & O'Donoghue, T. (2002). Time discounting and time preference: A critical review. *Journal of Economic Literature, 40*(2), 351–401. https://doi.org/10.1257/002205102320161311

Meier, S., & Sprenger, C. (2010). Present-biased preferences and credit card borrowing. *American Economic Journal: Applied Economics, 2*(1), 193–210. https://doi.org/10.1257/app.2.1.193

<a id="j56"></a>

### C-56 · Descuento Temporal (lista de precios múltiples)

*Experimento clásico documentado* · módulo `discounting` · clave `temporal_discounting`

> Una lista de elecciones entre un monto hoy y montos crecientes más adelante. La fila en la que la persona pasa a preferir esperar estima su tasa de descuento (Coller y Williams, 1999).

| Campo | Contenido |
| --- | --- |
| Nombre | Descuento Temporal (lista de precios múltiples) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F1. Decisión individual |
| Participantes | 1 por partida |
| Modalidades | Individual (cada participante responde por su cuenta) |
| Duración estimada | 5 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, lista de elecciones |

#### Descripción

En once filas, la persona elige entre 100 hoy y un monto mayor dentro de 30 días (de 100 a 200). La fila en la que pasa a preferir esperar indica cuánto le cuesta postergar: cuanto más tarde cambia, más impaciente es.

#### Objetivos de aprendizaje

- Calcular un factor y una tasa de descuento a partir de un punto de cambio.
- Comparar las tasas implícitas con las tasas de interés del mercado.
- Discutir decisiones de ahorro, crédito y consumo.

#### Fundamento teórico

La lista de precios múltiples para tasas de descuento fue difundida en economía experimental por Coller y Williams (1999): en cada fila se compara un pago cercano con uno posterior mayor. Frederick, Loewenstein y O'Donoghue (2002) revisaron la evidencia y destacaron la enorme variación de las tasas implícitas entre estudios, que suelen superar con creces las tasas de mercado. RAM LAB estima la indiferencia en el punto medio entre la última fila en que se elige el monto cercano y la primera en que se elige esperar, y la convierte en tasa por período y en tasa anual equivalente con capitalización.

#### Reglas implementadas

1. Once filas con montos posteriores de 100 % a 200 % del monto cercano.
2. Las elecciones son hipotéticas: la plataforma no puede hacer pagos diferidos.
3. Se registra la fila de cambio, el factor de indiferencia, las tasas y si las elecciones son monótonas.

#### Variantes disponibles

Monto, espera en días y unidad. La publicación n.º 55 agrega una segunda lista con espera previa.

#### Agentes programados

Paciente (espera desde +5 %), impaciente (desde +30 %), sesgo del presente y aleatorio.

#### Variables registradas

`delay_days`, `switch_row`, `indiff_factor`, `rate_period`, `rate_annual`, `never_waits`, `consistent`, `rt_ms`.

#### Indicadores de resultados

Factor de indiferencia mediano, porcentaje que nunca espera, monotonía y curva acumulada de quienes eligen esperar.

#### Preguntas para la discusión en clase

- ¿Qué tasa anual implica exigir 10 % más por esperar un mes?
- ¿Por qué las elecciones hipotéticas pueden diferir de las reales?
- ¿Qué relación hay entre impaciencia y endeudamiento?

#### Referencias

Coller, M., & Williams, M. B. (1999). Eliciting individual discount rates. *Experimental Economics, 2*(2), 107–127. https://doi.org/10.1023/A:1009986005690

Frederick, S., Loewenstein, G., & O'Donoghue, T. (2002). Time discounting and time preference: A critical review. *Journal of Economic Literature, 40*(2), 351–401. https://doi.org/10.1257/002205102320161311

<a id="j57"></a>

### C-57 · Elección bajo Riesgo (lista de loterías)

*Experimento clásico documentado* · módulo `risk` · clave `risk_choice` · también cubre C-58

> Diez elecciones entre una lotería segura y una arriesgada cuya probabilidad de premio alto crece en cada fila. El punto de cambio estima la aversión al riesgo.

| Campo | Contenido |
| --- | --- |
| Nombre | Elección bajo Riesgo: lista de precios múltiple (*Holt-Laury lottery choice*) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F1. Elección individual bajo riesgo |
| Participantes | 1 por instancia; toda la sala en paralelo |
| Modalidades | Individual |
| Duración estimada | 5 a 8 minutos, más la discusión |
| Complejidad | 1 de 4 |
| Tipo de interacción | Decisión individual; pago por fila sorteada |

#### Descripción

El participante decide diez veces entre dos loterías. La Opción A es «segura» (sus dos premios están cerca: 2,00 o 1,60) y la Opción B es «arriesgada» (3,85 o 0,10). En cada fila aumenta en un décimo la probabilidad del premio mayor de ambas opciones. Quien maximiza el valor esperado elige A en las cuatro primeras filas y B desde la quinta; elegir A en más filas indica aversión al riesgo.

#### Objetivos de aprendizaje

- Distinguir entre valor esperado y utilidad esperada.
- Medir la actitud ante el riesgo con una tarea incentivada y comparar al grupo con la neutralidad.
- Reconocer respuestas incoherentes (cambios múltiples o elegir A cuando B paga más con certeza) y discutir sus causas.

#### Fundamento teórico

Holt y Laury (2002) propusieron esta lista para estimar la aversión al riesgo con un procedimiento sencillo e incentivado. Encontraron que la mayoría de los participantes es aversa al riesgo y que la aversión aumenta cuando los premios se multiplican por cifras altas (sus tratamientos usaron multiplicadores de hasta 90), mientras que las elecciones hipotéticas no muestran ese aumento. El número de elecciones seguras permite ubicar a cada persona en un intervalo del coeficiente de aversión relativa al riesgo, bajo el supuesto de utilidad con aversión relativa constante.

La tarea también sirve para introducir la teoría prospectiva (Kahneman & Tversky, 1979), que explica desviaciones sistemáticas de la utilidad esperada, como el peso excesivo de probabilidades pequeñas.

#### Reglas implementadas

1. Diez filas; en la fila k la probabilidad del premio mayor es k/10 en ambas opciones.
2. Premios: A = 2,00 / 1,60 y B = 3,85 / 0,10, multiplicados por el factor que elija el docente.
3. Al confirmar, el sistema sortea una fila y lanza un dado de 10 caras: premio mayor si el dado es menor o igual que el número de la fila.
4. Ambos sorteos usan el generador con semilla del experimento, por lo que son reproducibles.

#### Variantes disponibles

- Multiplicador de premios (1 a 100), para replicar los tratamientos de pagos altos.
- Unidad monetaria configurable.
- Pendiente para fases posteriores: versión con pérdidas y lista de precios para el descuento temporal.

#### Agentes programados

Neutral (4 elecciones seguras), averso (6), propenso (2) y aleatorio. Se usan solo para sustituir a quien no decide a tiempo.

#### Variables registradas

`safe_choices`, `switch_row`, `consistent`, `crra_interval`, `choices` (secuencia completa), `paid_row`, `die`, `chosen`, `payoff`, `scale_factor`, `rt_ms`.

#### Indicadores de resultados

- Promedio de elecciones seguras y porcentaje de aversos al riesgo (5 o más).
- Porcentaje de patrones coherentes.
- Distribución del número de elecciones seguras y proporción que elige A en cada fila, comparada con la predicción de neutralidad.

#### Preguntas para la discusión en clase

- ¿En qué fila cambió usted de A a B? ¿Qué le hizo cambiar?
- ¿Por qué nadie debería elegir A en la fila 10?
- ¿Cambiaría su elección si los premios fueran 50 veces mayores? ¿Qué encontraron Holt y Laury al probarlo?

#### Referencias

Holt, C. A., & Laury, S. K. (2002). Risk aversion and incentive effects. *American Economic Review, 92*(5), 1644–1655. https://doi.org/10.1257/000282802762024700

Kahneman, D., & Tversky, A. (1979). Prospect theory: An analysis of decision under risk. *Econometrica, 47*(2), 263–291. https://doi.org/10.2307/1914185

<a id="j59"></a>

### C-59 · Paradoja de Allais (efecto certeza)

*Experimento clásico documentado* · módulo `lotteries` · clave `allais_paradox`

> Cuatro elecciones entre loterías tomadas de Kahneman y Tversky (1979). Muchas personas prefieren lo seguro cuando hay certeza y lo arriesgado cuando no la hay, aunque la utilidad esperada exija la misma elección en ambos pares.

| Campo | Contenido |
| --- | --- |
| Nombre | Paradoja de Allais (efecto certeza) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F1. Decisión individual |
| Participantes | 1 por partida; cualquier número en la sesión |
| Modalidades | Individual (cada participante responde por su cuenta) |
| Duración estimada | 5 a 10 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, elecciones binarias |

#### Descripción

La persona elige entre dos loterías en cuatro situaciones. Los pares 1 y 2 comparten una «consecuencia común» y los pares 3 y 4 mantienen la misma razón entre probabilidades. Según la utilidad esperada, quien prefiere la opción segura en el par 1 debería preferir la opción equivalente en el par 2, y lo mismo entre 3 y 4. La mayoría no lo hace: valora mucho más la certeza que una probabilidad alta.

#### Objetivos de aprendizaje

- Formular el axioma de independencia y comprobar si las propias elecciones lo cumplen.
- Distinguir el efecto de consecuencia común del efecto de razón común.
- Relacionar el efecto certeza con la función de ponderación de probabilidades de la teoría prospectiva.

#### Fundamento teórico

Allais (1953) presentó pares de elecciones que muchas personas razonables contestan de forma incompatible con la utilidad esperada. Kahneman y Tversky (1979) estudiaron versiones con montos más simples y las usaron para fundamentar la teoría prospectiva. RAM LAB reproduce sus problemas 1 a 4. En el problema 1 (N = 72), el 82 % prefirió 2.400 seguros a una lotería con 33 % de ganar 2.500, 66 % de ganar 2.400 y 1 % de nada; en el problema 2, el 83 % prefirió 2.500 con 33 % a 2.400 con 34 %. En el problema 3 (N = 95), el 80 % prefirió 3.000 seguros a 4.000 con 80 %, y en el problema 4 el 65 % prefirió 4.000 con 20 % a 3.000 con 25 %.

#### Reglas implementadas

1. Se presentan los cuatro pares, en orden aleatorio si así se configura. Las letras A, B, C y D son las del artículo original.
2. Las elecciones son hipotéticas. Opcionalmente se sortea un par y se juega la opción elegida; el pago es el resultado multiplicado por el factor configurado (0,01 por defecto, de modo que 2.400 equivalen a 24 puntos).
3. Se registran las cuatro elecciones y dos indicadores: violación de consecuencia común (B en 1 y C en 2) y violación de razón común (B en 3 y C en 4).

#### Variantes disponibles

Orden aleatorio o fijo, pago de una elección sorteada, multiplicador y monto inicial.

#### Agentes programados

Valor esperado, teoría prospectiva (elecciones mayoritarias publicadas) y aleatorio.

#### Variables registradas

`allais_p1_sure`, `allais_p2_d`, `allais_p3_sure`, `allais_p4_d`, `common_consequence_violation`, `common_ratio_violation`, `paid_item`, `paid_outcome`, `payoff`, `rt_ms`.

#### Indicadores de resultados

Porcentaje que elige la opción segura o más probable en cada problema, con las referencias publicadas, y porcentajes de violación.

#### Preguntas para la discusión en clase

- ¿Por qué el 1 % de quedarse sin nada pesa tanto en el problema 1?
- ¿Es un error cambiar de elección entre los pares, o una preferencia legítima?
- ¿Dónde aparece el efecto certeza en seguros, garantías o promociones?

#### Referencias

Allais, M. (1953). Le comportement de l'homme rationnel devant le risque: Critique des postulats et axiomes de l'école américaine. *Econometrica, 21*(4), 503–546.

Kahneman, D., & Tversky, A. (1979). Prospect theory: An analysis of decision under risk. *Econometrica, 47*(2), 263–291. https://doi.org/10.2307/1914185

<a id="j60"></a>

### C-60 · Paradoja de Ellsberg (aversión a la ambigüedad)

*Experimento clásico documentado* · módulo `lotteries` · clave `ellsberg_paradox`

> Apuestas sobre urnas de composición conocida y desconocida. Preferir la urna conocida tanto para apostar al rojo como al negro revela aversión a la ambigüedad, incompatible con cualquier probabilidad subjetiva (Ellsberg, 1961).

| Campo | Contenido |
| --- | --- |
| Nombre | Paradoja de Ellsberg (aversión a la ambigüedad) |
| Categoría | C. Psicología económica y sesgos cognitivos |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F1. Decisión individual |
| Participantes | 1 por partida |
| Modalidades | Individual (cada participante responde por su cuenta) |
| Duración estimada | 5 a 10 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Individual, elecciones binarias |

#### Descripción

La persona apuesta sobre bolillas sacadas de urnas. Una urna tiene 50 rojas y 50 negras; otra tiene 100 bolillas rojas y negras en proporción desconocida. Muchas personas prefieren apostar en la urna conocida tanto si apuestan al rojo como si apuestan al negro. Ninguna creencia sobre la urna desconocida justifica ambas elecciones: si el rojo de la urna desconocida parece menos probable que 1/2, el negro debería parecer más probable.

#### Objetivos de aprendizaje

- Distinguir riesgo (probabilidades conocidas) de ambigüedad (probabilidades desconocidas).
- Mostrar por qué la aversión a la ambigüedad es incompatible con una probabilidad subjetiva única.
- Discutir decisiones con información incompleta en negocios y políticas públicas.

#### Fundamento teórico

Ellsberg (1961) propuso dos problemas: el de dos urnas y el de una urna con 30 bolillas rojas y 60 negras o amarillas en proporción desconocida. En el segundo, mucha gente prefiere apostar al rojo antes que al negro (I frente a II) y, a la vez, al negro o amarillo antes que al rojo o amarillo (IV frente a III), lo que viola el principio de la cosa segura de Savage. Ellsberg presentó estos patrones a partir de consultas a decisores informados, no como un experimento con una muestra controlada; por eso el informe de RAM LAB no muestra porcentajes de referencia.

#### Reglas implementadas

1. Cuatro apuestas binarias: rojo en urna conocida o desconocida; negro en urna conocida o desconocida; I o II; III o IV.
2. La composición de las urnas desconocidas se sortea con la semilla del experimento y es la misma para todos los participantes.
3. Con pago activado se sortea una apuesta, se saca una bolilla y se paga el premio si gana.

#### Variantes disponibles

Orden, pago real o hipotético, premio, multiplicador y monto inicial.

#### Agentes programados

Valor esperado (elecciones coherentes con probabilidades 1/2 y 1/3), teoría prospectiva (prefiere siempre la opción conocida) y aleatorio.

#### Variables registradas

`ell_red_known`, `ell_black_known`, `ambiguity_averse`, `ambiguity_seeking`, `ell3_red`, `ell4_black_yellow`, `ellsberg_pattern`, `paid_item`, `paid_outcome`, `payoff`, `rt_ms`.

#### Indicadores de resultados

Porcentajes de aversión a la ambigüedad, de búsqueda de ambigüedad y de patrón de Ellsberg con tres colores.

#### Preguntas para la discusión en clase

- ¿Qué tendría que creer alguien para preferir la urna conocida en las dos apuestas?
- ¿En qué decisiones reales enfrenta ambigüedad y no solo riesgo?
- ¿Cómo influye la transparencia de la información en la confianza de los consumidores?

#### Referencias

Ellsberg, D. (1961). Risk, ambiguity, and the Savage axioms. *The Quarterly Journal of Economics, 75*(4), 643–669. https://doi.org/10.2307/1884324

### Ítems pendientes de la categoría C

- **C-47 · Sesgo de Disponibilidad.** El problema clásico (Tversky y Kahneman, 1973) depende de frecuencias de letras del inglés; traducirlo sin datos del español sería incorrecto.

---

## D. Psicología social y comportamiento colectivo

<a id="j61"></a>

### D-61 · Cascadas de Información

*Experimento clásico documentado* · módulo `cascades` · clave `information_cascades`

> Cada participante recibe una pista privada sobre cuál de dos urnas se usó y anuncia su predicción en orden, viendo las predicciones anteriores. Pronto puede convenir seguir a los demás e ignorar la propia pista, y el grupo entero puede quedar encadenado a una respuesta equivocada.

| Campo | Contenido |
| --- | --- |
| Nombre | Cascadas de Información (*Information Cascades*) |
| Categoría | D. Psicología social y comportamiento colectivo |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F7. Aprendizaje social secuencial |
| Participantes | 2 a 10 por grupo (6 por defecto, como en el diseño original) |
| Modalidades | Entre participantes (se completan grupos con agentes) |
| Duración estimada | 15 a 20 minutos para 6 a 10 rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Secuencial, con observación de las decisiones anteriores |

#### Descripción

El sistema elige al azar una de dos urnas. Cada integrante recibe en secreto una bola de esa urna, que funciona como una pista imperfecta, y luego, en un orden sorteado, anuncia qué urna cree que es. Cada persona ve las predicciones anteriores, pero no las pistas de los demás. Después de unas pocas predicciones coincidentes, puede ser racional ignorar la propia pista y sumarse a la mayoría: se forma una cascada, que puede estar equivocada.

#### Objetivos de aprendizaje

- Explicar por qué imitar a otros puede ser racional cuando las acciones revelan información privada.
- Aplicar la regla de Bayes a una secuencia de decisiones observadas.
- Discutir la fragilidad de las cascadas y sus aplicaciones: modas, adopción de tecnologías, corridas bancarias y reseñas en línea.

#### Fundamento teórico

Bikhchandani et al. (1992) mostraron que, cuando las personas deciden en secuencia y observan las acciones (no la información) de quienes decidieron antes, basta con que las dos primeras coincidan para que a las siguientes les convenga imitarlas aunque su pista indique lo contrario. Desde ese momento las acciones dejan de transmitir información y el grupo puede quedar encadenado a una respuesta errónea. Anderson y Holt (1997) llevaron el modelo al laboratorio con urnas cuya proporción de bolas del tipo correcto era 2/3, y encontraron que la mayoría de las decisiones seguía la predicción bayesiana y que se formaban cascadas con frecuencia, también algunas equivocadas.

#### Reglas implementadas

1. Urna A: proporción q de bolas «a»; urna B: proporción q de bolas «b». Se elige una urna con probabilidad 1/2 en cada ronda.
2. Cada integrante recibe una bola de la urna elegida, con reposición; las bolas son reproducibles con la semilla.
3. El orden de las predicciones se sortea en cada ronda; cada persona ve las predicciones anteriores.
4. Quien acierta gana el premio; quien no, gana 0.
5. Referencia bayesiana registrada para cada decisión: mientras la diferencia de pistas inferidas a favor de A (d) esté entre −1 y 1, cada predicción revela una pista; cuando |d| ≥ 2 hay cascada. Con la propia pista se predice A si d + s > 0, B si d + s < 0 y la propia pista si hay empate, la convención de Anderson y Holt (1997).

#### Variantes disponibles

Tamaño del grupo, composición de las urnas (2/3, 3/5 o 3/4) y premio. Pendiente para fases posteriores: decisión por mayoría y pagos que premian la conformidad (Hung y Plott, 2001).

#### Agentes programados

Bayesiano, sigue su pista y sigue a la mayoría.

#### Variables registradas

`precision`, `position`, `urn`, `signal`, `choice`, `followed_signal`, `public_diff`, `bayes_choice`, `bayes_consistent`, `cascade_situation`, `correct`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Porcentaje que sigue su pista, coincidencia con la predicción bayesiana, porcentaje que sigue la cascada cuando su pista la contradice, aciertos, y pista propia y aciertos según el turno.

#### Preguntas para la discusión en clase

- ¿Ignoró alguna vez su pista? ¿Fue un error?
- ¿Por qué la información del grupo deja de acumularse después de dos predicciones iguales?
- ¿Qué cambiaría si cada persona pudiera mostrar su bola además de su predicción?

#### Referencias

Anderson, L. R., & Holt, C. A. (1997). Information cascades in the laboratory. *American Economic Review, 87*(5), 847–862.

Bikhchandani, S., Hirshleifer, D., & Welch, I. (1992). A theory of fads, fashion, custom, and cultural change as informational cascades. *Journal of Political Economy, 100*(5), 992–1026. https://doi.org/10.1086/261849

Hung, A. A., & Plott, C. R. (2001). Information cascades: Replication and an extension to majority rule and conformity-rewarding institutions. *American Economic Review, 91*(5), 1508–1520. https://doi.org/10.1257/aer.91.5.1508

<a id="j62"></a>

### D-62 · Conformidad Social (paradigma de Asch)

*Simulación didáctica* · módulo `conformity` · clave `social_conformity`

> Los participantes comparan líneas después de ver las respuestas de una mayoría que, en algunos ensayos, se equivoca de forma unánime. La mayoría es simulada por el sistema y se revela al final. Mide cuánto cede el juicio individual ante la presión del grupo.

| Campo | Contenido |
| --- | --- |
| Nombre | Conformidad Social: paradigma de Asch (*Asch Conformity Paradigm*) |
| Categoría | D. Psicología social y comportamiento colectivo |
| Tipo | Simulación didáctica de un experimento clásico (mayoría simulada; incluye explicación posterior) |
| Familia mecánica | F7. Aprendizaje social secuencial |
| Participantes | Individual; se agregan los resultados de toda la sala |
| Modalidades | Individual, con asignación al azar a condición con mayoría o de control |
| Duración estimada | 10 minutos de tarea y 20 de discusión |
| Complejidad | 2 de 4 |
| Tipo de interacción | Individual, con presión social simulada |

#### Descripción

En cada ensayo, el participante ve una línea de referencia y tres líneas numeradas, y debe indicar cuál mide lo mismo. En la condición con mayoría, antes de responder ve las respuestas de varios «integrantes» que en realidad son simulados por el sistema: aciertan en los ensayos neutros y eligen todos la misma línea equivocada en los ensayos críticos. En la condición de control responde solo. Al terminar, cada participante recibe una explicación del procedimiento.

#### Objetivos de aprendizaje

- Distinguir la influencia normativa (querer encajar) de la informacional (creer que el grupo sabe más).
- Medir la conformidad comparando con un grupo de control y analizar las diferencias individuales.
- Reflexionar sobre la ética del engaño en investigación y la importancia de la explicación posterior.

#### Fundamento teórico

Asch (1956) pidió a estudiantes que compararan longitudes de líneas en presencia de un grupo de cómplices que, en ensayos preestablecidos, respondían de forma unánime e incorrecta. Una parte importante de las respuestas críticas coincidió con la mayoría equivocada, aunque la tarea era sencilla y casi nadie se equivocaba al responder solo; además, observó grandes diferencias entre personas: algunas nunca cedieron y otras lo hicieron casi siempre. El metaanálisis de Bond y Smith (1996) confirmó el efecto en 133 estudios de 17 países y encontró que la conformidad era mayor en culturas colectivistas y que había disminuido en los Estados Unidos desde los años cincuenta.

#### Diferencias con el estudio original

En el original, los cómplices estaban presentes físicamente y respondían en voz alta; aquí la mayoría es una lista de respuestas en pantalla. La presión social es más débil, por lo que cabe esperar menos conformidad que en Asch (1956). El juego es adecuado para ilustrar el fenómeno en clase y discutir su medición, no para replicar con precisión las magnitudes originales.

#### Consideraciones éticas

- El procedimiento contiene engaño: la mayoría es simulada. Al final se muestra automáticamente una explicación (*debriefing*) y RAM LAB registra en `participants.debriefed_at` cuándo la vio cada persona.
- Para uso en investigación, el protocolo debe contar con la aprobación de un comité de ética y un consentimiento que mencione que algunos aspectos del estudio se explicarán al final.
- En clase, conviene dedicar tiempo a conversar sobre la experiencia y recordar que ceder a la mayoría es una respuesta humana frecuente, no un defecto personal.

#### Reglas implementadas

1. Entre 6 y 18 ensayos; los dos primeros siempre son neutros y los críticos se sortean entre los restantes.
2. La línea correcta mide lo mismo que la de referencia; las otras dos difieren entre un 18 % y un 35 %, una por exceso y otra por defecto.
3. La mayoría simulada (3 a 12 integrantes) acierta en los ensayos neutros y elige de forma unánime una línea errónea en los críticos.
4. Condición: asignación aleatoria simple por participante, o todos en una misma condición.

#### Agentes programados

Independiente y conformista, solo para sustituciones o pruebas.

#### Variables registradas

`arm`, `n_trials`, `n_critical`, `errors_critical`, `conformed`, `conformity_rate`, `any_conformity`, `errors_neutral`, `round`, `rt_ms`; además, la fecha de la explicación posterior en `participants.debriefed_at`.

#### Indicadores de resultados

Porcentaje de ensayos críticos con la línea de la mayoría en cada condición, porcentaje de personas que cedieron al menos una vez y distribución del número de conformidades.

#### Preguntas para la discusión en clase

- ¿Qué pensó cuando la mayoría eligió una línea que a usted le parecía incorrecta?
- ¿Cedió por dudar de su percepción o por no querer contradecir al grupo?
- ¿Qué situaciones de la vida académica o laboral tienen esta estructura?

#### Referencias

Asch, S. E. (1956). Studies of independence and conformity: I. A minority of one against a unanimous majority. *Psychological Monographs: General and Applied, 70*(9), 1–70. https://doi.org/10.1037/h0093718

Bond, R., & Smith, P. B. (1996). Culture and conformity: A meta-analysis of studies using Asch's (1952b, 1956) line judgment task. *Psychological Bulletin, 119*(1), 111–137. https://doi.org/10.1037/0033-2909.119.1.111

<a id="j63"></a>

### D-63 · Influencia Social en Estimaciones (sabiduría de las multitudes)

*Experimento clásico documentado* · módulo `social_influence` · clave `social_influence_estimates` · también cubre D-79

> El grupo estima varias veces una misma cantidad. Entre rondas, cada persona puede ver el promedio del grupo, todas las estimaciones o nada. Permite observar cómo la influencia social reduce la diversidad de opiniones y si eso mejora o empeora la precisión colectiva.

| Campo | Contenido |
| --- | --- |
| Nombre | Influencia Social en Estimaciones: sabiduría de las multitudes (*Social Influence and the Wisdom of Crowds*) |
| Categoría | D. Psicología social y comportamiento colectivo |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F6. Concurso de estimación agregada |
| Participantes | De 2 a toda la sala en un mismo grupo |
| Modalidades | Entre participantes |
| Duración estimada | 10 a 15 minutos para 5 rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, repetida, con retroalimentación social |

#### Descripción

El grupo estima varias veces la misma cantidad. Entre una ronda y otra, cada persona ve, según la condición, nada, el promedio del grupo o todas las estimaciones. Permite observar si las opiniones convergen, si esa convergencia mejora la precisión del grupo y qué pasa con la diversidad de opiniones.

#### Objetivos de aprendizaje

- Comprender el efecto de la sabiduría de las multitudes y por qué depende de la independencia de las estimaciones.
- Distinguir precisión individual, precisión colectiva y diversidad.
- Discutir cómo la información social (encuestas, reseñas, promedios publicados) puede reducir la diversidad sin mejorar las decisiones.

#### Fundamento teórico

Galton (1907) observó que la mediana de cerca de 800 estimaciones del peso de un buey se aproximaba notablemente al valor real. Ese efecto depende de que los errores individuales se compensen, lo que exige diversidad e independencia. Lorenz et al. (2011) pidieron a 144 personas que respondieran preguntas de cantidades durante cinco rondas, sin información sobre los demás, con el promedio del grupo o con todas las estimaciones. La influencia social redujo la diversidad de las respuestas sin mejorar la precisión colectiva y aumentó la confianza de los participantes: describieron así tres formas en que la influencia social puede socavar la sabiduría de las multitudes.

#### Reglas implementadas

1. El docente define la pregunta, su unidad y el valor verdadero.
2. En cada ronda, todos estiman al mismo tiempo; a partir de la segunda ven su estimación anterior y, según la condición, el promedio del grupo o todas las estimaciones ordenadas.
3. Precisión por ronda: premio × máx(0, 1 − |estimación − verdad| / verdad). Para no revelar entre rondas cuán cerca se está de la verdad, la suma de todas las rondas se acredita en la última; el valor verdadero se muestra al final.
4. Errores en escala logarítmica, |ln(estimación / verdad)|, y diversidad como desviación estándar de ln(estimación), siguiendo a Lorenz et al. (2011).

#### Variantes disponibles

Pregunta, unidad, valor verdadero, condición de información y premio. La pregunta por defecto (frontera entre Bolivia y Brasil) usa 3.423 km; otras fuentes dan 3.403 km, una diferencia irrelevante para la tarea.

#### Agentes programados

Se acerca al promedio y firme, solo para sustituciones o pruebas.

#### Variables registradas

`info`, `estimate`, `prev_estimate`, `change_pct`, `log_error`, `group_n`, `group_mean`, `group_median`, `group_geomean`, `group_sd_log`, `truth`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Mediana inicial y final frente a la verdad, diversidad en la primera y en la última ronda, error individual medio y error de la mediana por ronda.

#### Preguntas para la discusión en clase

- ¿Cambió su estimación al ver las de los demás? ¿Por qué?
- ¿El grupo se acercó a la verdad o solo se puso de acuerdo?
- ¿Qué implicaciones tiene esto para las encuestas de opinión, las reseñas o las reuniones de equipo?

#### Referencias

Galton, F. (1907). Vox populi. *Nature, 75*, 450–451. https://doi.org/10.1038/075450a0

Lorenz, J., Rauhut, H., Schweitzer, F., & Helbing, D. (2011). How social influence can undermine the wisdom of crowd effect. *Proceedings of the National Academy of Sciences, 108*(22), 9020–9025. https://doi.org/10.1073/pnas.1008636108

<a id="j65"></a>

### D-65 · Cooperación Colectiva bajo Riesgo (dilema de riesgo colectivo)

*Experimento clásico documentado* · módulo `collective_risk` · clave `collective_risk` · también cubre G-116, G-122

> Un grupo debe reunir, a lo largo de varias rondas, una meta de aportes a una cuenta común. Si no la alcanza, todos pueden perder lo que guardaron. Representa problemas como el cambio climático: el beneficio es colectivo, el costo es individual y el daño es incierto.

| Campo | Contenido |
| --- | --- |
| Nombre | Cooperación Colectiva bajo Riesgo: dilema de riesgo colectivo (*Collective-Risk Social Dilemma*) |
| Categoría | D. Psicología social y comportamiento colectivo (también G, n.º 116 y 122) |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F5. Contribución o extracción grupal |
| Participantes | 2 a 10 por grupo (6 por defecto, como en el diseño original) |
| Modalidades | Entre participantes (se completan grupos con agentes) |
| Duración estimada | 15 a 20 minutos para 10 rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea y grupal, acumulativa |

#### Descripción

Cada integrante empieza con una dotación y, ronda tras ronda, decide cuánto aportar a una cuenta común. Si al final la cuenta alcanza una meta, todos conservan lo que no aportaron; si no la alcanza, con una probabilidad alta todos lo pierden. Cada uno preferiría que los demás aporten, pero si el grupo no llega, el daño es para todos.

#### Objetivos de aprendizaje

- Analizar dilemas sociales con umbral y riesgo, como el cambio climático o la prevención de desastres.
- Observar la dinámica de los aportes: aprovechamiento, compensación y aportes de último momento.
- Discutir cómo cambia la cooperación según la probabilidad de pérdida.

#### Fundamento teórico

Milinski et al. (2008) formaron grupos de seis personas con 40 euros cada una, que durante diez rondas podían aportar 0, 2 o 4 euros a una cuenta para el clima. Si la cuenta reunía 120 euros, conservaban lo restante; si no, lo perdían con una probabilidad del 90 %, el 50 % o el 10 %, según el tratamiento. Con riesgo del 90 %, alrededor de la mitad de los grupos alcanzó la meta; con riesgos menores casi ninguno lo hizo. Los autores concluyeron que la cooperación aparece solo cuando el riesgo percibido es alto, e incluso entonces falla con frecuencia.

#### Reglas implementadas

1. Dotación E, aportes posibles por ronda: 0, m/2 o m (por defecto 40, y 0, 2 o 4), sin superar lo que queda.
2. Meta: porcentaje configurable de la dotación total del grupo (por defecto 50 %, es decir, 120 con seis personas).
3. En la última ronda: si la cuenta común alcanza la meta, cada persona recibe lo que conservó; si no, con probabilidad p todos reciben 0. El sorteo es reproducible con la semilla.
4. En las rondas anteriores el pago registrado es 0. El emparejamiento es fijo y la regla de pago es la suma, porque el juego es una sola historia acumulativa.

#### Variantes disponibles

Tamaño del grupo, dotación, aporte máximo, meta, probabilidad de pérdida y visibilidad de los aportes individuales. La cantidad de rondas se define en el desarrollo de la partida (10 en el diseño original).

#### Agentes programados

Parte justa, aprovechado, generoso y aleatorio.

#### Variables registradas

`contribution`, `my_total`, `group_total`, `target`, `risk`, `reached`, `disaster`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Porcentaje de grupos que alcanzan la meta, aporte medio frente a la parte justa, pérdidas ocurridas, evolución de la cuenta común frente al camino de la parte justa y aporte medio por ronda.

#### Preguntas para la discusión en clase

- ¿Aportó su parte justa desde el principio o esperó a ver qué hacían los demás?
- ¿Cómo cambiaría su conducta si el riesgo de pérdida fuera del 10 %?
- ¿Qué tiene en común este juego con la negociación climática internacional?

#### Referencias

Milinski, M., Sommerfeld, R. D., Krambeck, H.-J., Reed, F. A., & Marotzke, J. (2008). The collective-risk social dilemma and the prevention of simulated dangerous climate change. *Proceedings of the National Academy of Sciences, 105*(7), 2291–2294. https://doi.org/10.1073/pnas.0709546105

<a id="j66"></a>

### D-66 · Identidad Grupal (paradigma del grupo mínimo)

*Experimento clásico documentado* · módulo `minimal_group` · clave `group_identity`

> Los participantes se dividen en dos grupos según un criterio trivial, la preferencia entre dos estilos de imágenes abstractas, y luego reparten puntos entre personas anónimas de su grupo y del otro. Basta esa categorización mínima para que aparezca el favoritismo hacia el propio grupo.

| Campo | Contenido |
| --- | --- |
| Nombre | Identidad Grupal: paradigma del grupo mínimo (*Minimal Group Paradigm*) |
| Categoría | D. Psicología social y comportamiento colectivo |
| Tipo | Experimento clásico documentado (adaptación) |
| Familia mecánica | F2. Experimento de encuadre o manipulación |
| Participantes | Toda la sala (mínimo 4) |
| Modalidades | Entre participantes |
| Duración estimada | 10 a 15 minutos y 20 de discusión |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, en dos etapas |

#### Descripción

Los participantes eligen entre pares de imágenes abstractas de dos estilos y quedan divididos en el grupo Geométrico y el grupo Orgánico. Luego reparten puntos entre personas anónimas: a veces entre alguien de su grupo y alguien del otro, a veces entre dos personas del mismo grupo. Nadie se beneficia de sus propias decisiones. Aun así, suele aparecer el favoritismo hacia el propio grupo.

#### Objetivos de aprendizaje

- Comprender que la mera categorización puede bastar para producir favoritismo endogrupal.
- Relacionar el resultado con la teoría de la identidad social.
- Discutir aplicaciones al trabajo en equipos, la lealtad de marca y los conflictos entre grupos.

#### Fundamento teórico

Tajfel et al. (1971) dividieron a adolescentes en grupos según una preferencia trivial entre pinturas de Klee y Kandinsky, sin interacción, sin historia común y sin beneficio personal. Al repartir recompensas entre miembros anónimos, favorecieron sistemáticamente al propio grupo e incluso prefirieron maximizar la diferencia a su favor antes que el beneficio total. Chen y Li (2009) indujeron identidades grupales de forma similar en un laboratorio de economía y estimaron que los participantes daban más peso a los pagos de los miembros de su grupo y eran más recíprocos con ellos.

#### Reglas implementadas

1. Etapa 1: cada persona elige su imagen preferida en entre 3 y 10 pares. Las imágenes son composiciones abstractas originales, generadas por RAM LAB, de estilo geométrico u orgánico; el lado en que aparece cada estilo se sortea.
2. Formación de grupos: por el estilo más elegido (los empates se sortean) o al azar, informándolo. Si un grupo queda con menos de dos integrantes, se reasignan personas al azar.
3. Etapa 2: cada persona reparte un monto par entre dos personas en hasta cuatro decisiones: dos entre grupos (en orden de presentación sorteado), una dentro del propio grupo y una dentro del otro.
4. El pago de cada persona es la suma de lo que le asignan los demás.

#### Diferencias con el estudio original

Se reemplazan las pinturas por imágenes originales y las matrices de Tajfel por repartos continuos de un monto, más simples de responder desde un teléfono. El indicador principal es la proporción asignada al propio grupo en los repartos entre grupos, en la línea de Chen y Li (2009).

#### Agentes programados

Favorece a su grupo, equitativo y aleatorio.

#### Variables registradas

`assignment`, `my_group`, `pref_geometric`, `group_size_own`, `ingroup_share`, `in_in_gap`, `out_out_gap`, `received`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Proporción media dada al propio grupo (50 % indica ausencia de favoritismo), porcentaje de personas que favorecen a su grupo y distribución de esa proporción.

#### Preguntas para la discusión en clase

- ¿Sintió alguna afinidad con su grupo? ¿Por qué, si el criterio era trivial?
- ¿Qué cambiaría si los grupos se formaran por la carrera o la ciudad de origen?
- ¿Cómo usan las marcas y las organizaciones esta tendencia?

#### Referencias

Chen, Y., & Li, S. X. (2009). Group identity and social preferences. *American Economic Review, 99*(1), 431–457. https://doi.org/10.1257/aer.99.1.431

Tajfel, H., Billig, M. G., Bundy, R. P., & Flament, C. (1971). Social categorization and intergroup behaviour. *European Journal of Social Psychology, 1*(2), 149–178. https://doi.org/10.1002/ejsp.2420010202

<a id="j67"></a>

### D-67 · Juego de Cooperación Intergrupal (dilema del prisionero entre equipos)

*Experimento clásico documentado* · módulo `intergroup` · clave `intergroup_cooperation`

> Dos equipos compiten: aportar beneficia a los compañeros y perjudica al otro equipo, pero le cuesta a quien aporta. Puede compararse con el mismo dilema sin equipo rival. En el laboratorio se coopera más cuando el dilema está dentro de un conflicto entre grupos (Bornstein y Ben-Yossef, 1994).

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Cooperación Intergrupal (dilema del prisionero intergrupal) |
| Categoría | D. Psicología social y comportamiento colectivo |
| Tipo | Experimento clásico documentado (versión lineal con valores propios) |
| Familia mecánica | F5. Contribución grupal |
| Participantes | 6 por grupo (dos equipos de 3) o 3 en el control de un solo equipo |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 10 a 20 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, de una ronda o repetida |

#### Descripción

Dos equipos compiten. Cada integrante decide si aporta a su equipo, lo que le cuesta su dotación. Cada aporte beneficia a todos los compañeros y perjudica, en la misma medida, a cada integrante del otro equipo. Individualmente conviene no aportar; para el equipo conviene que todos aporten; y si aportan todos en ambos equipos, todos terminan peor que si nadie aporta. Una condición de control elimina el equipo rival.

#### Objetivos de aprendizaje

- Explicar cómo un conflicto entre grupos puede aumentar la cooperación dentro de cada grupo.
- Identificar el costo colectivo de esa cooperación cuando los dos grupos compiten.
- Comparar el dilema dentro de un grupo con el mismo dilema inserto en una competencia.

#### Fundamento teórico

Bornstein y Ben-Yossef (1994) compararon un dilema del prisionero intergrupal con un dilema de un solo grupo que tenía la misma estructura de incentivos dentro del grupo. En la jugada única, la cooperación fue mayor en el dilema intergrupal, aunque allí cooperar era colectivamente ineficiente. RAM LAB implementa una versión lineal con valores propios (no los del artículo) que cumple las tres propiedades del dilema intergrupal: no aportar es dominante (k < E), el equipo gana si todos aportan (n · k > E) y la cooperación de ambos equipos se anula entre sí. El pago por ronda es base + (1 − c) · E + k · (aportantes propios − aportantes rivales); en el control, base + (1 − c) · E + k · aportantes propios.

#### Reglas implementadas

1. Se forman dos equipos de n personas (o uno solo en el control).
2. Cada persona decide en simultáneo si aporta.
3. Se calcula el pago con la fórmula indicada; cada persona ve cuántos aportaron en cada equipo.

#### Variantes disponibles

Estructura (dos equipos o un equipo), integrantes por equipo (2 a 5), dotación, efecto k, monto fijo, rondas y emparejamiento. La configuración valida que se cumplan las condiciones del dilema.

#### Agentes programados

Condicional (aporta si la mayoría de su equipo aportó la ronda anterior), leal al equipo, individualista y aleatorio.

#### Variables registradas

`structure`, `team`, `contribute`, `team_contributors`, `rival_contributors`, `team_size`, `rt_ms`.

#### Indicadores de resultados

Porcentaje de aportes por estructura y por ronda.

#### Preguntas para la discusión en clase

- ¿Aportó más cuando había un equipo rival? ¿Por qué?
- ¿Quién gana, en términos colectivos, cuando los dos equipos aportan?
- ¿Qué conflictos reales (empresas, partidos, áreas de una organización) tienen esta estructura?

#### Referencias

Bornstein, G., & Ben-Yossef, M. (1994). Cooperation in intergroup and single-group social dilemmas. *Journal of Experimental Social Psychology, 30*(1), 52–67. https://doi.org/10.1006/jesp.1994.1003

<a id="j69"></a>

### D-69 · Reputación (puntaje de imagen y reciprocidad indirecta)

*Experimento clásico documentado* · módulo `reputation` · clave `reputation_image_scoring`

> En cada ronda, cada persona decide si ayuda, con un costo propio, a otra que nunca podrá devolverle el favor directamente. Antes de decidir ve su reputación: cuántas veces ayudó a otros. Si la gente ayuda más a quien tiene buena reputación, cooperar se vuelve conveniente.

| Campo | Contenido |
| --- | --- |
| Nombre | Reputación: puntaje de imagen y reciprocidad indirecta (*Image Scoring*) |
| Categoría | D. Psicología social y comportamiento colectivo |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F3. Diádico secuencial (con reasignación de parejas en cada ronda) |
| Participantes | De 3 a toda la sala |
| Modalidades | Entre participantes |
| Duración estimada | 15 minutos para 8 a 12 rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, repetida, con información de reputación |

#### Descripción

En cada ronda, cada persona decide si ayuda a otra, asignada al azar, que nunca puede devolverle el favor directamente. Ayudar cuesta poco al donante y vale mucho para quien recibe. Antes de decidir, el donante ve la reputación del receptor: cuántas veces ayudó a otros. Si las personas ayudan más a quien tiene buena reputación, ser generoso se vuelve una inversión.

#### Objetivos de aprendizaje

- Distinguir la reciprocidad directa («te ayudo porque me ayudaste») de la indirecta («ayudo a quien ayuda»).
- Analizar el papel de la reputación en la cooperación entre desconocidos.
- Relacionar el mecanismo con calificaciones de vendedores, reseñas y sistemas de reputación en plataformas.

#### Fundamento teórico

Nowak y Sigmund (1998) mostraron con modelos evolutivos que la cooperación puede mantenerse sin encuentros repetidos si cada individuo tiene un puntaje de imagen visible y los demás ayudan a quienes tienen buen puntaje. Wedekind y Milinski (2000) lo pusieron a prueba con estudiantes que jugaban con seudónimos, en parejas que no se repetían: las donaciones fueron más frecuentes hacia quienes habían sido generosos antes.

#### Reglas implementadas

1. En cada ronda los integrantes se ordenan al azar en un ciclo: cada uno dona a quien le sigue y recibe de quien le precede. Con tres o más integrantes, nadie dona a quien le dona en la misma ronda.
2. Ayudar cuesta c al donante y da b > c al receptor.
3. Información sobre el receptor: puntaje de imagen (veces que ayudó − veces que no ayudó), sus últimas tres decisiones o ninguna información (control).
4. Saldo inicial en la primera ronda; luego cada ronda suma b por ayuda recibida y resta c por ayuda dada.

#### Variantes disponibles

Tamaño del grupo, tipo de información, beneficio, costo y saldo inicial. Con solo dos integrantes el ciclo hace que se donen entre sí; conviene usar al menos tres.

#### Agentes programados

Discriminador (ayuda si el puntaje es igual o mayor que 0), siempre ayuda, nunca ayuda y aleatorio.

#### Variables registradas

`info`, `gave`, `recipient_score`, `own_score`, `received`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Porcentaje de ayuda, ayuda según el puntaje del receptor (desde la segunda ronda) y ayuda por ronda.

#### Preguntas para la discusión en clase

- ¿Miró el puntaje antes de decidir? ¿Por qué?
- ¿Ayudar a alguien con mal puntaje le parece justo o ingenuo?
- ¿Qué problemas tienen los sistemas de reputación reales (reseñas falsas, castigo injusto)?

#### Referencias

Nowak, M. A., & Sigmund, K. (1998). Evolution of indirect reciprocity by image scoring. *Nature, 393*(6685), 573–577. https://doi.org/10.1038/31225

Wedekind, C., & Milinski, M. (2000). Cooperation through image scoring in humans. *Science, 288*(5467), 850–852. https://doi.org/10.1126/science.288.5467.850

<a id="j70"></a>

### D-70 · Reciprocidad: Intercambio de Regalos

*Experimento clásico documentado* · módulo `gift_exchange` · clave `gift_exchange` · también cubre A-12

> Una empresa ofrece un salario y el trabajador decide cuánto esfuerzo costoso entrega. Como el esfuerzo no puede exigirse, la teoría predice salario mínimo y esfuerzo mínimo; en el laboratorio, salarios más altos suelen recibir más esfuerzo.

| Campo | Contenido |
| --- | --- |
| Nombre | Reciprocidad: Intercambio de Regalos (*Gift Exchange Game*) |
| Categoría | D. Psicología social y comportamiento colectivo (también A, n.º 12, y F) |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F3. Diádico secuencial |
| Participantes | Parejas: Empresa y Trabajador |
| Modalidades | Entre participantes o individual contra un agente |
| Duración estimada | 15 a 20 minutos para 6 a 10 rondas |
| Complejidad | 2 de 4 |
| Tipo de interacción | Secuencial y diádica |

#### Descripción

Una empresa ofrece un salario y, opcionalmente, pide un nivel de esfuerzo que no puede exigir. El trabajador decide cuánto esfuerzo entrega: más esfuerzo le cuesta más a él y le rinde más a la empresa. Si ambos fueran egoístas, la empresa pagaría el mínimo y el trabajador daría el mínimo; el juego muestra cuánto pesa la reciprocidad.

#### Objetivos de aprendizaje

- Comprender la hipótesis del intercambio de regalos y los salarios de eficiencia.
- Medir la reciprocidad positiva como relación entre salario y esfuerzo.
- Discutir sus consecuencias para la gestión de personas: incentivos, contratos incompletos y clima laboral.

#### Fundamento teórico

Akerlof (1982) propuso que los contratos laborales funcionan en parte como un intercambio de regalos: la empresa paga más que el salario de mercado y los trabajadores responden con más esfuerzo que el mínimo exigible. Fehr et al. (1993) lo pusieron a prueba en mercados experimentales: los trabajadores respondieron a salarios más altos con más esfuerzo y las empresas pagaron salarios por encima del nivel que vaciaba el mercado. RAM LAB usa los parámetros de ese diseño, tal como los reproducen Hannan et al. (2002): ganancia de la empresa (v − w)·e con v = 120, ganancia del trabajador w − c(e) − 20 y la escala de costos del esfuerzo de 0 a 18.

#### Reglas implementadas

1. La Empresa ofrece un salario entero entre el mínimo (20 por defecto) y v, y, si está activado, un esfuerzo deseado no vinculante.
2. El Trabajador elige el esfuerzo entre 0,1 y 1, en pasos de 0,1. Costos: 0, 1, 2, 4, 6, 8, 10, 12, 15 y 18.
3. Empresa: (v − salario) × esfuerzo. Trabajador: salario − costo del esfuerzo − costo fijo.

#### Variantes disponibles

Valor del trabajo (v), salario mínimo, costo fijo y esfuerzo deseado. Es una versión bilateral: no incluye el mercado con exceso de trabajadores del estudio original.

#### Agentes programados

Recíproco, egoísta, generoso y aleatorio.

#### Variables registradas

`wage`, `desired_effort`, `effort`, `effort_cost`, `employer_payoff`, `worker_payoff`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Salario y esfuerzo medios frente al equilibrio egoísta, porcentaje de esfuerzo mínimo, pendiente descriptiva esfuerzo-salario, diagrama de dispersión y evolución por ronda.

#### Preguntas para la discusión en clase

- Como Empresa, ¿por qué ofreció más que el mínimo?
- Como Trabajador, ¿qué hizo cuando el salario era bajo? ¿Y cuando era alto?
- ¿Qué pasaría si la Empresa pudiera sancionar el bajo esfuerzo?

#### Referencias

Akerlof, G. A. (1982). Labor contracts as partial gift exchange. *The Quarterly Journal of Economics, 97*(4), 543–569. https://doi.org/10.2307/1885099

Fehr, E., Kirchsteiger, G., & Riedl, A. (1993). Does fairness prevent market clearing? An experimental investigation. *The Quarterly Journal of Economics, 108*(2), 437–459. https://doi.org/10.2307/2118338

Hannan, R. L., Kagel, J. H., & Moser, D. V. (2002). Partial gift exchange in an experimental labor market: Impact of subject population differences, productivity differences, and effort requests on behavior. *Journal of Labor Economics, 20*(4), 923–951. https://doi.org/10.1086/342894

<a id="j72"></a>

### D-72 · Juego de Liderazgo (liderar con el ejemplo)

*Experimento clásico documentado* · módulo `public_goods` · clave `leading_by_example` · también cubre F-105

> Juego de bienes públicos en el que una persona líder aporta primero y las demás deciden después de ver su aporte. Permite estudiar si el ejemplo del líder eleva la cooperación del grupo (Güth, Levati, Sutter y van der Heijden, 2007).

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Liderazgo (liderar con el ejemplo en bienes públicos) |
| Categoría | D. Psicología social y comportamiento colectivo (también F-105) |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F5. Contribución grupal |
| Participantes | 3 a 8 por grupo |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 15 a 25 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Secuencial: primero el líder, luego el resto en simultáneo |

#### Descripción

Es el juego de bienes públicos con un líder: una persona del grupo aporta primero y los demás ven su aporte antes de decidir. El juego permite observar si el ejemplo del líder arrastra a los seguidores y si estos aportan menos que el líder.

#### Objetivos de aprendizaje

- Describir el liderazgo por ejemplo como mecanismo para sostener la cooperación.
- Medir la relación entre el aporte del líder y el de los seguidores.
- Discutir los límites del ejemplo cuando los seguidores aportan sistemáticamente menos.

#### Fundamento teórico

Güth, Levati, Sutter y van der Heijden (2007) compararon grupos con y sin líder en un juego de bienes públicos repetido. La presencia de un líder que aporta primero aumentó las contribuciones; los seguidores tendieron a imitar al líder, aunque por debajo de su aporte. No hubo diferencias significativas entre un líder fijo y uno rotativo. RAM LAB implementa el tratamiento básico de líder fijo, sin la facultad de excluir que los autores estudiaron en otra condición.

#### Reglas implementadas

1. Al formar el grupo se designa un líder.
2. El líder decide su aporte; los demás lo ven y luego deciden en simultáneo.
3. El pago es el de bienes públicos lineal: lo que se conserva más la parte que corresponde del fondo multiplicado.

#### Variantes disponibles

Tamaño del grupo, dotación, multiplicador, rondas, información de retroalimentación y emparejamiento. El castigo está desactivado en esta publicación.

#### Agentes programados

Condicional (como seguidor, iguala el aporte del líder), aprovechador, aporte total y aleatorio.

#### Variables registradas

`contribution`, `contribution_pct`, `is_leader`, `leader_contribution`, `group_total`, `others_avg`, `group_size`, `mpcr`, `rt_ms`.

#### Indicadores de resultados

Aporte medio de líderes y seguidores, y diagrama de dispersión del aporte de cada seguidor frente al del líder.

#### Preguntas para la discusión en clase

- ¿Los seguidores igualaron, superaron o quedaron por debajo del líder?
- ¿Qué pasa con el grupo cuando el líder aporta poco?
- ¿Qué tiene que hacer un líder para que su ejemplo funcione?

#### Referencias

Güth, W., Levati, M. V., Sutter, M., & van der Heijden, E. (2007). Leading by example with and without exclusion power in voluntary contribution experiments. *Journal of Public Economics, 91*(5–6), 1023–1042. https://doi.org/10.1016/j.jpubeco.2006.10.007

<a id="j74"></a>

### D-74 · Juego de Polarización de Grupo (decisiones antes y después de discutir)

*Experimento clásico documentado* · módulo `polarization` · clave `group_polarization`

> Cada persona responde dilemas de elección entre una opción segura y una arriesgada, conversa con su grupo por chat y vuelve a responder. Tras discutir, las posiciones suelen volverse más extremas en la dirección que el grupo ya prefería (Moscovici y Zavalloni, 1969; Isenberg, 1986).

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Polarización de Grupo (decisiones antes y después de discutir) |
| Categoría | D. Psicología social y comportamiento colectivo |
| Tipo | Experimento clásico documentado (formato de dilemas de elección con ítems propios) |
| Familia mecánica | F5. Interacción grupal con conversación |
| Participantes | 3 a 6 por grupo (4 por defecto) |
| Modalidades | Entre participantes (requiere personas reales; los agentes no conversan) |
| Duración estimada | 15 a 20 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Respuesta individual, discusión por chat y nueva respuesta individual |

#### Descripción

Cada persona lee cuatro situaciones en las que alguien debe elegir entre una opción segura y otra más atractiva pero arriesgada, e indica la probabilidad mínima de éxito que exigiría para recomendar la arriesgada (1, 3, 5, 7 o 9 de 10, o «solo si es segura»). Luego el grupo conversa por chat durante un tiempo limitado y cada persona vuelve a responder sola.

#### Objetivos de aprendizaje

- Distinguir el «desplazamiento hacia el riesgo» de la polarización de grupo.
- Explicar los dos mecanismos clásicos: argumentos persuasivos y comparación social.
- Reconocer la polarización en contextos actuales (comités, redes sociales, equipos de trabajo).

#### Fundamento teórico

Los primeros estudios, iniciados por Stoner en 1961, observaron que las decisiones tomadas después de discutir en grupo eran más arriesgadas que las individuales: el llamado desplazamiento hacia el riesgo (Wallach, Kogan y Bem, 1962). Moscovici y Zavalloni (1969) mostraron que el fenómeno es más general: la discusión intensifica la posición que el grupo ya tenía, hacia el riesgo o hacia la cautela. Isenberg (1986) revisó la evidencia con un metanálisis y encontró apoyo tanto para la explicación por comparación social como para la de argumentos persuasivos. RAM LAB usa el formato de los dilemas de elección con cuatro situaciones redactadas para el contexto local, por lo que no se comparan cifras con los estudios originales; se analiza la dirección del cambio.

#### Reglas implementadas

1. Respuesta individual a las cuatro situaciones.
2. Discusión por chat del grupo; termina cuando todos pulsan «Terminé de conversar» o vence el plazo.
3. Nueva respuesta individual; cada persona ve lo que respondió antes.
4. Se calcula el cambio individual (después − antes) y si la persona se movió en la dirección inicial del grupo respecto del centro de la escala (5,5).

#### Variantes disponibles

Tamaño del grupo y duración máxima de la discusión. Una sola ronda.

#### Agentes programados

Estable: responde lo mismo antes y después y no escribe. Se recomienda jugar solo con personas.

#### Variables registradas

`pre_*` y `post_*` por situación, `pre_mean`, `post_mean`, `shift`, `group_pre_mean`, `toward_group`, `rt_ms`. Los mensajes del chat se descargan aparte desde la página de la sesión (CSV con códigos anónimos).

#### Indicadores de resultados

Cambio medio, porcentaje de movimientos hacia la tendencia inicial del grupo y promedios antes y después por situación.

#### Preguntas para la discusión en clase

- ¿Su grupo terminó más arriesgado, más prudente o igual que al inicio?
- ¿Qué argumentos lo hicieron cambiar? ¿O cambió por ver lo que pensaban los demás?
- ¿Dónde ve hoy grupos que se vuelven más extremos al conversar entre parecidos?

#### Referencias

Isenberg, D. J. (1986). Group polarization: A critical review and meta-analysis. *Journal of Personality and Social Psychology, 50*(6), 1141–1151. https://doi.org/10.1037/0022-3514.50.6.1141

Moscovici, S., & Zavalloni, M. (1969). The group as a polarizer of attitudes. *Journal of Personality and Social Psychology, 12*(2), 125–135. https://doi.org/10.1037/h0027568

Wallach, M. A., Kogan, N., & Bem, D. J. (1962). Group influence on individual risk taking. *The Journal of Abnormal and Social Psychology, 65*(2), 75–86. https://doi.org/10.1037/h0044376

<a id="j76"></a>

### D-76 · Juego de Rumores (cadena de reproducción serial)

*Experimento clásico documentado* · módulo `serial_reproduction` · clave `rumor_chain` · también cubre D-75

> Una noticia pasa de persona en persona: cada una la lee, la escribe de memoria y su versión es lo único que recibe la siguiente. Permite ver cómo el mensaje se acorta, conserva pocos detalles y se acomoda a lo esperable, como describieron Allport y Postman (1947).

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

#### Descripción

Un mensaje breve, del estilo de una noticia local, pasa de persona en persona. La primera lo lee y lo escribe de memoria; cada persona siguiente lee solo la versión anterior. Al final, todos ven el original y las versiones de cada eslabón.

#### Objetivos de aprendizaje

- Describir los procesos de nivelación, acentuación y asimilación en la transmisión de rumores.
- Relacionar la pérdida y la distorsión de información con la difusión de noticias falsas y rumores en organizaciones y redes.
- Practicar la codificación de textos para medir la fidelidad de un mensaje.

#### Fundamento teórico

Bartlett (1932) introdujo el método de reproducción serial para estudiar cómo el recuerdo reconstruye la información según los esquemas de quien recuerda. Allport y Postman (1947) lo aplicaron a los rumores: en sus cadenas, la mayor parte de los detalles desaparecía rápidamente; alrededor del 70 % se perdía en las primeras cinco o seis transmisiones. Describieron tres procesos: la nivelación (el relato se acorta y se simplifica), la acentuación (se retienen y destacan pocos detalles) y la asimilación (el relato se acomoda a lo que la persona espera o considera coherente). RAM LAB usa dos mensajes redactados para el contexto local, con unos 20 detalles verificables cada uno.

#### Reglas implementadas

1. El orden de la cadena es el orden de los integrantes del grupo.
2. Cada eslabón lee el texto recibido hasta pulsar «Terminé de leer» o hasta que vence el tiempo; desde entonces el servidor deja de enviarle ese texto.
3. Escribe su versión (hasta 2.000 caracteres), que pasa al siguiente eslabón.
4. Si un eslabón no escribe (por desconexión), el siguiente recibe la última versión válida.

#### Variantes disponibles

Largo de la cadena, tiempo de lectura y mensaje inicial (incidente en el mercado o anuncio en la universidad).

#### Agentes programados

Resume: conserva aproximadamente las dos terceras partes de las oraciones que recibe. Sirve para completar una cadena corta; se recomienda jugar con personas.

#### Variables registradas

`position`, `story`, `words_in`, `words_out`, `details_out`, `details_total`, `missing`, `rt_ms`. Los textos completos están en la exportación de decisiones.

#### Indicadores de resultados

Palabras y porcentaje de detalles conservados en cada eslabón. La codificación de detalles es automática por palabras clave y, por tanto, aproximada: puede contar un detalle mal recordado o pasar por alto un sinónimo. Para investigación, conviene codificar a mano con los textos exportados.

#### Preguntas para la discusión en clase

- ¿Qué detalles sobrevivieron hasta el final y cuáles desaparecieron primero?
- ¿Apareció algo que no estaba en el original? ¿De dónde salió?
- ¿Cómo se parece esta cadena a la forma en que circula una noticia por mensajería?

#### Referencias

Allport, G. W., & Postman, L. (1947). *The psychology of rumor*. Henry Holt.

Bartlett, F. C. (1932). *Remembering: A study in experimental and social psychology*. Cambridge University Press.

<a id="j80"></a>

### D-80 · Cooperación bajo Incertidumbre (dilema repetido con errores)

*Experimento clásico documentado* · módulo `prisoners` · clave `cooperation_uncertainty`

> Dilema del prisionero repetido de duración indefinida en el que, por azar, a veces se ejecuta la acción contraria a la elegida. Permite estudiar si las estrategias que perdonan errores sostienen la cooperación mejor que las que castigan de inmediato (Fudenberg, Rand y Dreber, 2012).

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Cooperación bajo Incertidumbre (dilema del prisionero repetido con errores) |
| Categoría | D. Psicología social y comportamiento colectivo |
| Tipo | Experimento clásico documentado (parámetros de Fudenberg, Rand y Dreber, 2012) |
| Familia mecánica | F4. Matriz simultánea |
| Participantes | 2 por grupo |
| Modalidades | Entre participantes · Individual contra agente |
| Duración estimada | 15 a 25 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, repetida con horizonte aleatorio |

#### Descripción

Es el dilema del prisionero repetido, con un ingrediente que cambia todo: cada decisión se ejecuta al revés con una probabilidad conocida (por defecto, 12,5 %). Quien quiso cooperar puede aparecer como no cooperador, y su compañero no sabe si fue intención o error. El juego sirve para discutir por qué la reciprocidad estricta se rompe con ruido y por qué conviene ser indulgente.

#### Objetivos de aprendizaje

- Distinguir entre la intención de una acción y su resultado observado.
- Explicar por qué «ojo por ojo» genera ciclos de represalias cuando hay errores.
- Comparar estrategias indulgentes (perdonar un error aislado) con estrategias estrictas.

#### Fundamento teórico

Fudenberg, Rand y Dreber (2012) estudiaron el dilema del prisionero repetido con una probabilidad de continuar de 7/8 y una probabilidad de error de 1/8 en la ejecución de cada acción. Encontraron que, con ruido, buena parte de los participantes sostiene la cooperación con estrategias indulgentes, que no castigan la primera no cooperación, y que tienden a perdonar y volver a cooperar después de un castigo. La versión por defecto de RAM LAB usa ese horizonte aleatorio (88 %) y ese error (12,5 %), con pagos de un dilema de donación: cooperar cuesta 10 y le da 40 al otro (R = 30, T = 40, P = 0, S = −10).

#### Reglas implementadas

1. Cada ronda, ambos eligen cooperar o no cooperar sin ver la elección del otro.
2. Cada elección se invierte con la probabilidad de error configurada; los pagos se calculan con las acciones ejecutadas.
3. Cada persona ve su intención y lo que se ejecutó; del otro solo ve lo ejecutado.
4. Después de cada ronda, el juego continúa con la probabilidad configurada.

#### Variantes disponibles

Probabilidad de error (0 a 40 %), horizonte fijo o aleatorio, pagos R, T, P y S, etiquetas y emparejamiento. Con error 0 se obtiene el dilema repetido estándar.

#### Agentes programados

Ojo por ojo, ojo por dos ojos (castiga solo después de dos no cooperaciones seguidas), siempre coopera, nunca coopera, gatillo y aleatorio.

#### Variables registradas

`action` (intención), `realized_action`, `partner_action`, `error`, `noise`, `outcome_type`, `horizon`, `delta`, `rt_ms`.

#### Indicadores de resultados

Cooperación intencional por ronda, número de errores ocurridos y tipos de resultado.

#### Preguntas para la discusión en clase

- ¿Qué hizo cuando su compañero «no cooperó»? ¿Pensó que fue un error?
- ¿Por qué perdonar puede pagar más que castigar cuando hay ruido?
- ¿Qué situaciones de la vida organizacional se parecen a este juego?

#### Referencias

Fudenberg, D., Rand, D. G., & Dreber, A. (2012). Slow to anger and fast to forgive: Cooperation in an uncertain world. *American Economic Review, 102*(2), 720–749. https://doi.org/10.1257/aer.102.2.720

### Ítems pendientes de la categoría D

- **D-73 · Juego de Persuasión.** Exige mensajes validados (argumentos fuertes y débiles) en español.
- **D-78 · Juego de Conformidad con Autoridad.** El paradigma clásico (Milgram, 1963) no puede reproducirse por razones éticas.

---

## E. Marketing y comportamiento del consumidor

<a id="j81"></a>

### E-81 · Sensibilidad al Precio (medidor de Van Westendorp)

*Experimento clásico documentado* · módulo `price_research` · clave `price_sensitivity`

> Cada participante indica a qué precio un producto le parece demasiado barato, barato, caro y demasiado caro. Las curvas acumuladas del grupo delimitan el rango de precios aceptables y los puntos de referencia del medidor.

| Campo | Contenido |
| --- | --- |
| Nombre | Sensibilidad al Precio: medidor de Van Westendorp (*Price Sensitivity Meter*) |
| Categoría | E. Marketing y comportamiento del consumidor |
| Tipo | Técnica clásica de investigación de mercados (no incentivada) |
| Familia mecánica | F2. Experimento de encuadre o manipulación (respuesta individual) |
| Participantes | Individual; se agregan las respuestas de toda la sala |
| Modalidades | Individual |
| Duración estimada | 5 minutos de respuesta y 15 de análisis en clase |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual |

#### Descripción

Cada participante ve la descripción de un producto y responde cuatro preguntas: a qué precio le parecería tan barato que dudaría de su calidad, a qué precio sería una buena compra, a partir de qué precio empezaría a parecerle caro y a qué precio sería demasiado caro para comprarlo. Las respuestas del grupo se acumulan en cuatro curvas cuyas intersecciones delimitan un rango de precios aceptables.

#### Objetivos de aprendizaje

- Aplicar una técnica directa de medición de la percepción del precio.
- Construir e interpretar las curvas acumuladas y sus puntos de corte.
- Discutir las limitaciones de las preguntas hipotéticas frente a métodos incentivados como el mecanismo BDM.

#### Fundamento teórico

Van Westendorp (1976) propuso medir la percepción de precio con cuatro preguntas abiertas que combinan precio y calidad percibida. La práctica habitual acumula de forma inversa las respuestas «demasiado barato» y «barato» (la proporción disminuye a medida que sube el precio) y de forma directa las respuestas «caro» y «demasiado caro». La interpretación de los cruces no es uniforme en la literatura. RAM LAB informa la convención más difundida: el punto de baratura marginal (PMC) en el cruce de «demasiado barato» y «caro»; el punto de carestía marginal (PME) en el cruce de «barato» y «demasiado caro»; el precio óptimo (OPP) en el cruce de «demasiado barato» y «demasiado caro», y el precio de indiferencia (IPP) en el cruce de «barato» y «caro». El rango de precios aceptables va del PMC al PME. Al no tener incentivos, el método mide percepciones, no disposición real a pagar (Wertenbroch & Skiera, 2002).

#### Reglas implementadas

1. El docente define el producto, su descripción, la moneda y el rango de precios admitido.
2. Cada participante responde las cuatro preguntas con montos enteros, en orden no decreciente (demasiado barato ≤ barato ≤ caro ≤ demasiado caro). Se admiten precios iguales entre preguntas vecinas, pero «demasiado barato» debe ser estrictamente menor que «demasiado caro»: un mismo precio no puede ser a la vez demasiado barato y demasiado caro.
3. El informe calcula las cuatro curvas sobre una rejilla de precios e interpola las intersecciones.

#### Variantes disponibles

Producto, descripción, moneda y rango de respuestas. No incluye todavía la extensión de Newton, Miller y Smith con probabilidades de compra.

#### Agentes programados

Respuesta típica y aleatoria, solo para sustituir a quien no responde a tiempo o para pruebas.

#### Variables registradas

`method`, `too_cheap`, `cheap`, `expensive`, `too_expensive`, `round`, `rt_ms`.

#### Indicadores de resultados

Rango de precios aceptables (PMC a PME), precio óptimo (OPP), precio de indiferencia (IPP), gráfico de las cuatro curvas y descriptivos de cada pregunta.

#### Preguntas para la discusión en clase

- ¿El precio actual del producto en el mercado cae dentro del rango aceptable del grupo?
- ¿Por qué un precio demasiado bajo puede reducir las ventas?
- ¿Qué sesgos introduce preguntar por precios sin que haya una compra real?

#### Referencias

Van Westendorp, P. H. (1976). NSS-Price Sensitivity Meter (PSM): A new approach to study consumer perception of prices. En *Proceedings of the 29th ESOMAR Congress* (pp. 139–167). ESOMAR.

Wertenbroch, K., & Skiera, B. (2002). Measuring consumers' willingness to pay at the point of purchase. *Journal of Marketing Research, 39*(2), 228–241. https://doi.org/10.1509/jmkr.39.2.228.19086

<a id="j82"></a>

### E-82 · Disposición a Pagar (mecanismo BDM)

*Experimento clásico documentado* · módulo `price_research` · clave `willingness_to_pay`

> Cada participante declara el máximo que pagaría por un producto; luego se sortea un precio y compra solo si ese precio no supera lo declarado. Con esta regla, declarar el verdadero máximo es lo más conveniente, y las respuestas del grupo forman una curva de demanda.

| Campo | Contenido |
| --- | --- |
| Nombre | Disposición a Pagar con el mecanismo BDM (*Willingness to Pay, Becker–DeGroot–Marschak*) |
| Categoría | E. Marketing y comportamiento del consumidor |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F2. Experimento de encuadre o manipulación (respuesta individual) |
| Participantes | Individual; se agregan las respuestas de toda la sala |
| Modalidades | Individual |
| Duración estimada | 5 minutos de respuesta y 15 de análisis en clase |
| Complejidad | 2 de 4 |
| Tipo de interacción | Individual |

#### Descripción

Cada participante declara el precio máximo que pagaría por un producto. Después se sortea un precio al azar: si el precio sorteado no supera lo declarado, la persona compra al precio sorteado; si lo supera, no compra. Como lo declarado no influye en el precio que se paga, declarar el verdadero máximo es la mejor estrategia. Las respuestas del grupo forman una curva de demanda.

#### Objetivos de aprendizaje

- Comprender por qué un mecanismo puede volver conveniente decir la verdad (compatibilidad de incentivos).
- Construir una curva de demanda y una curva de ingreso a partir de disposiciones a pagar individuales.
- Comparar esta medición con preguntas hipotéticas sobre precios.

#### Fundamento teórico

Becker et al. (1964) propusieron el procedimiento para medir la utilidad de loterías: como el precio sorteado es independiente de la respuesta, quien declara menos que su valor solo arriesga perder compras convenientes, y quien declara más solo arriesga pagar de más. Wertenbroch y Skiera (2002) lo adaptaron a la medición de la disposición a pagar en el punto de venta y mostraron que permite estimar curvas de demanda con incentivos reales. El método supone que los participantes comprenden la regla; por eso conviene explicarla con un ejemplo antes de responder.

#### Reglas implementadas

1. El docente define el producto, la descripción, el rango de precios y un presupuesto que cubre el precio máximo.
2. Cada participante declara un monto entero dentro del rango.
3. Se sortea un precio entero uniforme en el rango, reproducible con la semilla.
4. Si el precio sorteado es menor o igual que lo declarado, compra a ese precio y recibe presupuesto − precio; si no, recibe el presupuesto completo.
5. El docente puede indicar que el producto se entregará realmente; si no, la compra es simulada.

#### Variantes disponibles

Producto, descripción, rango de precios, presupuesto y entrega real o simulada.

#### Agentes programados

Respuesta típica y aleatoria, solo para sustituciones o pruebas.

#### Variables registradas

`method`, `wtp`, `bdm_price`, `bought`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Disposición a pagar media, curva de demanda (porcentaje que compraría a cada precio), curva de ingreso por persona, precio que maximiza el ingreso y porcentaje que compró en el sorteo.

#### Preguntas para la discusión en clase

- ¿Le convenía declarar menos que su máximo? Construya un ejemplo.
- ¿Qué precio fijaría una empresa que solo quiere maximizar ingresos con esta curva de demanda?
- ¿En qué difiere esta disposición a pagar de la respuesta a «cuánto pagaría por…»?

#### Referencias

Becker, G. M., DeGroot, M. H., & Marschak, J. (1964). Measuring utility by a single-response sequential method. *Behavioral Science, 9*(3), 226–232. https://doi.org/10.1002/bs.3830090304

Wertenbroch, K., & Skiera, B. (2002). Measuring consumers' willingness to pay at the point of purchase. *Journal of Marketing Research, 39*(2), 228–241. https://doi.org/10.1509/jmkr.39.2.228.19086

<a id="j83"></a>

### E-83 · Juego de Percepción de Valor (la cerveza del hotel y la del almacén)

*Experimento clásico documentado* · módulo `consumer` · clave `value_perception` · también cubre E-82

> Cuánto pagaría por la misma bebida fría si la compra un amigo en un hotel de lujo o en un almacén de barrio. La bebida es idéntica y se toma en la playa, pero la disposición a pagar cambia con el lugar de compra (Thaler, 1985).

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Percepción de Valor (la cerveza del hotel y la del almacén) |
| Categoría | E. Marketing y comportamiento del consumidor (también E-82, disposición a pagar) |
| Tipo | Experimento clásico documentado (redacción propia, montos en bolivianos) |
| Familia mecánica | F2. Viñeta o elección con condiciones |
| Participantes | 1 por partida; se recomiendan 40 o más |
| Modalidades | Individual |
| Duración estimada | 3 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, condiciones entre sujetos |

#### Descripción

La persona imagina que está en la playa y que un amigo le traerá una bebida fría. Debe decir el precio máximo que pagaría. Al azar, la bebida se compra en el bar de un hotel de lujo o en un almacén de barrio. La bebida y el lugar donde se consume son idénticos; solo cambia quién la vende.

#### Objetivos de aprendizaje

- Explicar la diferencia entre utilidad de adquisición y utilidad de transacción.
- Reconocer el papel del precio de referencia en la percepción de una oferta.
- Medir la disposición a pagar con una pregunta abierta.

#### Fundamento teórico

Thaler (1985) propuso que el valor de una compra combina la utilidad de adquisición (el valor del bien menos su precio) y la utilidad de transacción (el precio pagado frente a un precio de referencia que se considera justo). En su encuesta, la mediana del precio máximo por la misma cerveza fue de 2,65 dólares cuando se compraba en un hotel de lujo y de 1,50 dólares cuando se compraba en un almacén pequeño. El ambiente del lugar no se disfruta, porque la bebida se toma en la playa: lo que cambia es el precio que se considera razonable para cada vendedor.

#### Reglas implementadas

1. Al azar, cada participante ve la versión del hotel o la del almacén (o se fija la condición).
2. Responde un precio máximo entre 0 y 100.000 en la moneda configurada.

#### Variantes disponibles

Asignación de la condición y moneda.

#### Agentes programados

Sesgado (pagaría más en el hotel), normativo (igual en ambos) y aleatorio.

#### Variables registradas

`arm`, `wtp`, `rt_ms`.

#### Indicadores de resultados

Mediana y media del precio máximo por condición y diferencia de medianas. Se recomienda la mediana porque las respuestas abiertas de precio suelen tener valores extremos.

#### Preguntas para la discusión en clase

- ¿Por qué pagaríamos más por la misma bebida según quién la vende?
- ¿Qué precio de referencia usa usted para un café, un taxi o una entrada de cine?
- ¿Cómo administran las marcas el precio de referencia de sus productos?

#### Referencias

Thaler, R. (1985). Mental accounting and consumer choice. *Marketing Science, 4*(3), 199–214. https://doi.org/10.1287/mksc.4.3.199

<a id="j84"></a>

### E-84 · Preferencia de Marca (prueba a ciegas y con marca)

*Experimento clásico documentado* · módulo `brand_preference` · clave `brand_preference` · también cubre E-87

> Los participantes califican productos de varias marcas sin conocerlas y conociéndolas. La diferencia entre ambas evaluaciones estima cuánto de la preferencia se debe a la marca y no al producto, como en la prueba clásica de Allison y Uhl.

| Campo | Contenido |
| --- | --- |
| Nombre | Preferencia de Marca: prueba a ciegas y con marca (*Blind vs. Branded Product Test*) |
| Categoría | E. Marketing y comportamiento del consumidor |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F2. Experimento de encuadre o manipulación |
| Participantes | Individual; se agregan las respuestas de toda la sala |
| Modalidades | Individual, con muestras físicas o descripciones |
| Duración estimada | 15 a 25 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Individual |

#### Descripción

Los participantes prueban o evalúan productos de varias marcas de una misma categoría. En la condición a ciegas solo ven letras (Muestra A, B, C); en la condición con marca ven el nombre de cada marca. La diferencia entre ambas evaluaciones estima cuánto de la preferencia se debe a la marca y no a las características del producto.

#### Objetivos de aprendizaje

- Distinguir los atributos intrínsecos del producto de los extrínsecos, como la marca.
- Diseñar y analizar una comparación entre condiciones, entre sujetos o intrasujeto.
- Discutir el valor de marca (*brand equity*) a partir de evidencia propia del grupo.

#### Fundamento teórico

Allison y Uhl (1964) pidieron a bebedores de cerveza evaluar varias marcas sin etiquetas y, una semana después, con etiquetas: a ciegas, los participantes en general no distinguieron su marca habitual de las demás, mientras que con etiquetas calificaron mejor a su marca preferida. McClure et al. (2004) encontraron un patrón similar con bebidas cola: las preferencias a ciegas y las expresadas conociendo la marca diferían, y el conocimiento de la marca se asoció con actividad en regiones cerebrales vinculadas a la memoria y el afecto.

#### Reglas implementadas

1. El docente define la categoría y entre 2 y 4 marcas. En la prueba a ciegas, la primera marca se presenta como Muestra A, la segunda como Muestra B, y así sucesivamente; el docente prepara las muestras en ese orden.
2. Diseños disponibles: intrasujeto (primero a ciegas y luego con marca), entre sujetos (cada participante es asignado al azar a una condición), solo a ciegas o solo con marca.
3. En cada evaluación, el participante califica cada producto (de 1 a 7 o de 1 a 10) y elige su preferido.
4. Al terminar, el participante ve qué marca correspondía a cada muestra.

#### Variantes disponibles

Categoría, marcas, diseño, escala e indicación para los participantes. La asignación entre sujetos usa aleatorización simple por participante; la aleatorización por bloques llegará con el constructor de tratamientos de la Fase 5.

#### Agentes programados

Leal a la primera marca y aleatorio, solo para sustituciones o pruebas.

#### Variables registradas

`arm`, `n_brands`, `blind_1` a `blind_4`, `branded_1` a `branded_4`, `choice_blind`, `choice_branded`, `round`, `rt_ms`.

#### Indicadores de resultados

Efecto de marca (calificación con marca − a ciegas) de la primera marca, preferencia por cada marca en cada condición, porcentaje que cambia de preferida en el diseño intrasujeto y calificación media por marca y condición.

#### Preguntas para la discusión en clase

- ¿Reconoció su marca habitual a ciegas?
- ¿Qué parte de la preferencia se explica por el producto y qué parte por la marca?
- ¿Cómo usaría este resultado una marca líder? ¿Y una marca propia de supermercado?

#### Referencias

Allison, R. I., & Uhl, K. P. (1964). Influence of beer brand identification on taste perception. *Journal of Marketing Research, 1*(3), 36–39. https://doi.org/10.2307/3150054

McClure, S. M., Li, J., Tomlin, D., Cypert, K. S., Montague, L. M., & Montague, P. R. (2004). Neural correlates of behavioral preference for culturally familiar drinks. *Neuron, 44*(2), 379–387. https://doi.org/10.1016/j.neuron.2004.09.019

<a id="j85"></a>

### E-85 · Juego de Elección de Productos (efecto compromiso)

*Experimento clásico documentado* · módulo `compromise` · clave `product_choice_compromise`

> La persona elige entre dos o tres versiones de un producto que intercambian precio por calidad. Cuando una opción queda en el medio, gana participación aunque las demás no cambien: el efecto compromiso (Simonson, 1989).

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Elección de Productos (efecto compromiso) |
| Categoría | E. Marketing y comportamiento del consumidor |
| Tipo | Experimento clásico documentado (estímulos propios) |
| Familia mecánica | F2. Viñeta o elección con condiciones |
| Participantes | 1 por partida; se recomiendan 45 o más |
| Modalidades | Individual |
| Duración estimada | 5 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, elección entre sujetos |

#### Descripción

En tres productos (plan de internet, departamento, celular) hay tres versiones que cambian precio por calidad: X es la más económica, Z la superior y Y queda en el medio. Al azar, en cada producto la persona ve el par X-Y, el par Y-Z o las tres. Si Y gana proporción frente a X y frente a Z cuando aparece como opción intermedia, hay efecto compromiso.

#### Objetivos de aprendizaje

- Explicar el efecto compromiso y su relación con la aversión a los extremos.
- Distinguirlo del efecto señuelo (aquí ninguna opción domina a otra).
- Aplicarlo al diseño de líneas de producto y escalas de precios.

#### Fundamento teórico

Simonson (1989) mostró que una alternativa gana participación cuando se convierte en la opción intermedia de un conjunto, y lo explicó por la facilidad de justificar una elección de compromiso cuando hay incertidumbre sobre qué atributo pesa más. La medida usual compara la proporción de Y frente a X en el par y en el trío (ignorando las elecciones de Z), y lo mismo frente a Z. RAM LAB usa estímulos propios en los que ninguna opción domina a otra.

#### Reglas implementadas

1. Por producto se asigna al azar el par bajo, el par alto o el trío (o se fija la condición).
2. El orden de las opciones en pantalla es aleatorio.
3. Se registra la condición y la elección en cada producto.

#### Variantes disponibles

Asignación de condiciones y moneda.

#### Agentes programados

Busca el término medio, preferencia estable y aleatorio.

#### Variables registradas

`cond_internet`, `choice_internet`, `cond_apartment`, `choice_apartment`, `cond_phone`, `choice_phone`, `chose_middle`, `n_triple`, `rt_ms`.

#### Indicadores de resultados

Proporción de Y frente a X y frente a Z en el par y en el trío, y porcentaje que elige Y con tres opciones.

#### Preguntas para la discusión en clase

- ¿Por qué el producto «del medio» resulta tan cómodo de elegir?
- ¿Cómo usan los restaurantes y las aerolíneas una opción premium que pocos compran?
- ¿En qué se diferencia este efecto del efecto señuelo?

#### Referencias

Simonson, I. (1989). Choice based on reasons: The case of attraction and compromise effects. *Journal of Consumer Research, 16*(2), 158–174. https://doi.org/10.1086/209205

<a id="j88"></a>

### E-88 · Juego de Promociones y Descuentos (porcentaje o monto)

*Experimento clásico documentado* · módulo `consumer` · clave `discount_framing`

> El mismo descuento se presenta como porcentaje o como monto en un producto barato y en uno caro. En productos baratos suele parecer mayor el porcentaje; en los caros, el monto (Chen, Monroe y Lou, 1998).

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Promociones y Descuentos (porcentaje o monto) |
| Categoría | E. Marketing y comportamiento del consumidor |
| Tipo | Experimento clásico documentado (redacción propia, montos en bolivianos) |
| Familia mecánica | F2. Viñeta o elección con condiciones |
| Participantes | 1 por partida; se recomiendan 40 o más |
| Modalidades | Individual |
| Duración estimada | 4 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, condiciones entre sujetos |

#### Descripción

La persona califica el atractivo de dos ofertas: un cuaderno de Bs 40 con un descuento equivalente a 25 % o Bs 10, y una laptop de Bs 6.000 con un descuento equivalente a 10 % o Bs 600. Al azar, ve el porcentaje en el producto barato y el monto en el caro, o al revés. Los descuentos son idénticos en ambos encuadres.

#### Objetivos de aprendizaje

- Explicar por qué el mismo descuento se percibe distinto según cómo se expresa.
- Relacionar la magnitud aparente del número con el precio del producto.
- Aplicar el resultado al diseño de comunicaciones promocionales.

#### Fundamento teórico

Chen, Monroe y Lou (1998) encontraron que, en productos de precio alto, un descuento expresado en dinero se percibe mayor que el mismo descuento en porcentaje, mientras que en productos de precio bajo ocurre lo contrario. Una explicación es que los consumidores reaccionan al número que se presenta: en un producto barato, el porcentaje es el número más grande; en uno caro, lo es el monto. RAM LAB usa productos y montos propios en bolivianos, con la misma lógica.

#### Reglas implementadas

1. Al azar, cada participante recibe una de las dos combinaciones de encuadre (contrabalanceo).
2. Califica el atractivo de cada oferta en una escala de 1 a 7.

#### Variantes disponibles

Asignación de la condición y moneda.

#### Agentes programados

Sesgado (prefiere el porcentaje en el barato y el monto en el caro), normativo y aleatorio.

#### Variables registradas

`arm`, `frame_low`, `attract_low`, `attract_high`, `rt_ms`.

#### Indicadores de resultados

Atractivo medio de cada oferta según el encuadre.

#### Preguntas para la discusión en clase

- ¿Qué oferta le pareció mejor y por qué, si eran equivalentes?
- ¿Qué encuadre usaría para promocionar un electrodoméstico? ¿Y una golosina?
- ¿Cuándo un encuadre deja de ser persuasión legítima y se vuelve engañoso?

#### Referencias

Chen, S.-F. S., Monroe, K. B., & Lou, Y.-C. (1998). The effects of framing price promotion messages on consumers' perceptions and purchase intentions. *Journal of Retailing, 74*(3), 353–372.

<a id="j89"></a>

### E-89 · Juego de Precios Psicológicos (efecto del dígito izquierdo)

*Experimento clásico documentado* · módulo `consumer` · clave `psychological_pricing`

> Cada persona ve un solo precio: 299, 300, 289 o 290. Bajar un boliviano parece mucho más cuando cambia el primer dígito (300 → 299) que cuando no cambia (290 → 289), como mostraron Thomas y Morwitz (2005).

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Precios Psicológicos (efecto del dígito izquierdo) |
| Categoría | E. Marketing y comportamiento del consumidor |
| Tipo | Experimento clásico documentado (redacción propia, montos en bolivianos) |
| Familia mecánica | F2. Viñeta o elección con condiciones |
| Participantes | 1 por partida; se recomiendan 80 o más |
| Modalidades | Individual |
| Duración estimada | 3 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, condiciones entre sujetos |

#### Descripción

Cada persona ve unos audífonos con un solo precio: Bs 300, 299, 290 o 289. Califica qué tan caros le parecen y qué tan probable es que los compre. Si la rebaja de 300 a 299 cambia la percepción mucho más que la de 290 a 289 (ambas de un boliviano), hay efecto del dígito izquierdo.

#### Objetivos de aprendizaje

- Explicar el efecto del dígito izquierdo y su base en la codificación numérica.
- Distinguir entre precios terminados en 9 que cambian el primer dígito y los que no lo cambian.
- Evaluar la conveniencia de los precios psicológicos en distintas categorías.

#### Fundamento teórico

Thomas y Morwitz (2005) mostraron que los precios terminados en 9 se perciben claramente menores que el precio redondo siguiente solo cuando cambia el dígito de la izquierda (por ejemplo, 2,99 frente a 3,00), y no cuando ese dígito se mantiene (por ejemplo, 3,59 frente a 3,60). La explicación es que las personas codifican la magnitud de un número empezando por la izquierda. RAM LAB contrasta 300-299 con 290-289 para separar ese efecto de la simple terminación en 9.

#### Reglas implementadas

1. Al azar, cada participante ve uno de los cuatro precios (diseño entre sujetos).
2. Responde dos escalas de 1 a 7: qué tan caro le parece y qué tan probable es que lo compre.

#### Variantes disponibles

Asignación de la condición y moneda.

#### Agentes programados

Sesgado (percibe 299 como más barato), normativo y aleatorio.

#### Variables registradas

`arm`, `price`, `left_digit`, `expensive`, `buy`, `rt_ms`.

#### Indicadores de resultados

Medias por precio, diferencia 300 − 299, diferencia 290 − 289 y la resta entre ambas (efecto del dígito izquierdo).

#### Preguntas para la discusión en clase

- ¿Por qué un boliviano menos «pesa» distinto según el número?
- ¿Qué categorías evitan los precios terminados en 9 y por qué?
- ¿Por qué hacen falta muchos participantes para observar este efecto?

#### Referencias

Thomas, M., & Morwitz, V. (2005). Penny wise and pound foolish: The left-digit effect in price cognition. *Journal of Consumer Research, 32*(1), 54–64. https://doi.org/10.1086/429600

<a id="j91"></a>

### E-91 · Juego de Paquetes y Bundling (menos es más)

*Experimento clásico documentado* · módulo `consumer` · clave `bundling`

> Una vajilla completa de 24 piezas y otra de 40 piezas con 9 rotas, valuadas por separado o juntas. Evaluada sola, la vajilla más chica suele valer más; comparadas lado a lado, se invierte (Hsee, 1998).

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Paquetes y Bundling (menos es más) |
| Categoría | E. Marketing y comportamiento del consumidor |
| Tipo | Experimento clásico documentado (redacción propia, montos en bolivianos) |
| Familia mecánica | F2. Viñeta o elección con condiciones |
| Participantes | 1 por partida; se recomiendan 45 o más |
| Modalidades | Individual |
| Duración estimada | 4 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, condiciones entre sujetos |

#### Descripción

Una tienda liquida vajillas. La vajilla A tiene 24 piezas en perfecto estado. La vajilla B incluye esas mismas 24 piezas y 16 más, de las cuales 9 están rotas (31 piezas enteras en total). Al azar, cada persona valúa solo A, solo B o las dos juntas.

#### Objetivos de aprendizaje

- Explicar la diferencia entre evaluación separada y evaluación conjunta.
- Aplicar la hipótesis de evaluabilidad al diseño de paquetes.
- Discutir por qué agregar elementos de baja calidad puede restar valor a un paquete.

#### Fundamento teórico

Hsee (1998) encontró que, evaluada por separado, una vajilla de 24 piezas intactas recibía una disposición a pagar mayor que otra con 31 piezas intactas (incluidas las mismas 24) más algunas rotas; cuando ambas se evaluaban juntas, la preferencia se invertía. Lo explicó con la hipótesis de evaluabilidad: por separado, el número de piezas es difícil de juzgar, mientras que «tiene piezas rotas» es fácil; al comparar, el número se vuelve evaluable. RAM LAB presenta las piezas adicionales como tazas y platillos; se informa la dirección del resultado y no los montos del artículo.

#### Reglas implementadas

1. Al azar, cada participante recibe la condición solo A, solo B o ambas.
2. Indica el precio máximo que pagaría por cada vajilla que ve.

#### Variantes disponibles

Asignación de la condición y moneda.

#### Agentes programados

Sesgado (valora más A por separado y B en conjunto), normativo (siempre B por encima de A) y aleatorio.

#### Variables registradas

`arm`, `wtp_a`, `wtp_b`, `rt_ms`.

#### Indicadores de resultados

Precio medio de cada vajilla en evaluación separada y conjunta.

#### Preguntas para la discusión en clase

- ¿Por qué las piezas rotas restan más valor del que suman las enteras?
- ¿Cuándo conviene agregar un regalo a un paquete y cuándo lo arruina?
- ¿Qué decisiones de compra se toman en evaluación separada y cuáles en conjunta?

#### Referencias

Hsee, C. K. (1998). Less is better: When low-value options are valued more highly than high-value options. *Journal of Behavioral Decision Making, 11*(2), 107–121.

<a id="j92"></a>

### E-92 · Juego de Elección de Portafolio (heurística 1/n)

*Experimento clásico documentado* · módulo `consumer` · clave `portfolio_choice`

> Reparte sus ahorros de jubilación entre los dos fondos que le ofrecen. Lo que se invierte en acciones depende mucho del menú: muchas personas dividen en partes iguales lo que tienen delante (Benartzi y Thaler, 2001).

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Elección de Portafolio (heurística 1/n) |
| Categoría | E. Marketing y comportamiento del consumidor |
| Tipo | Experimento clásico documentado (redacción propia, montos en bolivianos) |
| Familia mecánica | F2. Viñeta o elección con condiciones |
| Participantes | 1 por partida; se recomiendan 45 o más |
| Modalidades | Individual |
| Duración estimada | 3 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, condiciones entre sujetos |

#### Descripción

La persona reparte sus aportes para la jubilación entre dos fondos. Al azar, el menú es acciones y bonos, acciones y un fondo balanceado (mitad y mitad), o bonos y un fondo balanceado. Si cada persona eligiera el nivel de riesgo que prefiere, el porcentaje total invertido en acciones no debería depender del menú.

#### Objetivos de aprendizaje

- Explicar la diversificación ingenua o heurística 1/n.
- Calcular la exposición efectiva a acciones de una cartera con fondos mixtos.
- Discutir el efecto del diseño de menús en planes de ahorro y en carteras de productos.

#### Fundamento teórico

Benartzi y Thaler (2001) mostraron que algunos inversionistas dividen sus aportes en partes iguales entre los fondos que se les ofrecen, y que el porcentaje invertido en acciones depende fuertemente de la proporción de fondos de acciones del plan. Lo documentaron con experimentos hipotéticos de menús de dos fondos y con datos de planes reales. RAM LAB reproduce el diseño de tres menús de dos fondos; se informa la dirección del resultado y no las cifras del artículo.

#### Reglas implementadas

1. Al azar, cada participante recibe uno de los tres menús.
2. Asigna un porcentaje (de 0 a 100, de 5 en 5) al primer fondo; el resto va al segundo. El control empieza en el centro, pero no se puede enviar sin tocarlo: así el 50/50 queda registrado como una elección de la persona y no como un valor aceptado por omisión, que inflaría la heurística 1/n que el juego mide. Tocar el control sin moverlo basta para elegir 50/50.
3. Se calcula el porcentaje en acciones contando el fondo balanceado como 50 % acciones.

#### Variantes disponibles

Asignación de la condición.

#### Agentes programados

Sesgado (reparte 50/50), normativo (mantiene 50 % en acciones con cualquier menú) y aleatorio.

#### Variables registradas

`arm`, `alloc_a`, `stock_share`, `rt_ms`.

#### Indicadores de resultados

Porcentaje medio en acciones por menú, comparado con lo que predice un reparto 50/50 (50, 75 y 25 %), y porcentaje de personas que repartieron exactamente en partes iguales.

#### Preguntas para la discusión en clase

- ¿Su reparto dependió de las opciones que tenía delante?
- ¿Qué pasa con la exposición al riesgo si un plan agrega más fondos de acciones?
- ¿Dónde más aparece la heurística 1/n (menús, góndolas, portafolios de marcas)?

#### Referencias

Benartzi, S., & Thaler, R. H. (2001). Naive diversification strategies in defined contribution saving plans. *American Economic Review, 91*(1), 79–98. https://doi.org/10.1257/aer.91.1.79

<a id="j98"></a>

### E-98 · Preferencias Declaradas frente a Reveladas (sesgo hipotético)

*Experimento clásico documentado* · módulo `price_research` · clave `stated_revealed`

> Cada participante dice cuánto pagaría por un producto en una pregunta hipotética y luego declara su máximo con el mecanismo BDM, donde la respuesta tiene consecuencias. La diferencia entre ambas cifras es el sesgo hipotético (List y Gallet, 2001; Murphy et al., 2005).

| Campo | Contenido |
| --- | --- |
| Nombre | Preferencias Declaradas frente a Reveladas (sesgo hipotético) |
| Categoría | E. Marketing y comportamiento del consumidor |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F2. Tarea individual |
| Participantes | 1 (el informe agrega el grupo) |
| Modalidades | Individual |
| Duración estimada | 5 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, dentro de sujetos (dos preguntas) |

#### Descripción

Cada participante responde dos veces cuánto pagaría por el mismo producto. Una vez lo hace en una pregunta hipotética, sin consecuencias, como en una encuesta de mercado. La otra vez usa el mecanismo de Becker, DeGroot y Marschak (BDM), en el que se sortea un precio y la persona compra si ese precio no supera su máximo declarado. Con BDM, declarar el verdadero máximo es la mejor estrategia. La diferencia entre ambas respuestas es el sesgo hipotético: lo que la gente dice que pagaría frente a lo que revela cuando su respuesta cuenta.

#### Objetivos de aprendizaje

- Distinguir preferencias declaradas y reveladas en la investigación de mercados.
- Comprender por qué un mecanismo compatible con incentivos produce mejores estimaciones de disposición a pagar.
- Discutir cómo calibrar las encuestas de precios y por qué conviene no tomarlas al pie de la letra.

#### Fundamento teórico

Cuando la valoración es hipotética, las personas tienden a declarar más de lo que pagan en una situación real. List y Gallet (2001) analizaron 29 estudios experimentales y estimaron que, en promedio, los valores hipotéticos exceden a los reales en un factor cercano a 3. La magnitud depende del protocolo: es distinta según se mida disposición a pagar o a aceptar, el tipo de bien y el método de obtención. Murphy, Allen, Stevens y Weatherhead (2005) reanalizaron 28 estudios que usaron el mismo mecanismo en ambas condiciones. Obtuvieron una mediana del cociente hipotético / real de 1,35, con una distribución muy asimétrica, y encontraron que los mecanismos basados en elección reducen el sesgo. El mecanismo BDM (Becker et al., 1964) se usa en investigación de mercados para obtener curvas de demanda compatibles con incentivos (Wertenbroch y Skiera, 2002).

#### Reglas implementadas

1. Mismo producto, presupuesto y rango de precios que el juego de disposición a pagar (E-82).
2. Pregunta hipotética: el precio máximo que pagaría si el producto estuviera a la venta, sin consecuencias.
3. Pregunta BDM: se sortea un precio uniforme en el rango; si no supera el máximo declarado, la persona compra a ese precio y conserva el resto del presupuesto.
4. Orden configurable: primero la hipotética (por defecto), primero la BDM, o al azar por participante para controlar el efecto de orden. Como cada persona responde ambas preguntas, la primera puede anclar a la segunda y achicar la diferencia. Por eso el informe separa los resultados por orden.
5. El sesgo hipotético solo puede medirse si la pregunta BDM tiene consecuencias reales. Sin producto ni dinero reales, ambas preguntas son en rigor hipotéticas. Se recomienda activar «El producto se entregará realmente» o pagar el presupuesto restante.

#### Agentes programados

Típico (en la pregunta hipotética declara alrededor de un 35 % más que en la BDM) y aleatorio (declara lo mismo en ambas). Sirven para probar la sesión y no deben mezclarse con datos de personas.

#### Variables registradas

`method`, `wtp_hyp`, `wtp`, `hyp_ratio`, `order`, `bdm_price`, `bought`, `payoff`, `rt_ms`.

#### Indicadores de resultados

Disposición a pagar media en cada pregunta, cociente mediano hipotética / BDM, porcentaje que declara más en la hipotética, curvas de demanda superpuestas y diagrama de dispersión individual.

#### Preguntas para la discusión en clase

- ¿Por qué la gente dice que pagaría más de lo que paga?
- Si una encuesta de precios dice que el 60 % compraría a 100 Bs, ¿cuántos comprarían en realidad?
- ¿Qué técnicas usaría para reducir el sesgo hipotético: recordar el presupuesto, preguntar por la certeza, usar elecciones en lugar de montos?

#### Referencias

Becker, G. M., DeGroot, M. H., & Marschak, J. (1964). Measuring utility by a single-response sequential method. *Behavioral Science, 9*(3), 226–232. https://doi.org/10.1002/bs.3830090304

List, J. A., & Gallet, C. A. (2001). What experimental protocol influence disparities between actual and hypothetical stated values? *Environmental and Resource Economics, 20*(3), 241–254. https://doi.org/10.1023/A:1012791822804

Murphy, J. J., Allen, P. G., Stevens, T. H., & Weatherhead, D. (2005). A meta-analysis of hypothetical bias in stated preference valuation. *Environmental and Resource Economics, 30*(3), 313–325. https://doi.org/10.1007/s10640-004-3332-z

Wertenbroch, K., & Skiera, B. (2002). Measuring consumers' willingness to pay at the point of purchase. *Journal of Marketing Research, 39*(2), 228–241. https://doi.org/10.1509/jmkr.39.2.228.19086

<a id="j99"></a>

### E-99 · Juego de Decisión de Compra (contabilidad mental)

*Experimento clásico documentado* · módulo `consumer` · clave `mental_accounting`

> Dos problemas de Tversky y Kahneman (1981): volver a comprar una entrada perdida y viajar 20 minutos para ahorrar el mismo monto en un producto barato o en uno caro. Decisiones económicamente equivalentes reciben respuestas distintas según la «cuenta mental».

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Decisión de Compra (contabilidad mental) |
| Categoría | E. Marketing y comportamiento del consumidor |
| Tipo | Experimento clásico documentado (redacción propia, montos en bolivianos) |
| Familia mecánica | F2. Viñeta o elección con condiciones |
| Participantes | 1 por partida; se recomiendan 60 o más |
| Modalidades | Individual |
| Duración estimada | 4 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, condiciones entre sujetos |

#### Descripción

Dos situaciones con condiciones independientes. En la primera, la persona iba a un concierto y perdió un billete del mismo valor que la entrada, o perdió la entrada ya comprada: ¿pagaría por una entrada? En la segunda, puede viajar 20 minutos para ahorrar Bs 35 en una calculadora barata (Bs 100) o en una cara (Bs 850), mientras compra también una chaqueta; el gasto total es igual en ambas versiones.

#### Objetivos de aprendizaje

- Explicar la contabilidad mental y la asignación de gastos a cuentas.
- Reconocer la evaluación relativa de ahorros (el mismo monto pesa distinto según el precio).
- Aplicar ambos conceptos a decisiones de precio y promoción.

#### Fundamento teórico

Tversky y Kahneman (1981) presentaron estos problemas para mostrar que las personas organizan sus decisiones en cuentas mentales. Comprarían otra entrada después de perder un billete (88 %), pero no tanto después de perder la entrada (46 %), porque en el segundo caso el gasto se carga a la misma cuenta y el concierto «costaría el doble». En el problema de la calculadora, 68 % viajaría para ahorrar 5 dólares en una de 15, pero solo 29 % lo haría en una de 125: el ahorro se evalúa en relación con el precio. RAM LAB adapta los montos a bolivianos manteniendo la estructura.

#### Reglas implementadas

1. Al azar, cada participante recibe una combinación de condiciones (billete o entrada; calculadora barata o cara).
2. Responde sí o no en cada situación.

#### Variantes disponibles

Asignación de la condición y moneda.

#### Agentes programados

Sesgado (no compra tras perder la entrada y no viaja por la calculadora cara), normativo y aleatorio.

#### Variables registradas

`arm`, `lost`, `buy_ticket`, `calc_price`, `travel`, `rt_ms`.

#### Indicadores de resultados

Porcentaje que compra la entrada según lo perdido y porcentaje que viaja según el precio de la calculadora, con las referencias publicadas.

#### Preguntas para la discusión en clase

- ¿Por qué perder la entrada parece distinto de perder el mismo dinero?
- ¿Vale lo mismo un ahorro de Bs 35 en cualquier compra?
- ¿Cómo aprovechan los vendedores la evaluación relativa de los ahorros?

#### Referencias

Tversky, A., & Kahneman, D. (1981). The framing of decisions and the psychology of choice. *Science, 211*(4481), 453–458. https://doi.org/10.1126/science.7455683

### Ítems pendientes de la categoría E

- **E-93 · Juego de Publicidad y Persuasión.** Exige mensajes publicitarios validados en español.
- **E-95 · Juego de Influencia de Reseñas.** Requiere estímulos de reseñas con valencia y volumen controlados.
- **E-96 · Juego de Lealtad de Marca.** Sin experimento canónico; se desarrollará como simulación didáctica identificada como tal.
- **E-97 · Juego de Experiencia del Consumidor.** Sin experimento canónico; se desarrollará como simulación didáctica identificada como tal.
- **E-100 · Juego de Competencia entre Marcas.** Sin experimento canónico; se desarrollará como simulación didáctica identificada como tal.

---

## F. Comportamiento organizacional y negociación

<a id="j101"></a>

### F-101 · Juego de Negociación Salarial (la primera oferta como ancla)

*Experimento clásico documentado* · módulo `salary` · clave `salary_negotiation`

> Una empleadora y un candidato negocian un sueldo por chat y con ofertas formales, cada uno con su límite privado. Permite asignar quién hace la primera oferta: en los experimentos, quien la hace suele obtener un mejor acuerdo (Galinsky y Mussweiler, 2001).

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Negociación Salarial (la primera oferta como ancla) |
| Categoría | F. Comportamiento organizacional y negociación |
| Tipo | Experimento clásico documentado (negociación distributiva con valores propios) |
| Familia mecánica | F3. Negociación con conversación |
| Participantes | 2 por pareja |
| Modalidades | Entre participantes (o contra un agente de concesiones) |
| Duración estimada | 10 a 15 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Chat libre y ofertas formales hasta un acuerdo o el plazo |

#### Descripción

Una persona representa a una empleadora y otra es candidata a un puesto. Negocian un sueldo mensual por chat y mediante ofertas formales. Cada parte conoce solo su propio límite (el candidato, 5.000 como mínimo; la empleadora, 7.000 como máximo, por defecto). El acuerdo se cierra cuando una parte acepta la última oferta formal de la otra; sin acuerdo antes del plazo, ambas reciben 0.

#### Objetivos de aprendizaje

- Identificar la zona de posible acuerdo y el precio de reserva en una negociación distributiva.
- Analizar el efecto ancla de la primera oferta.
- Practicar estrategias para neutralizar un ancla (pensar en las alternativas y en el límite de la otra parte).

#### Fundamento teórico

Galinsky y Mussweiler (2001) encontraron, en tres experimentos de compraventa, que quien hacía la primera oferta, comprador o vendedor, obtenía un mejor resultado, y que la primera oferta predecía con fuerza el precio final. El efecto desaparecía cuando la parte que recibía la primera oferta se concentraba en información contraria al ancla, como las alternativas o el precio de reserva de la otra parte, o su propio objetivo. RAM LAB permite asignar quién debe hacer la primera oferta formal (empleadora, candidato o al azar por pareja), lo que convierte el diseño en un experimento: comparar el excedente obtenido por quien ofertó primero con el de la otra parte.

#### Reglas implementadas

1. Límites privados: mínimo del candidato y máximo de la empleadora (la configuración exige una zona de acuerdo positiva).
2. Chat libre durante toda la negociación; solo las ofertas formales tienen efecto.
3. Si hay regla de primera oferta, la parte designada debe hacer la primera oferta formal.
4. Máximo de ofertas formales por pareja; agotadas, solo se puede aceptar la última de la otra parte.
5. Pagos: candidato (S − mínimo)/escala; empleadora (máximo − S)/escala; sin acuerdo, 0.

#### Variantes disponibles

Regla de primera oferta, minutos, máximo de ofertas, límites y escala de puntos.

#### Agentes programados

Divide la diferencia: abre lejos de su límite, concede un 20 % de la distancia en cada oferta y acepta ofertas dentro de su límite que superen la mitad de la zona de acuerdo. No escribe en el chat.

#### Variables registradas

`first_rule`, `first_by`, `first_offer`, `agreed`, `salary`, `offers`, `made_first`, `surplus_share`, `seconds`, `rt_ms`. Los mensajes se descargan aparte (CSV con códigos anónimos).

#### Indicadores de resultados

Porcentaje de parejas con acuerdo, sueldo medio, excedente de quien ofertó primero frente a la otra parte, y diagrama de dispersión entre primera oferta y sueldo acordado.

#### Preguntas para la discusión en clase

- ¿Le convino hacer la primera oferta? ¿Qué tan ambiciosa fue?
- ¿Qué hizo cuando recibió una primera oferta extrema?
- ¿Qué información le habría servido conocer de la otra parte?

#### Referencias

Galinsky, A. D., & Mussweiler, T. (2001). First offers as anchors: The role of perspective-taking and negotiator focus. *Journal of Personality and Social Psychology, 81*(4), 657–669. https://doi.org/10.1037/0022-3514.81.4.657

<a id="j102"></a>

### F-102 · Juego de Incentivos Laborales (salario fijo o pago por pieza)

*Experimento clásico documentado* · módulo `effort` · clave `labor_incentives`

> Tarea real de esfuerzo: contar ceros en tablas durante un tiempo fijo. Al azar, cada persona cobra un salario fijo o un pago por cada tabla bien contada. Permite comparar productividad bajo los dos esquemas (Lazear, 2000).

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Incentivos Laborales (salario fijo o pago por pieza) |
| Categoría | F. Comportamiento organizacional y negociación |
| Tipo | Experimento clásico documentado (tarea real de Abeler et al., 2011; esquemas de Lazear, 2000) |
| Familia mecánica | F2. Tarea individual con condiciones |
| Participantes | 1 por partida; se recomiendan 30 o más |
| Modalidades | Individual |
| Duración estimada | 5 a 10 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, condiciones entre sujetos |

#### Descripción

Cada participante cuenta los ceros de tablas de 150 dígitos durante un tiempo fijo (por defecto, dos minutos). Al azar, cobra un salario fijo o un pago por cada tabla bien contada. Como la tarea es real, el número de tablas resueltas mide el esfuerzo y permite comparar la productividad bajo cada esquema.

#### Objetivos de aprendizaje

- Distinguir el efecto incentivo del pago por desempeño.
- Discutir qué otros efectos aparecen en la práctica (selección de personal, variabilidad del rendimiento).
- Relacionar el diseño del esquema de pago con la medición del desempeño.

#### Fundamento teórico

Lazear (2000) estudió una empresa que pasó de pagar por hora a pagar por pieza: la productividad por trabajador aumentó en torno al 44 %, en parte porque los mismos trabajadores rindieron más y en parte porque la empresa atrajo a trabajadores más productivos; también aumentó la variabilidad del rendimiento. El experimento de aula aísla solo el efecto incentivo, porque la asignación al azar elimina la selección. La tarea de contar ceros en tablas proviene de Abeler, Falk, Goette y Huffman (2011), que la usaron como tarea real de esfuerzo en el laboratorio.

#### Reglas implementadas

1. Al azar, cada participante recibe el esquema de salario fijo o el de pago por pieza.
2. Las tablas se generan con la semilla del experimento; el servidor verifica cada respuesta.
3. Una tabla cuenta solo si el número de ceros es exacto. Al terminar el tiempo se envía lo respondido.
4. El plazo por decisión debe superar la duración de la tarea en 20 segundos; las entregas tardías quedan marcadas.

#### Variantes disponibles

Esquema (fijo, por pieza o al azar), duración, salario fijo, pago por tabla y rondas.

#### Agentes programados

Rendimiento medio, alto y bajo (solo se usan como rivales en el torneo).

#### Variables registradas

`scheme`, `score`, `attempted`, `errors`, `duration`, `late`, `rt_ms`.

#### Indicadores de resultados

Tablas correctas por esquema, precisión y distribución del rendimiento.

#### Preguntas para la discusión en clase

- ¿Trabajó más con pago por pieza? ¿Por qué podría no ocurrir?
- ¿Qué tareas de una organización se prestan al pago por pieza y cuáles no?
- ¿Qué efecto del caso de Lazear no puede aparecer en este experimento?

#### Referencias

Abeler, J., Falk, A., Goette, L., & Huffman, D. (2011). Reference points and effort provision. *American Economic Review, 101*(2), 470–492. https://doi.org/10.1257/aer.101.2.470

Lazear, E. P. (2000). Performance pay and productivity. *American Economic Review, 90*(5), 1346–1361. https://doi.org/10.1257/aer.90.5.1346

<a id="j103"></a>

### F-103 · Juego de Esfuerzo y Recompensa (torneo por desempeño relativo)

*Experimento clásico documentado* · módulo `effort` · clave `effort_tournament` · también cubre F-113

> Dos personas cuentan ceros durante el mismo tiempo; quien resuelve más tablas recibe el premio mayor. Es la evaluación por desempeño relativo de la teoría de torneos (Lazear y Rosen, 1981; Bull, Schotter y Weigelt, 1987).

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Esfuerzo y Recompensa (torneo por desempeño relativo) |
| Categoría | F. Comportamiento organizacional y negociación (también F-113, evaluación del desempeño) |
| Tipo | Experimento clásico documentado (con tarea real en lugar de esfuerzo elegido) |
| Familia mecánica | F2. Tarea con competencia en parejas |
| Participantes | 2 por grupo |
| Modalidades | Entre participantes · Individual contra agente |
| Duración estimada | 5 a 10 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, en parejas |

#### Descripción

Dos personas cuentan ceros en tablas durante el mismo tiempo. Quien resuelve más recibe el premio mayor y quien resuelve menos, el menor; un empate se sortea. El pago depende solo del orden, no de cuánto se resolvió: es la lógica de los ascensos y de la evaluación del desempeño relativa.

#### Objetivos de aprendizaje

- Explicar la teoría de torneos y la diferencia entre premiar el rango y premiar el resultado.
- Relacionar la diferencia entre premios con el esfuerzo.
- Discutir ventajas y riesgos de la evaluación del desempeño relativa (comparación forzada, sabotaje, desaliento).

#### Fundamento teórico

Lazear y Rosen (1981) mostraron que un esquema que paga según el orden de llegada puede generar los mismos incentivos que un pago por pieza, y que el esfuerzo depende de la diferencia entre el premio del ganador y el del perdedor. Bull, Schotter y Weigelt (1987) lo llevaron al laboratorio con esfuerzo elegido (un número costoso): el esfuerzo medio en los torneos se acercó a la predicción, pero con mucha más variación entre parejas que con pago por pieza. RAM LAB usa una tarea real (contar ceros) en lugar del esfuerzo elegido, por lo que no hay una predicción numérica de equilibrio.

#### Reglas implementadas

1. Se forman parejas; ambas personas trabajan al mismo tiempo con tablas distintas generadas con la semilla.
2. Gana quien resuelve más tablas correctas; el empate se sortea.
3. Cada persona ve su resultado, el del rival y su pago.

#### Variantes disponibles

Duración, premio del ganador y del perdedor, rondas y emparejamiento. En modalidad individual, el rival es un agente con rendimiento medio, alto o bajo.

#### Agentes programados

Rendimiento medio (8 a 12 tablas), alto (13 a 17) y bajo (4 a 7).

#### Variables registradas

`scheme`, `score`, `attempted`, `errors`, `rival_score`, `won`, `duration`, `late`, `rt_ms`.

#### Indicadores de resultados

Tablas correctas medias y su distribución.

#### Preguntas para la discusión en clase

- ¿Se esforzó más por ganar que por el pago en sí?
- ¿Qué pasa con el esfuerzo si el rival es claramente mejor?
- ¿Qué riesgos tiene evaluar al personal solo por comparación con sus pares?

#### Referencias

Bull, C., Schotter, A., & Weigelt, K. (1987). Tournaments and piece rates: An experimental study. *Journal of Political Economy, 95*(1), 1–33. https://doi.org/10.1086/261439

Lazear, E. P., & Rosen, S. (1981). Rank-order tournaments as optimum labor contracts. *Journal of Political Economy, 89*(5), 841–864.

<a id="j104"></a>

### F-104 · Juego de Delegación (trasladar la culpa)

*Experimento clásico documentado* · módulo `delegation` · clave `blame_shifting`

> A puede elegir un reparto justo o uno injusto, o delegar la elección en B; un receptor perjudicado puede castigar. En el experimento original, al delegar, el castigo por el reparto injusto se trasladó en gran parte a quien eligió, y delegar fue mucho más frecuente cuando había castigo (Bartling y Fischbacher, 2012).

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Delegación: trasladar la culpa (*Shifting the Blame*) |
| Categoría | F. Comportamiento organizacional y negociación |
| Tipo | Experimento clásico documentado |
| Familia mecánica | F3. Secuencial con roles asimétricos |
| Participantes | 4 por grupo (A, B, C1 y C2) |
| Modalidades | Entre participantes · Individual contra agentes |
| Duración estimada | 10 a 15 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Secuencial (A, luego B si hay delegación) con castigo por método de la estrategia |

#### Descripción

La Persona A debe elegir entre un reparto justo, en el que las cuatro personas reciben lo mismo, y uno injusto, que favorece a A y a B a costa de los dos receptores. También puede delegar la elección en B. Los receptores, que son quienes pierden con el reparto injusto, pueden castigar a A, a B o al otro receptor. La pregunta es si delegar sirve para esquivar la responsabilidad, y por lo tanto el castigo, por un resultado injusto.

#### Objetivos de aprendizaje

- Analizar la delegación como una forma de trasladar la responsabilidad moral de una decisión.
- Medir cómo atribuyen los afectados la responsabilidad cuando entre la decisión y el resultado se interpone un intermediario.
- Discutir el uso de agentes, consultores y mandos medios para tomar decisiones impopulares en las organizaciones.

#### Fundamento teórico

Bartling y Fischbacher (2012) diseñaron este juego del dictador de cuatro personas para estudiar si la delegación desplaza la culpa. Usaron el castigo de los receptores como medida de cuánta responsabilidad atribuyen a cada quien. En su tratamiento principal, con delegación y castigo, el 56 % de las personas A delegó, frente al 17 % cuando no existía la posibilidad de castigo. Cuando A elegía el reparto injusto por sí mismo recibía en promedio 4,27 puntos de castigo. Si delegaba y B elegía ese mismo reparto, A recibía apenas 1,31 puntos y B cargaba con 3,96. La mayor parte de la culpa pasó al delegado, aunque no toda. El resultado amplía lo que encontraron Hamman, Loewenstein y Weber (2010): cuando las asignaciones las hacen agentes, los receptores salen perdiendo de manera marcada, porque nadie se siente plenamente responsable del reparto.

#### Reglas implementadas

1. Papeles sorteados: A, B, C1 y C2.
2. Reparto justo: 5, 5, 5 y 5 puntos para A, B, C1 y C2. Reparto injusto: 9, 9, 1 y 1. Son los valores del diseño original; un multiplicador permite escalarlos.
3. A elige el justo, el injusto o delega. Si delega, B debe elegir; no puede rechazar ni devolver la decisión. A y B ganan siempre lo mismo.
4. Con castigo, C1 y C2 declaran por el método de la estrategia, para cada una de las cuatro situaciones posibles, cuántos puntos asignarían a A, a B y al otro receptor, con un máximo de 7 por situación. Se sortea cuál receptor castiga y se aplica su plan a la situación ocurrida. Castigar cuesta 1 punto al receptor sorteado y cada punto quita 1 punto al destinatario; ningún pago baja de cero.
5. Sin castigo, los receptores no deciden. Así se reproduce el tratamiento de control y se puede comparar la tasa de delegación.

#### Variantes disponibles

Con o sin castigo, y multiplicador de los montos. Para comparar ambos tratamientos se crean dos condiciones en el mismo experimento.

#### Agentes programados

Estratégico (A delega, B elige el injusto, C castiga 4 puntos a quien eligió el injusto), justo (eligen el justo y castigan 7 puntos el injusto) e interesado (eligen el injusto y no castigan). Las reglas son propias de RAM LAB; no reproducen las frecuencias del estudio original.

#### Variables registradas

`role`, `punishment`, `delegated`, `allocation`, `chooser`, `punisher`, `received_punishment`, `pun_A_direct_unfair`, `pun_A_delegated_unfair`, `pun_B_delegated_unfair`, `pun_A_direct_fair`, `payoff`, `round`, `rt_ms`.

#### Indicadores de resultados

Tasa de delegación con y sin castigo, porcentaje de repartos injustos y castigo previsto a A y a B ante un reparto injusto directo o delegado, junto a los valores del estudio original como referencia.

#### Preguntas para la discusión en clase

- ¿Por qué castigamos menos a quien delegó, si sabía que el delegado podía elegir el reparto injusto?
- ¿Qué decisiones de una empresa suelen delegarse en consultores o en mandos medios? ¿Se parece al juego?
- ¿Cómo debería diseñarse un sistema de rendición de cuentas para que la delegación no diluya la responsabilidad?

#### Referencias

Bartling, B., & Fischbacher, U. (2012). Shifting the blame: On delegation and responsibility. *The Review of Economic Studies, 79*(1), 67–87. https://doi.org/10.1093/restud/rdr023

Hamman, J. R., Loewenstein, G., & Weber, R. A. (2010). Self-interest through delegation: An additional rationale for the principal-agent relationship. *American Economic Review, 100*(4), 1826–1846. https://doi.org/10.1257/aer.100.4.1826

<a id="j106"></a>

### F-106 · Juego de Conflicto Organizacional (concurso de Tullock por un premio)

*Experimento clásico documentado* · módulo `contest` · clave `rent_seeking_contest`

> Varias áreas compiten por un premio, como un presupuesto o un ascenso. Cada una gasta recursos en la disputa; cuanto más gasta, más probable es ganar, pero lo gastado se pierde. En los experimentos el gasto suele superar con creces el del equilibrio (Sheremeta, 2013).

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Conflicto Organizacional (concurso de Tullock por un premio) |
| Categoría | F. Comportamiento organizacional y negociación |
| Tipo | Experimento clásico documentado (valores propios) |
| Familia mecánica | F5. Interacción grupal simultánea |
| Participantes | 2 a 6 por grupo (4 por defecto) |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 10 a 15 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, repetida |

#### Descripción

Varias áreas compiten por un premio, como un presupuesto adicional o un ascenso. Cada una decide cuánto gastar en la disputa (cabildeo, horas de preparación, recursos). La probabilidad de ganar es el gasto propio sobre el gasto total; lo gastado se pierde, gane o no.

#### Objetivos de aprendizaje

- Explicar el concurso de búsqueda de rentas y la disipación de la renta.
- Calcular el gasto de equilibrio (n − 1) · V / n².
- Discutir el costo organizacional de la competencia interna por recursos.

#### Fundamento teórico

Tullock (1980) formalizó la búsqueda de rentas como un concurso en el que la probabilidad de ganar es proporcional al gasto. Con n competidores neutrales al riesgo y un premio V, el equilibrio simétrico predice un gasto individual de (n − 1) · V / n², de modo que el grupo disipa una parte del premio que crece con n. Sheremeta (2013) revisó 30 experimentos con esta regla y encontró que el gasto medio fue 72 % mayor que el de equilibrio, con gran variación entre personas: algunas gastan mucho más que el equilibrio y otras casi nada. Con los valores por defecto de RAM LAB (cuatro competidores, premio 60, dotación 80), el equilibrio es 11,25 por persona.

#### Reglas implementadas

1. Cada persona elige un gasto entero entre 0 y su dotación.
2. Se sortea el ganador con probabilidad proporcional al gasto; si nadie gasta, al azar.
3. Pago = dotación − gasto + premio si gana.

#### Variantes disponibles

Competidores por grupo, dotación, premio, rondas y emparejamiento.

#### Agentes programados

Equilibrio, agresivo (el doble del equilibrio) y aleatorio.

#### Variables registradas

`bid`, `group_bids`, `win_prob`, `won`, `nash_bid`, `group_size`, `rt_ms`.

#### Indicadores de resultados

Gasto medio frente al de equilibrio, sobregasto porcentual, disipación del premio y evolución por ronda.

#### Preguntas para la discusión en clase

- ¿Gastó más de lo que convenía? ¿Por qué cuesta tanto no gastar?
- ¿Qué disputas internas de una organización se parecen a este juego?
- ¿Qué reglas de asignación de presupuesto reducirían el desperdicio?

#### Referencias

Sheremeta, R. M. (2013). Overbidding and heterogeneous behavior in contest experiments. *Journal of Economic Surveys, 27*(3), 491–514.

Tullock, G. (1980). Efficient rent seeking. En J. M. Buchanan, R. D. Tollison, & G. Tullock (Eds.), *Toward a theory of the rent-seeking society* (pp. 97–112). Texas A&M University Press.

<a id="j108"></a>

### F-108 · Juego de Negociación de Equipos (ultimátum entre grupos que deliberan)

*Experimento clásico documentado* · módulo `team_ultimatum` · clave `team_negotiation`

> Un equipo propone cómo repartir una suma y otro equipo acepta o rechaza; cada equipo delibera por chat antes de decidir. Puede compararse con el mismo juego entre individuos. En el experimento original, los grupos ofrecieron menos que los individuos, pero también aceptaron menos (Bornstein y Yaniv, 1998).

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Negociación de Equipos (ultimátum entre grupos que deliberan) |
| Categoría | F. Comportamiento organizacional y negociación |
| Tipo | Experimento clásico documentado (Bornstein y Yaniv, 1998; deliberación por chat en lugar de cara a cara) |
| Familia mecánica | F3. Negociación con conversación |
| Participantes | 6 por grupo (dos equipos de 3) o 2 en el control individual |
| Modalidades | Entre participantes · Individual contra agente (control) |
| Duración estimada | 10 a 20 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Secuencial: oferta del equipo proponente y respuesta del equipo respondedor, con deliberación interna por chat |

#### Descripción

Un equipo proponente decide cuánto ofrecer de una suma a un equipo respondedor, que acepta o rechaza. Si acepta, cada equipo reparte su parte en partes iguales entre sus integrantes; si rechaza, nadie recibe nada. Cada equipo conversa por su propio chat, que el otro equipo no ve, y luego cada integrante registra la decisión. El control es el mismo juego entre dos personas, sin chat.

#### Objetivos de aprendizaje

- Comparar decisiones individuales y de grupo en una negociación.
- Discutir si los grupos se comportan de forma más «racional» (más cercana al interés propio) que los individuos.
- Analizar cómo un equipo llega a una postura común antes de negociar.

#### Fundamento teórico

En el juego del ultimátum, la teoría basada en el interés propio predice que el proponente ofrecerá lo mínimo y que el respondedor aceptará cualquier oferta positiva. Con individuos, las ofertas suelen ser mucho mayores y las ofertas bajas se rechazan con frecuencia. Bornstein y Yaniv (1998) compararon el juego entre individuos con el mismo juego entre grupos de tres personas que deliberaban juntas, con una suma tres veces mayor para los grupos, que se repartía en partes iguales entre sus integrantes. En ambos experimentos, los grupos ofrecieron menos que los individuos; pero, a juzgar por la baja tasa de rechazos en los dos tratamientos, los grupos también estuvieron dispuestos a aceptar menos. En el original, los grupos deliberaban cara a cara. RAM LAB usa un chat por equipo y exige una decisión unánime, con intentos repetidos y una regla de desempate. Esta es una adaptación que conviene declarar al informar resultados.

#### Reglas implementadas

1. La suma total es la suma por integrante multiplicada por el tamaño del equipo (o una sola vez en el control).
2. Cada integrante del equipo proponente registra una oferta. Si todas coinciden, esa es la oferta del equipo; si no, se muestran y se repite hasta el número de intentos; agotados, se usa la mediana.
3. El equipo respondedor vota aceptar o rechazar con la misma regla de unanimidad; agotados los intentos, decide la mayoría (un empate cuenta como rechazo).
4. Los chats de cada equipo están abiertos durante toda la ronda y son independientes.

#### Variantes disponibles

Estructura (equipos o individuos), integrantes por equipo, suma por integrante, intentos para la unanimidad, unidad, rondas y emparejamiento.

#### Agentes programados

Equitativo (ofrece 40 %, acepta desde 20 %), interesado (ofrece 20 %, acepta cualquier oferta positiva) y exigente (ofrece 50 %, rechaza menos de 35 %). Los agentes no conversan.

#### Variables registradas

`structure`, `side`, `pie`, `offer`, `offer_pct`, `accepted`, `my_first`, `attempts_used`, `unanimous`, `rt_ms`. Los mensajes se descargan aparte desde la página de la sesión (CSV con códigos anónimos).

#### Indicadores de resultados

Oferta media como porcentaje del total y tasa de rechazo, por estructura; porcentaje de decisiones unánimes.

#### Preguntas para la discusión en clase

- ¿Su equipo ofreció más o menos de lo que usted habría ofrecido solo?
- ¿Quién influyó más en la decisión del equipo? ¿Por qué?
- ¿Qué pasa en una negociación real cuando del otro lado hay un comité y no una persona?

#### Referencias

Bornstein, G., & Yaniv, I. (1998). Individual and group behavior in the ultimatum game: Are groups more "rational" players? *Experimental Economics, 1*(1), 101–108. https://doi.org/10.1023/A:1009914001822

<a id="j114"></a>

### F-114 · Juego de Motivación Intrínseca y Extrínseca (pague bien o no pague)

*Experimento clásico documentado* · módulo `effort` · clave `pay_enough`

> La misma tarea sin pago, con un pago muy pequeño por tabla o con un pago alto. Gneezy y Rustichini (2000) encontraron que un pago pequeño puede rendir menos que no pagar nada.

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Motivación Intrínseca y Extrínseca (pague bien o no pague) |
| Categoría | F. Comportamiento organizacional y negociación |
| Tipo | Experimento clásico documentado (diseño de Gneezy y Rustichini, 2000, con tarea propia) |
| Familia mecánica | F2. Tarea individual con condiciones |
| Participantes | 1 por partida; se recomiendan 45 o más |
| Modalidades | Individual |
| Duración estimada | 5 a 10 minutos |
| Complejidad | 1 de 4 |
| Tipo de interacción | Individual, condiciones entre sujetos |

#### Descripción

Al azar, cada participante hace la tarea de contar ceros sin pago, con un pago muy pequeño por tabla o con un pago alto. Permite observar si un incentivo pequeño mejora el rendimiento, lo deja igual o lo empeora frente a no pagar nada.

#### Objetivos de aprendizaje

- Distinguir motivación intrínseca y extrínseca.
- Explicar por qué la relación entre pago y rendimiento puede no ser monótona.
- Discutir el diseño de incentivos pequeños en organizaciones (bonos simbólicos, premios menores).

#### Fundamento teórico

Gneezy y Rustichini (2000) pidieron a estudiantes que respondieran preguntas de un test de razonamiento con distintos pagos por respuesta correcta. Cuando había pago, más dinero produjo más rendimiento; pero quienes recibieron un pago pequeño rindieron menos que quienes no recibieron ningún pago. En un segundo experimento, con estudiantes que recolectaban donaciones, encontraron el mismo patrón. Los autores lo interpretaron como un cambio en el «contrato» percibido: introducir dinero convierte la tarea en una transacción y un pago pequeño la vuelve poco atractiva. RAM LAB reproduce el diseño de tres condiciones con la tarea de contar ceros y valores propios.

#### Reglas implementadas

1. Al azar, cada participante recibe una de tres condiciones: sin pago, pago pequeño o pago alto por tabla.
2. Tarea, tiempo y verificación iguales a las del juego de incentivos laborales.

#### Variantes disponibles

Duración, pago pequeño y pago alto (la configuración exige que el pequeño sea menor), y rondas.

#### Agentes programados

No intervienen (tarea individual).

#### Variables registradas

`scheme` (none, small, large), `score`, `attempted`, `errors`, `duration`, `late`, `rt_ms`.

#### Indicadores de resultados

Tablas correctas medias en cada condición, con la dirección del resultado publicado como referencia.

#### Preguntas para la discusión en clase

- ¿Se sintió distinto trabajar gratis que por un pago mínimo?
- ¿Conviene un premio simbólico en una organización o es mejor no ofrecer nada?
- ¿Qué tareas dependen sobre todo de la motivación intrínseca?

#### Referencias

Gneezy, U., & Rustichini, A. (2000). Pay enough or don't pay at all. *The Quarterly Journal of Economics, 115*(3), 791–810. https://doi.org/10.1162/003355300554917

<a id="j115"></a>

### F-115 · Juego de Decisiones Gerenciales (problema del canillita)

*Experimento clásico documentado* · módulo `newsvendor` · clave `newsvendor`

> Antes de conocer la demanda, el gerente decide cuántas unidades pedir de un producto que no se puede guardar. Con demanda uniforme entre 1 y 300, lo óptimo es pedir 225 si el margen es alto y 75 si es bajo; en el laboratorio los pedidos se acercan al centro (Schweitzer y Cachon, 2000).

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Decisiones Gerenciales (problema del canillita) |
| Categoría | F. Comportamiento organizacional y negociación |
| Tipo | Experimento clásico documentado (parámetros de Schweitzer y Cachon, 2000) |
| Familia mecánica | F2. Decisión individual repetida |
| Participantes | 1 por partida |
| Modalidades | Individual |
| Duración estimada | 15 a 20 minutos (10 rondas) |
| Complejidad | 2 de 4 |
| Tipo de interacción | Individual, repetida con retroalimentación |

#### Descripción

El gerente decide cuántas unidades pedir de un producto perecedero antes de conocer la demanda, que es un número al azar entre 1 y 300. Cada unidad se vende a 12; el costo es 3 con margen alto y 9 con margen bajo. Lo que sobra se pierde y la demanda no atendida, también. Después de cada ronda se informa la demanda, las ventas y el beneficio.

#### Objetivos de aprendizaje

- Calcular el pedido óptimo del problema del canillita con la razón crítica (p − c)/p.
- Reconocer el sesgo de atracción al centro y sus posibles explicaciones.
- Discutir decisiones de inventario bajo incertidumbre en la gestión real.

#### Fundamento teórico

Schweitzer y Cachon (2000) usaron demanda uniforme entre 1 y 300, precio 12 y costos de 3 y 9, con 15 rondas en cada condición. Los pedidos óptimos son 225 (margen alto) y 75 (margen bajo), pero los participantes pidieron en promedio 176,7 y alrededor de 135: demasiado poco cuando conviene pedir mucho y demasiado cuando conviene pedir poco. Este patrón, llamado atracción al centro (pull-to-center), es compatible con anclarse en la demanda media y ajustar de forma insuficiente, y con preferir pedidos que reduzcan el error ex post entre pedido y demanda. Fue replicado muchas veces.

#### Reglas implementadas

1. Demanda uniforme entera entre 1 y la demanda máxima; la misma para todos en cada ronda de la sesión (semilla y número de ronda).
2. Beneficio por ronda = precio × min(pedido, demanda) − costo × pedido; puede ser negativo.
3. Bloques de margen alto y bajo (cada uno la mitad de las rondas), con orden fijo o al azar por participante, o un solo margen.

#### Variantes disponibles

Orden de los bloques, precio, costos, demanda máxima, unidad monetaria y rondas (10 por defecto).

#### Agentes programados

Óptimo, atraído al centro (mitad de camino entre el óptimo y la media) y perseguidor de la demanda anterior.

#### Variables registradas

`margin`, `order`, `demand`, `sales`, `optimal`, `deviation`, `toward_center`, `block_order`, `rt_ms`.

#### Indicadores de resultados

Pedido medio por margen comparado con el óptimo y con las cifras publicadas, índice de atracción al centro (0 = óptimo, 1 = demanda media) y evolución por ronda.

#### Preguntas para la discusión en clase

- ¿Por qué el óptimo es 225 con margen alto y no 150?
- ¿Cambió su pedido después de una ronda con mucho sobrante o con mucha demanda perdida?
- ¿En qué decisiones de su trabajo hay que comprometer cantidades antes de conocer la demanda?

#### Referencias

Schweitzer, M. E., & Cachon, G. P. (2000). Decision bias in the newsvendor problem with a known demand distribution: Experimental evidence. *Management Science, 46*(3), 404–420. https://doi.org/10.1287/mnsc.46.3.404.12070

### Ítems pendientes de la categoría F

- **F-107 · Juego de Resolución de Conflictos.** Ya existe el canal de mensajes (0.12.0); falta fijar un protocolo de referencia verificable para la resolución de conflictos con mediación.
- **F-111 · Juego de Asignación de Recursos.** Sin un experimento de referencia distinto de los ya implementados (la negociación legislativa, A-20, ya cubre el reparto de presupuestos); se evaluará como simulación didáctica.

---

## G. Investigación social y decisiones públicas

<a id="j117"></a>

### G-117 · Juego de Participación Ciudadana (votar o abstenerse)

*Experimento clásico documentado* · módulo `turnout` · clave `participation_game`

> Dos grupos de electores apoyan opciones distintas. Votar tiene un costo y el beneficio llega a todo el grupo ganador, haya votado o no. Es la paradoja del voto en el laboratorio, con regla de mayoría o de representación proporcional (Schram y Sonnemans, 1996).

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Participación Ciudadana (votar o abstenerse) |
| Categoría | G. Investigación social y decisiones públicas |
| Tipo | Experimento clásico documentado (valores propios) |
| Familia mecánica | F5. Interacción grupal simultánea |
| Participantes | 2 a 12 por grupo (dos grupos de 3 por defecto) |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 10 a 15 minutos |
| Complejidad | 2 de 4 |
| Tipo de interacción | Simultánea, repetida |

#### Descripción

Dos grupos de electores apoyan opciones distintas. Votar tiene un costo; el premio llega a todo el grupo ganador, incluidas las personas que no votaron. Puede jugarse con regla de mayoría (el grupo con más votos gana todo) o con regla proporcional (cada grupo recibe el premio en proporción a sus votos).

#### Objetivos de aprendizaje

- Explicar la paradoja del voto y el voto como bien público dentro del grupo.
- Comparar la participación con regla de mayoría y con regla proporcional.
- Analizar el efecto del tamaño relativo de los grupos.

#### Fundamento teórico

Palfrey y Rosenthal (1983) modelaron la participación electoral como un juego estratégico entre electores de dos grupos, en el que cada uno decide si vota según la probabilidad de cambiar el resultado. Schram y Sonnemans (1996) llevaron ese juego de participación al laboratorio y distinguieron dos configuraciones: elecciones en las que el ganador se lleva todo y elecciones con representación proporcional. RAM LAB implementa ambas reglas con valores propios.

#### Reglas implementadas

1. Se forman dos grupos (A y B) de tamaño configurable.
2. Cada persona decide en simultáneo si vota (paga el costo) o se abstiene.
3. Mayoría: cada integrante del grupo con más votos recibe el premio (empate por sorteo). Proporcional: cada integrante recibe el premio por la proporción de votos de su grupo (la mitad si nadie vota).

#### Variantes disponibles

Tamaño de cada grupo, regla, costo de votar, premio, rondas y emparejamiento.

#### Agentes programados

Adaptativo, siempre vota, nunca vota y aleatorio.

#### Variables registradas

`team`, `vote`, `team_votes`, `rival_votes`, `won`, `share`, `rule`, `team_size`, `rival_size`, `rt_ms`.

#### Indicadores de resultados

Participación total, por ronda y según el tamaño relativo del grupo.

#### Preguntas para la discusión en clase

- ¿Por qué votó, si su voto rara vez decide el resultado?
- ¿Cambia la participación con regla proporcional? ¿Por qué?
- ¿Qué hace un grupo minoritario en este juego?

#### Referencias

Palfrey, T. R., & Rosenthal, H. (1983). A strategic calculus of voting. *Public Choice, 41*(1), 7–53.

Schram, A., & Sonnemans, J. (1996). Voter turnout as a participation game: An experimental investigation. *International Journal of Game Theory, 25*(3), 385–406. https://doi.org/10.1007/BF02425263

<a id="j124"></a>

### G-124 · Juego de Negociación Ambiental (desigualdad y promesas)

*Experimento clásico documentado* · módulo `collective_risk` · clave `climate_negotiation`

> Seis países, tres ricos y tres pobres, deben reunir una meta común para evitar un daño climático que ocurre con 50 % de probabilidad. Antes de empezar, cada uno anuncia cuánto piensa aportar. En el experimento original, la desigualdad redujo el éxito y la comunicación de intenciones lo aumentó mucho (Tavoni et al., 2011).

| Campo | Contenido |
| --- | --- |
| Nombre | Juego de Negociación Ambiental (desigualdad y promesas) |
| Categoría | G. Investigación social y decisiones públicas |
| Tipo | Experimento clásico documentado (versión simplificada de Tavoni et al., 2011) |
| Familia mecánica | F5. Contribución grupal por rondas |
| Participantes | 6 por grupo (3 ricos y 3 pobres) |
| Modalidades | Entre participantes · Individual con agentes |
| Duración estimada | 15 a 20 minutos |
| Complejidad | 3 de 4 |
| Tipo de interacción | Promesas iniciales y aportes simultáneos durante 7 rondas |

#### Descripción

Seis países deben reunir una meta común en una cuenta climática durante siete rondas. Tres son ricos (dotación 40) y tres pobres (dotación 28). Antes de la primera ronda, cada país anuncia cuánto piensa aportar en total; las promesas son públicas y no obligan. Si al final no se alcanza la meta, todos pierden lo que conservaron con probabilidad 50 %.

#### Objetivos de aprendizaje

- Analizar cómo la desigualdad afecta la provisión de un bien público con umbral.
- Evaluar el papel de la comunicación no vinculante en la coordinación.
- Discutir la distribución de cargas entre países ricos y pobres en las negociaciones climáticas.

#### Fundamento teórico

Tavoni, Dannenberg, Kallis y Löschel (2011) extendieron el dilema de riesgo colectivo de Milinski et al. (2008): grupos de seis debían reunir una meta con aportes sucesivos sabiendo que, si fallaban, perderían su dinero restante con probabilidad 50 %. En los tratamientos desiguales, al entrar en la cuarta ronda los ricos tenían 40 euros y los pobres 28, porque en las tres primeras rondas la computadora había aportado de forma asimétrica por ellos. En algunos tratamientos los participantes podían comunicar las contribuciones que pensaban hacer. La desigualdad redujo las posibilidades de alcanzar la meta, pero la comunicación aumentó mucho el éxito; los grupos exitosos tendieron a eliminar la desigualdad, con jugadores ricos que señalaron temprano su disposición a redistribuir. RAM LAB empieza directamente en esa situación (40 y 28), con siete rondas y la meta restante de 84 (41 % de las dotaciones), y pide una sola promesa al inicio.

#### Reglas implementadas

1. La mitad del grupo es rica (dotación E) y la otra mitad pobre (E menos la diferencia).
2. Si hay promesas, antes de la primera ronda cada integrante anuncia un aporte total entre 0 y su dotación; todos ven las promesas.
3. En cada ronda, cada integrante aporta 0, 2 o 4 a la cuenta común.
4. Al final, si la cuenta alcanza la meta, cada uno conserva lo que no aportó; si no, con la probabilidad de riesgo todos quedan en 0.

#### Variantes disponibles

Desigualdad (fija en esta publicación), diferencia de dotación, promesas, dotación, aporte máximo, meta, riesgo, rondas y visibilidad de los aportes. Sin promesas se obtiene el tratamiento de desigualdad sin comunicación.

#### Agentes programados

Los del dilema de riesgo colectivo; con promesas, prometen su parte justa de la meta (el aprovechador promete 0).

#### Variables registradas

`contribution`, `my_total`, `group_total`, `target`, `risk`, `reached`, `disaster`, `role`, `endowment`, `pledge`, `rt_ms`.

#### Indicadores de resultados

Grupos que alcanzan la meta, aporte total medio de ricos y pobres, promesa media frente al aporte total y evolución de la cuenta común.

#### Preguntas para la discusión en clase

- ¿Cumplieron las promesas? ¿Quién prometió más?
- ¿Quién debe aportar más cuando la dotación es desigual? ¿Lo hicieron?
- ¿Qué parecido tiene este juego con las negociaciones climáticas internacionales?

#### Referencias

Milinski, M., Sommerfeld, R. D., Krambeck, H.-J., Reed, F. A., & Marotzke, J. (2008). The collective-risk social dilemma and the prevention of simulated dangerous climate change. *Proceedings of the National Academy of Sciences, 105*(7), 2291–2294. https://doi.org/10.1073/pnas.0709546105

Tavoni, A., Dannenberg, A., Kallis, G., & Löschel, A. (2011). Inequality, communication, and the avoidance of disastrous climate change in a public goods game. *Proceedings of the National Academy of Sciences, 108*(29), 11825–11829. https://doi.org/10.1073/pnas.1102493108

### Ítems pendientes de la categoría G

- **G-121 · Juego de Confianza Institucional.** La confianza institucional se mide sobre todo con encuestas; no hay un juego de referencia que la aísle. Puede trabajarse con el juego de la confianza y un cuestionario posterior.

---

## Nota sobre las referencias

Cada ficha cita sus fuentes en formato APA 7. Las referencias de los motivos de ítems pendientes son: Milgram, S. (1963). Behavioral study of obedience. *The Journal of Abnormal and Social Psychology, 67*(4), 371–378. https://doi.org/10.1037/h0040525; y Tversky, A., & Kahneman, D. (1973). Availability: A heuristic for judging frequency and probability. *Cognitive Psychology, 5*(2), 207–232.

Ramiro Muñoz-Arévalo · ramiromunoz.org
