@extends('layouts.app')
@section('page-title', 'Editar Usuario')
@section('content')

<div class="container">
    <div class="col">
        <h1>Editar registro de usuario</h1>

        <form action="{{ route('Usuarios.update', $usuarios->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Correo electrónico:</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ $usuarios->email }}" required>
            </div>

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre:</label>
                <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $usuarios->nombre }}" required>
            </div>

            <div class="mb-3">
                <label for="fecha_registro" class="form-label">Fecha de registro:</label>
                <input type="date" class="form-control" id="fecha_registro" name="fecha_registro" value="{{ $usuarios->fecha_registro }}" required>
            </div>

            <div class="mb-3">
                <label for="pais" class="form-label">País:</label>
                <input type="text" class="form-control" id="pais" name="pais" value="{{ $usuarios->pais }}" required>
            </div>

            <div class="mb-3">
                <label for="suscripcion_tipo" class="form-label">Tipo de suscripción:</label>
                <select class="form-control" id="suscripcion_tipo" name="suscripcion_tipo" required>
                    <option value="básica" {{ $usuarios->suscripcion_tipo == 'básica' ? 'selected' : '' }}>Básica</option>
                    <option value="premium" {{ $usuarios->suscripcion_tipo == 'premium' ? 'selected' : '' }}>Premium</option>
                    <option value="family" {{ $usuarios->suscripcion_tipo == 'family' ? 'selected' : '' }}>Family</option>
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
