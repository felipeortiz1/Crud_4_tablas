@extends('layouts.app')
@section('page-title', 'Contenido')
@section('content')

<div class="container">
    <h1 class="mb-3">Lista de Contenidos</h1>

    <a href="{{ route('Contenido.create') }}" class="btn btn-primary mb-3">Crear Contenido</a>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Tipo</th>
                <th>Género</th>
                <th>Año lanzamiento</th>
                <th>Duración (min)</th>
                <th>Clasificación</th>
                <th>Fecha agregado</th>
                <th>Opciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($contenidos as $contenido)
                <tr>
                    <td>{{ $contenido->id }}</td>
                    <td>{{ $contenido->titulo }}</td>
                    <td>{{ ucfirst($contenido->tipo) }}</td>
                    <td>{{ $contenido->genero }}</td>
                    <td>{{ $contenido->año_lanzamiento }}</td>
                    <td>{{ $contenido->duracion_minutos }}</td>
                    <td>
                        {{ $contenido->clasificacion ? $contenido->clasificacion->clasificacion : 'Sin clasificación' }}
                    </td>
                    <td>{{ $contenido->fecha_agregado }}</td>
                    <td class="d-flex gap-2">
                        <a href="{{ route('Contenido.edit', $contenido->id) }}" class="btn btn-success btn-sm">Editar</a>

                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalEliminar{{ $contenido->id }}">
                            Eliminar
                        </button>
                    </td>
                </tr>

                <div class="modal fade" id="modalEliminar{{ $contenido->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
            
                            <div class="modal-header">
                                <h5 class="modal-title">Confirmar</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
            
                            <div class="modal-body">
                                ¿Seguro que quieres eliminar la visualización?
                            </div>
            
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                
                                <form action="{{ route('Contenido.destroy', $contenido->id) }}" method="POST">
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
</div>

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
