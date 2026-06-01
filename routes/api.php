<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\InvoiceController; 
use App\Http\Controllers\Api\V1\UserController; // <--- Adicione este import

Route::get('/user', function (Request $request) {
    return $request->user();
});

// Adicione esta rota para listar os usuários
Route::get('/v1/users', [UserController::class, 'index']);

Route::get('/v1/invoices', [InvoiceController::class, 'index']);