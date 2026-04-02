# 🎨 Guía de Colores y Animaciones Frontend

Documentación completa de la nueva paleta de colores y sistema de animaciones.

## 📑 Tabla de Contenidos
1. [Paletas de Colores](#paletas-de-colores)
2. [Componentes](#componentes)
3. [Animaciones](#animaciones)
4. [Ejemplos de Uso](#ejemplos-de-uso)

---

## 🎨 Paletas de Colores

### DASHBOARD - Colores de Sistema

#### Primarios (Profesional)
- **#1C8A7A** - Primary (Color principal)
- **#176F63** - Hover (Estado hover)
- **#D1EEEA** - Light (Variante clara)

**Uso Tailwind:**
```html
bg-dashboard-primary
hover:bg-dashboard-primary-hover
bg-dashboard-primary-light
```

#### Neutrales
- **#F5F7F6** - Background
- **#FFFFFF** - Surface (Fondo de tarjetas)
- **#E0E0E0** - Border
- **#2C2C2C** - Text Principal
- **#6B6B6B** - Text Secundario
- **#A0A0A0** - Disabled

**Uso Tailwind:**
```html
bg-neutral-background
bg-neutral-surface
border-neutral-border
text-neutral-text-primary
text-neutral-text-secondary
text-neutral-disabled
```

#### Estados
- **#2E7D32** - Success
- **#F9A825** - Warning
- **#C62828** - Error
- **#1565C0** - Info

**Uso Tailwind:**
```html
bg-state-success text-state-success
bg-state-warning text-state-warning
bg-state-error text-state-error
bg-state-info text-state-info
```

### EMPRENDEDORES - Colores de Branding

#### Branding Principal
- **#E53935** - Rojo (Acción)
- **#F57C00** - Naranja (Energía)
- **#FBC02D** - Amarillo (Atención)
- **#43A047** - Verde (Crecimiento)

**Uso Tailwind:**
```html
bg-brand-red text-brand-red
bg-brand-orange text-brand-orange
bg-brand-yellow text-brand-yellow
bg-brand-green text-brand-green
```

#### Complementarios
- **#1E3A8A** - Azul (Confianza)
- **#222222** - Negro suave
- **#FFFFFF** - Blanco

**Uso Tailwind:**
```html
bg-accent-blue text-accent-blue
text-accent-black-soft
text-accent-white
```

#### Gradientes
```html
<!-- Gradiente Principal -->
bg-gradient-brand

<!-- Gradiente Alternativo -->
bg-gradient-brand-alt

<!-- Gradiente Dashboard -->
bg-gradient-dashboard

<!-- Gradiente Animado -->
class="gradient-brand-animated h-screen"
```

---

## 🧩 Componentes

### Botones

#### Botón Primary (Dashboard)
```html
<button class="btn-primary">
    Acción Principal
</button>

<!-- Con animación -->
<button class="btn-primary animate">
    Acción Animada
</button>
```

#### Botón Secondary (Dashboard)
```html
<button class="btn-secondary">
    Acción Secundaria
</button>
```

#### Botones CTA (Emprendedores)

```html
<!-- Rojo (Acción urgente) -->
<button class="btn-cta btn-cta-red">
    Comenzar Ahora
</button>

<!-- Naranja (Energía) -->
<button class="btn-cta btn-cta-orange">
    Explorar
</button>

<!-- Verde (Crecimiento) -->
<button class="btn-cta btn-cta-green">
    Crecer Conmigo
</button>

<!-- Con efecto pulse -->
<button class="btn-cta btn-cta-red pulse-animation">
    Acción Importante
</button>
```

### Cards

#### Card Dashboard
```html
<div class="card-dashboard">
    <h3 class="text-neutral-text-primary font-bold">Título</h3>
    <p class="text-neutral-text-secondary">Descripción</p>
</div>

<!-- Card Elevada -->
<div class="card-dashboard elevated">
    Contenido
</div>

<!-- Card Interactiva (con hover effect) -->
<div class="card-dashboard interactive">
    Contenido clickeable
</div>
```

#### Card Brand
```html
<div class="card-brand">
    <h3 class="text-neutral-text-primary font-bold">Emprendimiento</h3>
    <p class="text-brand-orange text-lg font-semibold">Descripción</p>
</div>

<!-- Con efecto gradient hover -->
<div class="card-brand gradient-hover">
    Contenido
</div>
```

### Badges

```html
<!-- Success -->
<span class="badge badge-success">
    ✓ Completado
</span>

<!-- Warning -->
<span class="badge badge-warning">
    ⚠ Pendiente
</span>

<!-- Error -->
<span class="badge badge-error">
    ✗ Error
</span>

<!-- Info -->
<span class="badge badge-info">
    ℹ Información
</span>

<!-- Con pulso -->
<span class="badge badge-warning pulse">
    Atención requerida
</span>
```

### Tooltip

```html
<div class="tooltip">
    <span>Pasar mouse</span>
    <div class="tooltip-content">
        Información útil aquí
    </div>
</div>
```

### Links Animados

```html
<a href="#" class="link-animated text-dashboard-primary">
    Enlace con subrayado animado
</a>
```

---

## ✨ Animaciones Disponibles

### Animaciones de Aparición

```html
<!-- Fade In (aparición gradual) -->
<div class="animate-fade-in">Contenido</div>

<!-- Fade Out (desaparición gradual) -->
<div class="animate-fade-out">Contenido</div>

<!-- Scale In (aparecer con zoom) -->
<div class="animate-scale-in">Contenido</div>

<!-- Rotate In (girar al aparecer) -->
<div class="animate-rotate-in">Contenido</div>
```

### Animaciones de Movimiento

```html
<!-- Slide Up (deslizar hacia arriba) -->
<div class="animate-slide-up">Contenido</div>

<!-- Slide Down (deslizar hacia abajo) -->
<div class="animate-slide-down">Contenido</div>

<!-- Slide Left (deslizar hacia izquierda) -->
<div class="animate-slide-left">Contenido</div>

<!-- Slide Right (deslizar hacia derecha) -->
<div class="animate-slide-right">Contenido</div>

<!-- Float (flotar arriba y abajo) -->
<div class="animate-float">Contenido</div>
```

### Animaciones Continuas

```html
<!-- Bounce Gentle (rebote suave) -->
<div class="animate-bounce-gentle">Contenido</div>

<!-- Pulse Glow (pulso de brillo) -->
<div class="animate-pulse-glow">Contenido</div>

<!-- Shimmer (efecto brillante) -->
<div class="animate-shimmer">Contenido</div>

<!-- Flip Card (giro 3D) -->
<div class="animate-flip-card">Tarjeta</div>

<!-- Gradient Shift (gradiente animado) -->
<div class="animate-gradient-shift bg-gradient-brand">
    Fondo con gradiente
</div>
```

### Grid Animado (Staggered)

```html
<!-- Los elementos se animan uno por uno -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 grid-animated">
    <div class="card-dashboard">Item 1</div>
    <div class="card-dashboard">Item 2</div>
    <div class="card-dashboard">Item 3</div>
    <div class="card-dashboard">Item 4</div>
    <div class="card-dashboard">Item 5</div>
    <div class="card-dashboard">Item 6</div>
</div>
```

### Contenedores Flotantes

```html
<div class="float-container">
    <div class="float-container delay-1">Elemento 1</div>
    <div class="float-container delay-2">Elemento 2</div>
    <div class="float-container delay-3">Elemento 3</div>
</div>
```

---

## 💡 Ejemplos de Uso

### Dashboard - Sección Principal

```html
<div class="min-h-screen bg-neutral-background p-8">
    <!-- Header -->
    <div class="mb-8 animate-slide-down">
        <h1 class="text-3xl font-bold text-neutral-text-primary">
            Bienvenido al Sistema
        </h1>
    </div>

    <!-- Grid de Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 grid-animated">
        <div class="card-dashboard elevated">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-neutral-text-secondary text-sm">Total</p>
                    <h3 class="text-2xl font-bold text-dashboard-primary">25</h3>
                </div>
                <div class="text-dashboard-primary text-3xl opacity-20">📊</div>
            </div>
        </div>

        <div class="card-dashboard elevated interactive">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-neutral-text-secondary text-sm">Activos</p>
                    <h3 class="text-2xl font-bold text-state-success">18</h3>
                </div>
                <span class="badge badge-success">Operativo</span>
            </div>
        </div>

        <div class="card-dashboard elevated">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-neutral-text-secondary text-sm">Alertas</p>
                    <h3 class="text-2xl font-bold text-state-warning">3</h3>
                </div>
                <span class="badge badge-warning pulse">Revisar</span>
            </div>
        </div>
    </div>
</div>
```

### Emprendedores - Landing Section

```html
<section class="py-16 gradient-brand-animated text-white">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-4xl font-bold mb-4 animate-slide-up">
            Crece con Nosotros
        </h2>
        <p class="text-xl opacity-90 mb-8 animate-slide-up" style="animation-delay: 0.1s">
            Emprende, innova, triunfa
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12 grid-animated">
            <div class="card-brand gradient-hover">
                <div class="text-4xl mb-4">🚀</div>
                <h3 class="text-xl font-bold mb-2">Iniciar</h3>
                <p class="text-neutral-text-secondary mb-4">
                    Comienza tu emprendimiento hoy
                </p>
                <button class="btn-cta btn-cta-red w-full">
                    Empezar
                </button>
            </div>

            <div class="card-brand gradient-hover">
                <div class="text-4xl mb-4">📈</div>
                <h3 class="text-xl font-bold mb-2">Crecer</h3>
                <p class="text-neutral-text-secondary mb-4">
                    Escala tu negocio rápidamente
                </p>
                <button class="btn-cta btn-cta-orange w-full">
                    Expandir
                </button>
            </div>

            <div class="card-brand gradient-hover">
                <div class="text-4xl mb-4">🎯</div>
                <h3 class="text-xl font-bold mb-2">Lograr</h3>
                <p class="text-neutral-text-secondary mb-4">
                    Alcanza tus objetivos
                </p>
                <button class="btn-cta btn-cta-green w-full">
                    Triunfar
                </button>
            </div>
        </div>
    </div>
</section>
```

### Sección de Llamada a la Acción

```html
<div class="max-w-2xl mx-auto text-center py-12 animate-slide-up">
    <h2 class="text-3xl font-bold text-neutral-text-primary mb-4">
        ¿Listo para empezar?
    </h2>
    <p class="text-neutral-text-secondary mb-8 text-lg">
        Únete a cientos de emprendedores exitosos
    </p>
    
    <div class="flex gap-4 justify-center flex-wrap">
        <button class="btn-cta btn-cta-red pulse-animation">
            Crear Cuenta Ahora
        </button>
        <button class="btn-cta btn-cta-orange">
            Ver Demo
        </button>
    </div>
</div>
```

---

## 🎯 Mejores Prácticas

### Para DASHBOARD
- Usa colores primarios (verdes/teales) para acciones principales
- Mantén fondos neutrales para mejor legibilidad
- Usa animaciones suaves (fade, slide) para transiciones
- Aplica badges de estado para información rápida

### Para EMPRENDEDORES
- Usa colores vibrantes (rojos, naranjas) para CTAs
- Crea gradientes atractivos para secciones destacadas
- Usa animaciones más dinámicas (bounce, float)
- Marca emociones con colores: rojo=urgencia, verde=éxito, naranja=energía

### Accesibilidad
- Respeta preferencia de usuario por movimiento reducido (incluido en CSS)
- Mantén contraste de colores adecuado
- Usa semántica HTML correcta con las animaciones

---

## 🔧 Configuración Personalizada

### Cambiar duración de animaciones
En `tailwind.config.js`, modifica los keyframes.

### Agregar nuevas animaciones
Añade en `resources/css/animations.css` y declara en `tailwind.config.js`.

### Desabilitar animaciones en producción
Modifica el plugin de Tailwind para agregar versiones sin animación.

---

**Última actualización:** 2026-04-02
**Sistema de Diseño:** SSISTEMALED v1.0
