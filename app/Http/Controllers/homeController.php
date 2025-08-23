<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Producto;
use App\Models\Cliente;
use App\Models\Categoria;
use App\Models\Proveedore;
use Illuminate\Support\Facades\DB;



class homeController extends Controller
{
    public function index()
    {
        /* //return view('panel.index');
        $userCount = User::count();        // Cantidad de usuarios
        $productCount = Producto::count(); // Cantidad de productos
        $clientCount = Cliente::count();   // Cantidad de clientes
         $categoryCount = Categoria::count(); // Cantidad de categorias
        return view('panel.index', compact('userCount', 'productCount', 'clientCount', 'categoryCount'));*/
        // Contadores para las cards
        $userCount = User::count();
        $productCount = Producto::count();
        $clientCount = Cliente::count();
        $categoryCount = Categoria::count();
        $proveedorCount = Proveedore::count();

        // Datos para el chart: cantidad en stock de cada producto
        $productosStock = Producto::all(); // Trae todos los productos
        $productos = $productosStock->pluck('nombre')->toArray(); // Nombres de productos
        $stocks = $productosStock->pluck('stock')->toArray();     // Cantidad en stock

        return view('panel.index', compact(
            'userCount',
            'productCount',
            'clientCount',
            'categoryCount',
            'productos',
            'stocks',
            'proveedorCount'
        ));
    }
}
