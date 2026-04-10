<?php

use App\Http\Controllers\BuscadorController;
use App\Http\Controllers\PreinscripcionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Web\AsesoriaWebController;
use App\Http\Controllers\Web\AuthWebController;
use App\Http\Controllers\Web\CategoriaWebController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\EmprendedorWebController;
use App\Http\Controllers\Web\EmprendimientoWebController;
use App\Http\Controllers\Web\FormularioAsesoriaController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\IncubadoWebController;
use App\Http\Controllers\Web\PerfilEmprendedorController;
use App\Http\Controllers\Web\ProyectoController;
use App\Http\Controllers\Web\RegionWebController;
use App\Http\Controllers\Web\SeguimientoEmpWebController;
use App\Http\Controllers\Web\TerritorialWebController;
use App\Http\Controllers\Web\PostulanteController;
use App\Http\Controllers\Web\UsuarioWebController;
use App\Models\Usuario;
use Illuminate\Support\Facades\Route;

// ── Aliases locales para legibilidad de middleware ──────────────────────────
// Todos usan las constantes del modelo; si el nombre de un rol cambia,
// solo hay que actualizar Usuario::ROLE_* y estos alias se actualizan solos.
$ADMIN       = 'role:' . Usuario::ROLE_ADMIN;
$COORD_UP    = 'role:' . Usuario::ROLE_ADMIN . ',' . Usuario::ROLE_COORDINADOR;
$TECNICO_UP  = 'role:' . Usuario::ROLE_ADMIN . ',' . Usuario::ROLE_COORDINADOR . ',' . Usuario::ROLE_TECNICO;
$EMPRENDEDOR = 'role:' . Usuario::ROLE_EMPRENDEDOR;
$INCUBADO    = 'role:' . Usuario::ROLE_INCUBADO;

// ===== PÁGINA PRINCIPAL (pública) =====
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/proyecto/{id}', [HomeController::class, 'showProyecto'])->name('proyecto.show');
Route::get('/emprendimientos-publico', [HomeController::class, 'emprendimientos'])->name('emprendimientos.publico');

// ===== AUTH =====
Route::get('/login', [AuthWebController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthWebController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthWebController::class, 'logout'])->name('logout');

