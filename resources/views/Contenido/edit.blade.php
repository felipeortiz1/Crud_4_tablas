@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Contenido</h1>

    <form action="{{ route('Contenido.update', $contenido->id) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="titulo" class="form-label">Título</label>
            <input type="text" name="titulo" id="titulo" class="form-control" value="{{ $contenido->titulo }}" required>
        </div>

        <div class="mb-3">
            <label for="tipo" class="form-label">Tipo</label>
            <select name="tipo" id="tipo" class="form-control" required>
                <option value="pelicula" {{ $contenido->tipo == 'pelicula' ? 'selected' : '' }}>Película</option>
                <option value="serie" {{ $contenido->tipo == 'serie' ? 'selected' : '' }}>Serie</option>
                <option value="documental" {{ $contenido->tipo == 'documental' ? 'selected' : '' }}>Documental</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="genero" class="form-label">Género</label>
            <input type="text" name="genero" id="genero" class="form-control" value="{{ $contenido->genero }}" required>
        </div>

        <div class="mb-3">
            <label for="año_lanzamiento" class="form-label">Año de lanzamiento</label>
            <input type="number" name="año_lanzamiento" id="año_lanzamiento" class="form-control" value="{{ $contenido->año_lanzamiento }}" required>
        </div>

        <div class="mb-3">
            <label for="duracion_minutos" class="form-label">Duración (minutos)</label>
            <input type="number" name="duracion_minutos" id="duracion_minutos" class="form-control" value="{{ $contenido->duracion_minutos }}" required>
        </div>

        <div class="mb-3">
            <label for="clasificacion_id" class="form-label">Clasificación</label>
            <select name="clasificacion_id" id="clasificacion_id" class="form-control" required>
                @foreach ($clasificaciones as $clasificacion)
                    <option value="{{ $clasificacion->id }}" 
                        {{ $contenido->clasificacion_id == $clasificacion->id ? 'selected' : '' }}>
                        {{ $clasificacion->clasificacion }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="fecha_agregado" class="form-label">Fecha de agregado</label>
            <input type="date" name="fecha_agregado" id="fecha_agregado" class="form-control"  value="{{ $contenido->fecha_agregado }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('Contenido.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
