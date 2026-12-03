# Tarea 4: El marketing

**Proyecto Intermodular de DAW** — "Mi proyecto de empresa" aplicado a **Oposia**

> Mismo enunciado y mismo contenido que la Tarea 4 de IPE II (ver
> `2DAW/IPE/Plan_de_Empresa/Actividades Evaluables/Tarea4_El_marketing.md`) — una sola
> entrega vale para ambas asignaturas. Esquema de trabajo (preguntas y respuestas), activos
> visuales (logotipo, mapa de posicionamiento, folleto, tarjeta de visita) y redacción final
> con los 5 subepígrafes que pide el enunciado. Pendiente de entregar en Moodle (en las dos
> tareas, IPE II y Proyecto Intermodular).

## Actividad 1: Estrategia de posicionamiento calidad-precio

1º) **Calidad:** alta. Cada pregunta generada lleva una Cita de origen verificada automáticamente contra el temario real, algo que no ofrece ningún competidor investigado.
2º) **Precio:** medio-bajo. Plan gratuito limitado + plan de pago a 9,99 €/mes, igual que el escalón más barato de opositest.ai (mi competidor directo más parecido), muy por debajo de una academia presencial.
3º) **Valor percibido:** quiero que el cliente perciba "esto me ahorra tiempo de estudio de verdad", no "esto tiene más preguntas que otros". La calidad percibida depende de que confíe en que el contenido generado es correcto, por eso la cita de origen es el argumento de marketing, no solo una ficha técnica.
4º) **Otros productos del mercado:** Anki (gratis, genérico), OpositaTest.com (banco de test estático por convocatoria), opositest.ai (el más parecido, con PDF propio), academias presenciales.
5º) **Mapa de posicionamiento calidad/precio:**

![Mapa de posicionamiento](assets/mapa-posicionamiento.png)

## Actividad 2: El producto

**1º) Producto básico, formal y ampliado**

- a) **Producto básico (necesidad):** repasar de forma eficaz para aprobar una oposición, sabiendo con certeza en qué puntos se está flojo, en vez de repasar el temario entero a ciegas.
- b) **Producto formal:**
  1. Cantidad/calidad: servicio digital de uso continuo (no una unidad física), con preguntas generadas y verificadas sobre el temario propio del usuario.
  2. Diseño/envase: interfaz web (Angular), sin envase físico.
  3. Marca: **Oposia** (desarrollada en la pregunta 4º).
  4. Características técnicas: el usuario sube su temario (PDF/Markdown); el sistema extrae, verifica y genera preguntas; no caduca mientras dure la suscripción.
  5. Servicio añadido incluido: panel de progreso por Tema.
- c) **Producto ampliado:** sin instalación (100 % web), sin financiación necesaria (micropago mensual sin permanencia), soporte por email, sin envío físico; para academias (B2B), modo centros con panel de profesor como ventaja adicional.

**2º) Bienes sustitutivos y complementarios**

- Sustitutivos: Anki, apuntes en papel hechos a mano, academias presenciales, bancos de test estáticos de pago (OpositaTest.com).
- Complementarios: el temario oficial/BOE de cada oposición (Oposia no lo sustituye, lo necesita como entrada) y los grupos de Telegram de opositores (se usan en paralelo, no compiten).

**3º) Fase del ciclo de vida: producto incógnita (introducción)**

Es un producto incógnita porque todavía no tiene usuarios reales ni validación de mercado — es un MVP recién construido. La estrategia debe ser de penetración: plan gratuito amplio para conseguir los primeros usuarios y validar la propuesta, antes de pensar en rentabilidad. El riesgo que asumo es que el mercado no adopte la herramienta como esperaba, o que el coste de servir usuarios gratuitos (cálculo ya hecho en `docs/03-viabilidad-economica.md`) no se compense sin ingresos B2B.

**4º) Estrategias sobre el producto**

- a) **Diferenciación:** contenido generado sobre el material propio del usuario + verificación con cita de origen, frente a bancos estáticos o apps genéricas.
- b) **Marca:**
  1. Nombre: **Oposia**. Logotipo:

     ![Logotipo de Oposia](assets/logo-oposia.png)
  2. Eslogan: **"Estudia lo que de verdad te falta."**
