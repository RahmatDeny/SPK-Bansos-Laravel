<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Http\View\Composers\NotificationComposer;

class ComposerServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Menargetkan layout utama
        View::composer('layouts.app', NotificationComposer::class);
    }
}
