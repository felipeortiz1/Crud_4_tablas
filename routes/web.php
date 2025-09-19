<?php

use App\Http\Controllers\ClasificacionController;
use App\Http\Controllers\ContenidoController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})-> name('welcome');

route::get('/usuarios', [UsuarioController::class, 'index'])->name('Usuarios.index');
route::get('/usuarios/create', [UsuarioController::class, 'create'])->name('Usuarios.create');
route::post('/usuarios', [UsuarioController::class, 'store'])->name('Usuarios.store');
route::get('/usuarios/edit/{id}', [UsuarioController::class, 'edit'])->name('Usuarios.edit');
route::post('/usuarios/{id}', [UsuarioController::class, 'update'])->name('Usuarios.update');
route::post('/usuarios/destroy/{id}', [UsuarioController::class, 'destroy'])->name('Usuarios.destroy');



route::get('/clasificacion', [ClasificacionController::class, 'index'])->name('Clasificacion.index');
route::get('/clasificacion/create', [ClasificacionController::class, 'create'])->name('Clasificacion.create');
route::post('/clasificaciones', [ClasificacionController::class, 'store'])->name('Clasificacion.store');
route::get('/clasificacion/edit/{id}', [ClasificacionController::class, 'edit'])->name('Clasificacion.edit');
route::post('/clasificacion/{id}', [ClasificacionController::class, 'update'])->name('Clasificacion.update');
route::post('/clasificacion/destroy/{id}', [ClasificacionController::class, 'destroy'])->name('Clasificacion.destroy');



route::get('/contenido', [ContenidoController::class, 'index'])->name('Contenido.index');
Route::get('/contenido/create', [ContenidoController::class, 'create'])->name('Contenido.create');
Route::post('/contenido', [ContenidoController::class, 'store'])->name('Contenido.store');
Route::get('/contenido/edit/{id}', [ContenidoController::class, 'edit'])->name('Contenido.edit');
Route::post('/contenido/{id}', [ContenidoController::class, 'update'])->name('Contenido.update');
Route::post('/contenido/destroy/{id}', [ContenidoController::class, 'destroy'])->name('Contenido.destroy');



route::get('/visualizaciones', [App\Http\Controllers\VisualizacionesController::class, 'index'])->name('Visualizaciones.index');
route::get('/visualizaciones/create', [App\Http\Controllers\VisualizacionesController::class, 'create'])->name('Visualizaciones.create');
route::post('/visualizaciones', [App\Http\Controllers\VisualizacionesController::class, 'store'])->name('Visualizaciones.store');
route::get('/visualizaciones/edit/{id}', [App\Http\Controllers\VisualizacionesController::class, 'edit'])->name('Visualizaciones.edit');
route::post('/visualizaciones/{id}', [App\Http\Controllers\VisualizacionesController::class, 'update'])->name('Visualizaciones.update');
route::post('/visualizaciones/destroy/{id}', [App\Http\Controllers\VisualizacionesController::class, 'destroy'])->name('Visualizaciones.destroy');
