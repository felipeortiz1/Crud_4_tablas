@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Editar Visualización</h2>

    <form action="{{ route('Visualizaciones.update', $visualizacion->id) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="usuario_id" class="form-label">Usuario</label>
            <select name="usuario_id" id="usuario_id" class="form-control" required>
                @foreach($usuarios as $usuario)
                    <option value="{{ $usuario->id }}" 
                        {{ $usuario->id == $visualizacion->usuario_id ? 'selected' : '' }}>
                        {{ $usuario->nombre }} ({{ $usuario->email }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="contenido_id" class="form-label">Contenido</label>
            <select name="contenido_id" id="contenido_id" class="form-control" required>
                
            @foreach($contenidos as $contenido)
                    <option value="{{ $contenido->id }}" 
                        {{ $contenido->id == $visualizacion->contenido_id ? 'selected' : '' }}>
                        {{ $contenido->titulo }} ({{ $contenido->tipo }})
                    </option>
            @endforeach

            </select>
        </div>

        <div class="mb-3">
            <label for="fecha_visualizacion" class="form-label">Fecha de visualización</label>
            <input type="datetime-local" name="fecha_visualizacion" class="form-control" value="{{ \Carbon\Carbon::parse($visualizacion->fecha_visualizacion)->format('Y-m-d\TH:i') }}" required>
        </div>

        <div class="mb-3">
            <label for="minutos_vistos" class="form-label">Minutos vistos</label>
            <input type="number" name="minutos_vistos" class="form-control" value="{{ $visualizacion->minutos_vistos }}" required>
        </div>

        <div class="mb-3">
            <label for="dispositivo" class="form-label">Dispositivo</label>
            <select name="dispositivo" class="form-control" required>
                
            @foreach(['mobile','tablet','smart-tv','web','consola'] as $disp)
                    <option value="{{ $disp }}" 
                        {{ $visualizacion->dispositivo == $disp ? 'selected' : '' }}>
                        {{ ucfirst($disp) }}
                    </option>
            @endforeach
            
            </select>
        </div>

        <div class="mb-3">
            <label for="completado" class="form-label">Completado</label>
            <select name="completado" class="form-control" required>
                <option value="1" {{ $visualizacion->completado ? 'selected' : '' }}>Sí</option>
                <option value="0" {{ !$visualizacion->completado ? 'selected' : '' }}>No</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="calificacion" class="form-label">Calificación</label>
            <input type="number" name="calificacion" class="form-control" min="1" max="10" value="{{ $visualizacion->calificacion }}">
        </div>

        <div class="mb-3">
            <label for="progreso_actual" class="form-label">Progreso actual (min)</label>
            <input type="number" name="progreso_actual" class="form-control" value="{{ $visualizacion->progreso_actual }}">
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('Visualizaciones.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
