<?php

namespace Modules\CRM\Presentation\Controllers;

use Illuminate\Routing\Controller;
use Modules\CRM\Application\Services\ClienteService;
use Modules\CRM\Application\Services\LeadService;
use Modules\CRM\Presentation\Requests\ClienteRequest;
use Modules\CRM\Presentation\Resources\ClienteResource;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class ClienteController extends Controller
{
    public function __construct(
        private ClienteService $service,
        private LeadService $leadService,
    ) {}

    public function index()
    {
        return new ApiResponseResource($this->service->list(), ClienteResource::class);
    }

    public function store(ClienteRequest $request)
    {
        $result = $this->service->create($request->validated());
        // Marcar lead como convertido tras crear cliente
        if ($result->success && isset($request->validated()['lead_id'])) {
            $this->leadService->update($request->lead_id, ['estado' => 'convertido']);
        }
        return new ApiResponseResource($result, ClienteResource::class);
    }

    public function show(int $id)
    {
        return new ApiResponseResource($this->service->findById($id), ClienteResource::class);
    }

    public function update(ClienteRequest $request, int $id)
    {
        return new ApiResponseResource($this->service->update($id, $request->validated()), ClienteResource::class);
    }

    public function destroy(int $id)
    {
        return new ApiResponseResource($this->service->delete($id));
    }
}
