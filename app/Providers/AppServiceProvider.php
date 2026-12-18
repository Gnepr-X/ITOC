<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Politique générale de sécurité des mots de passe.
        Password::defaults(function () {
            return Password::min(12)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols();
        });

        // Gestion des privilèges Super Admin.
        Gate::before(function ($user, $ability) {

            // Cette permission doit être vérifiée explicitement.
            if ($ability === 'acces-wifis.password.view') {
                return null;
            }

            // Le Super Admin conserve tous ses autres privilèges.
            return $user->hasRole('Super Admin') ? true : null;
        });
    }
}