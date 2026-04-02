# 🧩 Guía de Componentes Blade Reutilizables

Este documento explica cómo usar los componentes Blade creados para el sistema de diseño.

## Componentes Disponibles

### 1. Button Component

Ubicación: `resources/views/components/button.blade.php`

#### Uso Básico

```blade
<x-button>
    Click me
</x-button>
```

#### Variantes

```blade
<!-- Primary (Default) -->
<x-button variant="primary">
    Acción Principal
</x-button>

<!-- Secondary -->
<x-button variant="secondary">
    Acción Secundaria
</x-button>

<!-- CTA Red (Emprendedores) -->
<x-button variant="cta-red">
    Comenzar Ahora
</x-button>

<!-- CTA Orange -->
<x-button variant="cta-orange">
    Explorar
</x-button>

<!-- CTA Green -->
<x-button variant="cta-green">
    Crecer Conmigo
</x-button>
```

#### Tamaños

```blade
<x-button size="sm">Pequeño</x-button>
<x-button size="md">Mediano (default)</x-button>
<x-button size="lg">Grande</x-button>
<x-button size="xl">Extra Grande</x-button>
```

#### Opciones

```blade
<!-- Con animación -->
<x-button variant="primary" animated>
    Con Animación
</x-button>

<!-- Deshabilitado -->
<x-button disabled>
    No disponible
</x-button>

<!-- Tipo submit -->
<x-button type="submit" variant="cta-red">
    Enviar
</x-button>
```

#### Ejemplo Completo

```blade
<form action="/submit" method="POST">
    @csrf
    <!-- Campos del formulario -->
    
    <div class="flex gap-4">
        <x-button type="submit" variant="cta-green" size="lg" animated>
            Guardar
        </x-button>
        <x-button type="button" variant="secondary" size="lg">
            Cancelar
        </x-button>
    </div>
</form>
```

---

### 2. Card Dashboard Component

Ubicación: `resources/views/components/card-dashboard.blade.php`

Uso para secciones del sistema (Dashboard, formularios, etc.)

#### Uso Básico

```blade
<x-card-dashboard>
    <h3 class="text-lg font-bold text-neutral-text-primary">Título</h3>
    <p class="text-neutral-text-secondary">Descripción</p>
</x-card-dashboard>
```

#### Opciones

```blade
<!-- Elevada (con sombra) -->
<x-card-dashboard elevated>
    Contenido
</x-card-dashboard>

<!-- Interactiva (clickeable con hover effect) -->
<x-card-dashboard interactive>
    Contenido clickeable
</x-card-dashboard>

<!-- Sin animación -->
<x-card-dashboard :animated="false">
    Contenido sin animación
</x-card-dashboard>
```

#### Ejemplo: Estadísticas

```blade
<x-card-dashboard elevated class="hover:shadow-card-hover">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-neutral-text-secondary text-sm">Total de Emprendimientos</p>
            <h3 class="text-3xl font-bold text-dashboard-primary">127</h3>
            <p class="text-neutral-text-secondary text-sm mt-2">
                <span class="text-state-success">↑ 5% este mes</span>
            </p>
        </div>
        <div class="text-dashboard-primary text-4xl opacity-20">📊</div>
    </div>
</x-card-dashboard>
```

---

### 3. Card Brand Component

Ubicación: `resources/views/components/card-brand.blade.php`

Uso para secciones de emprendedores y marketing.

#### Uso Básico

```blade
<x-card-brand>
    <h3 class="text-xl font-bold">Emprendimiento</h3>
    <p class="text-neutral-text-secondary">Descripción</p>
</x-card-brand>
```

#### Opciones

```blade
<!-- Con efecto gradient hover -->
<x-card-brand gradient-hover>
    Contenido con gradient interactivo
</x-card-brand>

<!-- Interactiva -->
<x-card-brand interactive>
    Card clickeable
</x-card-brand>

<!-- Sin animación inicial -->
<x-card-brand :animated="false">
    Contenido
</x-card-brand>
```

#### Ejemplo: Landing Cards

