<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\ProjectCharterController;
use App\Http\Middleware\EnsureProfessor;
use App\Http\Middleware\EnsureStudent;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Project Charter System
|--------------------------------------------------------------------------
|
| Prefijo base: /api
| Autenticación: Laravel Sanctum (Bearer token)
|
| Roles:
|   student   → crea y ve sus propios charters
|   professor → ve todos los charters enviados, califica
|
*/

// ── Autenticación (pública) ───────────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me',      [AuthController::class, 'me']);
    });
});

// ── Rutas protegidas ──────────────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // ── Project Charters ──────────────────────────────────────────────────────
    Route::prefix('charters')->group(function () {

        // Listar:
        //   Estudiante → sus propias entregas
        //   Profesor   → todas las enviadas/calificadas
        Route::get('/', [ProjectCharterController::class, 'index']);

        // Ver detalle completo (estudiante: solo el suyo; profesor: cualquiera)
        Route::get('{charter}', [ProjectCharterController::class, 'show']);

        // Crear nueva entrega (solo estudiantes)
        Route::post('/', [ProjectCharterController::class, 'store'])
            ->middleware(EnsureStudent::class);

        // Eliminar borrador (solo el estudiante dueño, solo si no calificado)
        Route::delete('{charter}', [ProjectCharterController::class, 'destroy'])
            ->middleware(EnsureStudent::class);

        // ── Calificaciones ────────────────────────────────────────────────────
        // Ver calificación (estudiante: solo la suya; profesor: cualquiera)
        Route::get('{charter}/grade', [GradeController::class, 'show']);

        // Crear o actualizar calificación (solo profesores)
        Route::post('{charter}/grade', [GradeController::class, 'store'])
            ->middleware(EnsureProfessor::class);
    });
});
