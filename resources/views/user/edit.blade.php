@extends('template')

@section('title', 'Editar usuario')

@push('css')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <img class="rounded float-end" src="{{ asset('assets/img/user-update.png') }}" width="100" height="100" />
        <h1 class="mt-4 text-center">Editar Usuario</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item "><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item "><a href="{{ route('users.index') }}">Usuarios</a></li>
            <li class="breadcrumb-item active">Editar Usuario</li>
        </ol>

        <div class="container border border-3 border-primary rounded p-4 mt-3">
            <form action="{{ route('users.update', ['user' => $user]) }}" method="POST">
                @method('PATCH')
                @csrf
                <div class="row g-3">
                    <div class="row mb-4 mt-4">
                        <!-- Nombre del usuario -->
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nombre Usuario</label>
                            <input type="text" name="name" id="name" class="form-control"
                                placeholder="Escriba un solo nombre!!" value="{{ old('name', $user->name) }}">
                            @error('name')
                                <small class="text-danger">{{ '*' . $message }}</small>
                            @enderror
                        </div>

                        <!-- Email del usuario -->
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email del Usuario</label>
                            <input type="email" name="email" id="email" class="form-control"
                                placeholder="Dirección de correo electrónico" value="{{ old('email', $user->email) }}">
                            @error('email')
                                <small class="text-danger">{{ '*' . $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-4 mt-2">
                        <!-- Contraseña -->
                        <div class="col-md-6">
                            <label for="password" class="form-label">Contraseña</label>
                            <div class="input-group">
                                <input type="password" name="password" id="password" class="form-control"
                                    placeholder="Contraseña segura. Debe incluir números!!" value="{{ old('password') }}">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <small class="text-danger">{{ '*' . $message }}</small>
                            @enderror
                        </div>

                        <!-- Repita Contraseña -->
                        <div class="col-md-6">
                            <label for="password_confirm" class="form-label">Repita su Contraseña</label>
                            <div class="input-group">
                                <input type="password" name="password_confirm" id="password_confirm" class="form-control"
                                    placeholder="Repita su Contraseña" value="{{ old('password_confirm') }}">
                                <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirm">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('password_confirm')
                                <small class="text-danger">{{ '*' . $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-4 mt-2">
                        <!-- Asignar un rol -->
                        <div class="col-md-6">
                            <label for="role" class="form-label">Selecciona un Rol</label>
                            <select name="role" id="role" class="form-select">
                                @foreach ($roles as $item)
                                    @if (in_array($item->name, $user->roles->pluck('name')->toArray()))
                                        <option selected value="{{ $item->name }}" @selected(old('role') == $item->name)>
                                            {{ $item->name }}
                                        </option>
                                    @else
                                        <option value="{{ $item->name }}" @selected(old('role') == $item->name)>
                                            {{ $item->name }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            @error('role')
                                <small class="text-danger">{{ '*' . $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <br>
                    <div class="text-center">
                        <button type="submit" class="btn btn-outline-primary">
                            <span class="icon-wrapper">
                                <i class="fa-solid fa-plus"></i>
                            </span>
                            <span>Actualizar Usuario</span>
                        </button>
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">
                            <span class="icon-wrapper">
                                <i class="fa-solid fa-xmark"></i>
                            </span>
                            <span>Cancelar</span>
                        </a>
                    </div>
                </div>
            </form>

        </div>

    </div>

@endsection

@push('js')
    {{-- Script para mostrar/ocultar contraseña --}}
    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            const input = document.getElementById('password');
            const icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });

        document.getElementById('togglePasswordConfirm').addEventListener('click', function() {
            const input = document.getElementById('password_confirm');
            const icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });
    </script>
@endpush
