<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // ===== التحكم في صلاحيات المدير =====
        Gate::define('admin', function ($user) {
            return $user->is_admin;
        });

        Gate::define('view-dashboard', function ($user) {
            return $user->is_admin || $user->hasPermission('view_dashboard');
        });

        // Redirect بعد تسجيل الدخول
        // (يتم التعامل معه في LoginRequest)
    }
}