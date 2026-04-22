<?php

namespace Modules\Venta\Presentation\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContratoRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'cliente_id'       => 'required|integer|exists:tbl_cliente,id',
            'tipo_servicio'    => 'required|string|max:150',
            'descripcion'      => 'nullable|string',
            'fecha_firma'      => 'required|date',
            'fecha_vencimiento'=> 'required|date|after:fecha_firma',
            'monto_total'      => 'required|numeric|min:0',
            'estado'           => 'sometimes|string|in:activo,vencido,cancelado,completado',
        ];
    }

    public function messages(): array
    {
        return [
            'cliente_id.required'        => 'El cliente es obligatorio.',
            'cliente_id.exists'          => 'El cliente no existe.',
            'tipo_servicio.required'     => 'El tipo de servicio es obligatorio.',
            'fecha_firma.required'       => 'La fecha de firma es obligatoria.',
            'fecha_vencimiento.required' => 'La fecha de vencimiento es obligatoria.',
            'fecha_vencimiento.after'    => 'La fecha de vencimiento debe ser posterior a la firma.',
            'monto_total.required'       => 'El monto total es obligatorio.',
        ];
    }
}
