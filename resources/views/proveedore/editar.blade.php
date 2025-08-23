@extends('template')

@section('title', 'Editar proveedor')

@push('css')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
@endpush
@section('content')
    <div class="container-fluid px-4">
        <img class="rounded float-end" src="{{ asset('assets/img/user-update.png') }}" width="100" height="100" />
        <h1 class="mt-4 text-center">Editar Distribuidor</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item "><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item "><a href="{{ route('proveedores.index') }}">Distribuidores</a></li>
            <li class="breadcrumb-item active">Editar Distribuidor</li>
        </ol>
        <div class="container border border-3 border-primary rounded p-4 mt-3">
            <form action="{{ route('proveedores.update',['proveedore'=>$proveedore]) }}" method="POST">
                @method('PATCH')
                @csrf
                <div class="row g-3">
                    <div class="col-md-9">
                        <label for="tipo_persona" class="form-label">Tipo de Distribuidor:
                            <span class="fw-bold">{{ strtoupper($proveedore->persona->tipo_persona) }}</span></label>
                    </div>
                    <!------Razon social------>
                    <div class="col-md-6 mb-2" id="box-razon-social">
                        @if ($proveedore->persona->tipo_persona == 'natural')
                            <label id="label-natural" for="razon_social" class="form-label">Nombres y Apellidos</label>
                        @else
                            <label id="label-juridica" for="razon_social" class="form-label">Nombre de la Empresa</label>
                        @endif
                        <input type="text" name="razon_social" id="razon_social" class="form-control"
                            value="{{ old('razon_social', $proveedore->persona->razon_social) }}">
                        @error('razon_social')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>

                    <!------direccion------>
                    <div class="col-md-12 mb-2">
                        <label id="direccion" class="form-label">Direccion</label>
                        <input type="text" name="direccion" id="direccion" class="form-control"
                            value="{{ old('direccion', $proveedore->persona->direccion) }}">
                        @error('direccion')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>

                    <!------documento------>
                    <div class="col-md-6 mb-2">
                        <label for="documento_id" class="form-label">Tipo de Documento</label>
                        <select data-size="4" name="documento_id" id="documento_id" class="form-select">
                            @foreach ($documentos as $item)
                                @if ($proveedore->persona->documento_id == $item->id)
                                    <option selected
                                        value="{{ $item->id }}"{{ old('documento_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->tipo_documento }}</option>
                                @else
                                    <option
                                        value="{{ $item->id }}"{{ old('documento_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->tipo_documento }}</option>
                                @endif
                            @endforeach
                        </select>
                        @error('documento_id')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-2">
                        <label for="numero_documento" class="form-label">Numero de Documento</label>
                        <input type="text" name="numero_documento" id="numero_documento" class="form-control"
                            value="{{ old('numero_documento', $proveedore->persona->numero_documento) }}">
                        @error('numero_documento')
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
                        <span>Modificar Distribuidor</span>
                    </button>
                    <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">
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
