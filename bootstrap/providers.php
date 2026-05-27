<?php

use App\Providers\AppServiceProvider;
use App\Providers\PermissionViewServiceProvider;
use App\Providers\RepositoryServiceProvider;

return [
    AppServiceProvider::class,
    RepositoryServiceProvider::class,
    PermissionViewServiceProvider::class,
];
