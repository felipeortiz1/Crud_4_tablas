@extends('layouts.app')
@section('page-title', 'Editar Clasificación')
@section('content')

<div class="container">
    <div class="col">
        <h1>Editar registro de clasificación</h1>

        <form action="{{ route('Clasificacion.update', $clasificacion->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="clasificacion" class="form-label">Clasificación:</label>
                <input type="text" class="form-control" id="clasificacion" name="clasificacion" 
                    value="{{ $clasificacion->clasificacion }}" required maxlength="50">
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción:</label>
                <input type="text" class="form-control" id="descripcion" name="descripcion" 
                    value="{{ $clasificacion->descripcion }}" required maxlength="50">
            </div>

            <div class="mb-3">
                <button type="submit" class="btn btn-success">Guardar</button>
                <a href="{{ route('Clasificacion.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

@endsection
