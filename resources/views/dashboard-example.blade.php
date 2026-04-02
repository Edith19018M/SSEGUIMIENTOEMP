<!-- 
    EJEMPLO DE IMPLEMENTACIÓN - Dashboard con nuevo sistema de diseño
    Este archivo muestra cómo usar los nuevos componentes y estilos.
    Guarda como: resources/views/dashboard-example.blade.php
-->

@extends('layouts.app')

@section('content')
<div class="bg-neutral-background min-h-screen">
    <!-- Header con Animación -->
    <div class="bg-neutral-surface border-b border-neutral-border sticky top-0 z-50 animate-slide-down">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-neutral-text-primary">Dashboard</h1>
                    <p class="text-neutral-text-secondary text-sm">Bienvenido de vuelta, {{ auth()->user()->name }}</p>
                </div>
                <div class="flex gap-3">
                    <x-tooltip content="Perfil de usuario">
                        <button class="p-2 hover:bg-neutral-background rounded-lg transition-smooth">
                            👤
                        </button>
                    </x-tooltip>
                    <x-tooltip content="Configuración">
                        <button class="p-2 hover:bg-neutral-background rounded-lg transition-smooth">
                            ⚙️
                        </button>
                    </x-tooltip>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenido Principal -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Sección 1: Estadísticas Principales -->
        <section class="mb-12">
            <h2 class="text-xl font-bold text-neutral-text-primary mb-6">
                Resumen General
            </h2>

            <x-grid-animated cols="md:grid-cols-2 lg:grid-cols-4" gap="gap-4">
                <!-- Card 1: Total Emprendimientos -->
                <x-card-dashboard elevated>
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-neutral-text-secondary text-sm font-medium">
                                Total de Emprendimientos
                            </p>
                            <h3 class="text-3xl font-bold text-dashboard-primary mt-2">
                                127
                            </h3>
                            <p class="text-state-success text-sm mt-2">
                                ↑ 12% respecto a mes anterior
                            </p>
                        </div>
                        <div class="text-4xl opacity-20">📊</div>
                    </div>
                </x-card-dashboard>

                <!-- Card 2: Emprendimientos Activos -->
                <x-card-dashboard elevated>
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-neutral-text-secondary text-sm font-medium">
                                Emprendimientos Activos
                            </p>
                            <h3 class="text-3xl font-bold text-dashboard-primary mt-2">
                                94
                            </h3>
                            <x-badge type="success" class="mt-2">
                                Operativo
                            </x-badge>
                        </div>
                        <div class="text-4xl opacity-20">✓</div>
                    </div>
                </x-card-dashboard>

                <!-- Card 3: Asesorías Completadas -->
                <x-card-dashboard elevated>
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-neutral-text-secondary text-sm font-medium">
                                Asesorías Completadas
                            </p>
                            <h3 class="text-3xl font-bold text-state-success mt-2">
                                856
                            </h3>
                            <p class="text-state-success text-sm mt-2">
                                ↑ 23% respecto a mes anterior
                            </p>
                        </div>
                        <div class="text-4xl opacity-20">📈</div>
                    </div>
                </x-card-dashboard>

                <!-- Card 4: Alertas Pendientes -->
                <x-card-dashboard elevated>
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-neutral-text-secondary text-sm font-medium">
                                Alertas Pendientes
                            </p>
                            <h3 class="text-3xl font-bold text-state-warning mt-2">
                                5
                            </h3>
                            <x-badge type="warning" :pulse="true" class="mt-2">
                                Revisar
                            </x-badge>
                        </div>
                        <div class="text-4xl opacity-20">⚠️</div>
                    </div>
                </x-card-dashboard>
            </x-grid-animated>
        </section>

        <!-- Sección 2: Emprendimientos Recientes -->
        <section class="mb-12">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-neutral-text-primary">
                    Emprendimientos Recientes
                </h2>
                <x-button variant="primary" size="sm">
                    Ver Todos →
                </x-button>
            </div>

            <x-grid-animated cols="md:grid-cols-1 lg:grid-cols-2">
                @php
                    $emprendimientos = [
                        [
                            'id' => 1,
                            'nombre' => 'TechStartup Pro',
                            'descripcion' => 'Soluciones tecnológicas para pequeñas empresas',
                            'estado' => 'success',
                            'estado_texto' => 'Activo',
                            'fecha' => 'Hace 2 semanas',
                            'asesorias' => 12,
                            'icon' => '💻'
                        ],
                        [
                            'id' => 2,
                            'nombre' => 'EcoFresh Market',
                            'descripcion' => 'Marketplace de productos ecológicos',
                            'estado' => 'success',
                            'estado_texto' => 'Activo',
                            'fecha' => 'Hace 1 mes',
                            'asesorias' => 8,
                            'icon' => '🌱'
                        ],
                        [
                            'id' => 3,
                            'nombre' => 'Digital Motion',
                            'descripcion' => 'Estudio de diseño y animación digital',
                            'estado' => 'warning',
                            'estado_texto' => 'En Revisión',
                            'fecha' => 'Hace 3 días',
                            'asesorias' => 5,
                            'icon' => '🎬'
                        ],
                        [
                            'id' => 4,
                            'nombre' => 'FitLife App',
                            'descripcion' => 'Aplicación móvil de fitness personalizado',
                            'estado' => 'info',
                            'estado_texto' => 'Planificación',
                            'fecha' => 'Hoy',
                            'asesorias' => 3,
                            'icon' => '💪'
                        ]
                    ];
                @endphp

                @foreach($emprendimientos as $emp)
                <x-card-dashboard interactive elevated>
                    <div class="flex items-start gap-4 mb-4">
                        <div class="text-3xl">{{ $emp['icon'] }}</div>
                        <div class="flex-1">
                            <h3 class="font-bold text-neutral-text-primary">
                                {{ $emp['nombre'] }}
                            </h3>
                            <p class="text-neutral-text-secondary text-sm">
                                {{ $emp['descripcion'] }}
                            </p>
                        </div>
                    </div>

                    <div class="border-t border-neutral-border pt-4 mt-4">
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <div>
                                <x-badge :type="$emp['estado']">
                                    {{ $emp['estado_texto'] }}
                                </x-badge>
                                <p class="text-neutral-text-secondary text-xs mt-2">
                                    {{ $emp['fecha'] }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-dashboard-primary font-semibold">
                                    {{ $emp['asesorias'] }}
                                </p>
                                <p class="text-neutral-text-secondary text-xs">
                                    Asesorías
                                </p>
                            </div>
                        </div>
                    </div>
                </x-card-dashboard>
                @endforeach
            </x-grid-animated>
        </section>

        <!-- Sección 3: Acciones Rápidas -->
        <section>
            <h2 class="text-xl font-bold text-neutral-text-primary mb-6">
                Acciones Rápidas
            </h2>

            <x-grid-animated cols="md:grid-cols-2 lg:grid-cols-4" gap="gap-6">
                <x-card-brand gradient-hover class="text-center cursor-pointer group">
                    <div class="text-5xl mb-4 group-hover:scale-110 transition-transform">🆕</div>
                    <h3 class="font-bold text-neutral-text-primary text-lg mb-2">
                        Crear Emprendimiento
                    </h3>
                    <p class="text-neutral-text-secondary text-sm">
                        Registra un nuevo proyecto
                    </p>
                </x-card-brand>

                <x-card-brand gradient-hover class="text-center cursor-pointer group">
                    <div class="text-5xl mb-4 group-hover:scale-110 transition-transform">📅</div>
                    <h3 class="font-bold text-neutral-text-primary text-lg mb-2">
                        Agendar Asesoría
                    </h3>
                    <p class="text-neutral-text-secondary text-sm">
                        Programa una sesión
                    </p>
                </x-card-brand>

                <x-card-brand gradient-hover class="text-center cursor-pointer group">
                    <div class="text-5xl mb-4 group-hover:scale-110 transition-transform">📊</div>
                    <h3 class="font-bold text-neutral-text-primary text-lg mb-2">
                        Ver Reportes
                    </h3>
                    <p class="text-neutral-text-secondary text-sm">
                        Analiza el desempeño
                    </p>
                </x-card-brand>

                <x-card-brand gradient-hover class="text-center cursor-pointer group">
                    <div class="text-5xl mb-4 group-hover:scale-110 transition-transform">🤝</div>
                    <h3 class="font-bold text-neutral-text-primary text-lg mb-2">
                        Conectar Mentor
                    </h3>
                    <p class="text-neutral-text-secondary text-sm">
                        Obtén mentoría experta
                    </p>
                </x-card-brand>
            </x-grid-animated>
        </section>

        <!-- Sección 4: Llamada a la Acción -->
        <section class="mt-16 gradient-brand-animated rounded-2xl p-12 text-center text-white animate-slide-up">
            <h2 class="text-3xl font-bold mb-4">
                ¿Listo para expandir tu negocio?
            </h2>
            <p class="text-lg opacity-90 mb-8">
                Accede a herramientas premium de mentoría y análisis
            </p>

            <div class="flex gap-4 justify-center flex-wrap">
                <x-button variant="cta-red" size="lg" class="text-white">
                    Actualizar a Premium
                </x-button>
                <button class="border-2 border-white text-white px-6 py-3 rounded-full font-bold hover:bg-white hover:text-brand-red transition-smooth">
                    Ver Planes
                </button>
            </div>
        </section>
    </main>
</div>

@endsection

@push('styles')
<style>
    /* Animación especial para esta página -->
    @keyframes slideInStagger {
        0% {
            opacity: 0;
            transform: translateY(20px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    section {
        animation: slideInStagger 0.6s ease-out forwards;
    }

    section:nth-of-type(1) { animation-delay: 0.1s; }
    section:nth-of-type(2) { animation-delay: 0.2s; }
    section:nth-of-type(3) { animation-delay: 0.3s; }
    section:nth-of-type(4) { animation-delay: 0.4s; }
</style>
@endpush