// ===== RECUPERACIÓN DE CONTRASEÑA (público) =====
Route::get('/forgot-password', [UserController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [UserController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [UserController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [UserController::class, 'resetPassword'])->name('password.update');

// ===== AUTOREGISTRO con flujo de postulación (público) =====
Route::get('/registro-emprendedor', [PostulanteController::class, 'formEmprendedor'])->name('emprendedor.registro');
Route::post('/registro-emprendedor', [PostulanteController::class, 'storeEmprendedor']);
Route::get('/registro-incubado', [PostulanteController::class, 'formIncubado'])->name('incubado.registro');
Route::post('/registro-incubado', [PostulanteController::class, 'storeIncubado']);

// ===== PREINSCRIPCIÓN (público) =====
Route::get('/preinscripciones/crear', [PreinscripcionController::class, 'create'])->name('preinscripcion.create');
Route::post('/preinscripciones', [PreinscripcionController::class, 'store'])->name('preinscripcion.store');

// ===== RUTAS PROTEGIDAS =====
Route::middleware(['web.auth', 'check.status'])->group(function () use ($ADMIN, $COORD_UP, $TECNICO_UP, $EMPRENDEDOR, $INCUBADO) {

    // ── Búsqueda AJAX para Select2 ────────────────────────────────────────
    Route::prefix('buscar')->name('buscar.')->group(function () {
        Route::get('emprendimientos',[BuscadorController::class, 'emprendimientos'])->name('emprendimientos');
        Route::get('emprendedores',  [BuscadorController::class, 'emprendedores'])->name('emprendedores');
        Route::get('emprendedores-emprendimiento/{emprendimientoId}', [BuscadorController::class, 'emprendedoresPorEmprendimiento'])->name('emprendedores.porEmprendimiento');
        Route::get('siguiente-seguimiento/{id}', [BuscadorController::class, 'siguienteSeguimiento'])->name('siguiente.seguimiento');
        Route::get('compromisos-pendientes/{emprendimientoId}', [BuscadorController::class, 'compromisosPendientes'])->name('compromisos.pendientes');
    });

    // ── Dashboard ─────────────────────────────────────────────────────────
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── Perfil de usuario (todos los roles) ───────────────────────────────
    Route::get('/perfil',        fn() => redirect('/profile'));
    Route::get('/perfil/editar', fn() => redirect('/profile/edit'));
    Route::get('/profile',                  [UserController::class, 'showProfile'])->name('profile.show');
    Route::get('/profile/edit',             [UserController::class, 'editProfile'])->name('profile.edit');
    Route::post('/profile/update',          [UserController::class, 'updateProfile'])->name('profile.update');
    Route::get('/profile/change-password',  [UserController::class, 'showChangePassword'])->name('password.change');
    Route::post('/profile/change-password', [UserController::class, 'updatePassword'])->name('password.change.update');
    Route::get('/cambiar-contrasena',  [AuthWebController::class, 'showChangePassword']);
    Route::post('/cambiar-contrasena', [AuthWebController::class, 'changePassword']);

    // ── Formulario de asesoría (todos los roles) ──────────────────────────
    Route::get('/asesorias/formulario',  [FormularioAsesoriaController::class, 'create'])->name('asesorias.formulario');
    Route::post('/asesorias/formulario', [FormularioAsesoriaController::class, 'store']);

    // ── Perfil Emprendedor ────────────────────────────────────────────────
    Route::middleware($EMPRENDEDOR)->group(function () {
        Route::get('/mi-perfil',        [PerfilEmprendedorController::class, 'index'])->name('perfil.index');
        Route::get('/mi-perfil/editar', [PerfilEmprendedorController::class, 'edit'])->name('perfil.editar');
        Route::put('/mi-perfil/editar', [PerfilEmprendedorController::class, 'update'])->name('perfil.update');
    });

    // ── Perfil Incubado ───────────────────────────────────────────────────
    Route::middleware($INCUBADO)->group(function () {
        Route::get('/mi-incubacion',        [IncubadoWebController::class, 'perfil'])->name('incubado.perfil');
        Route::get('/mi-incubacion/editar', [IncubadoWebController::class, 'editarPerfil'])->name('incubado.editar');
        Route::put('/mi-incubacion/editar', [IncubadoWebController::class, 'actualizarPerfil'])->name('incubado.actualizar');
    });

    // ── Promover Incubamiento → Emprendimiento colectivo (Coordinador o Admin) ──
    Route::get('/incubados/{id}/promover',  [IncubadoWebController::class, 'showPromoverColectivo'])
        ->name('incubado.promover.form')
        ->middleware($COORD_UP);
    Route::post('/incubados/{id}/promover', [IncubadoWebController::class, 'promoverColectivo'])
        ->name('incubado.promover')
        ->middleware($COORD_UP);

    // ── Emprendimientos (bloqueado para Incubado) ─────────────────────────
    Route::middleware('no.incubado')->group(function () use ($ADMIN, $TECNICO_UP) {
        // Rutas estáticas ANTES de wildcards
        // Técnico+ puede crear emprendimientos y sus usuarios asociados
        Route::get('/emprendimientos/create', [EmprendimientoWebController::class, 'create'])->middleware($TECNICO_UP);
        Route::post('/emprendimientos',       [EmprendimientoWebController::class, 'store'])->middleware($TECNICO_UP);
        Route::get('/emprendimientos',        [EmprendimientoWebController::class, 'index'])->name('emprendimientos.index');
        // Wildcards después
        Route::get('/emprendimientos/{id}/edit', [EmprendimientoWebController::class, 'edit'])->middleware($ADMIN);
        Route::put('/emprendimientos/{id}',      [EmprendimientoWebController::class, 'update'])->middleware($ADMIN);
        Route::delete('/emprendimientos/{id}',   [EmprendimientoWebController::class, 'destroy'])->middleware($ADMIN);
        Route::get('/emprendimientos/{id}',      [EmprendimientoWebController::class, 'show']);
    });

    // ── Emprendedores ─────────────────────────────────────────────────────
    Route::resource('emprendedores', EmprendedorWebController::class)->parameters(['emprendedores' => 'id']);
    Route::post('/emprendedores/{id}/restore', [EmprendedorWebController::class, 'restore'])
        ->name('emprendedores.restore')->middleware($COORD_UP);
    Route::post('/emprendedores/{id}/estado',  [EmprendedorWebController::class, 'cambiarEstado'])
        ->name('emprendedores.estado')->middleware($COORD_UP);

    // ── Seguimientos ─────────────────────────────────────────────────────
    // Lectura: cualquier rol autenticado puede consultar seguimientos.
    Route::get('/seguimientos-emprendimiento',        [SeguimientoEmpWebController::class, 'index']);
    Route::get('/seguimientos-emprendimiento/{id}',   [SeguimientoEmpWebController::class, 'show']);
    // Escritura/eliminación: solo Técnico, Coordinador y Admin.
    Route::middleware($TECNICO_UP)->group(function () {
        Route::get('/seguimientos-emprendimiento/create',                [SeguimientoEmpWebController::class, 'create']);
        Route::post('/seguimientos-emprendimiento',                      [SeguimientoEmpWebController::class, 'store']);
        Route::delete('/seguimientos-emprendimiento/{id}',               [SeguimientoEmpWebController::class, 'destroy']);
        Route::post('/seguimientos-emprendimiento/{id}/compromisos',     [SeguimientoEmpWebController::class, 'storeCompromiso']);
        Route::delete('/compromisos-emprendimiento/{id}',                [SeguimientoEmpWebController::class, 'destroyCompromiso']);
        Route::post('/seguimientos-emprendimiento/{id}/actividades',     [SeguimientoEmpWebController::class, 'storeActividad']);
        Route::delete('/actividades-emprendimiento/{id}',                [SeguimientoEmpWebController::class, 'destroyActividad']);
    });

    // ── Asesorías ─────────────────────────────────────────────────────────
    // Técnico+ puede crear y gestionar asesorías; la restricción por región se
    // aplica dentro de AsesoriaWebController::verificarAccesoTecnico().
    Route::get('/asesorias/create',   [AsesoriaWebController::class, 'create'])->middleware($TECNICO_UP);
    Route::get('/asesorias/historial',[AsesoriaWebController::class, 'historialEmprendimientos'])->middleware($TECNICO_UP)->name('asesorias.historial');
    Route::get('/asesorias',          [AsesoriaWebController::class, 'index'])->middleware($TECNICO_UP);
    Route::middleware($TECNICO_UP)->group(function () {
        Route::post('/asesorias',                          [AsesoriaWebController::class, 'store']);
        Route::get('/asesorias/{id}/edit',                 [AsesoriaWebController::class, 'edit']);
        Route::put('/asesorias/{id}',                      [AsesoriaWebController::class, 'update']);
        Route::delete('/asesorias/{id}',                   [AsesoriaWebController::class, 'destroy']);
        Route::post('/asesorias/{id}/compromisos',         [AsesoriaWebController::class, 'storeCompromiso']);
        Route::delete('/compromisos-asesoria/{id}',        [AsesoriaWebController::class, 'destroyCompromiso']);
    });
    Route::get('/asesorias/{id}', [AsesoriaWebController::class, 'show'])->middleware($TECNICO_UP);

    // ── Preinscripciones ──────────────────────────────────────────────────
    // Estáticas antes de wildcards
    Route::get('/preinscripciones/exportar', [PreinscripcionController::class, 'exportar'])
        ->middleware($ADMIN)->name('preinscripcion.exportar');
    Route::post('/preinscripciones/limpiar', [PreinscripcionController::class, 'limpiar'])
        ->middleware($ADMIN)->name('preinscripcion.limpiar');

    // Técnico+ puede ver y validar/rechazar preinscripciones
    Route::middleware($TECNICO_UP)->group(function () {
        Route::get('/preinscripciones', [PreinscripcionController::class, 'index'])->name('preinscripcion.index');
        Route::post('/preinscripciones/{preinscripcion}/validar',  [PreinscripcionController::class, 'validar'])->name('preinscripcion.validar');
        Route::post('/preinscripciones/{preinscripcion}/rechazar', [PreinscripcionController::class, 'rechazar'])->name('preinscripcion.rechazar');
        Route::get('/preinscripciones/{preinscripcion}',           [PreinscripcionController::class, 'show'])->name('preinscripcion.show');
    });

    // Convertir y eliminar: solo Coordinador+
    Route::middleware($COORD_UP)->group(function () {
        Route::post('/preinscripciones/{preinscripcion}/convertir', [PreinscripcionController::class, 'convertir'])->name('preinscripcion.convertir');
        Route::delete('/preinscripciones/{preinscripcion}',         [PreinscripcionController::class, 'destroy'])->name('preinscripcion.destroy');
    });

    // ── Gestión de contraseñas por Técnico (Emprendedor/Incubado de su región) ──
    Route::middleware($TECNICO_UP)->group(function () {
        Route::get('/usuarios/{usuario}/reset-password',  [UserController::class, 'showResetForTecnico'])->name('users.reset-password.form');
        Route::post('/usuarios/{usuario}/reset-password', [UserController::class, 'resetForTecnico'])->name('users.reset-password');
    });

    // ── Gestión de usuarios: rutas estáticas ANTES del wildcard ─────────────
    // GET /usuarios/create y POST /usuarios deben registrarse antes que
    // GET /usuarios/{usuario}, o ese wildcard los captura → 404.
    Route::middleware($ADMIN)->group(function () use ($ADMIN) {
        Route::get('/usuarios/create', [UsuarioWebController::class, 'create'])->name('usuarios.create');
        Route::post('/usuarios',       [UsuarioWebController::class, 'store'])->name('usuarios.store');
    });

    // ── Gestión de usuarios (Coordinador+) ───────────────────────────────
    Route::middleware($COORD_UP)->group(function () {
        Route::get('/usuarios',              [UserController::class, 'index'])->name('users.index');
        Route::get('/usuarios/{usuario}/edit',[UserController::class, 'edit'])->name('users.edit');
        Route::put('/usuarios/{usuario}',    [UserController::class, 'update'])->name('users.update');
        Route::delete('/usuarios/{usuario}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::get('/usuarios/{usuario}',    [UserController::class, 'show'])->name('users.show');
        // toggleStatus: ruta accesible a Coordinador+; el controller restringe según rol objetivo
        Route::post('/usuarios/{id}/toggle-status', [UsuarioWebController::class, 'toggleStatus'])
            ->name('usuarios.toggle-status');
    });

    // ── Administración completa (solo Admin) ──────────────────────────────
    Route::middleware($ADMIN)->group(function () {
        // create y store ya están declaradas arriba; el resource cubre edit/update/destroy
        Route::resource('usuarios', UsuarioWebController::class)
            ->parameters(['usuarios' => 'id'])
            ->except(['create', 'store', 'index', 'show']);

        Route::get('/roles',         [TerritorialWebController::class, 'indexRoles']);
        Route::post('/roles',        [TerritorialWebController::class, 'storeRol']);
        Route::delete('/roles/{id}', [TerritorialWebController::class, 'destroyRol']);

        Route::get('/categorias/emprendimiento',         [CategoriaWebController::class, 'indexEmprendimiento']);
        Route::post('/categorias/emprendimiento',        [CategoriaWebController::class, 'storeEmprendimiento']);
        Route::put('/categorias/emprendimiento/{id}',    [CategoriaWebController::class, 'updateEmprendimiento']);
        Route::delete('/categorias/emprendimiento/{id}', [CategoriaWebController::class, 'destroyEmprendimiento']);

        // ── Proyectos (solo Admin) ──────────────────────────────────────────
        Route::resource('proyectos', ProyectoController::class)->middleware('role:Administrador');
    });

    // ── Incubaciones ──────────────────────────────────────────────────────
    Route::middleware('no.incubado')->group(function () use ($TECNICO_UP) {
        Route::get('/incubaciones/asesorias', [AsesoriaWebController::class, 'historialIncubaciones'])->middleware($TECNICO_UP)->name('incubaciones.asesorias');
        Route::get('/incubaciones', [EmprendimientoWebController::class, 'indexIncubaciones'])->name('incubaciones.index');
        Route::get('/incubaciones/create', [EmprendimientoWebController::class, 'createIncubacion'])->middleware($TECNICO_UP)->name('incubaciones.create');
        Route::post('/incubaciones', [EmprendimientoWebController::class, 'storeIncubacion'])->middleware($TECNICO_UP)->name('incubaciones.store');
    });

    // ── Coordinadores (solo Admin) ────────────────────────────────────────
    Route::middleware($ADMIN)->group(function () {
        Route::get('/coordinadores', [UserController::class, 'indexCoordinadores'])->name('coordinadores.index');
    });

    // ── Postulaciones (Técnico+) ──────────────────────────────────────────
    Route::middleware($TECNICO_UP)->group(function () {
        Route::get('/postulaciones',               [PostulanteController::class, 'index'])->name('postulaciones.index');
        Route::get('/postulaciones/{id}',          [PostulanteController::class, 'show'])->name('postulaciones.show');
        Route::post('/postulaciones/{id}/aprobar', [PostulanteController::class, 'aprobar'])->name('postulaciones.aprobar');
        Route::post('/postulaciones/{id}/rechazar',[PostulanteController::class, 'rechazar'])->name('postulaciones.rechazar');
    });
    Route::middleware($ADMIN)->group(function () {
        Route::delete('/postulaciones/{id}',        [PostulanteController::class, 'destroy'])->name('postulaciones.destroy');
        Route::get('/postulaciones-rechazadas',     [PostulanteController::class, 'indexRechazados'])->name('postulaciones.rechazados');
        Route::delete('/rechazados/{id}',           [PostulanteController::class, 'destroyRechazado'])->name('rechazados.destroy');
    });

    // ── Técnicos e Incubados (Coordinador+) ──────────────────────────────
    Route::middleware($COORD_UP)->group(function () {
        Route::get('/tecnicos', [UserController::class, 'indexTecnicos'])->name('tecnicos.index');
        Route::get('/incubados', [UserController::class, 'indexIncubados'])->name('incubados.index');
    });

    // ── Regiones (Coordinador+) ───────────────────────────────────────────
    Route::middleware($COORD_UP)->group(function () {
        Route::get('/regiones',              [RegionWebController::class, 'index'])->name('regiones.index');
        Route::get('/regiones/create',       [RegionWebController::class, 'create'])->name('regiones.create');
        Route::post('/regiones',             [RegionWebController::class, 'store'])->name('regiones.store');
        Route::get('/regiones/{id}/edit',    [RegionWebController::class, 'edit'])->name('regiones.edit');
        Route::put('/regiones/{id}',         [RegionWebController::class, 'update'])->name('regiones.update');
        Route::delete('/regiones/{id}',      [RegionWebController::class, 'destroy'])->name('regiones.destroy');
        Route::get('/regiones/{id}',         [RegionWebController::class, 'show'])->name('regiones.show');
        // Asignación de técnicos a región
        Route::post('/regiones/{id}/tecnicos',         [RegionWebController::class, 'asignarTecnico'])->name('regiones.tecnicos.asignar');
        Route::delete('/regiones/{id}/tecnicos/{uid}', [RegionWebController::class, 'quitarTecnico'])->name('regiones.tecnicos.quitar');
    });
});
