<?php

namespace Modules\RRHH\Presentation\Controllers;

use App\Models\TblCargo;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class CargoController extends Controller
{
    public function index()
    {
        try {
            $data = TblCargo::orderBy('id')->get();
            return new ApiResponseResource(new MessageDTO(true, 'Cargos obtenidos', 200, $data));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'       => 'required|string|max:100|unique:tbl_cargo,nombre',
            'salario_base' => 'required|numeric|min:0',
        ]);
        try {
            return DB::transaction(function () use ($request) {
                $cargo = TblCargo::create($request->only(['nombre', 'salario_base']));
                return new ApiResponseResource(new MessageDTO(true, 'Cargo creado', 201, $cargo));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function show(int $id)
    {
        try {
            $cargo = TblCargo::find($id);
            if (!$cargo) return new ApiResponseResource(new MessageDTO(false, 'Cargo no encontrado', 404, null));
            return new ApiResponseResource(new MessageDTO(true, 'Cargo encontrado', 200, $cargo));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'nombre'       => 'sometimes|string|max:100',
            'salario_base' => 'sometimes|numeric|min:0',
        ]);
        try {
            return DB::transaction(function () use ($request, $id) {
                $cargo = TblCargo::findOrFail($id);
                $cargo->update($request->only(['nombre', 'salario_base']));
                return new ApiResponseResource(new MessageDTO(true, 'Cargo actualizado', 200, $cargo));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }

    public function destroy(int $id)
    {
        try {
            TblCargo::findOrFail($id)->delete();
            return new ApiResponseResource(new MessageDTO(true, 'Cargo eliminado', 200, null));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }
}