- c) **Servicios adicionales:** panel de progreso y (a futuro) modo batallas entre opositores de la misma convocatoria.
- d) **Alargamiento de vida:** no aplica todavía — el producto está en introducción, no en declive.

## Actividad 4 (precios): Estrategia de precios

1º) **Criterio preferente: según la competencia.** Al no tener costes propios bien calibrados todavía (el estudio de viabilidad lo deja como hipótesis de trabajo) y existir un competidor directo muy parecido (opositest.ai), uso su rango de precios (9,99-16,99 €/mes) como referencia real de mercado en vez de inventar una cifra.
2º) **Gancho y penetración:** plan gratuito (1 temario, funciones básicas) como gancho para que el usuario pruebe el producto sin coste; precio de penetración de 9,99 €/mes al ser una empresa nueva, por debajo de los planes más caros de la competencia.
3º) **Precios descremados:** no aplica directamente (no es una tecnología física que se abarate), aunque el coste de IA sí puede bajar con el tiempo y permitir ampliar el plan gratuito más adelante.
4º) **Precios psicológicos:** 9,99 € en vez de 10 €.
5º) **Discriminación de precios:** sí sería posible — un descuento para estudiantes/desempleados (perfil típico de opositor) y una tarifa distinta por aula para las academias (B2B) según número de alumnos.
6º) **Precio de prestigio:** no es el eje principal (no es un producto de lujo), aunque un futuro plan "Acceso Total" más caro podría transmitir más confianza en el servicio completo.
7º) **Descuentos:** descuento por pago anual frente a mensual; posible descuento de lanzamiento para los primeros usuarios (early adopters).
8º) **Precio paquete y en dos partes:** sí — paquetes de contenido oficial curado por oposición como extra sobre la suscripción base, y la licencia de centros (B2B) como producto aparte del plan individual.

## Actividad 4 (promoción): Actividades de promoción

**1º) Publicidad**

- a) Medios: nada de masivos ni buzoneo (producto 100 % digital). Sí: redes sociales (foros y grupos de Telegram de opositores, Instagram/TikTok con contenido educativo corto) y SEO en la propia web.
- b) Folleto de una página:

  ![Folleto de Oposia](assets/folleto-oposia.png)
- c) Tarjeta de visita:

  ![Tarjeta de visita](assets/tarjeta-oposia.png)

**2º) Merchandising:** no aplica — no hay tienda física, es un producto 100 % online.

**3º) Promoción de ventas:** periodo de prueba del plan de pago; código de descuento por invitar a un amigo.

**4º) Fidelización:** descuento por renovación anual; gamificación dentro de la propia app (rachas, insignias), que encaja con el futuro modo batallas.

**5º) Relaciones públicas:** colaborar con academias pequeñas de oposiciones (acceso gratuito a cambio de feedback real) en vez de patrocinios tradicionales.

**6º) Venta directa:** no hay equipo comercial — la "venta" es autoservicio online; al principio soy yo mismo quien responde dudas de los primeros usuarios.

## Actividad 5: Distribución y atención al cliente

**El canal de distribución**

- a) Canal directo: sí, 100 % — vendo directamente a través de la propia web de Oposia, sin intermediarios.
- b) Canal indirecto: no de forma pura, aunque las academias (B2B) actúan como semi-intermediario al dar acceso a sus alumnos mediante la licencia de centro.
- c) Nuevas formas de distribución: no franquicia; a futuro, posible integración con plataformas tecnológicas ya usadas por academias (venta vía partners).

**El plan de atención al cliente**

- a) Organización: equipo de una sola persona (yo) al principio; soporte por email, sin horario de teléfono fijo (producto digital, soporte asíncrono).
- b) Reclamaciones y sugerencias: se gestionan por email, las leo y respondo yo directamente; no hay departamento separado todavía.
- c) Servicio post-venta y garantía: cancelación de la suscripción en cualquier momento sin permanencia; si una pregunta generada resulta incorrecta, se revisa y corrige, apoyándose en la propia Cita de origen para comprobarlo.
- d) Encuestas de satisfacción: encuesta corta dentro de la app tras varias sesiones de repaso, enviada a usuarios activos.
- e) Orientación al cliente: al ser equipo de una persona, soy yo quien transmite esa filosofía directamente en cada decisión de producto (por ejemplo, mantener siempre un plan gratuito accesible).

