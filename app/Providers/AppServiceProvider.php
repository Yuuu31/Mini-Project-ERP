<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use App\Services\NotifikasiStokService;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        //Satu rule: request ke api/* adalah API (respons JSON), selain itu web
        Request::macro('isApi', fn () => $this->is('api/*'));

        // OWNER memegang semua hak akses. Pemeriksaan lain tetap berjalan untuk peran lain.
        Gate::before(fn (?User $user) => $user->isOwner() ? true : null);
        Gate::define('owner', fn (?User $user) => (bool) $user?->isOwner());
    }

    public function register(): void
    {
        // Satu instance yang sama untuk catat() dan selesai() dalam satu proses
        $this->app->singleton(NotifikasiStokService::class);
    }
}
