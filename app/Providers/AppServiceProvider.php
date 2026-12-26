<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());
        URL::forceHttps($this->app->isProduction());

        Route::resourceVerbs(['create' => 'nova', 'edit' => 'editar']);

        Gate::define('review', fn (User $user) => $user->canReview());
        Gate::define('admin', fn (User $user) => $user->isAdmin());
    }
}
