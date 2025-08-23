<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProveedoreRequest;
use App\Http\Requests\UpdateProveedorRequest;
use Illuminate\Http\Request;
use App\Models\Documento;
use App\Models\Persona;
use App\Models\Proveedore;
use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Support\Facades\Log;

class ProveedorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $proveedores = Proveedore::with('persona.documento')->latest()->get();
        return view('proveedore.index', compact('proveedores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $documentos = Documento::all();
        return view('proveedore.create', compact('documentos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    /* public function store(StoreProveedoreRequest $request)
    {
        //dd($request);
        try {
            DB::beginTransaction();
            $persona = Persona::create($request->validated());
            $persona->proveedore()->create([
                'persona_id' => $persona->id

            ]);
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
        };
        return redirect()->route('proveedores.index')->with('success', 'Proveedor Registrado');
    }*/

    /*public function store(StoreProveedoreRequest $request)
    {
        try {
            DB::beginTransaction();

            // Crear persona
            $persona = Persona::create($request->validated());

            // Crear proveedor relacionado
            $persona->proveedore()->create([]);

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            dd($e->getMessage()); // Muestra cualquier error
        }

        return redirect()->route('proveedores.index')->with('success', 'Proveedor Registrado');
    }*/
    public function store(StoreProveedoreRequest $request)
    {
        try {
            DB::beginTransaction();

            // 1️⃣ Crear persona
            $persona = Persona::create($request->validated());

            // 2️⃣ Crear proveedor relacionado
            // Eloquent asigna persona_id automáticamente por la relación hasOne()
            $persona->proveedore()->create([]);

            DB::commit();

            return redirect()->route('proveedores.index')
                ->with('success', 'Proveedor registrado correctamente');
        } catch (\Exception $e) {
            DB::rollBack();

            // Opcional: registrar el error en el log
            Log::error('Error al registrar proveedor: ' . $e->getMessage());

            // Mostrar mensaje de error amigable al usuario
            return redirect()->back()
                ->withInput()
                ->with('error', 'No se pudo registrar el proveedor. Verifica los datos ingresados.');
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Proveedore $proveedore)
    {
        $proveedore->load('persona.documento');
        $documentos = Documento::all();
        return view('proveedore.editar', compact('proveedore', 'documentos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProveedorRequest $request, Proveedore $proveedore)
    {
        try {

            DB::beginTransaction();

            Persona::where('id', $proveedore->persona->id)
                ->update($request->validated());

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
        };

        return redirect()->route('proveedores.index')->with('success', 'Proveedor Editado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $message = '';
        $proveedore = Persona::find($id);
        if ($proveedore->estado == 1) {
            Persona::where('id', $proveedore->id)
                ->update([
                    'estado' => 0
                ]);
            $message = 'Proveedor Eliminado';
        } else {
            Persona::where('id', $proveedore->id)
                ->update([
                    'estado' => 1
                ]);
            $message = 'Proveedor Restaurado';
        }


        return redirect()->route('proveedores.index')->with('success', $message);
    }
}
