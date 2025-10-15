<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositoryinterface\UserRepositoryInreface;
use App\Repository\DBUsersRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            UserRepositoryInreface::class,
            DBUsersRepository::class

        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
