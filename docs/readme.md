# Tienda de Suplementos – WordPress + WooCommerce

Tienda online de suplementos nutricionales para el mercado chileno, construida sobre **WordPress + WooCommerce** con un **tema custom** (sin page builders de arrastrar/soltar) y desarrollada usando **Cursor** como entorno principal de código.

El foco es:
- Frontend limpio, rápido y 100% controlado por código.
- Base sólida para automatizaciones e IA más adelante (recomendaciones, agentes, etc.).
- Gestión sencilla desde el panel de WordPress para productos y pedidos.

---

## 🎯 Objetivos

### Objetivos de negocio

- Vender suplementos online con un flujo de compra simple y confiable.
- Posicionar la marca como especialista, no solo “otra tienda más”.
- Facilitar la recompra y la recurrencia (packs, recordatorios, etc.).
- Dejar preparada una base tecnológica para integrar automatizaciones e IA.

### Objetivos de producto (v1)

- Tienda operativa con:
  - 10–30 productos.
  - Checkout funcionando con medios de pago locales.
  - Diseño coherente con una marca de suplementos **premium**.
- Frontend construido con:
  - Tema custom / tema hijo.
  - Plantillas PHP + CSS propio.
  - Mínimo uso de bloques, cero maquetadores pesados.
- Panel entendible para:
  - Crear/editar productos.
  - Gestionar pedidos y stock básico.

---

## 🧱 Alcance funcional – v1

### Páginas y módulos

- **Home**
  - Hero con propuesta de valor.
  - Categorías principales (Rendimiento, Salud general, Recuperación, etc.).
  - Productos destacados (nuevos / más vendidos / recomendados).
  - Sección de confianza (beneficios, badges, testimonios).

- **Tienda / Catálogo**
  - Listado de productos.
  - Filtros simples (categoría, objetivo).
  - Ordenar por precio y relevancia.

- **Ficha de producto**
  - Nombre, descripción corta, precio, stock, CTA “Añadir al carrito”.
  - Estructura específica para suplementos:
    - Beneficios (bullets).
    - Ingredientes / tabla nutricional.
    - Cómo tomarlo.
    - Advertencias / contraindicaciones básicas.
  - Productos relacionados.

- **Carrito**
  - Resumen de productos, cantidades, subtotal.
  - Cálculo de envío (según zona).

- **Checkout**
  - Datos de envío y facturación.
  - Medios de pago locales (ej. Transbank / MercadoPago).
  - Confirmación de pedido + email.

- **Cuenta de usuario**
  - Historial de pedidos.
  - Datos básicos del cliente.

- **Páginas estáticas**
  - Nosotros.
  - Contacto.
  - FAQ (envíos, devoluciones, seguridad de pago).
  - Políticas (privacidad, devoluciones, T&C).

---

## 🧩 Stack técnico

### Backend / Infra

- **WordPress** 6.x
- **WooCommerce** (última versión estable)
- **PHP** 8.1+
- **MySQL** 8 / MariaDB
- **Servidor**: Nginx o Apache (según hosting)
- **Hosting**: WordPress administrado o VPS
- **HTTPS**: Let’s Encrypt

### Frontend

- **Tema custom** (o tema hijo) sin page builder:
  - Templates principales:
    - `front-page.php` (Home)
    - `page.php`, `single.php`
    - `archive-product.php`, `single-product.php`
    - Overrides WooCommerce (ej: `woocommerce/cart/cart.php`, `woocommerce/checkout/form-checkout.php`, etc.)
  - **CSS propio** (CSS plano o SASS con build simple).
- **Gutenberg (editor de bloques)**
  - Solo para contenido estático (Nosotros, FAQ, Blog).
  - La estructura de tienda se define en código.

### Desarrollo

- **Editor:** Cursor
- **Control de versiones:** Git + GitHub/GitLab
- **Entorno local:** LocalWP / DDEV / Lando (a definir)
- **Node** (si se usa build para CSS/JS): v18+

Estructura base del repo (a adaptar):

```bash
/
├─ theme/                        # Tema custom o tema hijo
│  ├─ style.css
│  ├─ functions.php
│  ├─ front-page.php
│  ├─ page.php
│  ├─ single.php
│  ├─ woocommerce/
│  │  ├─ archive-product.php
│  │  ├─ single-product.php
│  │  ├─ cart/
│  │  └─ checkout/
│  ├─ assets/
│  │  ├─ css/
│  │  └─ js/
│  └─ templates/
└─ docs/
   ├─ wordpress-notes.md         # Notas de hooks, templates, bloques
   └─ decisions.md               # Decisiones técnicas (mini-ADR)
