<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use DragonCode\Support\Facades\Helpers\Arr;
use Exception;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class userController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        return view('user.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        return view('user.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        try {
            DB::beginTransaction();

            // Encriptar contraseña
            $fieldHash = Hash::make($request->password);

            // Modificar el valor de password en nuestro request
            $request->merge(['password' => $fieldHash]);

            // Crear el usuario
            $user = User::create($request->all());

            // Asignar su rol
            $user->assignRole($request->role);

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            dd($e->getMessage(), $e->getTraceAsString());
        }

        return redirect()->route('users.index')->with('success', 'Usuario Registrado');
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
    public function edit(User $user)
    {
        $roles = ROle::all();
        return view('user.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        try {
            DB::beginTransaction();

            // Traemos solo lo validado (evita datos basura)
            $data = $request->validated();

            // Si no vino password, lo sacamos
            if (empty($data['password'])) {
                unset($data['password']);
            } else {
                // Encriptar contraseña
                $data['password'] = Hash::make($data['password']);
            }

            // Actualizar datos
            $user->update($data);

            // Actualizar rol
            $user->syncRoles([$request->role]);

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            dd($e->getMessage(), $e->getTraceAsString());
        }

        return redirect()->route('users.index')->with('success', 'Usuario Editado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user =User::find($id);

        //Elominar rol
        $rolUser =$user->getRoleNames()->first();
        $user->removeRole($rolUser);

        //Eliminar usurio
        $user->delete();


        return redirect()->route('users.index')->with('success', 'Usuario Eliminado');
    }
}
