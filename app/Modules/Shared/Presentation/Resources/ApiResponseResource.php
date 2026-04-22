<?php

namespace Modules\Shared\Presentation\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Shared\Application\DTOs\MessageDTO;

class ApiResponseResource extends JsonResource
{
    private ?string $resourceClass;

    public function __construct($resource, ?string $resourceClass = null)
    {
        parent::__construct($resource);
        $this->resourceClass = $resourceClass;
    }

    public function toArray($request): array
    {
        if ($this->resource instanceof MessageDTO) {
            $payload = $this->resource->payload;

            if ($this->resourceClass && $payload !== null) {
                $payload = is_array($payload)
                    ? $this->resourceClass::collection(collect($payload))
                    : new $this->resourceClass($payload);
            }

            return [
                'success' => $this->resource->success,
                'code'    => $this->resource->code,
                'message' => $this->resource->message,
                'payload' => $payload,
            ];
        }

        $payload = ($this->resourceClass && is_array($this->resource))
            ? $this->resourceClass::collection(collect($this->resource))
            : $this->resource;

        return [
            'success' => true,
            'code'    => 200,
            'message' => 'OK',
            'payload' => $payload,
        ];
    }

    public function toResponse($request)
    {
        $httpCode = ($this->resource instanceof MessageDTO) ? $this->resource->code : 200;
        // Ensure code is a valid HTTP status code
        if ($httpCode < 100 || $httpCode > 599) {
            $httpCode = 500;
        }
        return response()->json($this->toArray($request), $httpCode);
    }
}
