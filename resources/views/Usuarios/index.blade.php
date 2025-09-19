@extends('layouts.app')
@section('page-title', 'Usuarios')
@section('content')

    <h1>Usuarios</h1>
    <a href="{{ route('Usuarios.create') }}" class="btn btn-primary">Crear usuario</a>
    
    <table class="table mt-3">
        <thead>
            <tr>
                <td>Id</td>
                <td>Nombre</td>
                <td>Email</td>
                <td>Fecha de registro</td>
                <td>Pais</td>
                <td>Tipo de suscripcion</td>
                <td>Opciones</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($usuarios as $usuario)
            <tr>
                <td>{{ $usuario->id }}</td>
                <td>{{ $usuario->nombre }}</td>
                <td>{{ $usuario->email }}</td>
                <td>{{ $usuario->fecha_registro}}</td>
                <td>{{ $usuario->pais }}</td>
                <td>{{ $usuario->suscripcion_tipo }}</td>
                <td class="d-flex gap-2">
                    
                    <a href="{{ route('Usuarios.edit',$usuario->id) }}" class="btn btn-success">Editar</a>

                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalEliminar{{ $usuario->id }}">
                        Eliminar
                    </button>                    
                </td>
            </tr>

            <div class="modal fade" id="modalEliminar{{ $usuario->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
            
                        <div class="modal-header">
                            <h5 class="modal-title">Confirmar</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
            
                        <div class="modal-body">
                            ¿Seguro que quieres eliminar el usuario?
                        </div>
            
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            
                            <form action="{{ route('Usuarios.destroy', $usuario->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger">Sí, eliminar</button>
                            </form>
                        </div>
            
                    </div>
                </div>
            </div>

            @endforeach
        </tbody>
    </table>

    <a href="{{ route('welcome') }}" class="btn btn-info">Volver</a>

    {{-- Toast de confirmación --}}
    @if (session('success'))
        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1055">
            <div id="successToast" class="toast align-items-center text-bg-success border-0 show" role="alert">
                <div class="d-flex">
                    <div class="toast-body">
                        {{ session('success') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                var toastEl = document.getElementById('successToast');
                var toast = new bootstrap.Toast(toastEl);
                toast.show();
            });
        </script>
    @endif

@endsection
