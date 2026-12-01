# Tarea 3: El entorno y la competencia

**EL PLAN DE EMPRESA** — aplicado al proyecto **Oposia**

> Esquema de trabajo (preguntas y respuestas) y redacción final con los 4 subepígrafes que
> pide el enunciado, listos para entregar.

## 1. Macroentorno (análisis PEST)

| Factor | Pregunta del enunciado | Situación de Oposia |
|---|---|---|
| **a) Político** | ¿Hay estabilidad política y social? ¿Hay subvenciones? | Sector formación/oposiciones sin regulación específica fuerte. Depende de que la Administración siga convocando plazas públicas (estabilidad relativa; el número de plazas fluctúa por legislatura y presupuesto, pero la convocatoria de oposiciones como vía de acceso al empleo público no está en riesgo). **Subvenciones:** no se ha investigado todavía ninguna línea concreta de ayuda a la digitalización o al emprendimiento joven aplicable al proyecto — queda pendiente de consultar (p. ej. líneas de ENISA, CDTI o Andalucía Emprende), no inventar una cifra sin comprobarla. |
| **b) Económico** | ¿Existe crisis en tu sector? ¿Hay desempleo? | No hay crisis específica del sector — las oposiciones son **contracíclicas**: cuando sube el desempleo en el sector privado, aumenta la demanda de plazas públicas por la seguridad que ofrecen. El desempleo juvenil alto en España refuerza esa tendencia hacia la función pública, lo que sostiene la demanda del producto incluso en momentos de crisis económica general. |
| **c) Social** | ¿Están cambiando los gustos de los clientes? | Sí: los opositores jóvenes ya usan apps de estudio (Anki, Quizlet, bancos de test en el móvil) en vez de estudiar solo en papel. Se normaliza apoyarse en herramientas digitales y, cada vez más, en herramientas con IA para personalizar el repaso. |
| **d) Tecnológico** | ¿Hay cambios tecnológicos que influyen en mi empresa? | Sí, es el factor más determinante: la IA generativa (LLMs) es el cambio que hace viable ahora un producto que antes no era posible — generar preguntas y resúmenes personalizados sobre el temario concreto que sube cada usuario, en vez de depender de bancos de preguntas fijos hechos a mano. |

## 2. Microentorno

### 1º) Grado de competencia entre las empresas actuales

| Pregunta | Respuesta |
|---|---|
| a) ¿Muchas o pocas empresas? | Pocas haciendo lo mismo de verdad (adaptativo + IA sobre contenido propio); muchas haciendo solo bancos de test estáticos. |
| b) ¿Está creciendo el sector? | Sí — crece tanto la demanda de oposiciones como la oferta de herramientas de IA aplicadas a estudio. |
| c) ¿Tu producto es similar a otros del mercado? | Parcialmente: comparte el "qué" (preparar oposiciones con test) pero no el "cómo" (contenido generado sobre el material propio del usuario + repaso adaptativo real). |
| d) ¿Las otras empresas pueden vender más de lo que venden? | Sí, en teoría — los bancos de test estáticos tienen capacidad de atender a muchos más usuarios de los que tienen, porque su coste marginal por usuario es bajo (no generan contenido a medida). |
| e) Barreras de salida si dejaras el negocio | Bajas: sin contratos a largo plazo con proveedores, sin inventario físico, sin personal contratado todavía. Lo único "perdido" sería el tiempo de desarrollo. |

### 2º) Posibilidad de entrada de nuevos competidores

| Pregunta | Respuesta |
|---|---|
| a) ¿Cuánto tendrían que invertir para entrar? | Moderado: hace falta tiempo de desarrollo y coste de IA/hosting, pero no una inversión de capital grande de entrada (es replicable por un equipo pequeño, como el propio proyecto). |
| b) ¿Pueden ofrecer un producto distinto? | Sí, fácilmente podrían diferenciarse en precio o en nicho de oposición concreto. |
| c) ¿Pueden acceder a los canales de distribución? | Sí — los canales son digitales y abiertos (redes sociales, SEO, grupos de Telegram de opositores, academias), no hay exclusividad que lo impida. |
| d) ¿Se necesitan requisitos legales exigentes? | No para el producto software en sí; sí hay que cuidar que el contenido generado no incumpla derechos de autor de terceros (de ahí la política del proyecto de generar sobre el material que sube el propio usuario, no sobre temarios de academias comerciales). |

