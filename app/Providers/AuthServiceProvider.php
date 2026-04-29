<?php

namespace App\Providers;

use App\Models\SalesPage;
use App\Policies\SalesPagePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        SalesPage::class => SalesPagePolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}