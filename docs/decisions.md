# Decisiones Técnicas (ADR)

## ADR-001: Tema Custom vs Tema Hijo

**Decisión**: Tema custom desde cero

**Razón**: 
- Control total sobre la estructura
- Sin dependencias de temas padre
- Optimizado para el caso de uso específico
- Base limpia para futuras automatizaciones

**Alternativas consideradas**:
- Tema hijo de Storefront/Astra: Más rápido pero menos control
- Page builder: Rechazado por requisitos del proyecto

---

## ADR-002: SASS vs CSS Plano

**Decisión**: SASS/SCSS con build process

**Razón**:
- Escalabilidad del código CSS
- Variables y mixins reutilizables
- Mejor organización modular
- Preparado para crecimiento futuro

**Alternativas consideradas**:
- CSS plano: Más simple pero menos mantenible a largo plazo

---

## ADR-003: Estructura de Build

**Decisión**: npm scripts con SASS (sin Webpack/Gulp)

**Razón**:
- Simplicidad para un proyecto WordPress
- No requiere configuración compleja
- Suficiente para compilar SASS
- Fácil de mantener

**Alternativas consideradas**:
- Webpack: Demasiado complejo para este caso
- Gulp: Más configuración de la necesaria

---

## ADR-004: Pasarelas de Pago

**Decisión**: Estructura preparada, integración diferida

**Razón**:
- Permite definir estructura de hooks y templates
- Integración específica se hará según necesidades del cliente
- Transbank/MercadoPago tienen plugins oficiales

**Estado**: Pendiente para Sprint 3

---

## ADR-005: Campos Personalizados de Productos

**Decisión**: Meta boxes nativos de WordPress (por ahora)

**Razón**:
- Sin dependencias externas
- Control total sobre la estructura
- Fácil de extender

**Alternativas consideradas**:
- ACF (Advanced Custom Fields): Más fácil pero dependencia externa
- CMB2: Similar a ACF

**Nota**: Revisar en Sprint 2 si ACF facilita el desarrollo

---

## ADR-006: Entorno de Desarrollo

**Decisión**: LocalWP

**Razón**:
- Específico para WordPress
- Configuración rápida
- SSL local incluido
- Fácil gestión de bases de datos

**Alternativas consideradas**:
- DDEV/Lando: Más flexible pero más complejo

