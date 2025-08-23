@extends('template')
@section('title', 'Ver venta')

@push('css')
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

@section('content')

    <div class="container-fluid px-4">
        <img class="rounded float-end" src="{{ asset('assets/img/ver-compra.png') }}" width="100" height="100" />
        <h1 class="mt-4 text-center">Ver Venta</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item "><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item "><a href="{{ route('ventas.index') }}">Ventas</a></li>
            <li class="breadcrumb-item active">Ver Venta</li>
        </ol>

        <div class="container border border-3 border-primary rounded p-4 mt-3">

            <!---Tipo de Documento-->
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3">
                        <samp class="input-group-text"><i class="fa-solid fa-file"></i></samp>
                        <input disabled type="text" class="form-control" value="Tipo de Documento">
                    </div>
                </div>
                <div class="col-sm-8">
                    <input disabled type="text" class="form-control" value="{{ $venta->comprobante->tipo_comprobante }}">
                </div>
            </div>

            <!---Numero de Documento-->
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3">
                        <samp class="input-group-text"><i class="fa-solid fa-hashtag"></i></samp>
                        <input disabled type="text" class="form-control" value="Numero de Documento">
                    </div>
                </div>
                <div class="col-sm-8">
                    <input disabled type="text" class="form-control" value="{{ $venta->numero_comprobante_venta }}">
                </div>
            </div>

            <!---Cliente-->
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3">
                        <samp class="input-group-text"><i class="fa-solid fa-user-tie"></i></samp>
                        <input disabled type="text" class="form-control" value="Cliente">
                    </div>
                </div>
                <div class="col-sm-8">
                    <input disabled type="text" class="form-control"
                        value="{{ $venta->cliente->persona->razon_social }}">
                </div>
            </div>
            <!---Usuario-->
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3">
                        <samp class="input-group-text"><i class="fa-solid fa-user"></i></samp>
                        <input disabled type="text" class="form-control" value="Vendedor">
                    </div>
                </div>
                <div class="col-sm-8">
                    <input disabled type="text" class="form-control" value="{{ $venta->user->name }}">
                </div>
            </div>

            <!---fecha-->
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3">
                        <samp class="input-group-text"><i class="fa-solid fa-calendar"></i></samp>
                        <input disabled type="text" class="form-control" value="Fecha">
                    </div>
                </div>
                <div class="col-sm-8">
                    <input disabled type="text" class="form-control"
                        value="{{ \Carbon\Carbon::parse($venta->fecha_hora)->format('d-m-y') }}">
                </div>
            </div>

            <!---Hora-->
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3">
                        <samp class="input-group-text"><i class="fa-solid fa-clock"></i></samp>
                        <input disabled type="text" class="form-control" value="Hora">
                    </div>
                </div>
                <div class="col-sm-8">
                    <input disabled type="text" class="form-control"
                        value="{{ \Carbon\Carbon::parse($venta->fecha_hora)->format('H:i') }}">
                </div>
            </div>

            <!---Impuesto-->
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3">
                        <samp class="input-group-text"><i class="fa-solid fa-percent"></i></samp>
                        <input disabled type="text" class="form-control" value="IVA">
                    </div>
                </div>
                <div class="col-sm-8">
                    <input disabled type="text" class="form-control"
                        value="$ {{ number_format((float) $venta->impuesto, 0, ',', '.') }}">

                </div>
            </div>

            <!---Tabla-->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Tabla de detalle de la venta
                </div>
                <div class="card-body table-responsive">
                    <table id="datatablesSimple" class="table table-dark table-striped">
                        <thead>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio de Venta</th>
                            <th>Descuento</th>
                            <th>Subtotal</th>
                        </thead>
                        <tbody>
                            @foreach ($venta->productos as $item)
                                <tr>
                                    <td>
                                        {{ $item->nombre }}
                                    </td>
                                    <td>
                                        {{ number_format($item->pivot->cantidad, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        $ {{ number_format($item->pivot->precio_venta, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        $ {{ number_format($item->pivot->descuento, 0, ',', '.') }}
                                    </td>
                                    <td class="td-subtotal">
                                        $
                                        {{ number_format(($item->pivot->cantidad * $item->pivot->precio_venta) - ($item->pivot->descuento), 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5"></th>
                            </tr>
                            <tr>
                                <th colspan="4">Neto</th>
                                <th id="th-neto"></th>
                            </tr>
                            <tr>
                                <th colspan="4">IVA</th>
                                <th id="th-iva"></th>
                            </tr>
                            <tr>
                                <th colspan="4">Total</th>
                                <th id="th-total"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection


@push('js')
    <script>
        //variabes
        let filasSubtotal = document.getElementsByClassName('td-subtotal');
        let cont = 0;

        $(document).ready(function() {
            calcularValores();
        });

        function calcularValores() {
            let cont = 0;

            for (let i = 0; i < filasSubtotal.length; i++) {
                let texto = filasSubtotal[i].innerText; // Ej: "$ 12.345"
                let limpio = texto.replace(/[^\d]/g, ''); // Elimina $ y puntos
                cont += parseFloat(limpio);
            }

            // Mostrar el valor con separador de miles y símbolo $
            $('#th-neto').html('$ ' + cont.toLocaleString('es-CL'));

            // Cálculo de IVA y total (19% por ejemplo)
            const iva = Math.round(cont * 0.19);
            const total = cont + iva;

            $('#th-iva').html('$ ' + iva.toLocaleString('es-CL'));
            $('#th-total').html('$ ' + total.toLocaleString('es-CL'));
        }
    </script>
@endpush
z
