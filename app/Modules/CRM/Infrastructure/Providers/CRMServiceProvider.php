<?php

namespace Modules\CRM\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\CRM\Domain\Interfaces\ClienteInterface;
use Modules\CRM\Domain\Interfaces\LeadInterface;
use Modules\CRM\Infrastructure\Repositories\ClienteRepository;
use Modules\CRM\Infrastructure\Repositories\LeadRepository;

class CRMServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(LeadInterface::class,    LeadRepository::class);
        $this->app->bind(ClienteInterface::class, ClienteRepository::class);
    }
}