---

## Redacción final: el marketing

### Estrategia de posicionamiento calidad-precio

Posiciono Oposia en calidad alta y precio medio-bajo: cada pregunta generada lleva una cita de origen verificada automáticamente contra el temario real, algo que ningún competidor que he investigado ofrece, pero mantengo un plan gratuito y un plan de pago a 9,99 €/mes, igual que el escalón más barato de opositest.ai, mi competidor directo más parecido. Lo que quiero que el cliente perciba no es "tiene más preguntas", sino "esto me ahorra tiempo de estudio de verdad", porque la calidad percibida depende de que confíe en que el contenido es correcto. En el mapa de posicionamiento, Oposia queda arriba a la izquierda: más calidad percibida que Anki, OpositaTest.com y opositest.ai, a un precio más bajo que las academias presenciales y que el plan más caro de mi competencia.

### El producto

El producto básico cubre la necesidad de repasar de forma eficaz sabiendo con certeza en qué puntos se está flojo, en vez de repasar el temario entero a ciegas. Como producto formal, es un servicio web continuo (Angular) donde el usuario sube su propio temario en PDF o Markdown y el sistema genera y verifica preguntas sobre ese material, bajo la marca Oposia, con panel de progreso por Tema incluido. Como producto ampliado, no requiere instalación ni financiación (es un micropago mensual sin permanencia), el soporte es por email, y para las academias ofrezco un modo centros con panel de profesor. Sus sustitutivos son Anki, los apuntes en papel, las academias presenciales y los bancos de test estáticos; como complementario necesita el propio temario oficial de cada oposición, que no sustituye sino que procesa. Me encuentro en la fase de introducción, como producto incógnita: todavía sin validación real de mercado, así que sigo una estrategia de penetración con un plan gratuito amplio para conseguir los primeros usuarios, asumiendo el riesgo de que el mercado no lo adopte como espero. Mi estrategia principal de producto es la diferenciación por contenido propio verificado, reforzada por la marca Oposia (logotipo y eslogan "Estudia lo que de verdad te falta") y por servicios añadidos como el panel de progreso.

### Estrategia de precios

El criterio que más peso tiene en mi fijación de precios es la competencia: al no tener todavía costes propios bien calibrados, uso el rango de precios de opositest.ai (9,99-16,99 €/mes) como referencia real de mercado en vez de inventar una cifra sin comprobar. Uso el plan gratuito como gancho de penetración, y fijo el plan de pago en 9,99 € (precio psicológico, evitando la cifra redonda) por ser una empresa nueva que necesita entrar en el mercado. A futuro contemplo discriminación de precios (descuento para estudiantes y desempleados, tarifa distinta por aula para academias) y descuentos por pago anual o por ser de los primeros usuarios. También planteo vender en dos partes: la suscripción base por un lado, y paquetes de contenido oficial curado o la licencia de centros como productos aparte.

### Distribución

Distribuyo Oposia por canal directo al cien por cien: el usuario accede y paga a través de mi propia web, sin intermediarios. Las academias que contraten la licencia de centro funcionan como un semi-intermediario, al dar acceso a sus alumnos, pero no revenden el producto como tal. No contemplo franquicias; a futuro, la vía de crecimiento más realista es integrar Oposia con plataformas tecnológicas que ya usan las academias, más que abrir nuevos canales de venta propios.

### Atención al cliente

Al ser un equipo de una sola persona, organizo la atención al cliente por email, sin horario de teléfono fijo, de forma asíncrona. Las reclamaciones y sugerencias las leo y respondo yo directamente, y si una pregunta generada resulta incorrecta, la reviso apoyándome en su propia cita de origen para comprobar qué ha fallado y corregirlo. La garantía del servicio es la posibilidad de cancelar la suscripción en cualquier momento sin permanencia. Para medir la satisfacción, incluyo una encuesta corta dentro de la propia app tras varias sesiones de repaso, dirigida a los usuarios activos. Y como soy el único miembro del equipo por ahora, soy yo quien transmite la orientación al cliente en cada decisión de producto — como la de mantener siempre un plan gratuito accesible para quien no puede pagar una suscripción.
