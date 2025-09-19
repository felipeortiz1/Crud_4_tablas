<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContenidoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function rules()
    {
        return [
            'titulo' => 'required|string|max:200',
            'tipo' => 'required|in:pelicula,serie,documental',
            'genero' => 'required|string|max:100',
            'año_lanzamiento' => 'required|integer|min:1900|max:' . date('Y'),
            'duracion_minutos' => 'required|integer|min:1',
            'clasificacion_id' => 'required|exists:clasificacion,id',
            'fecha_agregado' => 'required|date',
        ];
    }

    public function messages()
    {
        return [
            'titulo.required' => 'El título es obligatorio.',
            'titulo.string' => 'El título debe ser texto.',
            'titulo.max' => 'El título no puede exceder 200 caracteres.',

            'tipo.required' => 'El tipo es obligatorio.',
            'tipo.in' => 'El tipo debe ser: pelicula, serie o documental.',

            'genero.required' => 'El género es obligatorio.',
            'genero.string' => 'El género debe ser texto.',
            'genero.max' => 'El género no puede exceder 100 caracteres.',

            'año_lanzamiento.required' => 'El año de lanzamiento es obligatorio.',
            'año_lanzamiento.digits' => 'El año de lanzamiento debe tener 4 dígitos.',
            'año_lanzamiento.integer' => 'El año de lanzamiento debe ser un número entero.',
            'año_lanzamiento.min' => 'El año de lanzamiento no puede ser menor a 1900.',
            'año_lanzamiento.max' => 'El año de lanzamiento no puede ser mayor al año actual.',

            'duracion_minutos.required' => 'La duración es obligatoria.',
            'duracion_minutos.integer' => 'La duración debe ser un número entero.',
            'duracion_minutos.min' => 'La duración debe ser al menos 1 minuto.',

            'clasificacion_id.required' => 'Debe seleccionar una clasificación.',
            'clasificacion_id.exists' => 'La clasificación seleccionada no es válida.',

            'fecha_agregado.required' => 'La fecha de agregado es obligatoria.',
            'fecha_agregado.date' => 'La fecha de agregado no es válida.',
        ];
    }
}
