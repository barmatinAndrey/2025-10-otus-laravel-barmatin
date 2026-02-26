<?php

namespace App\Providers;

use App\Services\ChatGroupService;
use App\Services\ChatGroupServiceImpl;
use App\Services\UserService;
use App\Services\UserServiceImpl;
use Illuminate\Support\ServiceProvider;

class UserServiceProvider extends ServiceProvider
{

    public function register(): void
    {
        $this->app->bind(UserService::class, UserServiceImpl::class);
    }

    public function boot(): void
    {

    }
}
