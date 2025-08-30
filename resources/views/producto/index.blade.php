@extends('template')

@section('title', 'Productos')

@push('css')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endpush

@section('content')

    @if (session('success'))
        <script>
            let message = "{{ session('success') }}";
            const Toast = Swal.mixin({
                toast: true,
                position: "top-end",
                showConfirmButton: false,
                timer: 1500,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });
            Toast.fire({
                icon: "success",
                title: message
            });
        </script>
    @endif
    <div class="container-fluid px-4">
        <img class="rounded float-end" src="{{ asset('assets/img/productos.png') }}" width="100" height="100" />
        <h1 class="mt-4 text-center">Productos</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item active">Producto</li>
        </ol>

        <div class="mb-4">
            <a href="{{ route('productos.create') }}">
                <button type="submit" class="btn btn-primary">
                    <span class="icon-wrapper">
                        <i class="fa-solid fa-plus"></i>
                    </span>
                    <span>Añadir nuevo registro</span>
                </button>
            </a>
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Tabla Productos
            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="table table-dark table-striped">
                    <thead>
                        <tr>
                            <th>Codigo</th>
                            <th>Nombre</th>
                            <!-- <th>Descripción</th>-->
                            <th>Marca</th>
                            <th>presentaciones</th>
                            <th>Categorias</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                        @foreach ($productos as $item)
                            <tr>
                                <td>{{ $item->codigo }}</td>
                                <td>{{ $item->nombre }}</td>
                                <!-- <td>{{ $item->descripcion }}</td>-->
                                <td>{{ $item->marca->caracteristica->nombre }}</td>
                                <td>{{ $item->presentacion->caracteristica->nombre }}</td>
                                <td>
                                    @foreach ($item->categorias as $category)
                                        <div class="container">
                                            <div class="row">
                                                <span
                                                    class="m-1 rounded-pill p-1 bg-secondary text-center">{{ $category->caracteristica->nombre }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </td>
                                <td>
                                    @if ($item->estado == 1)
                                        <span class="m-1 rounded-pill p-1 bg-success text-center mx-auto d-block">
                                            Activo</span>
                                    @else
                                        <span class="m-1 rounded-pill p-1 bg-danger text-center mx-auto d-block">
                                            Eliminado</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                        <form action="{{ route('productos.edit', ['producto' => $item]) }}" method="GET">
                                            <button type="submit" class="btn btn-warning">
                                                <span class="icon-wrapper">
                                                    <i class="fa-solid fa-pen"></i>
                                                </span>
                                                <span>Editar</span>
                                            </button>
                                        </form>
                                        <button class="btn btn-info" data-bs-toggle="modal" data-bs-toggle="modal"
                                            data-bs-target="#verModal-{{ $item->id }}">
                                            <span class="icon-wrapper">
                                                <i class="fa-solid fa-eye"></i>
                                            </span>
                                            <span>Ver</span>
                                        </button>
                                        @if ($item->estado == 1)
                                            <button class="btn btn-danger" data-bs-toggle="modal"data-bs-toggle="modal"
                                                data-bs-target="#confirmModal-{{ $item->id }}">
                                                <span class="icon-wrapper">
                                                    <i class="fa-solid fa-trash"></i>
                                                </span>
                                                <span>Eliminar</span>
                                            </button>
                                        @else
                                            <button class="btn btn-success" data-bs-toggle="modal"
                                                data-bs-target="#confirmModal-{{ $item->id }}">
                                                <span class="icon-wrapper">
                                                    <i class="fa-solid fa-rotate-left"></i>
                                                </span>
                                                <span>Restaurar</span>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            <!-- Modal VER-->
                            <div class="modal fade" id="verModal-{{ $item->id }}" tabindex="-1"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Detalles del Producto</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row mb-3">
                                                <label for=""> <span class="fw-bolder">Nombre :</span>
                                                    {{ $item->nombre }}</label>
                                            </div>
                                            <div class="row mb-3">
                                                <label for=""> <span class="fw-bolder">Descripcion :</span>
                                                    {{ $item->descripcion }}</label>
                                            </div>
                                            <div class="row mb-3">
                                                <label for=""><span class="fw-bolder">Fecha de vencimiento :</span>
                                                    {{ $item->fecha_vencimiento == '' ? 'No tiene' : $item->fecha_vencimiento }}</label>
                                            </div>
                                            <div class="row mb-3">
                                                <Label><span class="fw-bolder">Stock :</span> {{ $item->stock }}</Label>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="fw-bolder">Imagen :</label>
                                                <div>
                                                    @if ($item->img_path != null)
                                                        <img src="{{ asset('img/productos/' . $item->img_path) }}"
                                                            alt="{{ $item->nombre }}" class="img-fluid img-thumbnail"
                                                            width="200" height="200"
                                                            style="object-fit: cover; border: 1px solid #ccc;">
                                                    @else
                                                        <img src="" alt="{{ $item->nombre }}">
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cerrar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Modal ELIMINAR-->
                            <div class="modal fade" id="confirmModal-{{ $item->id }}" tabindex="-1"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Mensaje de confirmación</h5>
                                            <button type="button" class="btn-close"
                                                data-bs-dismiss="modal"aria-label="Close">
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            {{ $item->estado == 1 ? '¿Seguro quieres eliminar este producto?' : '¿Seguro quieres restaurar este producto?' }}
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">
                                                <span class="icon-wrapper">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </span>
                                                <span>Cerrar</span>
                                                <form action="{{ route('productos.destroy', ['producto' => $item->id]) }}"
                                                    method="POST">
                                                    @method('DELETE')
                                                    @csrf
                                                    <button class="btn btn-danger" type="submit">
                                                        <span class="icon-wrapper">
                                                            <i class="fa-solid fa-trash"></i>
                                                        </span>
                                                        <span>Confirmar</span>
                                                    </button>
                                                </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" type="text/javascript"></script>
    <script src="{{ asset('js/datatables-simple-demo.js') }}"></script>
@endpush