**Conclusión barrera de entrada:** media — no es trivial copiarlo bien (hace falta un pipeline de lectura/verificación de calidad), pero tampoco es una barrera alta de capital.

### 3º) Productos sustitutivos

Anki y apps de repetición espaciada genéricas, academias presenciales tradicionales, apuntes en papel hechos a mano, y los bancos de test estáticos de pago. Todos cubren la misma necesidad (repasar para aprobar) sin ser el mismo producto (ninguno genera contenido adaptado al temario propio del usuario con IA verificada).

### 4º) Poder de los proveedores

| Pregunta | Respuesta |
|---|---|
| a) ¿Hay muchos proveedores donde elegir? | Sí — varios proveedores de modelos de IA evaluados en el proyecto (Anthropic, Google, Cloudflare/Clairic), y varios de hosting (Render, Railway). |
| b) ¿Puedes cambiar si uno no te gusta? | Sí, y es una decisión de arquitectura explícita del proyecto: el Verificador y la capa de generación están diseñados para poder cambiar de proveedor de IA sin rehacer el resto del sistema. |
| c) ¿Compras mucho o poco, hay fuerza para negociar? | De momento poco volumen (proyecto en fase de validación), así que no hay fuerza de negociación todavía; se paga a precio de lista de cada proveedor. |

**Conclusión:** poder de los proveedores bajo — hay alternativas y el diseño evita la dependencia de uno solo.

### 5º) Poder de los clientes al negociar

| Pregunta | Respuesta |
|---|---|
| a) ¿Son escasos y no puedes negociar? | El cliente individual (opositor) no negocia precio, es una suscripción fija; el cliente B2B (academias) sí podría negociar por volumen de alumnos. |
| b) ¿Pueden comprar otro producto similar? | Sí, fácilmente — hay alternativas gratuitas (Anki) y de pago (bancos de test, opositest.ai) a las que un usuario puede cambiarse sin coste de cambio relevante. |
| c) ¿Te compran mucho y tienen poder para negociar precios? | No todavía a nivel individual; si en el futuro una academia grande representase un % alto de los ingresos, sí tendría poder de negociación sobre el precio por licencia. |

**Conclusión:** poder de los clientes alto en el segmento individual (mucha competencia gratuita/barata a la que cambiarse), moderado-creciente en el segmento B2B si se concentra en pocas academias grandes.

## 3. Entorno: ¿sencillo o cambiante?

| Pregunta | Respuesta |
|---|---|
| a) ¿Muchos o pocos cambios? ¿Por qué? | **Cambiante.** El ritmo de avance de la IA generativa obliga a reevaluar proveedores y modelos cada pocos meses (varias decisiones de arquitectura del proyecto tratan justo de qué modelo de IA usar en cada momento, varias de ellas ya revisadas y sustituidas en pocos meses). |
| b) ¿Hace falta mucho conocimiento actualizado? | Sí, constantemente — seguir de cerca los modelos de IA disponibles, su coste y su fiabilidad es parte del trabajo continuo del proyecto, no algo que se decide una vez y ya está. |
| c) ¿Un solo mercado o varios? | Por ahora un solo mercado (oposiciones en España, en español), con posible expansión futura a certificaciones técnicas/profesionales como segundo mercado. |
| d) ¿Mucha competencia que innova rápido? | Moderada-alta: los competidores de IA aplicada a estudio (como opositest.ai) también evolucionan rápido (ver su propia promoción de "lanzamiento v2.5" detectada en la investigación de precios), así que sí hay presión por seguir innovando. |