```blade
<x-card-brand gradient-hover class="text-center">
    <div class="text-5xl mb-4">🚀</div>
    <h3 class="text-2xl font-bold text-neutral-text-primary mb-2">
        Inicia tu Negocio
    </h3>
    <p class="text-neutral-text-secondary mb-6">
        Comienza tu emprendimiento con soporte profesional
    </p>
    <x-button variant="cta-red" size="lg" class="w-full">
        Empezar Ahora
    </x-button>
</x-card-brand>
```

---

### 4. Badge Component

Ubicación: `resources/views/components/badge.blade.php`

Para indicadores de estado y estado.

#### Tipos

```blade
<!-- Success -->
<x-badge type="success">
    ✓ Completado
</x-badge>

<!-- Warning -->
<x-badge type="warning">
    ⚠ Revisar
</x-badge>

<!-- Error -->
<x-badge type="error">
    ✗ Error
</x-badge>

<!-- Info -->
<x-badge type="info">
    ℹ Información
</x-badge>
```

#### Con Pulso

```blade
<!-- Badge pulsante para alertas -->
<x-badge type="warning" :pulse="true">
    Atención Requerida
</x-badge>
```

#### Ejemplos Prácticos

```blade
<!-- En una lista de emprendimientos -->
<div class="flex items-center justify-between">
    <div>
        <h4 class="font-bold">Mi Emprendimiento</h4>
        <p class="text-sm text-neutral-text-secondary">Iniciado hace 2 meses</p>
    </div>
    <div class="space-y-2">
        <x-badge type="success">Activo</x-badge>
        <x-badge type="info">Creciendo</x-badge>
    </div>
</div>
```

---

### 5. Tooltip Component

Ubicación: `resources/views/components/tooltip.blade.php`

Para información adicional al pasar el mouse.

#### Uso

```blade
<x-tooltip content="Información adicional aquí">
    Pasar mouse aquí
</x-tooltip>
```

#### Ejemplos

```blade
<!-- Con íconos -->
<x-tooltip content="Total de productos disponibles">
    <span class="cursor-help">📦 Productos: 45</span>
</x-tooltip>

<!-- En tabla -->
<table>
    <tbody>
        <tr>
            <td>
                <x-tooltip content="Estado actual: Operativo">
                    Estado: <x-badge type="success">Activo</x-badge>
                </x-tooltip>
            </td>
        </tr>
    </tbody>
</table>
```

---

### 6. Grid Animated Component

Ubicación: `resources/views/components/grid-animated.blade.php`

Para grillas con animaciones escalonadas.

#### Uso Básico

```blade
<x-grid-animated>
    <x-card-dashboard>Item 1</x-card-dashboard>
    <x-card-dashboard>Item 2</x-card-dashboard>
    <x-card-dashboard>Item 3</x-card-dashboard>
</x-grid-animated>
```

#### Personalizar Columnas

```blade
<!-- 2 columnas en md, 4 en lg -->
<x-grid-animated cols="md:grid-cols-2 lg:grid-cols-4" gap="gap-8">
    @foreach($items as $item)
        <x-card-dashboard>
            {{ $item->name }}
        </x-card-dashboard>
    @endforeach
</x-grid-animated>
```

#### Ejemplo Completo

```blade
<div class="bg-neutral-background min-h-screen p-8">
    <h1 class="text-3xl font-bold mb-12 text-neutral-text-primary animate-slide-down">
        Mis Proyectos
    </h1>
    
    <x-grid-animated cols="md:grid-cols-2 lg:grid-cols-3">
        @forelse($proyectos as $proyecto)
            <x-card-dashboard elevated interactive>
                <h3 class="text-lg font-bold text-neutral-text-primary">
                    {{ $proyecto->titulo }}
                </h3>
                <p class="text-neutral-text-secondary mt-2">
                    {{ $proyecto->descripcion }}
                </p>
                <div class="mt-4 flex justify-between items-center">
                    <x-badge type="success">
                        {{ $proyecto->estado }}
                    </x-badge>
                    <x-button variant="secondary" size="sm">
                        Ver más
                    </x-button>
                </div>
            </x-card-dashboard>
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-neutral-text-secondary">No hay proyectos disponibles</p>
            </div>
        @endforelse
    </x-grid-animated>
</div>
```

