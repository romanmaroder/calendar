<?php

namespace App\Providers;

use App\Repositories\Contracts\BranchRepositoryInterface;
use App\Repositories\Contracts\ClientAvailabilityRepositoryInterface;
use App\Repositories\Contracts\ClientRepositoryInterface;
use App\Repositories\Contracts\CompanyRepositoryInterface;
use App\Repositories\Contracts\DiscountRepositoryInterface;
use App\Repositories\Contracts\ServiceGroupRepositoryInterface;
use App\Repositories\Contracts\ServicePriceHistoryRepositoryInterface;
use App\Repositories\Contracts\ServicePriceScheduleRepositoryInterface;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use App\Repositories\Contracts\UserMasterServiceRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Eloquent\ClientAvailabilityRepository;
use App\Repositories\Eloquent\DiscountRepository;
use App\Repositories\Eloquent\ServiceGroupRepository;
use App\Repositories\Eloquent\ServicePriceHistoryRepository;
use App\Repositories\Eloquent\ServicePriceScheduleRepository;
use App\Repositories\Eloquent\ServiceRepository;
use App\Repositories\Eloquent\UserMasterServiceRepository;
use App\Repositories\EloquentBranchRepository;
use App\Repositories\EloquentClientRepository;
use App\Repositories\EloquentCompanyRepository;
use App\Repositories\EloquentUserRepository;
use App\Services\BranchUserService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);
        $this->app->bind(BranchUserService::class, function ($app) {
            return new BranchUserService(
                $app->make(UserRepositoryInterface::class)
            );
        });
        $this->app->bind(BranchRepositoryInterface::class, EloquentBranchRepository::class);
        $this->app->bind(CompanyRepositoryInterface::class, EloquentCompanyRepository::class);
        $this->app->bind(
            ServiceGroupRepositoryInterface::class,
            ServiceGroupRepository::class
        );

        $this->app->bind(
            ServiceRepositoryInterface::class,
            ServiceRepository::class
        );

        $this->app->bind(
            UserMasterServiceRepositoryInterface::class,
            UserMasterServiceRepository::class
        );

        $this->app->bind(
            ClientRepositoryInterface::class,
            EloquentClientRepository::class
        );

        $this->app->bind(
            ClientAvailabilityRepositoryInterface::class,
            ClientAvailabilityRepository::class
        );

        $this->app->bind(
            ServicePriceHistoryRepositoryInterface::class,
            ServicePriceHistoryRepository::class
        );

        $this->app->bind(
            DiscountRepositoryInterface::class,
            DiscountRepository::class
        );
        $this->app->bind(
            ServicePriceScheduleRepositoryInterface::class,
            ServicePriceScheduleRepository::class
        );

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::preventSilentlyDiscardingAttributes($this->app->isLocal());
    }
}