## 4. Competencia directa (investigada, no inventada)

Fuente de los datos: `docs/research/precios-llm-ocr-hosting-competencia.md` del repo de Oposia, sección 4 (webs de cada competidor visitadas y citadas, consultadas el 26/10/2026).

| | **opositest.ai** | **OpositaTest.com** |
|---|---|---|
| a) Cuántos son y dónde están | No investigado (sin datos públicos de plantilla/ubicación) | No investigado |
| b) Tamaño / cuánto venden | No hay cifras públicas de facturación o usuarios | No hay cifras públicas |
| c) Producto, calidad, precios | Planes: Gratis (€0, 1 oposición/PDF, 3 test/mes), Básico (€9.99/mes), Opositor (€13.99/mes, "más popular"), Acceso Total (€16.99/mes, todas las oposiciones). Permite subir PDF propio, como Oposia. | Test gratis ilimitados por oposición + suscripción de pago por oposición concreta (1/6/12 meses). **Precio en euros no publicado** sin iniciar el proceso de compra — hueco de información, no se ha inventado la cifra. |
| d) Publicidad / marketing | Promoción activa detectada en la propia web: "Lanzamiento v2.5, -20% en todos los planes de pago" | No investigado en detalle |
| e) Satisfacción de clientes | No investigado (no hay reseñas públicas verificadas en la fuente consultada) | No investigado |
| f) Estrategia de mercado | Innovar — lanzan versiones nuevas (v2.5) y permiten subir contenido propio, el enfoque más parecido al de Oposia | Estable — banco de test tradicional por convocatoria, sin señales de cambio de modelo |
| g) Puntos fuertes / débiles | **Fuerte:** permite PDF propio como Oposia, variedad de planes. **Débil:** límites de páginas de PDF y de preguntas por test incluso en planes de pago; no se menciona verificación de la calidad del contenido generado ni cita de origen de cada pregunta. | **Fuerte:** contenido oficial curado por oposición, marca conocida en el sector. **Débil:** estático (mismas preguntas para todos), sin generación de contenido propio, sin adaptación real al desempeño del usuario. |

**Mejores empresas del sector (no necesariamente la competencia más directa):** academias online grandes de oposiciones (no identificadas aquí con nombre propio por falta de investigación directa de sus webs) — su punto fuerte suele ser la marca y el contenido oficial curado por profesionales; su punto débil, el mismo que el de los bancos de test: nada realmente adaptativo.

### 5º) Conclusiones

- **Qué hace mejor la competencia:** opositest.ai ya permite subir PDF propio, igual que Oposia — ahí no hay diferenciación automática; hay que competir en la calidad verificada del contenido generado (Cita de origen, ADR 0002) y en que no haya límites artificiales de páginas/preguntas en el plan de pago.
- **Qué podría hacer mejor Oposia:** verificación de calidad del contenido (ningún competidor investigado menciona nada parecido a la Cita de origen verificada automáticamente), y repaso realmente adaptativo al desempeño del usuario, no solo "test ilimitados".
- **¿Cambiaría la idea original?** No cambia el núcleo (contenido propio + IA + adaptación), pero confirma que el precio de opositest.ai (9.99-16.99 €/mes) es la referencia de mercado más cercana a comparar, no un precio inventado.

## 5. Análisis DAFO

| | Favorable | Desfavorable |
|---|---|---|
| **Interno** | **Fortalezas:** conocimiento técnico del fundador; diferenciación clara (contenido propio + IA adaptativa + generación de preguntas verificada con cita de origen, que ningún competidor investigado ofrece) | **Debilidades:** equipo muy pequeño (un desarrollador), sin capital inicial, producto aún sin validar en mercado real |
| **Externo** | **Oportunidades:** mercado grande y recurrente (cada convocatoria genera una nueva oleada de opositores), oferta adaptativa real escasa en español, posible expansión B2B a academias | **Amenazas:** dependencia de proveedores de IA externos (coste y cambios de API), posible entrada de un competidor con más capital que copie la idea, competidor directo (opositest.ai) ya ofreciendo PDF propio |

