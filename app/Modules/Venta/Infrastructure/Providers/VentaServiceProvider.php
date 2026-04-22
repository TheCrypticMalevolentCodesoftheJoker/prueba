<?php

namespace Modules\Venta\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Venta\Domain\Interfaces\ContratoInterface;
use Modules\Venta\Infrastructure\Repositories\ContratoRepository;

class VentaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ContratoInterface::class, ContratoRepository::class);
    }
}
