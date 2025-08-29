<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TarefaController;

// Página inicial
Route::get('/', function () {
    return view('welcome');
});

Route::resource('tarefas', TarefaController::class);
