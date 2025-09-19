@extends('layouts.app')
@section('page-title', 'Registrar Visualización') 
@section('content')

<div class="container">
    <h1>Registrar nueva visualización</h1>

    <form action="{{ route('Visualizaciones.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="usuario_id" class="form-label">Usuario</label>
            <select name="usuario_id" id="usuario_id" class="form-select @error('usuario_id') 
            is-invalid 
            @enderror">
                <option value="">Seleccione un usuario</option>
                @foreach($usuarios as $usuario)
                    <option value="{{ $usuario->id }}">{{ $usuario->nombre }} ({{ $usuario->email }})</option>
                @endforeach
            </select>
            @error('usuario_id')
            <div class="invalid-feedback"> 
                {{ $message }} </div>
            @enderror
        </div>
        

        <div class="mb-3">
            <label for="contenido_id" class="form-label">Contenido</label>
            <select name="contenido_id" id="contenido_id" class="form-select @error('contenido_id')
            is-invalid
            @enderror">
                <option value="">Seleccione un contenido</option>
                @foreach($contenidos as $contenido)
                    <option value="{{ $contenido->id }}">{{ $contenido->titulo }} ({{ ucfirst($contenido->tipo) }})</option>
                @endforeach
            </select>
            @error('contenido_id')
            <div class="invalid-feedback">
                {{ $message }} </div>
            @enderror
        </div>
        

        <div class="mb-3">
            <label for="fecha_visualizacion" class="form-label">Fecha de visualización</label>
            <input type="datetime-local" class="form-control @error('fecha_visualizacion')
            is-invalid
            @enderror" name="fecha_visualizacion" id="fecha_visualizacion">
            @error('fecha_visualizacion')
            <div class="invalid-feedback">
                {{ $message }} </div>
            @enderror
        </div>
        

        <div class="mb-3">
            <label for="minutos_vistos" class="form-label">Minutos vistos</label>
            <input type="number" class="form-control @error('minutos_vistos')
            is-invalid
            @enderror" name="minutos_vistos" id="minutos_vistos">
            @error('minutos_vistos')
            <div class="invalid-feedback">
                {{ $message }} </div>
            @enderror
        </div>
        

        <div class="mb-3">
            <label for="dispositivo" class="form-label">Dispositivo</label>
            <select name="dispositivo" id="dispositivo" class="form-select @error('dispositivo')
            is-invalid
            @enderror" >
                <option value="">Seleccione un dispositivo</option>
                <option value="mobile">Móvil</option>
                <option value="tablet">Tablet</option>
                <option value="smart-tv">Smart TV</option>
                <option value="web">Web</option>
                <option value="consola">Consola</option>
            </select>
            @error('dispositivo')
            <div class="invalid-feedback"> 
                {{ $message }} </div>
            @enderror
            </div>
        
            

        <div class="mb-3">
            <label class="form-label">¿Completado?</label>
            <select name="completado" id="completado" class="form-select @error('completado')
            is-invalid
            @enderror" >
                <option value="1">Sí</option>
                <option value="0">No</option>
            </select>
            @error('completado')
            <div class="invalid-feedback">
                {{ $message }} </div>
            @enderror
        </div>
        

        <div class="mb-3">
            <label for="calificacion" class="form-label">Calificación (1 a 5)</label>
            <input type="number" class="form-control @error('calificacion')
            is-invalid
            @enderror" name="calificacion" id="calificacion" >
            @error('calificacion')
            <div class="invalid-feedback">
                {{ $message }} </div>
            @enderror
        </div>
        

        <div class="mb-3">
            <label for="progreso_actual" class="form-label">Progreso actual (minutos)</label>
            <input type="number" class="form-control @error('progreso_actual')
            is-invalid
            @enderror" name="progreso_actual" id="progreso_actual">
            @error('progreso_actual')
            <div class="invalid-feedback">
                {{ $message }} </div>
            @enderror   
        </div>
        

        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('Visualizaciones.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

@endsection
