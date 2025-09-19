<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UsuarioRequest extends FormRequest
{
public function rules()
{
    return [
        'nombre' => 'required|string|max:255',
        'email' => 'required|email|unique:usuarios,email,' . $this->usuario,
        'fecha_registro' => 'required|date',
        'pais' => 'required|string|max:100',
        'suscripcion_tipo' => 'required|in:básica,premium,family',
    ];
}

public function messages()
{
    return [
        'nombre.required' => 'Este campo es obligatorio.',
        'email.required' => 'Este campo es obligatorio.',
        'email.email' => 'El correo debe ser válido.',
        'email.unique' => 'Este correo ya está registrado.',
        'fecha_registro.required' => 'La fecha de registro es obligatoria.',
        'pais.required' => 'El país es obligatorio.',
        'suscripcion_tipo.required' => 'Debe seleccionar un tipo de suscripción.',
    ];
}
}

