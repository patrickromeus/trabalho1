<?php

use App\Http\Controllers\ItemController;

Route::get('/', [ItemController::class, 'index']);

Route::get('/buscar', [ItemController::class, 'buscar']);

Route::post('/salvar', [ItemController::class, 'salvar']);