---

### 7. Spinner Component

Ubicación: `resources/views/components/spinner.blade.php`

Para indicadores de carga.

#### Uso Básico

```blade
<x-spinner></x-spinner>
```

#### Tipos y Tamaños

```blade
<!-- Dashboard spinner (default) -->
<x-spinner size="md"></x-spinner>

<!-- Brand spinner -->
<x-spinner brand size="md"></x-spinner>

<!-- Tamaños -->
<x-spinner size="sm"></x-spinner>
<x-spinner size="md"></x-spinner>
<x-spinner size="lg"></x-spinner>
<x-spinner size="xl"></x-spinner>
```

#### Ejemplos Prácticos

```blade
<!-- Durante carga de datos -->
<div x-data="{ loading: false }">
    <button @click="loading = true" class="btn-primary">
        Cargar Datos
    </button>
    
    <div x-show="loading" class="flex justify-center py-8">
        <x-spinner brand size="lg"></x-spinner>
    </div>
    
    <div x-show="!loading">
        <!-- Contenido -->
    </div>
</div>

<!-- En modal -->
<div class="modal-content">
    <x-spinner size="lg" class="mx-auto"></x-spinner>
    <p class="text-center mt-4 text-neutral-text-secondary">
        Procesando tu solicitud...
    </p>
</div>
```

---

## 🎯 Ejemplos Prácticos Completos

### Dashboard Principal

```blade
<div class="bg-neutral-background min-h-screen p-8">
    <!-- Header -->
    <div class="mb-12 animate-slide-down">
        <h1 class="text-4xl font-bold text-neutral-text-primary">
            Dashboard
        </h1>
        <p class="text-neutral-text-secondary mt-2">
            Bienvenido de vuelta, {{ $user->name }}
        </p>
    </div>

    <!-- Estadísticas -->
    <x-grid-animated cols="md:grid-cols-2 lg:grid-cols-4" gap="gap-4">
        <x-card-dashboard elevated>
            <p class="text-neutral-text-secondary text-sm">Emprendimientos</p>
            <h3 class="text-3xl font-bold text-dashboard-primary">{{ $count_emprendimientos }}</h3>
        </x-card-dashboard>

        <x-card-dashboard elevated>
            <p class="text-neutral-text-secondary text-sm">Asesorías</p>
            <h3 class="text-3xl font-bold text-state-success">{{ $count_asesorias }}</h3>
        </x-card-dashboard>

        <x-card-dashboard elevated>
            <p class="text-neutral-text-secondary text-sm">Seguimientos</p>
            <h3 class="text-3xl font-bold text-state-info">{{ $count_seguimientos }}</h3>
        </x-card-dashboard>

        <x-card-dashboard elevated>
            <p class="text-neutral-text-secondary text-sm">Pendientes</p>
            <h3 class="text-3xl font-bold text-state-warning">{{ $count_pendientes }}</h3>
        </x-card-dashboard>
    </x-grid-animated>

    <!-- Listado -->
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-neutral-text-primary mb-6 animate-slide-down">
            Últimas Actividades
        </h2>

        <x-grid-animated cols="md:grid-cols-1 lg:grid-cols-2">
            @forelse($actividades as $actividad)
                <x-card-dashboard interactive elevated>
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="font-bold text-neutral-text-primary">
                                {{ $actividad->titulo }}
                            </h3>
                            <p class="text-neutral-text-secondary text-sm mt-2">
                                {{ $actividad->descripcion }}
                            </p>
                            <div class="mt-4">
                                <x-badge type="info">
                                    {{ $actividad->tipo }}
                                </x-badge>
                            </div>
                        </div>
                        <div class="text-3xl ml-4">
                            {{ $actividad->icon }}
                        </div>
                    </div>
                </x-card-dashboard>
            @empty
                <div class="col-span-full text-center py-8">
                    <p class="text-neutral-text-secondary">No hay actividades recientes</p>
                </div>
            @endforelse
        </x-grid-animated>
    </div>
</div>
```

