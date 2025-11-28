# Guía de Setup - Tienda de Suplementos

## Requisitos Previos

- PHP 8.1 o superior
- MySQL 8 / MariaDB
- Node.js 18+ (para build de SASS)
- LocalWP instalado (o entorno local de WordPress)

## Instalación

### 1. Configurar WordPress Local

1. Abre LocalWP
2. Crea un nuevo sitio WordPress
3. Configura:
   - PHP 8.1+
   - MySQL 8
   - HTTPS habilitado

### 2. Instalar WooCommerce

1. En el panel de WordPress, ve a Plugins > Añadir nuevo
2. Busca "WooCommerce" e instálalo
3. Ejecuta el asistente de configuración inicial

### 3. Instalar el Tema

1. Copia la carpeta `theme/` a `wp-content/themes/tienda-suplementos/`
2. O clona este repo dentro de `wp-content/themes/`
3. Activa el tema desde Apariencia > Temas

### 4. Configurar Build Process

```bash
cd wp-content/themes/tienda-suplementos
npm install
npm run dev  # Para desarrollo (watch mode)
npm run build  # Para producción
```

### 5. Configuración Inicial

1. Configura los menús en Apariencia > Menús
2. Asigna el menú principal a "Primary Menu"
3. Configura WooCommerce:
   - Zonas de envío (Chile)
   - Métodos de pago (preparar estructura)
   - Páginas de WooCommerce

## Estructura del Proyecto

```
theme/
├── assets/
│   ├── scss/          # Fuentes SASS
│   ├── css/           # CSS compilado (no versionar)
│   └── js/            # JavaScript
├── woocommerce/       # Overrides de WooCommerce
├── template-parts/    # Componentes reutilizables
├── style.css          # Header del tema
├── functions.php      # Funcionalidades
└── *.php              # Templates principales
```

## Comandos de Desarrollo

- `npm run dev` - Compila SASS en modo watch
- `npm run build` - Compila SASS para producción
- `npm run sass` - Compila una vez

## Próximos Pasos

Ver `docs/cursor-context.md` para el plan de desarrollo por sprints.

