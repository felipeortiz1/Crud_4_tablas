@extends('layouts.app')
@section('page-title', 'Crear Usuario')
@section('content')

<div class="container">
    <div class="col">
        <h1>Nuevo registro de usuario</h1>

        <form action="{{ route('Usuarios.store') }}" method="POST">
            
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Correo electrónico:</label>
                <input type="email" class="form-control @error('email')
                is-invalid
                @enderror" id="email" name="email" > 
                @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                @enderror
            </div>

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre:</label>
                <input type="text" class="form-control @error('email')
                is-invalid
                @enderror" id="nombre" name="nombre" >
                @error('nombre')
                <div class="invalid-feedback">
                    {{ $message }}
                @enderror
            </div>

            <div class="mb-3">
                <label for="fecha_registro" class="form-label">Fecha de registro:</label>
                <input type="date" class="form-control @error('fecha_registro')
                is-invalid
                @enderror" id="fecha_registro" name="fecha_registro" >
                @error('fecha_registro')
                <div class="invalid-feedback">
                    {{ $message }}
                @enderror
            </div>

            <div class="mb-3">
                <label for="pais" class="form-label">País:</label>
                <input type="text" class="form-control @error('pais')
                is-invalid
                @enderror" id="pais" name="pais" >
                @error('pais')
                <div class="invalid-feedback">
                    {{ $message }}
                @enderror
            </div>

            <div class="mb-3">
                <label for="suscripcion_tipo" class="form-label">Tipo de suscripción:</label>
                <select class="form-control" id="suscripcion_tipo" name="suscripcion_tipo" >
                    <option value="básica">Básica</option>
                    <option value="premium">Premium</option>
                    <option value="family">Family</option>
                </select>
            </div>

            <div class="mb-3">
                <button type="submit" class="btn btn-success">Guardar</button>
                <a href="{{ route('Usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

@endsection
