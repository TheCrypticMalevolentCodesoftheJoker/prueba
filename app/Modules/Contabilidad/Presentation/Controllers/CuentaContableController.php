<?php

namespace Modules\Contabilidad\Presentation\Controllers;

use App\Models\TblCuentaContable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class CuentaContableController extends Controller
{
    public function index()
    {
        try {
            $data = TblCuentaContable::orderBy('codigo')->get();
            return new ApiResponseResource(new MessageDTO(true, 'Cuentas contables obtenidas', 200, $data));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo'      => 'required|string|max:20|unique:tbl_cuenta_contable,codigo',
            'nombre'      => 'required|string|max:150',
            'tipo'        => 'required|string|in:activo,pasivo,patrimonio,ingreso,gasto',
            'descripcion' => 'nullable|string',
        ]);
        try {
            return DB::transaction(function () use ($request) {
                $record = TblCuentaContable::create($request->only(['codigo', 'nombre', 'tipo', 'descripcion']));
                return new ApiResponseResource(new MessageDTO(true, 'Cuenta contable creada', 201, $record));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function show(int $id)
    {
        try {
            $record = TblCuentaContable::find($id);
            if (!$record) return new ApiResponseResource(new MessageDTO(false, 'Cuenta no encontrada', 404, null));
            return new ApiResponseResource(new MessageDTO(true, 'Cuenta encontrada', 200, $record));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'nombre'      => 'sometimes|string|max:150',
            'tipo'        => 'sometimes|string|in:activo,pasivo,patrimonio,ingreso,gasto',
            'descripcion' => 'nullable|string',
        ]);
        try {
            return DB::transaction(function () use ($request, $id) {
                $record = TblCuentaContable::findOrFail($id);
                $record->update($request->only(['nombre', 'tipo', 'descripcion']));
                return new ApiResponseResource(new MessageDTO(true, 'Cuenta actualizada', 200, $record));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }

    public function destroy(int $id)
    {
        try {
            TblCuentaContable::findOrFail($id)->delete();
            return new ApiResponseResource(new MessageDTO(true, 'Cuenta eliminada', 200, null));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }
}
