@extends('template')

@section('title', 'categorias')

@push('css')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
@endpush

@section('content')
    @if (session('success'))
        <script>

            let message ="{{session('success')}}";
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
        <img class="rounded float-end" src="{{ asset('assets/img/categorias.png') }}" width="100" height="100" />
        <h1 class="mt-4 text-center">Categorías</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item active">Categorías</li>
        </ol>

        <div class="mb-4">
            <a href="{{ route('categorias.create') }}">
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
                Tabla Categorías
            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="table table-dark table-striped">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categorias as $categoria)
                            <tr>
                                <td>{{ $categoria->caracteristica->nombre }}</td>
                                <td>{{ $categoria->caracteristica->descripcion }}</td>
                                <td>
                                    @if ($categoria->caracteristica->estado == 1)
                                        <span class="fw-bolder p-1 rounded bg-success text-center rounded mx-auto d-block">
                                            Activo</span>
                                    @else
                                        <span class="fw-bolder p-1 rounded bg-danger text-center rounded mx-auto d-block">
                                            Eliminado</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                        <form action="{{ route('categorias.edit', ['categoria' => $categoria]) }}"
                                            method="GET">
                                            <button type="submit" class="btn btn-warning">
                                                <span class="icon-wrapper">
                                                    <i class="fa-solid fa-pen"></i>
                                                </span>
                                                <span>Editar</span>
                                            </button>
                                        </form>
                                        @if ($categoria->caracteristica->estado == 1)
                                            <button class="btn btn-danger" data-bs-toggle="modal"
                                                data-bs-target="#confirmModal-{{ $categoria->id }}">
                                                <span class="icon-wrapper">
                                                    <i class="fa-solid fa-trash"></i>
                                                </span>
                                                <span>Eliminar</span>
                                            </button>
                                        @else
                                            <button class="btn btn-info" data-bs-toggle="modal"
                                                data-bs-target="#confirmModal-{{ $categoria->id }}">
                                                <span class="icon-wrapper">
                                                    <i class="fa-solid fa-rotate-left"></i>
                                                </span>
                                                <span>Restaurar</span>
                                            </button>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                            <!-- Modal -->
                            <div class="modal fade" id="confirmModal-{{ $categoria->id }}" tabindex="-1"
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
                                            {{$categoria->caracteristica->estado==1? '¿Seguro quieres eliminar esta categoría?'
                                            : '¿Seguro quieres restaurar esta categoría?'}}
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">
                                                <span class="icon-wrapper">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </span>
                                                <span>Cerrar</span>
                                                <form
                                                    action="{{ route('categorias.destroy', ['categoria' => $categoria->id]) }}"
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
