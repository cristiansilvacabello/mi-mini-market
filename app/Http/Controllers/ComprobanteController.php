<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Compra;
use App\Models\Venta;
use Illuminate\Support\Facades\DB;


class ComprobanteController extends Controller
{
    public function obtenerUltimoNumero()
    {
        $ultimoNumero = DB::table('compras')->max('numero_comprobante');
        $nuevoNumero = $ultimoNumero ? $ultimoNumero + 1 : 1;

        return response()->json(['numero' => $nuevoNumero]);
    }
    public function obtenerUltimoNumeroVenta()
    {
        $ultimoNumero = DB::table('ventas')->max('numero_comprobante_venta');
        $nuevoNumero = $ultimoNumero ? $ultimoNumero + 1 : 1;

        return response()->json(['numero' => $nuevoNumero]);
    }
}
