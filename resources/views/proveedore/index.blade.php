@extends('template')

@section('title', 'proveedores')

@push('css')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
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
        <img class="rounded float-end" src="{{ asset('assets/img/proveedores.png') }}" width="100" height="100" />
        <h1 class="mt-4 text-center">Distribuidores</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item active">Distribuidores</li>
        </ol>

        <div class="mb-4">
            <a href="{{ route('proveedores.create') }}">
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
                Tabla Distribuidores
            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="table table-dark table-striped">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Dirección</th>
                            <th>Documento</th>
                            <th>Tipo de Persona</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($proveedores as $item)
                            <tr>
                                <td>{{ $item->persona->razon_social }}</td>
                                <td>{{ $item->persona->direccion }}</td>
                                <td>
                                    <p class="fw-normal mb-1">{{ $item->persona->documento->tipo_documento }}</p>
                                    <p class="tex-muted mb-0">{{ $item->persona->numero_documento }}</p>
                                </td>
                                <td>{{ $item->persona->tipo_persona }}</td>
                                <td>
                                    @if ($item->persona->estado == 1)
                                        <span class="fw-bolder p-1 rounded bg-success text-center rounded mx-auto d-block">
                                            Activo</span>
                                    @else
                                        <span class="fw-bolder p-1 rounded bg-danger text-center rounded mx-auto d-block">
                                            Eliminado</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                        <form action="{{ route('proveedores.edit', ['proveedore' => $item]) }}" method="GET">
                                            <button type="submit" class="btn btn-warning">
                                                <span class="icon-wrapper">
                                                    <i class="fa-solid fa-pen"></i>
                                                </span>
                                                <span>Editar</span>
                                            </button>
                                        </form>
                                        @if ($item->persona->estado == 1)
                                            <button class="btn btn-danger" data-bs-toggle="modal"
                                                data-bs-target="#confirmModal-{{$item->id}}">
                                                <span class="icon-wrapper">
                                                    <i class="fa-solid fa-trash"></i>
                                                </span>
                                                <span>Eliminar</span>
                                            </button>
                                        @else
                                            <button class="btn btn-info" data-bs-toggle="modal"
                                                data-bs-target="#confirmModal-{{$item->id}}">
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
                            <div class="modal fade" id="confirmModal-{{$item->id}}" tabindex="-1" aria-labelledby="exampleModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Mensaje de confirmación</h5>
                                            <button type="button" class="btn-close"
                                                data-bs-dismiss="modal"aria-label="Close">
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            {{ $item->persona->estado == 1
                                                ? '¿Seguro quieres eliminar este Distribuidor?'
                                                : '¿Seguro quieres restaurar este Distribuidor?' }}
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">
                                                <span class="icon-wrapper">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </span>
                                                <span>Cerrar</span>
                                                <form action="{{route('proveedores.destroy',['proveedore'=>$item->persona->id])}}" method="POST">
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

