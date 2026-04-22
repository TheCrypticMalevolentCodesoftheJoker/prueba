<?php

namespace Modules\Inventario\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Inventario\Domain\Interfaces\AlmacenInterface;
use Modules\Inventario\Domain\Interfaces\MaterialInterface;
use Modules\Inventario\Infrastructure\Repositories\AlmacenRepository;
use Modules\Inventario\Infrastructure\Repositories\MaterialRepository;

class InventarioServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AlmacenInterface::class,  AlmacenRepository::class);
        $this->app->bind(MaterialInterface::class, MaterialRepository::class);
    }
}
