<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web:      __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health:   '/up',
    )
    ->withProviders([
        // Auth module (full DDD - registered first for bindings)
        Modules\Autenticacion\Infrastructure\Providers\AutenticacionServiceProvider::class,

        // Business modules (DDD)
        Modules\CRM\Infrastructure\Providers\CRMServiceProvider::class,
        Modules\Venta\Infrastructure\Providers\VentaServiceProvider::class,
        Modules\Inventario\Infrastructure\Providers\InventarioServiceProvider::class,
        Modules\Compra\Infrastructure\Providers\CompraServiceProvider::class,
        Modules\Logistica\Infrastructure\Providers\LogisticaServiceProvider::class,
        Modules\Produccion\Infrastructure\Providers\ProduccionServiceProvider::class,
        Modules\Proyecto\Infrastructure\Providers\ProyectoServiceProvider::class,
        Modules\RRHH\Infrastructure\Providers\RRHHServiceProvider::class,
        Modules\Contabilidad\Infrastructure\Providers\ContabilidadServiceProvider::class,

        // Auto-loads all module routes
        Modules\Shared\Infrastructure\Providers\ModulesLoaderServiceProvider::class,
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {})
    ->create();
