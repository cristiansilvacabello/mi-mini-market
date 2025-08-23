<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use App\Models\Caracteristica;
use App\Models\Categoria;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller as BaseController;


class CategoriaController extends Controller
{

   /*function __construct()
    {
        $this->middleware('permission:ver-categoria|crear-categoria|editar-categoria|eliminar-categoria')->only(['index']);
        $this->middleware('permission:crear-categoria')->only(['create', 'store']);
        $this->middleware('permission:editar-categoria')->only(['edit', 'update']);
        $this->middleware('permission:eliminar-categoria')->only(['destroy']);
    }*/
        
        
    /**
     * Mostrar una lista del recurso.
     */
    public function index()
    {
        $categorias = Categoria::with('caracteristica')->latest()->get();
        return view('categoria.index', ['categorias' => $categorias]);
    }

    /**
     * Mostrar el formulario para crear un nuevo recurso.
     */
    public function create()
    {

        return view('categoria.create');
    }

    /**
     * Almacenar un recurso recién creado en el almacenamiento.
     */
    public function store(StoreCategoriaRequest $request)
    {
        //dd($request);
        try {
            DB::beginTransaction();
            $caracteristica = Caracteristica::create($request->validated());
            $caracteristica->categoria()->create([
                'caracteristica_id' => $caracteristica->id

            ]);
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
        };
        return redirect()->route('categorias.index')->with('success', 'Categoria Registrada');
    }

    /**
     * Mostrar el recurso especificado.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Mostrar el formulario para editar el recurso especificado.
     */
    public function edit(Categoria $categoria)
    {
        //dd($categoria);
        return view('categoria.edit', ['categoria' => $categoria]);
    }

    /**
     * Actualizar el recurso especificado en el almacenamiento.
     */
    public function update(UpdateCategoriaRequest $request, Categoria $categoria)
    {
        Caracteristica::where('id', $categoria->caracteristica->id)
            ->update($request->validated());

        return redirect()->route('categorias.index')->with('success', 'Categoria Editada');
    }

    /**
     * Eliminar el recurso especificado del almacenamiento.
     */
    public function destroy(string $id)
    {
        $message = '';
        $categoria = Categoria::find($id);
        if ($categoria->caracteristica->estado == 1) {
            Caracteristica::where('id', $categoria->caracteristica->id)
                ->update([
                    'estado' => 0
                ]);
            $message = 'Categoria Eliminada';
        } else {
            Caracteristica::where('id', $categoria->caracteristica->id)
                ->update([
                    'estado' => 1
                ]);
            $message = 'Categoria Restaurada';
        }



        return redirect()->route('categorias.index')->with('success', $message);
    }
    public function messages()
    {
        return [
            'email.required' => 'El campo correo es obligatorio.',
            'password.min' => 'La contraseña debe tener al menos :min caracteres.',
        ];
    }
}
