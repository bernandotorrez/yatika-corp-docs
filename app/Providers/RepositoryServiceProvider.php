<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Repository Interfaces
use App\Repositories\Interfaces\DocumentRepositoryInterface;
use App\Repositories\Interfaces\NumberSequenceRepositoryInterface;
use App\Repositories\Interfaces\ApprovalRepositoryInterface;
use App\Repositories\Interfaces\RoleRepositoryInterface;
use App\Repositories\Interfaces\CompanyRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Interfaces\MasterDataRepositoryInterface;

// Service Interfaces
use App\Services\Interfaces\NumberGeneratorServiceInterface;
use App\Services\Interfaces\DocumentServiceInterface;
use App\Services\Interfaces\ApprovalServiceInterface;
use App\Services\Interfaces\SearchServiceInterface;
use App\Services\Interfaces\AIClassificationServiceInterface;
use App\Services\Interfaces\RBACServiceInterface;
use App\Services\Interfaces\CompanyServiceInterface;
use App\Services\Interfaces\MasterDataServiceInterface;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * All of the container bindings that should be registered.
     *
     * @var array<string, string>
     */
    public array $bindings = [
        // Repository bindings
        DocumentRepositoryInterface::class => \App\Repositories\DocumentRepository::class,
        NumberSequenceRepositoryInterface::class => \App\Repositories\NumberSequenceRepository::class,
        ApprovalRepositoryInterface::class => \App\Repositories\ApprovalRepository::class,
        RoleRepositoryInterface::class => \App\Repositories\RoleRepository::class,
        CompanyRepositoryInterface::class => \App\Repositories\CompanyRepository::class,
        UserRepositoryInterface::class => \App\Repositories\UserRepository::class,

        // Service bindings
        NumberGeneratorServiceInterface::class => \App\Services\NumberGeneratorService::class,
        DocumentServiceInterface::class => \App\Services\DocumentService::class,
        ApprovalServiceInterface::class => \App\Services\ApprovalService::class,
        SearchServiceInterface::class => \App\Services\SearchService::class,
        AIClassificationServiceInterface::class => \App\Services\AIClassificationService::class,
        RBACServiceInterface::class => \App\Services\RBACService::class,
        CompanyServiceInterface::class => \App\Services\CompanyService::class,
        MasterDataServiceInterface::class => \App\Services\MasterDataService::class,
        MasterDataRepositoryInterface::class => \App\Repositories\MasterDataRepository::class,
    ];

    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
