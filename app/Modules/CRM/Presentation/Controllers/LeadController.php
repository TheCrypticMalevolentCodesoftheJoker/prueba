<?php

namespace Modules\CRM\Presentation\Controllers;

use Illuminate\Routing\Controller;
use Modules\CRM\Application\Services\LeadService;
use Modules\CRM\Presentation\Requests\LeadRequest;
use Modules\CRM\Presentation\Resources\LeadResource;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class LeadController extends Controller
{
    public function __construct(private LeadService $service) {}

    public function index()
    {
        return new ApiResponseResource($this->service->list(), LeadResource::class);
    }

    public function store(LeadRequest $request)
    {
        return new ApiResponseResource($this->service->create($request->validated()), LeadResource::class);
    }

    public function show(int $id)
    {
        return new ApiResponseResource($this->service->findById($id), LeadResource::class);
    }

    public function update(LeadRequest $request, int $id)
    {
        return new ApiResponseResource($this->service->update($id, $request->validated()), LeadResource::class);
    }

    public function destroy(int $id)
    {
        return new ApiResponseResource($this->service->delete($id));
    }
}
