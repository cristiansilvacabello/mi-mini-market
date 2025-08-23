@extends('template')

@section('title', 'Editar Rol')

@push('css')
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Editar Rol</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item "><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item "><a href="{{ route('roles.index') }}">Roles</a></li>
            <li class="breadcrumb-item active">Editar Rol</li>
        </ol>
        <div class="container border border-3 border-primary rounded p-4 mt-3">
            <form action="{{ route('roles.update', ['role' => $role]) }}" method="POST">
                @method('PATCH')
                @csrf
                <div class="row g-3">
                    <!------Nombre del Rol------>
                    <div class="row mb-4 mt-4">
                        <label id="name" class="col-sm-2 col-form-label"><strong>Nombre del Rol</strong></label>
                        <div class="col-sm-4">
                            <input type="text" name="name" id="name" class="form-control"
                                value="{{ old('name', $role->name) }}">
                        </div>
                        <div class="col-sm-6">
                            @error('name')
                                <small class="text-danger">{{ '*' . $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <!------Permisos------>
                    <div class="col-12 mb-4">
                        <label for="" class="form-label"><strong>Permisos para el Rol</strong></label>
                        <div class="row mb-4 mt-4">
                            @foreach ($permisos as $item)
                                <div class="col-6 col-md-3 mb-3"> {{-- 4 columnas por fila en escritorio --}}
                                    <div class="form-check">
                                        <input type="checkbox" name="permission[]" id="perm_{{ $item->id }}"
                                            class="form-check-input" value="{{ $item->name }}"
                                            {{ in_array($item->id, $role->permissions->pluck('id')->toArray()) ? 'checked' : '' }}>
                                        <label for="perm_{{ $item->id }}"
                                            class="form-check-label">{{ $item->name }}</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @error('permission')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>
                    <br>
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">
                            <span class="icon-wrapper">
                                <i class="fa-solid fa-pen"></i>
                            </span>
                            <span>Actualizar</span>
                        </button>
                        <a href="{{ route('roles.index') }}" class="btn btn-secondary">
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
@endpush