## 6. Estrategia CAME

- **Corregir** (debilidades): validar con usuarios reales cuanto antes (MVP); buscar financiación o ayudas para compensar el poco capital inicial.
- **Afrontar** (amenazas): diseñar el sistema para poder cambiar de proveedor de IA sin reescribir nada (ya es la política seguida en las decisiones de arquitectura del Verificador del proyecto); vigilar de cerca la evolución de opositest.ai como competidor directo más cercano.
- **Mantener** (fortalezas): seguir invirtiendo en la verificación de calidad del contenido generado — es lo que diferencia a Oposia de un simple banco de test o chatbot genérico.
- **Explotar** (oportunidades): ofrecer primero a academias pequeñas de oposiciones como piloto B2B, antes de escalar al mercado general; aprovechar que ningún competidor investigado ofrece cita de origen verificada como argumento de venta.

---

## Redacción final: el entorno y la competencia

### El macroentorno

El entorno político de Oposia es relativamente estable: no hay una regulación específica
fuerte sobre este tipo de producto, y el negocio depende sobre todo de que la
Administración siga convocando plazas públicas, algo que fluctúa por legislatura pero no
está en riesgo como vía de acceso al empleo público. No tengo localizada todavía ninguna
subvención concreta de digitalización o emprendimiento joven aplicable, así que lo dejo como
tarea pendiente en vez de dar una cifra que no he comprobado. En lo económico, no existe una
crisis específica del sector: las oposiciones son contracíclicas, porque cuando sube el
desempleo en el sector privado aumenta la demanda de plazas públicas, y el desempleo juvenil
alto en España refuerza esa tendencia. A nivel social, los gustos de los opositores ya han
cambiado: cada vez usan más apps de estudio (Anki, Quizlet) en vez de estudiar solo en papel,
y se normaliza apoyarse en el móvil y en herramientas con IA. El factor tecnológico es el más
decisivo de los cuatro: la IA generativa es lo que hace viable ahora mismo un producto como
Oposia, que genera preguntas y resúmenes personalizados sobre el temario concreto que sube
cada usuario, algo que antes no era técnicamente posible a este coste.

### El microentorno

Dentro del sector hay pocas empresas haciendo lo mismo que Oposia de verdad (adaptativo y con
IA sobre contenido propio), aunque sí hay muchas ofreciendo bancos de test estáticos. El
sector está creciendo, y mi producto se parece a los demás en el "qué" (preparar oposiciones
con test) pero no en el "cómo" (contenido generado sobre el material propio del usuario con
repaso adaptativo real). Las barreras de salida son bajas, porque no tengo contratos a largo
plazo, inventario físico ni personal contratado. La entrada de nuevos competidores es
relativamente fácil en inversión (no hace falta capital grande, solo tiempo de desarrollo y
coste de IA/hosting) pero más difícil en calidad: no es trivial montar un pipeline de lectura
y verificación de contenido que funcione bien, así que considero que la barrera de entrada es
media. Como productos sustitutivos están Anki, las academias presenciales, los apuntes en
papel y los bancos de test de pago: cubren la misma necesidad sin ser el mismo producto. El
poder de mis proveedores (de IA y de hosting) es bajo, porque tengo varias alternativas y el
sistema está diseñado para poder cambiar de proveedor de IA sin rehacer el resto. El poder de
mis clientes, en cambio, es alto en el segmento individual: un opositor puede cambiarse fácil
a una alternativa gratuita o más barata, y solo espero que ese poder de negociación crezca en
el segmento B2B si llego a depender de pocas academias grandes. Por todo esto considero que mi
entorno es **cambiante**, no sencillo: el ritmo de la IA generativa me obliga a revisar
proveedores y modelos cada pocos meses, necesito actualizarme de forma constante, vendo por
ahora en un único mercado (oposiciones en España, en español) con posible expansión futura a
certificaciones técnicas, y la competencia también innova rápido (opositest.ai, mi competidor
más cercano, ha lanzado ya una versión 2.5 con descuento de lanzamiento mientras preparaba
este análisis).

