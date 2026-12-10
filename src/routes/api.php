<?php
use App\Http\Controllers\{AuthController, OrderController};
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::post('registro', [AuthController::class, 'registro'])->middleware('throttle:10,1');
Route::middleware('token')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('productos', [OrderController::class, 'productos']);
    Route::post('productos', [OrderController::class, 'crearLibro'])->middleware('rol:admin');
    Route::patch('productos/{id}/stock', [OrderController::class, 'reponer'])->middleware('rol:admin,bodega')->whereNumber('id');
    Route::get('pedidos', [OrderController::class, 'index']);
    Route::post('pedidos', [OrderController::class, 'store'])->middleware('rol:cliente');
    Route::patch('pedidos/{id}/estado', [OrderController::class, 'estado'])->whereNumber('id');
    Route::get('auditoria', [OrderController::class, 'auditoria'])->middleware('rol:admin');
});
