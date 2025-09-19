@extends('layouts.app')
@section('page-title', 'Crear Contenido')
@section('content')

<div class="container">
    <div class="col">
        <h1>Nuevo contenido</h1>


        <form action="{{ route('Contenido.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="titulo" class="form-label">Título</label>
                <input type="text" class="form-control @error ('titulo')
                is-invalid
                @enderror" id="titulo" name="titulo">
                @error('titulo')
                <div class="invalid-feedback">
                    {{ $message }}
                @enderror
            </div>

            <div class="mb-3">
                <label for="tipo" class="form-label">Tipo</label>
                <select id="tipo" name="tipo" class="form-select @error ('tipo')
                is-invalid
                @enderror" >
                    <option value=""> Seleccione </option>
                    <option value="pelicula">Película</option>
                    <option value="serie">Serie</option>
                    <option value="documental">Documental</option>
                </select>
                @error('tipo')
                <div class="invalid-feedback">
                    {{ $message }}
                @enderror
            </div>

            <div class="mb-3">
                <label for="genero" class="form-label">Género</label>
                <input type="text" class="form-control form-control @error ('genero')
                is-invalid
                @enderror" id="genero" name="genero">
                @error('genero')
                <div class="invalid-feedback">
                    {{ $message }}
                @enderror
            </div>

            <div class="mb-3">
                <label for="año_lanzamiento" class="form-label">Año lanzamiento</label>
                <input type="number" class="form-control @error ('año_lanzamiento')
                is-invalid
                @enderror" id="año_lanzamiento" name="año_lanzamiento" >
                @error('año_lanzamiento')
                <div class="invalid-feedback">
                    {{ $message }}
                @enderror
            </div>

            <div class="mb-3">
                <label for="duracion_minutos" class="form-label">Duración (minutos)</label>
                <input type="number" class="form-control @error ('duracion_minutos')
                is-invalid
                @enderror" id="duracion_minutos" name="duracion_minutos" >
                @error('duracion_minutos')
                <div class="invalid-feedback">
                    {{ $message }}
                @enderror
            </div>

            <div class="mb-3">
                <label for="clasificacion_id" class="form-label">Clasificación</label>
                <select id="clasificacion_id" name="clasificacion_id" class="form-select @error ('clasificacion_id')
                is-invalid
                @enderror" >
                    <option value=""> Seleccione </option>

                    @foreach($clasificaciones as $c)
                        <option value="{{ $c->id }}">{{ $c->clasificacion }} - {{ $c->descripcion }}</option>
                    @endforeach
                    
                    </select>
                    @error('clasificacion_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    @enderror
            </div>

            <div class="mb-3">
                <label for="fecha_agregado" class="form-label">Fecha agregado</label>
                <input type="date" class="form-control @error('fecha_agregado')
                is-invalid
                @enderror" id="fecha_agregado" name="fecha_agregado" >
                @error('fecha_agregado')
                <div class="invalid-feedback">
                    {{ $message }}
                @enderror
            </div>

            <div class="mb-3">
                <button type="submit" class="btn btn-success">Guardar</button>
                <a href="{{ route('Contenido.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

@endsection
