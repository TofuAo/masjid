<?php

namespace App\Providers;

use App\Models\Announcement;
use App\Models\Exam;
use App\Models\Fee;
use App\Models\Kelas;
use App\Models\ResitApplication;
use App\Models\Setting;
use App\Models\User;
use App\Observers\AuditObserver;
use App\Services\Audit;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // The masjid is in Malaysia: "today" must follow local time.
        date_default_timezone_set('Asia/Kuala_Lumpur');

        // Malay is the default language. The SetLocale middleware switches it per session.
        app()->setLocale('ms');

        // Password reset links are valid for 24 hours (per the workflow docs).
        config(['auth.passwords.users.expire' => 1440]);

        foreach ([User::class, Kelas::class, Fee::class, Exam::class, Setting::class, Announcement::class, ResitApplication::class] as $model) {
            $model::observe(AuditObserver::class);
        }

        Event::listen(Login::class, fn (Login $e) => Audit::log('login', $e->user, 'Login '.$e->user->nama));
        Event::listen(Logout::class, fn (Logout $e) => $e->user ? Audit::log('logout', $e->user, 'Logout '.$e->user->nama) : null);
    }
}