<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('task', TaskController::class); // gera 7 rotas padrão REST combinando com php artisan make:model task -mcr