<?php

namespace Modules\CRM\Presentation\Controllers;

use App\Models\TblClienteIncidencium;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class ClienteIncidenciaController extends Controller
{
    public function index()
    {
        try {
            $data = TblClienteIncidencium::with('tbl_cliente')->orderBy('fecha', 'desc')->get();
            return new ApiResponseResource(new MessageDTO(true, 'Incidencias obtenidas', 200, $data));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|integer|exists:tbl_cliente,id',
            'fecha'      => 'required|date',
            'tipo'       => 'required|string|max:100',
            'asunto'     => 'required|string|max:200',
            'detalle'    => 'nullable|string',
            'prioridad'  => 'required|string|in:baja,media,alta,critica',
        ]);
        try {
            return DB::transaction(function () use ($request) {
                $record = TblClienteIncidencium::create(array_merge(
                    $request->only(['cliente_id', 'fecha', 'tipo', 'asunto', 'detalle', 'prioridad']),
                    ['estado' => 'pendiente']
                ));
                return new ApiResponseResource(new MessageDTO(true, 'Incidencia registrada', 201, $record));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function show(int $id)
    {
        try {
            $record = TblClienteIncidencium::with('tbl_cliente')->find($id);
            if (!$record) return new ApiResponseResource(new MessageDTO(false, 'Incidencia no encontrada', 404, null));
            return new ApiResponseResource(new MessageDTO(true, 'Detalle de incidencia', 200, $record));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'tipo'      => 'sometimes|string|max:100',
            'asunto'    => 'sometimes|string|max:200',
            'detalle'   => 'nullable|string',
            'prioridad' => 'sometimes|string|in:baja,media,alta,critica',
            'estado'    => 'sometimes|string|in:pendiente,en_proceso,resuelto,cerrado',
        ]);
        try {
            return DB::transaction(function () use ($request, $id) {
                $record = TblClienteIncidencium::findOrFail($id);
                $record->update($request->only(['tipo', 'asunto', 'detalle', 'prioridad', 'estado']));
                return new ApiResponseResource(new MessageDTO(true, 'Incidencia actualizada', 200, $record));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }

    public function destroy(int $id)
    {
        try {
            TblClienteIncidencium::findOrFail($id)->delete();
            return new ApiResponseResource(new MessageDTO(true, 'Incidencia eliminada', 200, null));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }
}