### La competencia

He investigado dos competidores directos reales, no inventados. **opositest.ai** es el más
parecido a mi enfoque: permite subir un PDF propio igual que Oposia, y tiene varios planes de
pago (Básico a 9,99 €/mes, Opositor a 13,99 €/mes y Acceso Total a 16,99 €/mes), además de un
plan gratuito limitado. Su punto fuerte es justo ese: ya ofrece contenido propio y variedad de
planes; su punto débil es que limita el número de páginas de PDF y de preguntas por test
incluso en los planes de pago, y en ningún sitio de su web menciona nada parecido a una
verificación de la calidad del contenido generado ni una cita de origen de cada pregunta.
**OpositaTest.com** es la otra referencia: un banco de test tradicional por convocatoria, con
test gratuitos ilimitados y suscripción de pago cuyo precio en euros no llegué a encontrar
publicado sin iniciar el proceso de compra. Su punto fuerte es el contenido oficial curado y
la marca conocida en el sector; su punto débil es que es completamente estático, sin ninguna
adaptación real al desempeño de cada usuario. De esta comparación saco una conclusión clara:
opositest.ai ya hace algo muy parecido a lo que yo planteaba como diferenciación (subir
contenido propio), así que no puedo apoyarme solo en eso. Lo que sí puedo hacer mejor que
ambos es la verificación de calidad del contenido generado (cada pregunta con su cita de
origen comprobada automáticamente) y un repaso que de verdad se adapte a mis fallos, no solo
"test ilimitados". Esta investigación no cambia el núcleo de mi idea, pero sí me confirma que
el precio de referencia real del mercado está entre 9,99 y 16,99 € al mes, no una cifra que me
hubiera inventado sin comprobar.

### Análisis DAFO y CAME

Como fortalezas cuento con mi propio conocimiento técnico y una diferenciación clara frente a
la competencia investigada: combinar contenido propio del usuario, IA adaptativa y una cita de
origen verificada, algo que ni opositest.ai ni OpositaTest.com ofrecen hoy. Como debilidades,
soy un equipo de una sola persona, sin capital inicial, y mi producto todavía no está
validado en el mercado real. Entre las oportunidades veo un mercado grande y recurrente (cada
convocatoria genera una nueva oleada de opositores), una oferta realmente adaptativa todavía
escasa en español, y la posibilidad de expandirme a un modelo B2B con academias. Como amenazas
identifico mi dependencia de proveedores de IA externos (su coste y sus cambios de API pueden
afectarme), que opositest.ai ya ofrece PDF propio como yo, y que pueda entrar un competidor con
más capital que copie mi idea más rápido de lo que yo puedo crecer.

Para corregir mis debilidades, mi prioridad es validar el producto con usuarios reales cuanto
antes y buscar alguna vía de financiación o ayuda que compense mi falta de capital inicial.
Para afrontar las amenazas, mantengo el diseño multi-proveedor de IA que ya tenía decidido, de
forma que pueda cambiar de proveedor sin rehacer el sistema, y vigilo de cerca la evolución de
opositest.ai como mi competidor más próximo. Para mantener mis fortalezas, sigo invirtiendo en
la verificación de calidad del contenido generado, porque es lo que de verdad me diferencia de
un banco de test o de un chatbot genérico. Y para explotar las oportunidades, planeo ofrecer
Oposia primero a academias pequeñas de oposiciones como piloto B2B antes de escalar al
mercado general, usando la cita de origen verificada como argumento de venta que ningún
competidor investigado puede igualar todavía.

---

Notas de referencia generadas a partir de `docs/01-planteamiento.md` y
`docs/research/precios-llm-ocr-hosting-competencia.md` del proyecto Oposia (datos de
competencia con fuente y fecha de consulta, no inventados).
