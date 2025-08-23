@extends('template')

@section('title', 'Editar Presentacion')

@push('css')
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Editar Formato del Producto</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item "><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item "><a href="{{ route('presentaciones.index') }}">Presentacion</a></li>
            <li class="breadcrumb-item active">Editar Formato</li>
        </ol>
        <div class="container border border-3 border-primary rounded p-4 mt-3">
            <form action="{{ route('presentaciones.update', ['presentacione' => $presentacione]) }}" method="POST">
                @method('PATCH')
                @csrf
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" name="nombre" id="nombre" class="form-control"
                        value="{{ old('nombre', $presentacione->caracteristica->nombre) }}">
                    @error('nombre')
                        <small class="text-danger">{{ '*' . $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripcion</label>
                    <textarea class="form-control" name="descripcion" id="descripcion" rows="3">{{ old('descripcion', $presentacione->caracteristica->descripcion) }}</textarea>
                    @error('descripcion')
                        <small class="text-danger">{{ '*' . $message }}</small>
                    @enderror
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-primary">
                        <span class="icon-wrapper">
                            <i class="fa-solid fa-pen"></i>
                        </span>
                        <span>Actualizar</span>
                    </button>
                    <a href="{{ route('presentaciones.index') }}" class="btn btn-secondary">
                        <span class="icon-wrapper">
                            <i class="fa-solid fa-xmark"></i>
                        </span>
                        <span>Cancelar</span>
                    </a>
                </div>
            </form>

        </div>
    </div>
@endsection

@push('js')
@endpush
