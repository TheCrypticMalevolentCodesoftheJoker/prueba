<?php

namespace Modules\CRM\Presentation\Controllers;

use App\Models\TblLeadComunicacion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class LeadComunicacionController extends Controller
{
    public function index()
    {
        try {
            $data = TblLeadComunicacion::with(['tbl_lead', 'tbl_empleado'])->get();
            return new ApiResponseResource(new MessageDTO(true, 'Comunicaciones obtenidas', 200, $data));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'vendedor_id' => 'required|integer|exists:tbl_empleado,id',
            'lead_id'     => 'required|integer|exists:tbl_lead,id',
            'fecha'       => 'required|date',
            'tipo'        => 'required|string|max:100',
            'asunto'      => 'required|string|max:200',
            'detalle'     => 'nullable|string',
        ]);

        try {
            return DB::transaction(function () use ($request) {
                $record = TblLeadComunicacion::create($request->only([
                    'vendedor_id', 'lead_id', 'fecha', 'tipo', 'asunto', 'detalle',
                ]));
                return new ApiResponseResource(new MessageDTO(true, 'Comunicación registrada', 201, $record));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function show(int $id)
    {
        try {
            $record = TblLeadComunicacion::with(['tbl_lead', 'tbl_empleado'])->find($id);
            if (!$record) return new ApiResponseResource(new MessageDTO(false, 'Comunicación no encontrada', 404, null));
            return new ApiResponseResource(new MessageDTO(true, 'Detalle de comunicación', 200, $record));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'tipo'   => 'sometimes|string|max:100',
            'asunto' => 'sometimes|string|max:200',
            'detalle'=> 'nullable|string',
        ]);
        try {
            return DB::transaction(function () use ($request, $id) {
                $record = TblLeadComunicacion::findOrFail($id);
                $record->update($request->only(['tipo', 'asunto', 'detalle']));
                return new ApiResponseResource(new MessageDTO(true, 'Comunicación actualizada', 200, $record));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }

    public function destroy(int $id)
    {
        try {
            TblLeadComunicacion::findOrFail($id)->delete();
            return new ApiResponseResource(new MessageDTO(true, 'Comunicación eliminada', 200, null));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }
}
