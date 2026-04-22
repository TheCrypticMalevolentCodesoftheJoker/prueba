<?php

namespace Modules\Venta\Presentation\Controllers;

use App\Models\TblProyecto;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;
use Modules\Venta\Application\Services\ContratoService;
use Modules\Venta\Presentation\Requests\ContratoRequest;
use Modules\Venta\Presentation\Resources\ContratoResource;

class ContratoController extends Controller
{
    public function __construct(private ContratoService $service) {}

    public function index()
    {
        return new ApiResponseResource($this->service->list(), ContratoResource::class);
    }

    public function store(ContratoRequest $request)
    {
        try {
            return DB::transaction(function () use ($request) {
                $result = $this->service->create($request->validated());

                if ($result->success) {
                    // Auto-crear proyecto asociado al contrato
                    TblProyecto::create([
                        'contrato_id'     => $result->payload->id,
                        'nombre'          => 'PROY-' . str_pad(TblProyecto::max('id') + 1, 5, '0', STR_PAD_LEFT),
                        'descripcion'     => "Proyecto del contrato {$result->payload->codigo}",
                        'monto_asignado'  => $result->payload->montoTotal,
                        'monto_ejecutado' => 0,
                        'estado'          => 'programado',
                    ]);
                }

                return new ApiResponseResource($result, ContratoResource::class);
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function show(int $id)
    {
        return new ApiResponseResource($this->service->findById($id), ContratoResource::class);
    }

    public function update(ContratoRequest $request, int $id)
    {
        return new ApiResponseResource($this->service->update($id, $request->validated()), ContratoResource::class);
    }

    public function destroy(int $id)
    {
        return new ApiResponseResource($this->service->delete($id));
    }
}
