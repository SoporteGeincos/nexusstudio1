<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TrabajoController;
use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\ManualController;
use App\Http\Controllers\ContingenciaController;
use App\Http\Controllers\AudifonoController;
use App\Http\Controllers\AudifonoMarcaController;
use App\Http\Controllers\AudifonoEstadoController;
use App\Http\Controllers\MigracionOficinaController;
use App\Http\Controllers\EstadoController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\ProveedorTelefoniaController;
use App\Http\Controllers\VlanController;
use App\Http\Controllers\IpTroncalController;
use App\Http\Controllers\PrefijoOperadorController;
use App\Http\Controllers\ProveedorInternetController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas para la galería de trabajos
Route::get('/galeria', [TrabajoController::class, 'index'])->name('galeria.index');

// Marketplace: crear/listar trabajos (protegido)
Route::middleware(['auth'])->group(function () {
    Route::get('/trabajos/market', [TrabajoController::class, 'create'])->name('trabajos.market');
    Route::get('/trabajos/create', [TrabajoController::class, 'create'])->name('trabajos.create');
    Route::post('/trabajos', [TrabajoController::class, 'store'])->name('trabajos.store');
    Route::post('/trabajos/{trabajo}/comprar', [TrabajoController::class, 'comprar'])->name('trabajos.comprar');
    // Comentarios y valoraciones
    Route::post('/trabajos/{trabajo}/comentarios', [ComentarioController::class, 'store'])->name('trabajos.comentarios.store');
});

// Página pública de detalle de trabajo (comentarios visibles)
Route::get('/trabajos/{trabajo}', [TrabajoController::class, 'show'])->name('trabajos.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';



Route::resource('manuales', ManualController::class)->middleware('auth');
Route::resource('contingencias', ContingenciaController::class)->middleware('auth');
Route::post('/contingencias', [ContingenciaController::class, 'store'])->name('contingencias.store');

Route::resource('audifonos', App\Http\Controllers\AudifonoController::class)->middleware('auth');
Route::resource('audifono_marcas', App\Http\Controllers\AudifonoMarcaController::class)->middleware('auth');
Route::resource('audifono_estados', App\Http\Controllers\AudifonoEstadoController::class)->middleware('auth');
Route::resource('migracion_oficinas', App\Http\Controllers\MigracionOficinaController::class)->middleware('auth');
Route::resource('estados', App\Http\Controllers\EstadoController::class)->middleware('auth');



Route::middleware('auth')->group(function () {
    Route::get('/perfil', [PerfilController::class, 'show'])->name('perfil.show');
    Route::get('/perfil/editar', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::post('/perfil/actualizar', [PerfilController::class, 'update'])->name('perfil.update');
    Route::get('/perfil/cambiar-password', [PerfilController::class, 'changePassword'])->name('password.change');
    Route::post('/perfil/actualizar-password', [PerfilController::class, 'updatePassword'])->name('password.update');
});


// Mostrar perfil
Route::get('/perfil', [PerfilController::class, 'show'])->name('perfil.show');

// Formulario para editar perfil
Route::get('/perfil/editar', [PerfilController::class, 'edit'])->name('perfil.edit');

// Actualizar perfil (PUT)
Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
Route::put('/perfil/actualizar', [PerfilController::class, 'update'])->name('perfil.update');

// Cambio de contraseña
// web.php

// Cambio de contraseña
Route::get('/perfil/cambiar-password', [PerfilController::class, 'changePassword'])
    ->name('perfil.change-password');
Route::post('/perfil/cambiar-password', [PerfilController::class, 'updatePassword'])
    ->name('perfil.update-password');


Route::post('/register-custom', [PerfilController::class, 'registerAndRedirect'])->name('register.custom');




Route::resource('proveedores', ProveedorTelefoniaController::class);



Route::resource('vlans', VlanController::class);



Route::resource('ip_troncales', IpTroncalController::class)->parameters([
    'ip_troncales' => 'ipTroncal'
]);


Route::resource('prefijos_operadores', PrefijoOperadorController::class)->parameters([
    'prefijos_operadores' => 'prefijos_operador'
]);




Route::resource('proveedores_internets', ProveedorInternetController::class)->parameters([
    'proveedores_internets' => 'proveedorInternet'
]);
Route::get('/audifonos/exportar', [AudifonoController::class, 'export'])->name('audifonos.export');

Route::resource('audifonos', AudifonoController::class)
    ->parameters(['audifonos' => 'audifono'])
    ->where(['audifono' => '[0-9]+']);


    // Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
