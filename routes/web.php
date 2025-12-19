<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\usuario_controller;
use App\Http\Controllers\contactos_controlador;

Route::get("/", [contactos_controlador::class, 'index'])->name('index');
Route::get('/login', [usuario_controller::class, 'mostrar_formulario_login'])->name('login');
Route::post('/login', [usuario_controller::class, 'intentar_login']);
Route::post('/logout', [usuario_controller::class, 'cerrar_sesion'])->name('logout');
Route::get('/registro', [usuario_controller::class, 'mostrar_formulario_registro_usuario'])->name('registro');
Route::post('/registro', [usuario_controller::class, 'crear_usuario'])->name('guardar_perfil');



Route::middleware('auth')->group(function () {
    Route::get("/panel_contactos", [contactos_controlador::class, 'panel_contactos'])->name('panel_contactos');

    Route::get("/crear_contacto", [contactos_controlador::class, 'crear_contacto'])->name('crear_contacto');

    Route::post("/guardar_contacto", [contactos_controlador::class, 'guardar_contacto'])->name('guardar_contacto');

    Route::get("/consultar_contacto/{id}", [contactos_controlador::class, 'consultar_contacto'])->name('consultar_contacto');

    Route::get("/editar_contacto/{id}", [contactos_controlador::class, 'editar_contacto'])->name('editar_contacto');

    Route::put("/actualizar_contacto/{id}", [contactos_controlador::class, 'actualizar_contacto'])->name('actualizar_contacto');

    Route::delete("/eliminar_contacto/{id}", [contactos_controlador::class, 'eliminar_contacto'])->name('eliminar_contacto');
});