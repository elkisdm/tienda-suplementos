# WordPress Notes - Hooks y Templates

## Hooks Utilizados

### Theme Setup
- `after_setup_theme` - Configuración inicial del tema
- `wp_enqueue_scripts` - Enqueue de scripts y estilos
- `widgets_init` - Registro de áreas de widgets

### WooCommerce Hooks
- `woocommerce_before_single_product_summary` - Antes del resumen del producto
- `woocommerce_single_product_summary` - Resumen del producto (precio, descripción, botón)
- `woocommerce_after_single_product_summary` - Después del resumen
- `woocommerce_product_options_general_product_data` - Campos personalizados en admin

### Hooks Personalizados (para automatizaciones futuras)
- `tienda_suplementos_product_recommendation` - Recomendaciones de productos
- `tienda_suplementos_user_interaction` - Tracking de interacciones

## Templates Hierarchy

### Páginas Principales
- `front-page.php` - Homepage
- `page.php` - Páginas estáticas
- `single.php` - Posts individuales
- `archive.php` - Archivos genéricos

### WooCommerce Templates
- `woocommerce/archive-product.php` - Catálogo de productos
- `woocommerce/single-product.php` - Ficha de producto
- `woocommerce/cart/cart.php` - Carrito
- `woocommerce/checkout/form-checkout.php` - Checkout

## Template Parts

Componentes reutilizables en `template-parts/`:
- `content.php` - Contenido de posts
- `content-page.php` - Contenido de páginas
- `content-none.php` - Sin resultados
- `home-hero.php` - Hero de homepage
- `home-categories.php` - Categorías en homepage
- `home-featured-products.php` - Productos destacados
- `home-trust.php` - Sección de confianza

## Funciones Helper

Funciones personalizadas en `functions.php`:
- `tienda_suplementos_setup()` - Setup del tema
- `tienda_suplementos_scripts()` - Enqueue de assets
- `tienda_suplementos_widgets_init()` - Widgets
- `tienda_suplementos_product_custom_fields()` - Campos de productos (Sprint 2)
- `tienda_suplementos_automation_hooks()` - Hooks para IA (futuro)

