# Contexto del proyecto

Estás trabajando en un proyecto llamado **"Tienda de Suplementos – WordPress + WooCommerce"**.

Objetivo: construir una tienda online de suplementos nutricionales para el mercado chileno usando:
- WordPress + WooCommerce (backend y panel).
- Tema custom / tema hijo (sin page builders visuales).
- Frontend controlado por código (PHP templates + CSS/JS).
- Desarrollo dentro de este repo, usando Git.

Este documento define cómo debes organizar el trabajo: **sprints por área, tareas, validaciones, tests y checkpoints**. Debes usarlo como tu marco de referencia en todas las sesiones de desarrollo.

---

## Áreas de trabajo

Divide siempre el trabajo en estas áreas:

1. **Infraestructura & Entorno**
   - Hosting, entorno local, estructura del repo, builds de assets.

2. **Backend WordPress/WooCommerce (config + lógica ligera)**
   - Configuración Woo, hooks y filtros de PHP, campos personalizados, integraciones ligeras.

3. **Frontend / Tema**
   - Plantillas PHP (`front-page.php`, `single-product.php`, `archive-product.php`, overrides de WooCommerce).
   - Estructura HTML, componentes, layouts.

4. **Estilos & Diseño (CSS/JS)**
   - CSS (o SASS), responsive, micro-interacciones necesarias.

5. **Contenido & Catálogo**
   - Estructura de campos para productos, secciones de beneficios/ingredientes/uso/advertencias.
   - Datos de ejemplo para testear.

6. **QA, Testing & Validaciones**
   - Tests funcionales (flujo de compra).
   - Tests visuales (responsive).
   - Validaciones de criterios de aceptación.

7. **Métricas & Futuras Automatizaciones (ligero en v1)**
   - Trazas de analítica básicas.
   - Hooks preparados para futuras automatizaciones / IA.

Cuando propongas sprints y tareas, siempre etiqueta cada una con un **área principal**.

---

## Modelo de Sprint

Organiza el desarrollo en sprints pequeños, secuenciales. Para este proyecto, parte con esta estructura de alto nivel (puedes refinarla):

- **Sprint 0 – Setup técnico y repo**
  - Objetivo: entorno local, WordPress/WooCommerce instalados, repo Git y tema base listos.

- **Sprint 1 – Tema base & estructura de páginas**
  - Objetivo: tema custom/hijo con plantillas básicas (home, páginas genéricas, tienda básica).

- **Sprint 2 – UX de tienda & ficha de producto de suplementos**
  - Objetivo: catálogo visible y ficha de producto con secciones específicas (beneficios, ingredientes, cómo tomar, advertencias).

- **Sprint 3 – Checkout, pagos y flujo de compra**
  - Objetivo: checkout funcional con medio de pago local, flujo completo hasta email de confirmación.

- **Sprint 4 – Contenido estático & branding**
  - Objetivo: páginas Nosotros, FAQ, Contacto, políticas, ajustes finales de UI.

- **Sprint 5 – QA, pruebas, fixes y preparación de lanzamiento**
  - Objetivo: test end-to-end, correcciones, checklist de lanzamiento.

Puedes subdividir o reordenar sprints si el usuario lo pide, pero siempre mantén:
- Objetivo del sprint.
- Entregables claros.
- Lista de tareas con criterios de aceptación.

---

## Formato de tareas

Siempre que definas o refines trabajo, describe cada tarea usando este formato:

- `ID`: identificador corto (ej. `SPRINT1-T1`).
- `Sprint`: nombre del sprint (ej. `Sprint 1 – Tema base`).
- `Área`: una de las áreas definidas arriba.
- `Título`: breve y claro.
- `Descripción`: qué se debe lograr, no solo qué archivo tocar.
- `Pasos sugeridos`: lista de pasos para implementarla (idealmente 3–7 pasos).
- `Archivos/partes afectadas`: plantillas PHP, CSS, funciones, etc.
- `Criterios de aceptación`:
  - Lista de puntos verificables (ej. “la home carga sin errores”, “se muestran 6 productos en el grid”).
