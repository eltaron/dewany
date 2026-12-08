<?php

namespace Modules\Meetings\Providers;

use Illuminate\Support\ServiceProvider;

class MeetingsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->register(Filament\AdminPanelProvider::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(module_path('Meetings', 'database/migrations'));
        $this->loadViewsFrom(module_path('Meetings', 'resources/views'), 'meetings');
        $this->app['view']->addLocation(module_path('Meetings', 'resources/views'));

        // طباعة بيانات دخول موظف (زر "طباعة" في شاشة موظفي الاجتماعات).
        \Illuminate\Support\Facades\Route::middleware(['web', 'auth'])
            ->get('meetings-print/users/{user}', function (\App\Models\User $user) {
                abort_unless(auth()->user()?->is_active && auth()->user()->can('view_user'), 403);

                return view('meetings::print.user-credentials', compact('user'));
            })
            ->name('meetings.users.print');
    }
}
