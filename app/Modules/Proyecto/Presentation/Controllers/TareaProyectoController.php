<?php

namespace Modules\Proyecto\Presentation\Controllers;

use App\Models\TblTareaProyecto;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class TareaProyectoController extends Controller
{
    public function indexByProyecto(int $proyectoId)
    {
        try {
            $data = TblTareaProyecto::where('proyecto_id', $proyectoId)->with('tbl_empleado:id,nombres,apellidos')->orderBy('fecha_inicio')->get();
            return new ApiResponseResource(new MessageDTO(true, 'Tareas del proyecto', 200, $data));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function store(Request $request, int $proyectoId)
    {
        $request->validate([
            'descripcion'    => 'required|string',
            'responsable_id' => 'nullable|integer|exists:tbl_empleado,id',
            'fecha_inicio'   => 'required|date',
            'fecha_fin'      => 'required|date|after_or_equal:fecha_inicio',
            'progreso'       => 'nullable|integer|between:0,100',
        ]);
        try {
            return DB::transaction(function () use ($request, $proyectoId) {
                $tarea = TblTareaProyecto::create(array_merge(
                    $request->only(['descripcion', 'responsable_id', 'fecha_inicio', 'fecha_fin', 'progreso']),
                    ['proyecto_id' => $proyectoId, 'progreso' => $request->progreso ?? 0]
                ));
                return new ApiResponseResource(new MessageDTO(true, 'Tarea creada', 201, $tarea));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function show(int $id)
    {
        try {
            $tarea = TblTareaProyecto::with('tbl_empleado:id,nombres,apellidos')->find($id);
            if (!$tarea) return new ApiResponseResource(new MessageDTO(false, 'Tarea no encontrada', 404, null));
            return new ApiResponseResource(new MessageDTO(true, 'Tarea encontrada', 200, $tarea));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'descripcion'    => 'sometimes|string',
            'responsable_id' => 'nullable|integer|exists:tbl_empleado,id',
            'fecha_inicio'   => 'sometimes|date',
            'fecha_fin'      => 'sometimes|date',
            'progreso'       => 'sometimes|integer|between:0,100',
        ]);
        try {
            return DB::transaction(function () use ($request, $id) {
                $tarea = TblTareaProyecto::findOrFail($id);
                $tarea->update($request->only(['descripcion', 'responsable_id', 'fecha_inicio', 'fecha_fin', 'progreso']));
                return new ApiResponseResource(new MessageDTO(true, 'Tarea actualizada', 200, $tarea));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }

    public function destroy(int $id)
    {
        try {
            TblTareaProyecto::findOrFail($id)->delete();
            return new ApiResponseResource(new MessageDTO(true, 'Tarea eliminada', 200, null));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }
}
