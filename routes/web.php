<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ventaController;
use App\Http\Controllers\categoriaController;
use App\Http\Controllers\clienteController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\marcaController;
use App\Http\Controllers\PresentacionController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\homeController;
use App\Http\Controllers\loginController;
use App\Http\Controllers\logoutController;
use App\Http\Controllers\roleController;
use App\Http\Controllers\userController;
use App\Http\Middleware\RedirectIfAuthenticated;

Route::get('/', [homeController::class, 'index'])->name('panel');
Route::resources([

    'presentaciones' => PresentacionController::class,

]);
Route::middleware([RedirectIfAuthenticated::class])->group(function () {
    Route::resources([
        'categorias' => categoriaController::class,

        'marcas' => marcaController::class,
        'productos' => ProductoController::class,
        'clientes' => clienteController::class,
        'proveedores' => ProveedorController::class,
        'compras' => CompraController::class,
        'ventas' => ventaController::class,
        'users' => userController::class,
        'roles' => roleController::class
    ]);
});



Route::get('/login', [loginController::class, 'index'])->name('login');
Route::post('/login', [loginController::class, 'login']);
Route::get('/logout', [logoutController::class, 'logout'])->name('logout');

Route::get('/401', function () {
    return view('pages.401');
});

Route::get('/404', function () {
    return view('pages.404');
});

Route::get('/500', function () {
    return view('pages.500');
});

Route::get('/402', function () {
    return view('pages.402');
});

Route::get('/obtener-ultimo-numero', [CompraController::class, 'obtenerUltimoNumero']);
Route::get('/obtener-ultimo-numero-venta', [VentaController::class, 'obtenerUltimoNumeroVenta']);
