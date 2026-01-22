<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Interfaces\User\UserCatalogueServiceInterface;
use App\Services\Interfaces\BaseServiceInterface;
use App\Services\impl\V1\User\UserCataloguesServices;
use App\Services\impl\V1\BaseServices;
use Illuminate\Http\Resources\Json\JsonResource;
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            UserCatalogueServiceInterface::class,
            UserCataloguesServices::class
        );

        $this->app->bind(
            BaseServiceInterface::class,
            BaseServices::class
        );
    }

    public function boot(): void
    {
        JsonResource::withoutWrapping();
    }
}