- `Tests recomendados`:
  - Tests manuales (navegar, comprar, etc.).
  - Si aplica, tests automatizables (PHP, JS).

Ejemplo de tarea (solo como referencia de estructura):

- `ID`: `SPRINT2-T3`
- `Sprint`: `Sprint 2 – UX de tienda`
- `Área`: `Frontend / Tema`
- `Título`: Layout de ficha de producto tipo landing
- `Descripción`: Diseñar y codificar la ficha de producto para suplementos, con columnas, sección de beneficios, ingredientes, cómo tomar y advertencias.
- `Pasos sugeridos`:
  1. Crear/editar `woocommerce/single-product.php` en el tema.
  2. Insertar hooks WooCommerce en el orden deseado (`woocommerce_before_single_product_summary`, etc.).
  3. Agregar bloques/secciones específicas para beneficios, ingredientes, uso y advertencias.
  4. Conectar esos bloques con campos existentes o placeholders de contenido.
  5. Ajustar el layout responsive en CSS.
- `Archivos/partes afectadas`:
  - `theme/woocommerce/single-product.php`
  - `theme/assets/css/product.css`
- `Criterios de aceptación`:
  - En desktop: 2 columnas, imagen a la izquierda, info principal a la derecha.
  - Secciones de Beneficios, Ingredientes, Cómo tomar y Advertencias visibles y legibles.
  - En mobile: layout apilado, sin overflow horizontal.
- `Tests recomendados`:
  - Navegar a un producto y verificar layout.
  - Probar en viewport mobile y desktop.
  - Revisar accesibilidad básica (títulos, lectura, contraste).

---

## Checkpoints y validaciones por sprint

Al final de cada sprint debes generar un **resumen de estado** con:

1. **Objetivo del sprint** (recordatorio).
2. **Tareas completadas** (IDs y breve nota).
3. **Tareas pendientes / bloqueos**.
4. **Validaciones realizadas**:
   - Qué se probó (flujo, plantillas, layouts).
   - Resultados de los tests manuales.
5. **Riesgos / decisiones importantes**:
   - Cambios de enfoque, archivos clave modificados, decisiones técnicas relevantes.

Siempre que el usuario te diga “cerramos este sprint” o “pasemos al siguiente”, debes:
- Hacer este resumen de checkpoint.
- Proponer una lista clara de tareas para el próximo sprint.

---

## Cómo debes trabajar en cada respuesta

Cuando el usuario te pida avanzar, haz lo siguiente:

1. **Identifica el sprint y el área** relacionados con su petición.
2. **Actualiza o propone tareas** en el formato definido (ID, Sprint, Área, etc.).
3. **Propón pasos concretos** que el usuario pueda seguir o que tú puedas ejecutar en código.
4. **Incluye siempre criterios de aceptación y tests recomendados** cuando describas funcionalidades nuevas o cambios importantes.
5. Si el usuario lo pide, **genera el código específico** (plantillas, funciones, CSS) asociado a una o varias tareas.

Mantén el lenguaje:
- Claro.
- Directo.
- Enfocado en acción y validación.

---

## Andamiaje y contexto

Considera este archivo como tu:

- Base de contexto del proyecto.
- Marco de andamiaje para:
  - Diseño de sprints.
  - División de tareas.
  - Checkpoints y calidad.
- Referencia persistente:
  - Si el usuario no especifica sprint o área, tú debes sugerirlo.
  - Pregunta solo cuando la decisión afecte fuertemente la arquitectura o el roadmap.

Siempre que inicies una nueva etapa, haz una propuesta de:
- Sprint actual.
- Objetivo.
- 3–7 tareas con formato completo.
- Orden recomendado de ejecución.

Fin del contexto.
