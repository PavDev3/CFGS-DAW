# Tarea 3: El entorno y la competencia

**EL PLAN DE EMPRESA** — aplicado al proyecto **Oposia**

> Notas/esquema de referencia (1 dic 2026), no el texto final a entregar. El enunciado pide
> entregar tanto las preguntas con sus respuestas (esta parte sí se puede entregar en este
> formato de notas/tabla) como un párrafo final con subepígrafes (El macroentorno, El
> microentorno, La competencia, Análisis DAFO y CAME) — **ese párrafo hay que redactarlo
> aparte, en tu propia voz**, usando estas notas como base.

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

Notas de referencia generadas a partir de `docs/01-planteamiento.md` y
`docs/research/precios-llm-ocr-hosting-competencia.md` del proyecto Oposia (datos de
competencia con fuente y fecha de consulta, no inventados). No es el texto final a entregar:
falta redactar el párrafo con los 4 subepígrafes (El macroentorno, El microentorno, La
competencia, Análisis DAFO y CAME) en tu propia voz.
