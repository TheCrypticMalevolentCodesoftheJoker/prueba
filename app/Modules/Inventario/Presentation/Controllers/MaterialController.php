<?php

namespace Modules\Inventario\Presentation\Controllers;

use Illuminate\Routing\Controller;
use Modules\Inventario\Application\Services\MaterialService;
use Modules\Inventario\Presentation\Requests\MaterialRequest;
use Modules\Inventario\Presentation\Resources\MaterialResource;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class MaterialController extends Controller
{
    public function __construct(private MaterialService $service) {}

    public function index()
    {
        return new ApiResponseResource($this->service->list(), MaterialResource::class);
    }

    public function store(MaterialRequest $request)
    {
        return new ApiResponseResource($this->service->create($request->validated()), MaterialResource::class);
    }

    public function show(int $id)
    {
        return new ApiResponseResource($this->service->findById($id), MaterialResource::class);
    }

    public function update(MaterialRequest $request, int $id)
    {
        return new ApiResponseResource($this->service->update($id, $request->validated()), MaterialResource::class);
    }

    public function destroy(int $id)
    {
        return new ApiResponseResource($this->service->delete($id));
    }
}
