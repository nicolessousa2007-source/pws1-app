<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\InicioController;



Route::get('/', [InicioController::class, 'index'])
    ->name('inicio');

Route::get('/eventos', [EventoController::class, 'index'])
    ->name('eventos.index');

Route::get('/eventos/proximos', [EventoController::class, 'proximos'])
    ->name('eventos.proximos');

Route::get('/eventos/{evento}', [EventoController::class, 'show'])
    ->whereNumber('evento')
    ->name('eventos.show');

//Encaminha URLs como /eventos/tipo/workshop para o método porTipo()
Route::get('/eventos/tipo/{tipo}', [EventoController::class, 'porTipo'])
    ->name('eventos.tipo');

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

//Criar eventos
Route::get('/eventos/criar', [EventoController::class, 'create'])
    ->name('eventos.create');

Route::post('/eventos', [EventoController::class, 'store'])
    ->name('eventos.store');
