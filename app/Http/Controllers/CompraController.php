<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompraRequest;
use App\Models\Compra;
use App\Models\Comprobante;
use App\Models\Producto;
use App\Models\Proveedore;
use Exception;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Stmt\TryCatch;
use Illuminate\Support\Facades\Log;


class CompraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $compras = Compra::with('Comprobante', 'proveedore.persona')
            ->where('estado', 1)
            ->latest()
            ->get();

        //dd($compras);
        return view('compra.index', compact('compras'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $proveedores = Proveedore::whereHas('persona', function ($query) {
            $query->where('estado', 1);
        })->get();
        $comprobantes = Comprobante::all();
        $productos = Producto::where('estado', 1)->get();
        return view('compra.create', compact('proveedores', 'comprobantes', 'productos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCompraRequest $request)
    {      
        try {
            DB::beginTransaction();

            //llenar tabla compras
            $compra = Compra::create($request->validated());

            //llenar tabla compra_producto
            //1.Recuperar los arrays|
            $arrayProducto_id = $request->get('arrayidproducto');
            $arraycantidad = $request->get('arraycantidad');
            $arrayprecioCompra = $request->get('arrayprecioCompra');
            $arrayprecioVenta = $request->get('arrayprecioVenta');

            //2.Realizar el llenado
            $siseArray = count($arrayProducto_id);
            $cont = 0;
            while ($cont < $siseArray) {
                $compra->productos()->syncWithoutDetaching([
                    $arrayProducto_id[$cont] => [
                        'cantidad' => $arraycantidad[$cont],
                        'precio_compra' => $arrayprecioCompra[$cont],
                        'precio_venta' => $arrayprecioVenta[$cont]
                    ]
                ]);

                //3.Actualizar el Stock
                $producto = Producto::find($arrayProducto_id[$cont]);
                $stockActual = $producto->stock;
                $stockNuevo = intval($arraycantidad[$cont]);

                DB::table('productos')
                    ->where('id', $producto->id)
                    ->update([
                        'stock' => $stockActual + $stockNuevo
                    ]);

                $cont++;
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            dd($e->getMessage()); // Muestra cualquier error
        }
        return redirect()->route('compras.index')->with('success', 'Compra Exitosa');
    }

    /**
     * Display the specified resource.
     */
    public function show(Compra $compra)
    {
        return view('compra.show', compact('compra'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Compra::where('id', $id)
            ->update([
                'estado' => 0
            ]);

        return redirect()->route('compras.index')->with('success', 'Compra Eliminada');
    }

    public function obtenerUltimoNumero()
    {
        $ultimoNumero = DB::table('compras')->max('numero_comprobante');
        Log::info('Último número de comprobante:', ['numero' => $ultimoNumero]);

        $nuevoNumero = $ultimoNumero ? $ultimoNumero + 1 : 1;
        return response()->json(['numero' => $nuevoNumero]);
    }

    
}
