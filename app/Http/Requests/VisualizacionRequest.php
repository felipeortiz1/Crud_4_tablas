<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VisualizacionRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Permite que se ejecute la validación
    }

    public function rules()
    {
        return [
            'usuario_id' => 'required|exists:usuarios,id',
            'contenido_id' => 'required|exists:contenido,id',
            'fecha_visualizacion' => 'required|date',
            'minutos_vistos' => 'required|integer|min:0',
            'dispositivo' => 'required|in:mobile,tablet,smart-tv,web,consola',
            'completado' => 'required|boolean',
            'calificacion' => 'nullable|integer|min:0|max:10',
            'progreso_actual' => 'nullable|integer|min:0',
        ];
    }

    public function messages()
    {
        return [
            'usuario_id.required' => 'Debe seleccionar un usuario.',
            'usuario_id.exists' => 'El usuario seleccionado no es válido.',

            'contenido_id.required' => 'Debe seleccionar un contenido.',
            'contenido_id.exists' => 'El contenido seleccionado no es válido.',

            'fecha_visualizacion.required' => 'La fecha de visualización es obligatoria.',
            'fecha_visualizacion.date' => 'La fecha de visualización no es válida.',

            'minutos_vistos.required' => 'Los minutos vistos son obligatorios.',
            'minutos_vistos.integer' => 'Los minutos vistos deben ser un número entero.',
            'minutos_vistos.min' => 'Los minutos vistos no pueden ser negativos.',

            'dispositivo.required' => 'Debe seleccionar un dispositivo.',
            'dispositivo.in' => 'El dispositivo seleccionado no es válido.',

            'completado.required' => 'Debe indicar si el contenido fue completado.',
            'completado.boolean' => 'El campo completado debe ser verdadero o falso.',

            'calificacion.integer' => 'La calificación debe ser un número entero.',
            'calificacion.min' => 'La calificación mínima es 0.',
            'calificacion.max' => 'La calificación máxima es 10.',

            'progreso_actual.integer' => 'El progreso actual debe ser un número entero.',
            'progreso_actual.min' => 'El progreso actual no puede ser negativo.',
        ];
    }
}
