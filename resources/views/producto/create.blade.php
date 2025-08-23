@extends('template')

@section('title', 'Crear producto')

@push('css')
    <style>
        #descripcion {
            resize: none;
        }
    </style>
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
@endpush

@section('content')
    <div class="container-fluid px-4">
        <img class="rounded float-end" src="{{ asset('assets/img/crear-productos.png') }}" width="100" height="100" />
        <h1 class="mt-4 text-center">Crear Producto</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item "><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item "><a href="{{ route('productos.index') }}">Producto</a></li>
            <li class="breadcrumb-item active">Crear Producto</li>
        </ol>
        <div class="container border border-3 border-primary rounded p-4 mt-3">
            <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6 mb-2">
                        <label for="codigo" class="form-label">Codigo</label>
                        <input type="text" name="codigo" id="codigo" class="form-control"
                            value="{{ old('codigo', $nuevoCodigo) }}" readonly>
                        @error('codigo')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-2">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" name="nombre" id="nombre" class="form-control"
                            value="{{ old('nombre') }}">
                        @error('nombre')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-12 mb-2">
                        <label for="descripcion" class="form-label">Descripcion</label>
                        <textarea class="form-control" name="descripcion" id="descripcion" rows="3">{{ old('descripcion') }}</textarea>
                        @error('descripcion')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-2">
                        <label for="fecha_vencimiento" class="form-label">fecha de Vencimiento</label>
                        <input type="date" name="fecha_vencimiento" id="fecha_vencimiento" class="form-control"
                            value="{{ old('fecha_vencimiento') }}">
                        @error('fecha_vencimiento')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-2">
                        <label for="img_path" class="form-label">Imagen</label>
                        <input type="file" name="img_path" id="img_path" class="form-control" accept="image/*" required>
                        @error('img_path')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-2">
                        <label for="marca_id" class="form-label">Marca</label>
                        <select data-size="4" data-live-search="true" title="Seleccione una Marca" name="marca_id"
                            id="marca_id" class="form-control selectpicker show-tick">
                            @foreach ($marcas as $item)
                                <option value="{{ $item->id }}" {{ old('marca_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->nombre }}</option>
                            @endforeach
                        </select>
                        @error('marca_id')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-2">
                        <label for="presentacione_id" class="form-label">Formato del Producto</label>
                        <select data-size="4" data-live-search="true" title="Seleccione un Formato del Producto"
                            name="presentacione_id" id="presentacione_id" class="form-control selectpicker show-tick">
                            @foreach ($presentaciones as $item)
                                <option
                                    value="{{ $item->id }}"{{ old('presentacione_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->nombre }}</option>
                            @endforeach
                        </select>
                        @error('presentacione_id')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-2">
                        <label for="categorias" class="form-label">Categorias</label>
                        <select data-size="4" data-live-search="true" title="Seleccione una Categoria" name="categorias[]"
                            id="categorias" class="form-control selectpicker show-tick" multiple>
                            @foreach ($categorias as $item)
                                <option value="{{ $item->id }}"
                                    {{ in_array($item->id, old('categorias', [])) ? 'selected' : '' }}>{{ $item->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('categorias')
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
                        <span>Agregar Producto</span>
                    </button>

                    <a href="{{ route('productos.index') }}" class="btn btn-secondary">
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
@endpush
