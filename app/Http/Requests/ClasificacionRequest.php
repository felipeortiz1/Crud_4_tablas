<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClasificacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Necesario para que la validación funcione
    }

    public function rules() 
    {
        return [
            'clasificacion' => 'required|string|max:50|unique:clasificacion,clasificacion,',
            'descripcion' => 'required|string|max:50',
        ];
    }

    public function messages()
    {
        return [
            'clasificacion.required' => 'La clasificación es obligatoria.',
            'clasificacion.string' => 'La clasificación debe ser texto.',
            'clasificacion.max' => 'La clasificación no puede exceder 50 caracteres.',
            'clasificacion.unique' => 'Esta clasificación ya existe.',

            'descripcion.required' => 'La descripción es obligatoria.',
            'descripcion.string' => 'La descripción debe ser texto.',
            'descripcion.max' => 'La descripción no puede exceder 50 caracteres.',
        ];
    }
}

