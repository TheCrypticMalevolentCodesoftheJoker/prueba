<?php

namespace Modules\Contabilidad\Presentation\Controllers;

use App\Models\TblCentroCosto;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class CentroCostoController extends Controller
{
    public function index()
    {
        try {
            $items = TblCentroCosto::all();
            return new ApiResponseResource(new MessageDTO(true, 'Centros de costo obtenidos', 200, $items));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'      => 'required|string|max:150',
            'descripcion' => 'nullable|string',
        ]);
        try {
            return DB::transaction(function () use ($request) {
                $record = TblCentroCosto::create($request->only(['nombre', 'descripcion']));
                return new ApiResponseResource(new MessageDTO(true, 'Centro de costo creado', 201, $record));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function show(int $id)
    {
        try {
            $record = TblCentroCosto::find($id);
            if (!$record) return new ApiResponseResource(new MessageDTO(false, 'Centro de costo no encontrado', 404, null));
            return new ApiResponseResource(new MessageDTO(true, 'Centro de costo encontrado', 200, $record));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function update(Request $request, int $id)
    {
        $request->validate(['nombre' => 'sometimes|string|max:150', 'descripcion' => 'nullable|string']);
        try {
            return DB::transaction(function () use ($request, $id) {
                $record = TblCentroCosto::findOrFail($id);
                $record->update($request->only(['nombre', 'descripcion']));
                return new ApiResponseResource(new MessageDTO(true, 'Centro de costo actualizado', 200, $record));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }

    public function destroy(int $id)
    {
        try {
            TblCentroCosto::findOrFail($id)->delete();
            return new ApiResponseResource(new MessageDTO(true, 'Centro de costo eliminado', 200, null));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }
}
