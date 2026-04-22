<?php

namespace Modules\Contabilidad\Presentation\Controllers;

use App\Models\TblTipoTransaccionContable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class TipoTransaccionController extends Controller
{
    public function index()
    {
        try {
            $data = TblTipoTransaccionContable::all();
            return new ApiResponseResource(new MessageDTO(true, 'Tipos de transacción obtenidos', 200, $data));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'      => 'required|string|max:100|unique:tbl_tipo_transaccion_contable,nombre',
            'descripcion' => 'nullable|string',
        ]);
        try {
            return DB::transaction(function () use ($request) {
                $record = TblTipoTransaccionContable::create($request->only(['nombre', 'descripcion']));
                return new ApiResponseResource(new MessageDTO(true, 'Tipo de transacción creado', 201, $record));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function show(int $id)
    {
        try {
            $record = TblTipoTransaccionContable::find($id);
            if (!$record) return new ApiResponseResource(new MessageDTO(false, 'Tipo no encontrado', 404, null));
            return new ApiResponseResource(new MessageDTO(true, 'Tipo encontrado', 200, $record));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function update(Request $request, int $id)
    {
        $request->validate(['nombre' => 'sometimes|string|max:100', 'descripcion' => 'nullable|string']);
        try {
            return DB::transaction(function () use ($request, $id) {
                $record = TblTipoTransaccionContable::findOrFail($id);
                $record->update($request->only(['nombre', 'descripcion']));
                return new ApiResponseResource(new MessageDTO(true, 'Tipo actualizado', 200, $record));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }

    public function destroy(int $id)
    {
        try {
            TblTipoTransaccionContable::findOrFail($id)->delete();
            return new ApiResponseResource(new MessageDTO(true, 'Tipo eliminado', 200, null));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }
}
