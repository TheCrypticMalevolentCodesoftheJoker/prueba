<?php

namespace Modules\CRM\Presentation\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LeadRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('id');
        return [
            'nombre'   => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'empresa'  => 'nullable|string|max:150',
            'correo'   => 'required|email|max:150' . ($id ? '' : '|unique:tbl_lead,correo'),
            'telefono' => 'nullable|string|max:20',
            'fuente'   => 'required|string|max:100',
            'estado'   => 'sometimes|string|in:nuevo,contactado,calificado,perdido,convertido',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required'   => 'El nombre es obligatorio.',
            'apellido.required' => 'El apellido es obligatorio.',
            'correo.required'   => 'El correo es obligatorio.',
            'correo.email'      => 'El correo debe tener formato válido.',
            'correo.unique'     => 'El correo ya está registrado.',
            'fuente.required'   => 'La fuente es obligatoria.',
        ];
    }
}
