<?php

namespace Modules\RRHH\Presentation\Controllers;

use App\Models\TblAsistenciaDetalle;
use App\Models\TblAsistencium;
use App\Models\TblEmpleado;
use App\Models\TblEquipoOperativo;
use App\Models\TblEquipoOperativoDetalle;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class EmpleadoController extends Controller
{
    public function index()
    {
        try {
            $data = TblEmpleado::with('tbl_cargo')->orderBy('id')->get();
            return new ApiResponseResource(new MessageDTO(true, 'Empleados obtenidos', 200, $data));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'cargo_id'      => 'required|integer|exists:tbl_cargo,id',
            'dni'           => 'required|string|size:8|unique:tbl_empleado,dni',
            'nombres'       => 'required|string|max:100',
            'apellidos'     => 'required|string|max:100',
            'email'         => 'required|email|unique:tbl_empleado,email',
            'telefono'      => 'nullable|string|max:20',
            'direccion'     => 'nullable|string|max:250',
            'fecha_ingreso' => 'required|date',
        ]);
        try {
            return DB::transaction(function () use ($request) {
                $emp = TblEmpleado::create(array_merge(
                    $request->only(['cargo_id', 'dni', 'nombres', 'apellidos', 'email', 'telefono', 'direccion', 'fecha_ingreso']),
                    ['estado' => 'activo']
                ));
                return new ApiResponseResource(new MessageDTO(true, "Empleado {$emp->nombres} registrado", 201, $emp));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function show(int $id)
    {
        try {
            $emp = TblEmpleado::with('tbl_cargo')->find($id);
            if (!$emp) return new ApiResponseResource(new MessageDTO(false, 'Empleado no encontrado', 404, null));
            return new ApiResponseResource(new MessageDTO(true, 'Empleado encontrado', 200, $emp));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'cargo_id'  => 'sometimes|integer|exists:tbl_cargo,id',
            'nombres'   => 'sometimes|string|max:100',
            'apellidos' => 'sometimes|string|max:100',
            'email'     => 'sometimes|email',
            'telefono'  => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:250',
            'estado'    => 'sometimes|string|in:activo,inactivo',
        ]);
        try {
            return DB::transaction(function () use ($request, $id) {
                $emp = TblEmpleado::findOrFail($id);
                $emp->update($request->only(['cargo_id', 'nombres', 'apellidos', 'email', 'telefono', 'direccion', 'estado']));
                return new ApiResponseResource(new MessageDTO(true, 'Empleado actualizado', 200, $emp));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }

    public function destroy(int $id)
    {
        try {
            $emp = TblEmpleado::findOrFail($id);
            $emp->update(['estado' => 'inactivo']);
            return new ApiResponseResource(new MessageDTO(true, 'Empleado desactivado', 200, null));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }

    public function indexVendedores()
    {
        return $this->porCargo(4, 'vendedores');
    }

    public function indexSupervisores()
    {
        return $this->porCargo(2, 'supervisores');
    }

    public function indexChofer()
    {
        return $this->porCargo(5, 'choferes');
    }

    public function indexTecnicos()
    {
        return $this->porCargo(3, 'técnicos');
    }

    private function porCargo(int $cargoId, string $label)
    {
        try {
            $data = TblEmpleado::with('tbl_cargo')->where('cargo_id', $cargoId)->orderBy('id')->get();
            return new ApiResponseResource(new MessageDTO(true, ucfirst($label) . ' obtenidos', 200, $data));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function asignarEquipoOperativo(Request $request)
    {
        $request->validate([
            'nombre'       => 'required|string|max:150',
            'proyecto_id'  => 'nullable|integer|exists:tbl_proyecto,id',
            'empleado_ids' => 'required|array|min:1',
            'empleado_ids.*' => 'integer|exists:tbl_empleado,id',
        ]);
        try {
            return DB::transaction(function () use ($request) {
                $equipo = TblEquipoOperativo::create([
                    'nombre'      => $request->nombre,
                    'proyecto_id' => $request->proyecto_id,
                    'estado'      => 'activo',
                ]);
                foreach ($request->empleado_ids as $empId) {
                    TblEquipoOperativoDetalle::create(['equipo_operativo_id' => $equipo->id, 'empleado_id' => $empId]);
                }
                return new ApiResponseResource(new MessageDTO(true, "Equipo '{$equipo->nombre}' creado", 201, $equipo));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function consultarEquipoOperativo()
    {
        try {
            $equipos = TblEquipoOperativo::with(['tbl_equipo_operativo_detalles.tbl_empleado', 'tbl_proyecto:id,nombre'])->orderBy('id')->get();
            return new ApiResponseResource(new MessageDTO(true, 'Equipos obtenidos', 200, $equipos));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function registrarAsistencia(Request $request)
    {
        $request->validate([
            'equipo_operativo_id' => 'required|integer|exists:tbl_equipo_operativo,id',
            'detalles'            => 'required|array|min:1',
            'detalles.*.empleado_id' => 'required|integer|exists:tbl_empleado,id',
            'detalles.*.estado'      => 'required|string|in:presente,ausente,tardanza,permiso',
            'detalles.*.horas_extra' => 'nullable|numeric|min:0',
            'detalles.*.observacion' => 'nullable|string',
        ]);
        try {
            return DB::transaction(function () use ($request) {
                $asistencia = TblAsistencium::create([
                    'equipo_operativo_id' => $request->equipo_operativo_id,
                    'fecha'               => now()->toDateString(),
                ]);
                foreach ($request->detalles as $d) {
                    TblAsistenciaDetalle::create([
                        'asistencia_id' => $asistencia->id,
                        'empleado_id'   => $d['empleado_id'],
                        'estado'        => $d['estado'],
                        'horas_extra'   => $d['horas_extra'] ?? 0,
                        'observacion'   => $d['observacion'] ?? null,
                    ]);
                }
                return new ApiResponseResource(new MessageDTO(true, 'Asistencia registrada', 201, $asistencia));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function consultarAsistencia()
    {
        try {
            $data = TblAsistencium::with(['tbl_equipo_operativo:id,nombre', 'tbl_asistencia_detalles.tbl_empleado'])->orderBy('fecha', 'desc')->get();
            return new ApiResponseResource(new MessageDTO(true, 'Asistencias obtenidas', 200, $data));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }
}
