<?php

namespace Modules\Inventario\Presentation\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MaterialRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('id');
        return [
            'nombre'        => 'required|string|max:200',
            'unidad_medida' => 'required|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required'        => 'El nombre del material es obligatorio.',
            'unidad_medida.required' => 'La unidad de medida es obligatoria.',
        ];
    }
}
