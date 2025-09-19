@extends('layouts.app')
@section('page-title', 'Crear Clasificación')
@section('content')

<div class="container">
    <div class="col">
        <h1>Nuevo registro de clasificación</h1>

        <form action="{{ route('Clasificacion.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="clasificacion" class="form-label">Clasificación:</label>
                <input type="text" class="form-control @error ('clasificacion')
                is-invalid
                @enderror" id="clasificacion" name="clasificacion"> 
                @error('clasificacion')
                <div class="invalid-feedback">
                    {{ $message }}
                @enderror
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción:</label>
                <input type="text" class="form-control @error ('descripcion')
                is-invalid
                @enderror" id="descripcion" name="descripcion" >
                @error('descripcion')
                <div class="invalid-feedback">
                    {{ $message }}
                @enderror
            </div>

            <div class="mb-3">
                <button type="submit" class="btn btn-success">Guardar</button>
                <a href="{{ route('Clasificacion.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

@endsection
