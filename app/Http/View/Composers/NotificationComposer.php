<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class NotificationComposer
{
    public function compose(View $view)
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            $unreadNotifications = Auth::user()->unreadNotifications()->take(5)->get();
            $unreadNotificationsCount = Auth::user()->unreadNotifications()->count();
            $view->with('unreadNotifications', $unreadNotifications)
                ->with('unreadNotificationsCount', $unreadNotificationsCount);
        }
    }
}