### Landing Emprendedores

```blade
<div class="bg-neutral-background">
    <!-- Hero Section -->
    <section class="relative py-20 overflow-hidden gradient-brand-animated">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold text-white mb-4 animate-slide-up">
                Crece tu Emprendimiento
            </h1>
            <p class="text-xl text-white opacity-90 mb-12 animate-slide-up" style="animation-delay: 0.1s">
                Con herramientas, capacitación y mentoría profesional
            </p>

            <div class="flex gap-4 justify-center flex-wrap">
                <x-button 
                    variant="cta-red" 
                    size="lg" 
                    animated
                    class="pulse-animation"
                >
                    Comienza Ahora
                </x-button>
                <x-button variant="secondary" size="lg" animated>
                    Ver Demo
                </x-button>
            </div>
        </div>
    </section>

    <!-- Características -->
    <section class="py-16 px-4">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl font-bold text-center mb-12 text-neutral-text-primary">
                ¿Por qué elegirnos?
            </h2>

            <x-grid-animated cols="md:grid-cols-2 lg:grid-cols-3">
                <x-card-brand gradient-hover class="text-center">
                    <div class="text-4xl mb-4">🚀</div>
                    <h3 class="text-xl font-bold mb-2">Iniciación Rápida</h3>
                    <p class="text-neutral-text-secondary">
                        Comienza tu proyecto en minutos
                    </p>
                </x-card-brand>

                <x-card-brand gradient-hover class="text-center">
                    <div class="text-4xl mb-4">📈</div>
                    <h3 class="text-xl font-bold mb-2">Crecimiento Sostenible</h3>
                    <p class="text-neutral-text-secondary">
                        Herramientas para escalar tu negocio
                    </p>
                </x-card-brand>

                <x-card-brand gradient-hover class="text-center">
                    <div class="text-4xl mb-4">👥</div>
                    <h3 class="text-xl font-bold mb-2">Mentoría Experta</h3>
                    <p class="text-neutral-text-secondary">
                        Soporte de profesionales experimentados
                    </p>
                </x-card-brand>
            </x-grid-animated>
        </div>
    </section>

    <!-- CTA Final -->
    <section class="py-16 px-4 bg-neutral-surface">
        <div class="max-w-2xl mx-auto text-center">
            <h2 class="text-3xl font-bold mb-4 animate-slide-up">
                ¿Listo para triunfar?
            </h2>
            <p class="text-neutral-text-secondary mb-8 animate-slide-up" style="animation-delay: 0.1s">
                Únete a cientos de emprendedores exitosos hoy
            </p>

            <x-button 
                variant="cta-red" 
                size="xl" 
                class="pulse-animation"
            >
                Crear Cuenta Gratis
            </x-button>
        </div>
    </section>
</div>
```

---

## 🎨 Atributos Personalizados

Todos los componentes aceptan atributos estándar de HTML:

```blade
<!-- Atributos de clase -->
<x-button class="shadow-lg">Botón</x-button>

<!-- IDs y data attributes -->
<x-card-dashboard id="stats-card" data-toggle="modal">
    Contenido
</x-card-dashboard>

<!-- Event listeners (si usas Alpine.js) -->
<x-button @click="handleClick">Evento</x-button>

<!-- Directivas Blade -->
<x-card-dashboard @if($featured) class="border-2 border-brand-red" @endif>
    {{ $content }}
</x-card-dashboard>
```

---

## 📝 Tips

1. **Combina componentes**: Los componentes funcionan bien juntos. Usa `grid-animated` dentro de `card-dashboard`.

2. **Personaliza con Tailwind**: Puedes agregar clases Tailwind adicionales a cualquier componente.

3. **Responsividad**: Los componentes incluyen breakpoints Tailwind. Personaliza con attrs si necesitas diferentes comportamientos.

4. **Accesibilidad**: Usa `aria-*` y `role` attrs donde sea necesario.

5. **Performance**: Las animaciones se deshabilitan automáticamente para usuarios que prefieren movimiento reducido.

---

**Versión:** 1.0  
**Última actualización:** 2026-04-02
