<?php

namespace App\Providers;

use App\Services\ChatGroupService;
use App\Services\ChatGroupServiceImpl;
use Illuminate\Support\ServiceProvider;

class ChatGroupServiceProvider extends ServiceProvider
{

    public function register(): void
    {
        $this->app->bind(ChatGroupService::class, ChatGroupServiceImpl::class);
    }

    public function boot(): void
    {

    }
}
