<?php

namespace Modules\Inventario\Presentation\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AlmacenRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'nombre'       => 'required|string|max:150',
            'tipo_almacen' => 'required|string|in:principal,secundario,temporal,obra',
            'ubicacion'    => 'nullable|string|max:250',
            'stock_minimo' => 'nullable|integer|min:0',
            'stock_maximo' => 'nullable|integer|min:1',
            'alerta_stock' => 'nullable|boolean',
            'estado'       => 'sometimes|string|in:activo,inactivo',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required'       => 'El nombre del almacén es obligatorio.',
            'tipo_almacen.required' => 'El tipo de almacén es obligatorio.',
        ];
    }
}
