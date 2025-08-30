@extends('template')

@section('title', 'Crear Distribuidores')

@push('css')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <style>
        #box-razon-social {
            display: none;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid px-4">
        <img class="rounded float-end" src="{{ asset('assets/img/crear-cliente.png') }}" width="100" height="100" />
        <h1 class="mt-4 text-center">Crear Distribuidor</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item "><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item "><a href="{{ route('proveedores.index') }}">Distribuidores</a></li>
            <li class="breadcrumb-item active">Crear Distribuidor</li>
        </ol>
        {{$errors}}
        <div class="container border border-3 border-primary rounded p-4 mt-3">
            <form action="{{ route('proveedores.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="tipo_persona" class="form-label">Tipo de Distribuidor</label>
                        <select data-size="4" name="tipo_persona" id="tipo_persona" class="form-select">
                            <option value=""selected disabled>Seleccione Tipo de Distribuidor</option>
                            <option value="natural" {{ old('tipo_persona') == 'natural' ? 'selected' : '' }}>Persona Natural
                            </option>
                            <option value="juridica"{{ old('tipo_persona') == 'juridica' ? 'selected' : '' }}>Persona
                                Juridica
                            </option>
                        </select>
                        @error('tipo_persona')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>
                    <!------Razon social------>
                    <div class="col-md-9 mb-2" id="box-razon-social">
                        <label id="label-natural" for="razon_social" class="form-label">Nombres y Apellidos</label>
                        <label id="label-juridica" for="razon_social" class="form-label">Nombre de la Empresa</label>

                        <input type="text" name="razon_social" id="razon_social" class="form-control"
                            value="{{ old('razon_social') }}">
                        @error('razon_social')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>

                    <!------direccion------>
                    <div class="col-md-12 mb-2">
                        <label id="direccion" class="form-label">Direccion</label>
                        <input type="text" name="direccion" id="direccion" class="form-control"
                            value="{{ old('direccion') }}">
                        @error('direccion')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>

                    <!------documento------>
                    <div class="col-md-6 mb-2">
                        <label for="documento_id" class="form-label">Tipo de Documento</label>
                        <select data-size="4" name="documento_id" id="documento_id" class="form-select">
                            <option value=""selected disabled>Seleccione Tipo de Documento</option>
                            @foreach ($documentos as $item)
                                <option value="{{ $item->id }}"{{ old('documento_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->tipo_documento }}</option>
                            @endforeach
                        </select>
                        @error('documento_id')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>
                     <div class="col-md-6 mb-2">
                        <label for="numero_documento" class="form-label">Numero de Documento</label>
                        <input type="text" name="numero_documento" id="numero_documento" class="form-control"
                            value="{{ old('numero_documento') }}">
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
                        <span>Agregar Proveedor</span>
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
    <script>
        $(document).ready(function() {
            $('#tipo_persona').on('change', function() {
                let selectValue = $(this).val();
                if (selectValue == 'natural') {
                    $('#label-juridica').hide();
                    $('#label-natural').show();
                } else {
                    $('#label-natural').hide();
                    $('#label-juridica').show();
                }
                $('#box-razon-social').show();
            });
        });
    </script>
@endpush
