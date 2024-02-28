<?php

namespace App\Providers;

use App\Models\MonitoringKegiatan;
use App\Models\MonitoringSTOperator;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Gate::define('master-data', function (User $user) {
            return $user->roles->contains('name', Role::TYPE['operator']);
        });

        Gate::define('form-monitoring', function (User $user) {
            return $user->roles->contains('name', Role::TYPE['operator']);
        });

        Gate::define('monitoring-anggaran', function (User $user) {
            return $user->roles->contains('name', Role::TYPE['operator']);
        });

        Gate::define('monitoring-kegiatan', function (User $user) {
            return $user->roles->contains('name', Role::TYPE['inspectorat']) ||  $user->roles->contains('name', Role::TYPE['User']);
        });

        Gate::define('form-monitoring-kegiatan', function (User $user, MonitoringSTOperator $data) {
            return $user->roles->contains('name', Role::TYPE['User']) && $data->users->contains('user_id', $user->id);
        });

        Gate::define('monitoring-tindak-lanjut', function (User $user) {
            return  $user->roles->contains('name', Role::TYPE['User']) || $user->roles->contains('name', Role::TYPE['operator']);
        });
    }
}
