<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\AsignaturaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return 'Bienvenidos al laboratorio de Laravel';
});

Route::get('/saludo/{nombre}', function ($nombre) {
    return 'Hola ' . $nombre;
});

// Rutas para estudiantes
Route::get('/estudiantes', [EstudianteController::class, 'index']);
Route::get('/crear-estudiante', [EstudianteController::class, 'crear']);
Route::get('/lista-estudiantes', [EstudianteController::class, 'listar']);
Route::get('/vista-estudiantes', [EstudianteController::class, 'vista']);

// Rutas para cursos
Route::get('/cursos', [CursoController::class, 'index'])->name('cursos.index');
Route::get('/cursos/crear', [CursoController::class, 'crear'])->name('cursos.crear');
Route::post('/cursos', [CursoController::class, 'almacenar'])->name('cursos.guardar');
Route::get('/cursos/{id}/editar', [CursoController::class, 'editar'])->name('cursos.editar');
Route::put('/cursos/{id}', [CursoController::class, 'actualizar'])->name('cursos.actualizar');
Route::delete('/cursos/{id}', [CursoController::class, 'eliminar'])->name('cursos.eliminar');

// Rutas para asignaturas
Route::get('/asignaturas', [AsignaturaController::class, 'index'])->name('asignaturas.index');
Route::get('/asignaturas/crear', [AsignaturaController::class, 'crear'])->name('asignaturas.crear');
Route::post('/asignaturas', [AsignaturaController::class, 'almacenar'])->name('asignaturas.guardar');
Route::get('/asignaturas/{id}/editar', [AsignaturaController::class, 'editar'])->name('asignaturas.editar');
Route::put('/asignaturas/{id}', [AsignaturaController::class, 'actualizar'])->name('asignaturas.actualizar');
Route::delete('/asignaturas/{id}', [AsignaturaController::class, 'eliminar'])->name('asignaturas.eliminar');
Route::get('/lista-asignaturas', [AsignaturaController::class, 'listar']);

Route::get('/test-post', function () {
    return view('test_post');
});