# Tienda de Suplementos – WordPress + WooCommerce

Tienda online de suplementos nutricionales para el mercado chileno, construida sobre **WordPress + WooCommerce** con un **tema custom** (sin page builders de arrastrar/soltar) y desarrollada usando **Cursor** como entorno principal de código.

## Estructura del Proyecto

```
/
├── theme/                    # Tema custom de WordPress
│   ├── assets/
│   │   ├── scss/            # Fuentes SASS
│   │   ├── css/             # CSS compilado (no versionar)
│   │   └── js/              # JavaScript
│   ├── woocommerce/         # Overrides de templates WooCommerce
│   ├── template-parts/      # Componentes reutilizables
│   ├── style.css            # Header del tema
│   └── functions.php        # Funcionalidades del tema
├── docs/                    # Documentación
│   ├── cursor-context.md    # Marco de trabajo y sprints
│   ├── readme.md            # Especificaciones del proyecto
│   ├── setup.md             # Guía de instalación
│   ├── wordpress-notes.md   # Hooks y templates
│   └── decisions.md         # Decisiones técnicas (ADR)
└── .gitignore
```

## Instalación Rápida

1. **Configurar WordPress Local** (LocalWP recomendado)
2. **Instalar WooCommerce** desde el panel de WordPress
3. **Copiar tema** a `wp-content/themes/tienda-suplementos/`
4. **Activar tema** en Apariencia > Temas
5. **Instalar dependencias**:
   ```bash
   cd wp-content/themes/tienda-suplementos
   npm install
   npm run dev
   ```

Ver [docs/setup.md](docs/setup.md) para instrucciones detalladas.

## Desarrollo

### Comandos

- `npm run dev` - Compila SASS en modo watch (desarrollo)
- `npm run build` - Compila SASS para producción
- `npm run sass` - Compila una vez

### Sprints

El desarrollo está organizado en sprints según [docs/cursor-context.md](docs/cursor-context.md):

- **Sprint 0** - Setup técnico y repo ✅
- **Sprint 1** - Tema base & estructura de páginas
- **Sprint 2** - UX de tienda & ficha de producto
- **Sprint 3** - Checkout, pagos y flujo de compra
- **Sprint 4** - Contenido estático & branding
- **Sprint 5** - QA, pruebas, fixes y lanzamiento

## Stack Técnico

- **WordPress** 6.x
- **WooCommerce** (última versión estable)
- **PHP** 8.1+
- **SASS/SCSS** para estilos
- **JavaScript** vanilla (sin frameworks)

## Licencia

GPL-2.0-or-later

