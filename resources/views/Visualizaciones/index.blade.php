@extends('layouts.app')
@section('page-title', 'Visualizaciones')
@section('content')

<div class="container">
    <h1>Visualizaciones</h1>
    <a href="{{ route('Visualizaciones.create') }}" class="btn btn-primary mb-3">Registrar visualización</a>

    @if(session('success'))
        <div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                
                    <div class="modal-header">
                        <h5 class="modal-title">Éxito</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    
                    <div class="modal-body">
                        {{ session('success') }}
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Aceptar</button>
                    </div>
                
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
            });
        </script>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Contenido</th>
                <th>Fecha</th>
                <th>Duración</th>
                <th>Minutos vistos</th>
                <th>Dispositivo</th>
                <th>Completado</th>
                <th>Calificación</th>
                <th>Progreso actual</th>
                <th>Opciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($visualizaciones as $visualizacion)
            <tr>
                <td>{{ $visualizacion->id }}</td>
                <td>{{ $visualizacion->usuario->nombre }} ({{ $visualizacion->usuario->email }})</td>
                <td>{{ $visualizacion->contenido->titulo }} ({{ ucfirst($visualizacion->contenido->tipo) }})</td>
                <td>{{ $visualizacion->fecha_visualizacion }}</td>
                <td>{{ $visualizacion->contenido->duracion_minutos }}</td>
                <td>{{ $visualizacion->minutos_vistos }}</td>
                <td>{{ ucfirst($visualizacion->dispositivo) }}</td>
                <td>{{ $visualizacion->completado ? 'Sí' : 'No' }}</td>
                <td>{{ $visualizacion->calificacion }}</td>
                <td>{{ $visualizacion->progreso_actual}}</td>
                <td>
                    <a href="{{ route('Visualizaciones.edit', $visualizacion->id) }}" class="btn btn-success">Editar</a>

                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalEliminar{{ $visualizacion->id }}">
                        Eliminar
                    </button>
                </td>
            </tr>

            <div class="modal fade" id="modalEliminar{{ $visualizacion->id }}" tabindex="-1" aria-hidden="true">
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
                            
                            <form action="{{ route('Visualizaciones.destroy', $visualizacion->id) }}" method="POST">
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

@endsection
