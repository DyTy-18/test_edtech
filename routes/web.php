<?php

use App\Http\Controllers\AsignacionController;
use App\Http\Controllers\CandidatoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PruebaController;
use App\Http\Controllers\UserController;
use App\Models\Asignacion;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Dashboard redirige según el rol del usuario
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }
    if ($user->hasRole('moderador')) {
        return redirect()->route('moderador.dashboard');
    }
    return redirect()->route('estudiante.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Panel Admin
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboards.admin');
    })->name('dashboard');

    Route::resource('usuarios', UserController::class)
        ->parameters(['usuarios' => 'usuario']);
});

// Panel Moderador
Route::middleware(['auth', 'verified', 'role:moderador|admin'])->prefix('moderador')->name('moderador.')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboards.moderador');
    })->name('dashboard');
});

// Panel Estudiante
Route::middleware(['auth', 'verified', 'role:estudiante|admin|moderador'])->prefix('estudiante')->name('estudiante.')->group(function () {
    Route::get('/dashboard', function () {
        $asignaciones = Asignacion::with('prueba')
            ->where('candidato_email', auth()->user()->email)
            ->orderByDesc('created_at')
            ->get();
        return view('dashboards.estudiante', compact('asignaciones'));
    })->name('dashboard');
});

// Acceso público para candidatos (sin login)
Route::get('/candidato/{token}', [CandidatoController::class, 'show'])->name('candidato.prueba');
Route::post('/candidato/{token}/entrega', [CandidatoController::class, 'subirEntrega'])->name('candidato.entrega');
Route::post('/candidato/{token}/respuestas', [CandidatoController::class, 'guardarRespuestas'])->name('candidato.respuestas');
Route::get('/candidato/{token}/recurso/{index}', [CandidatoController::class, 'descargarRecurso'])->name('candidato.recurso');
Route::post('/candidato/{token}/completar', [CandidatoController::class, 'completar'])->name('candidato.completar');
Route::delete('/candidato/{token}/entrega/{entrega}', [CandidatoController::class, 'eliminarEntrega'])->name('candidato.entrega.destroy');

// Gestión de pruebas y asignaciones (admin/moderador)
Route::middleware(['auth', 'verified', 'role:admin|moderador'])->group(function () {
    Route::get('/prueba-crud', fn() => view('prueba'))->name('prueba.crud');
    Route::get('/pruebas/{prueba}/preview', [PruebaController::class, 'preview'])->name('pruebas.preview');
    Route::resource('pruebas', PruebaController::class);
    Route::resource('asignaciones', AsignacionController::class)
        ->parameters(['asignaciones' => 'asignacion']);
    Route::delete('/asignaciones/{asignacion}/entrega/{entrega}', [AsignacionController::class, 'eliminarEntrega'])
        ->name('asignaciones.entrega.destroy');
    Route::patch('/asignaciones/{asignacion}/reactivar', [AsignacionController::class, 'reactivar'])
        ->name('asignaciones.reactivar');
});

// Perfil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
