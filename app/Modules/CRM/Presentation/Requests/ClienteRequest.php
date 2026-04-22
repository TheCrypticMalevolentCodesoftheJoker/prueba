<?php

namespace Modules\CRM\Presentation\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClienteRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('id');
        return [
            'lead_id'       => 'required|integer|exists:tbl_lead,id',
            'ruc'           => 'required|string|size:11' . ($id ? '' : '|unique:tbl_cliente,ruc'),
            'razon_social'  => 'required|string|max:200',
            'tipo_cliente'  => 'required|string|in:empresa,persona_natural',
            'direccion'     => 'nullable|string|max:250',
            'pais'          => 'nullable|string|max:100',
            'departamento'  => 'nullable|string|max:100',
            'provincia'     => 'nullable|string|max:100',
            'distrito'      => 'nullable|string|max:100',
            'web'           => 'nullable|url|max:200',
            'sector'        => 'nullable|string|max:100',
            'referencia'    => 'nullable|string|max:250',
            'cargo_contacto' => 'nullable|string|max:100',
            'area_contacto'  => 'nullable|string|max:100',
            'linkedin'      => 'nullable|url|max:200',
            'facebook'      => 'nullable|url|max:200',
            'twitter'       => 'nullable|url|max:200',
            'instagram'     => 'nullable|url|max:200',
            'estado'        => 'sometimes|string|in:activo,inactivo',
        ];
    }

    public function messages(): array
    {
        return [
            'lead_id.required'      => 'El lead es obligatorio.',
            'lead_id.exists'        => 'El lead no existe.',
            'ruc.required'          => 'El RUC es obligatorio.',
            'ruc.size'              => 'El RUC debe tener 11 dígitos.',
            'ruc.unique'            => 'El RUC ya está registrado.',
            'razon_social.required' => 'La razón social es obligatoria.',
            'tipo_cliente.required' => 'El tipo de cliente es obligatorio.',
        ];
    }
}
