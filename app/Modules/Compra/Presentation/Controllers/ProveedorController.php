<?php

namespace Modules\Compra\Presentation\Controllers;

use App\Models\TblProveedor;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class ProveedorController extends Controller
{
    public function index()
    {
        try {
            $data = TblProveedor::orderBy('razon_social')->get();
            return new ApiResponseResource(new MessageDTO(true, 'Proveedores obtenidos', 200, $data));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'razon_social'      => 'required|string|max:200',
            'nombre_comercial'  => 'nullable|string|max:200',
            'ruc'               => 'required|string|size:11|unique:tbl_proveedor,ruc',
            'direccion'         => 'nullable|string|max:250',
            'telefono'          => 'nullable|string|max:20',
            'correo'            => 'nullable|email|max:150',
            'pagina_web'        => 'nullable|url|max:200',
            'contacto_nombre'   => 'nullable|string|max:150',
            'contacto_telefono' => 'nullable|string|max:20',
            'contacto_correo'   => 'nullable|email|max:150',
        ]);
        try {
            return DB::transaction(function () use ($request) {
                $record = TblProveedor::create(array_merge(
                    $request->only(['razon_social', 'nombre_comercial', 'ruc', 'direccion', 'telefono', 'correo',
                                    'pagina_web', 'contacto_nombre', 'contacto_telefono', 'contacto_correo']),
                    ['estado' => 'activo']
                ));
                return new ApiResponseResource(new MessageDTO(true, 'Proveedor registrado', 201, $record));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function show(int $id)
    {
        try {
            $record = TblProveedor::find($id);
            if (!$record) return new ApiResponseResource(new MessageDTO(false, 'Proveedor no encontrado', 404, null));
            return new ApiResponseResource(new MessageDTO(true, 'Proveedor encontrado', 200, $record));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'razon_social'      => 'sometimes|string|max:200',
            'nombre_comercial'  => 'nullable|string|max:200',
            'ruc'               => 'sometimes|string|size:11',
            'direccion'         => 'nullable|string|max:250',
            'telefono'          => 'nullable|string|max:20',
            'correo'            => 'nullable|email|max:150',
            'estado'            => 'sometimes|string|in:activo,inactivo',
        ]);
        try {
            return DB::transaction(function () use ($request, $id) {
                $record = TblProveedor::findOrFail($id);
                $record->update($request->only(['razon_social', 'nombre_comercial', 'ruc', 'direccion', 'telefono', 'correo', 'pagina_web', 'estado']));
                return new ApiResponseResource(new MessageDTO(true, 'Proveedor actualizado', 200, $record));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }

    public function destroy(int $id)
    {
        try {
            $record = TblProveedor::findOrFail($id);
            $record->update(['estado' => 'inactivo']);
            return new ApiResponseResource(new MessageDTO(true, 'Proveedor desactivado', 200, null));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }
}
