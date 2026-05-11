<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

use App\Models\Owner;
use App\Policies\OwnerPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [

        Owner::class => OwnerPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
