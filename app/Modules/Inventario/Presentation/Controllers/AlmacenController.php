<?php

namespace Modules\Inventario\Presentation\Controllers;

use Illuminate\Routing\Controller;
use Modules\Inventario\Application\Services\AlmacenService;
use Modules\Inventario\Presentation\Requests\AlmacenRequest;
use Modules\Inventario\Presentation\Resources\AlmacenResource;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class AlmacenController extends Controller
{
    public function __construct(private AlmacenService $service) {}

    public function index()
    {
        return new ApiResponseResource($this->service->list(), AlmacenResource::class);
    }

    public function store(AlmacenRequest $request)
    {
        return new ApiResponseResource($this->service->create($request->validated()), AlmacenResource::class);
    }

    public function show(int $id)
    {
        return new ApiResponseResource($this->service->findById($id), AlmacenResource::class);
    }

    public function update(AlmacenRequest $request, int $id)
    {
        return new ApiResponseResource($this->service->update($id, $request->validated()), AlmacenResource::class);
    }

    public function destroy(int $id)
    {
        return new ApiResponseResource($this->service->delete($id));
    }
}
