@extends('template')

@section('title', 'roles')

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
        <img class="rounded float-end" src="{{ asset('assets/img/roles.png') }}" width="100" height="100" />
        <h1 class="mt-4 text-center">Roles</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item active">Roles</li>
        </ol>

        <div class="mb-4">
            <a href="{{ route('roles.create') }}">
                <button type="submit" class="btn btn-primary">
                    <span class="icon-wrapper">
                        <i class="fa-solid fa-plus"></i>
                    </span>
                    <span>Añadir nuevo Rol</span>
                </button>
            </a>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Tabla Roles
            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="table table-dark table-striped">
                    <thead>
                        <tr>
                            <th>Rol</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($roles as $item)
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td>
                                    <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                        <form action="{{ route('roles.edit', ['role' => $item]) }}" method="GET">
                                            <button type="submit" class="btn btn-warning">
                                                <span class="icon-wrapper">
                                                    <i class="fa-solid fa-pen"></i>
                                                </span>
                                                <span>Editar</span>
                                            </button>
                                        </form>
                                        <button class="btn btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#confirmModal-{{ $item->id }}">
                                            <span class="icon-wrapper">
                                                <i class="fa-solid fa-trash"></i>
                                            </span>
                                            <span>Eliminar</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <!-- Modal -->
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
                                        <div class="modal-body">¿Seguro quieres eliminar este Rol <strong>{{ $item->name }}</strong>?</div>
                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">
                                                <span class="icon-wrapper">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </span>
                                                <span>Cerrar</span>
                                                <form action="{{route('roles.destroy',['role'=>$item->id])}}" method="POST">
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
