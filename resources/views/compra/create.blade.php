@extends('template')

@section('title', 'Crear compra')

@push('css')
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

@section('content')
    <div class="container-fluid px-4">
        <img class="rounded float-end" src="{{ asset('assets/img/crear-compra.png') }}" width="100" height="100" />
        <h1 class="mt-4 text-center">Crear Compra</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item "><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item "><a href="{{ route('compras.index') }}">Compras</a></li>
            <li class="breadcrumb-item active">Crear Compra</li>
        </ol>
    </div>
    <form action="{{ route('compras.store') }}" method="POST">
        @csrf

        <div class="container mt-4">
            <div class="row gy-4">
                <!---Compra Producto---->
                <div class="col-md-8">
                    <div class="text-white bg-primary p-1 text-center">
                        Detalles de la Compra
                    </div>
                    <div class="p-3 border border-3 border-primary">
                        <div class="row">
                            <!---Producto---->
                            <div class="col-md-12 mb-2">
                                <select data-size="4" name="producto_id" id="producto_id" title="Busca un Producto"
                                    class="form-control selectpicker show-tick" data-live-search="true">
                                    @foreach ($productos as $item)
                                        <option value="{{ $item->id }}">{{ $item->codigo . '   ' . $item->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <!---Cantidad---->
                            <div class="col-md-4 mb-2">
                                <label for="cantidad" class="form-label">Cantidad</label>
                                <input type="number" name="cantidad" id="cantidad" class="form-control">
                            </div>
                            <!---Precio Compra---->
                            <div class="col-md-4 mb-2">
                                <label for="precio_compra" class="form-label">Precio de Compra</label>
                                <input type="number" name="precio_compra" id="precio_compra" class="form-control"
                                    step="0.1">
                            </div>
                            <!---Precio Venta---->
                            <div class="col-md-4 mb-2">
                                <label for="precio_venta" class="form-label">Precio de Venta</label>
                                <input type="number" name="precio_venta" id="precio_venta" class="form-control"
                                    step="0.1">
                            </div>
                            <!---boton---->
                            <div class="col-md-12 mb-2 text-end">
                                <button id="btn_agregar" type="button" class="btn btn-primary">
                                    <span class="icon-wrapper">
                                        <i class="fa-solid fa-plus"></i>
                                    </span>
                                    <span>Agregar</span>
                                </button>
                            </div>
                            <!---Tabla para el detalle de la compra---->
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table id="tabla_detalle" class="table table-hover">
                                        <thead class="bg-primary  text-white">
                                            <tr>
                                                <th>#</th>
                                                <th>Poducto</th>
                                                <th>Cantidad</th>
                                                <th>Precio Compra</th>
                                                <th>Precio Venta</th>
                                                <th>SubTotal</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th></th>
                                                <th colspan="4">NETO</th>
                                                <th colspan="2"><span id="sumas">0</span></th>
                                            </tr>
                                            <tr>
                                                <th></th>
                                                <th colspan="4">IVA</th>
                                                <th colspan="2"><span id="iva">0</span></th>
                                            </tr>
                                            <tr>
                                                <th></th>
                                                <th colspan="4">TOTAL</th>
                                                <th colspan="2"><input type="hidden" name="total" value="0"
                                                        id="inputTotal"><span id="total">0</span></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <!--boton para cancelar compra-->
                            <div class="col-md-12 mb-2">
                                <button id="btncancelar" type="button" class="btn btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">
                                    <span class="icon-wrapper">
                                        <i class="fa-solid fa-ban"></i>
                                    </span>
                                    <span>Cancelar Compra</span>
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
                <!---Producto---->
                <div class="col-md-4">
                    <div class="text-white bg-success p-1 text-center">
                        Datos Generales
                    </div>
                    <div class="p-3 border border-3 border-success">
                        <div class="row">
                            <!---Proveedor---->
                            <div class="col-md-12 mb-2">
                                <label for="proveedore_id" class="form-label">Distribuidor</label>
                                <select data-size="2" name="proveedore_id" id="proveedore_id"
                                    title="Seleccione un Distribuidor" class="form-control selectpicker show-tick"
                                    data-live-search="true">
                                    @foreach ($proveedores as $item)
                                        <option value="{{ $item->id }}">{{ $item->persona->razon_social }}</option>
                                    @endforeach
                                </select>
                                @error('proveedore_id')
                                    <small class="text-danger">{{ '*' . $message }}</small>
                                @enderror
                            </div>
                            <!---Tipo de Comprobante---->
                            <div class="col-md-12 mb-2">
                                <label for="comprobante_id" class="form-label">Tipo de documento</label>
                                <select name="comprobante_id" id="comprobante_id" title="Seleccione Una"
                                    class="form-control selectpicker show-tick">
                                    @foreach ($comprobantes as $item)
                                        <option value="{{ $item->id }}" data-tipo="{{ $item->tipo_comprobante }}">
                                            {{ $item->tipo_comprobante }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('comprobante_id')
                                    <small class="text-danger">{{ '*' . $message }}</small>
                                @enderror
                            </div>
                            <!---Numero de Comprobante---->
                            <div class="col-md-12 mb-2">
                                <label for="numero_comprobante" class="form-label">Numero de Comprobante</label>
                                <input type="text" class="form-control border-success" id="numero_comprobante"
                                    name="numero_comprobante" readonly>

                                @error('numero_comprobante')
                                    <small class="text-danger">{{ '*' . $message }}</small>
                                @enderror
                            </div>
                            <!---impuesto---->
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Impuesto IVA (19%)</label>
                                <input readonly type="text" class="form-control border-success"
                                    id="impuesto_mostrado">
                                @error('impuesto')
                                    <small class="text-danger">{{ '*' . $message }}</small>
                                @enderror
                            </div>

                            <!-- Input oculto para enviar al backend -->
                            <input type="hidden" name="impuesto" id="impuesto">
                            <!---Fecha---->
                            <div class="col-md-6 mb-2">
                                <label for="Fecha" class="form-label">Fecha</label>
                                <input required readonly type="date" name="Fecha" id="Fecha"
                                    class="form-control border-success" value="{{ date('Y-m-d') }}">
                                <?php
                                use Carbon\Carbon;
                                $fecha_hora = Carbon::now()->toDateTimeString();
                                ?>
                                <input type="hidden" name="fecha_hora" value="{{ $fecha_hora }}">
                            </div>
                        </div>
                        <!---botones---->
                        <div class="text-center">
                            <button id="btnGuardar" type="submit" class="btn btn-success">
                                <span class="icon-wrapper">
                                    <i class="fa-solid fa-plus"></i>
                                </span>
                                <span>Guardar</span>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Modal Cancelar compra-->
                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Modal de Confirmacion</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                ¿Seguro quieres cancelar la compra?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                <button id="btnCancelarCompra" type="button" class="btn btn-danger"
                                    data-bs-dismiss="modal">Confirmar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
    <!---script para asignar valores correlativos desde la base de datos tomando el ultimo registro---->    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            fetch('/obtener-ultimo-numero')
                .then(response => response.json())
                .then(data => {
                    const nuevoNumero = data.numero;
                    document.getElementById('numero_comprobante').value = nuevoNumero;
                })
                .catch(error => {
                    console.error('Error al obtener el número de comprobante:', error);
                });
        });
    </script>
    <!---script para cuando se aprete el boton agregar se llene la tabla---->
    <script>
        $(document).ready(function() {
            $('#btn_agregar').click(function() {
                agregarProducto();
            });

            $('#btnCancelarCompra').click(function() {
                cancelarCompra();
            });

            desaparecerBotones();

            $('#impuesto').val((impuesto * 100) + ' %');
            $('#impuesto_mostrado').val((impuesto * 100) + ' %')
        });

        // Variables
        let cont = 0;
        let subtotal = [];
        let sumas = 0;
        let iva = 0;
        let total = 0;

        // Constantes
        const impuesto = 0.19;

        function formatearMoneda(valor) {
            return '$' + parseFloat(valor).toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }


        function cancelarCompra() {
            $('#tabla_detalle > tbody').empty();

            //Agregar una nueva fila a la tabla
            let fila = '<tr>' +
                '<th></th>' +
                '<th></th>' +
                '<th></th>' +
                '<th></th>' +
                '<th></th>' +
                '<th></th>' +
                '<th></th>' +
                '</tr>';
            $('#tabla_detalle').append(fila);

            //Reiniciar valores de las variables
            cont = 0;
            subtotal = [];
            sumas = 0;
            iva = 0;
            total = 0;

            //Mostrar los campos calculados
            $('#sumas').html(sumas);
            $('#iva').html(iva);
            $('#total').html(total);
            $('#impuesto').val((impuesto) + ' %');
            $('#impuesto_mostrado').val((impuesto * 100) + ' %');
            $('#inputTotal').val(total);

            //Por si se pasa
            limpiarCampos();
            desaparecerBotones();
        }

        function desaparecerBotones() {
            if (total == 0) {
                $('#btnGuardar').hide();
                $('#btncancelar').hide();
            } else {
                $('#btnGuardar').show();
                $('#btncancelar').show();
            }
        }

        function agregarProducto() {
            //optener los valores de los campos del formulario
            let idProducto = $('#producto_id').val();
            let nameProducto = ($('#producto_id option:selected').text()).split('   ')[1];
            let cantidad = $('#cantidad').val();
            let precioCompra = $('#precio_compra').val();
            let precioVenta = $('#precio_venta').val();

            //Validaciones
            //1. Para que los campor NO esten vacios
            if (idProducto && cantidad && precioCompra && precioVenta) {

                //2. Para que los valores ingresaods sean correctos
                if (parseInt(cantidad) > 0 && (cantidad % 1 == 0) && parseFloat(precioCompra) > 0 && parseFloat(
                        precioVenta) > 0) {

                    //3. Para que el precio de compra NO sea menor que el precio de venta
                    if (parseFloat(precioVenta) > parseFloat(precioCompra)) {
                        //calcular valores
                        subtotal[cont] = round(cantidad * precioCompra);
                        sumas += round(subtotal[cont]);
                        iva = round(sumas * impuesto);
                        total = round(sumas + iva);

                        let fila = '<tr id="fila' + cont + '">' +
                            '<th>' + (cont + 1) + '</th>' +
                            '<th><input type="hidden" name="arrayidproducto[]" value="' + idProducto + '">' + nameProducto +
                            '</th>' +
                            '<th><input type="hidden" name="arraycantidad[]" value="' + cantidad + '">' + cantidad +
                            '</th>' +
                            '<th><input type="hidden" name="arrayprecioCompra[]" value="' + precioCompra + '">' +
                            formatearMoneda(precioCompra) + '</th>' +
                            '<th><input type="hidden" name="arrayprecioVenta[]" value="' + precioVenta + '">' +
                            formatearMoneda(precioVenta) + '</th>' +
                            '<th>' + formatearMoneda(subtotal[cont]) + '</th>' +
                            '<th><button class="btn btn-danger" type="button" onClick="eliminarProducto (' + cont +
                            ')"><i class="fa-solid fa-trash "></i></button></th>' +
                            '</tr>';

                        //acciones despues de agregar a la fila    
                        $('#tabla_detalle').append(fila);
                        limpiarCampos();
                        cont++;
                        desaparecerBotones();

                        //mostrar los campos calculados
                        $('#sumas').html(formatearMoneda(sumas));
                        $('#iva').html(formatearMoneda(iva));
                        $('#total').html(formatearMoneda(total));
                        $('#impuesto').val(iva);
                        $('#impuesto_mostrado').val(iva);
                        $('#inputTotal').val(total);
                    } else {
                        showModal('Precio de compra Incorrecto');
                    }
                } else {
                    showModal('Valores Incorrectos');
                }

            } else {
                showModal('Te faltan Campos por LLenar');
            }



        }

        function eliminarProducto(indice) {
            //Calcular valores
            sumas -= round(subtotal[indice]);
            iva = round(sumas / 100 * impuesto);
            total = round(sumas + iva);

            //Eliminar la fila de la tabla
            $('#fila' + indice).remove();

            // Mostrar los campos calculados actualizados
            $('#sumas').html(formatearMoneda(sumas));
            $('#iva').html(formatearMoneda(iva));
            $('#total').html(formatearMoneda(total));
            $('#impuesto').val(iva);
            $('#impuesto_mostrado').val(iva);
            desaparecerBotones();

        }

        function limpiarCampos() {
            let select = $('#producto_id');
            select.selectpicker();
            select.selectpicker('val', '');
            $('#cantidad').val('');
            $('#precio_compra').val('');
            $('#precio_venta').val('');
            $('#impuesto').val((impuesto) + ' %');
            $('#inputTotal').val(total);
        }

        //para redondear los valores numericos y que no muestren tantos decimales
        function round(num, decimales = 2) {
            var signo = (num >= 0 ? 1 : -1);
            num = num * signo;
            if (decimales === 0) //con 0 decimales
                return signo * Math.round(num);
            // round(x * 10 ^ decimales)
            num = num.toString().split('e');
            num = Math.round(+(num[0] + 'e' + (num[1] ? (+num[1] + decimales) : decimales)));
            // x * 10 ^ (-decimales)
            num = num.toString().split('e');
            return signo * (num[0] + 'e' + (num[1] ? (+num[1] - decimales) : -decimales));
        }

        //muestra el mensaje de eoor para validaciones
        function showModal(message, icon = 'error') {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })
            Toast.fire({
                icon: icon,
                title: message
            })
        }
    </script>
@endpush
