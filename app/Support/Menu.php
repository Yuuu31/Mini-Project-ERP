<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Route;

class Menu
{
    public static function for(User $user): array
    {
        return collect(config('modules'))
            ->filter(fn (array $m) => in_array($user->role, $m['roles'], true))
            ->map(fn (array $m, string $key) => isset($m['children'])
            ? self::grup($m): self::tunggal($key, $m))
            ->values()
            ->all();
    }

    private static function tunggal(string $key, array $m): array
    {
        $route =($m['builtin'] ?? false) ? 'dashboard' : $key.'.index';

        return [
            'label'     => $m['label'],
            'icon'      => $m['icon'],
            'url'       => Route::has($route) ? route($route) : '#',
            'active'    => request()->routeIs($route),
            'segera'    => $m['status'] === 'segera',
            'children'  => [],
        ];
    }

    private static function grup(array $m): array
    {
        $anak = collect($m['children'])->map(function (array $c) {
            $route = $c['route'];

            return [
                'label'  => $c['label'],
                'icon'   => $c['icon'],
                'url'    => Route::has($route) ? route($route) : '#',
                'active' => request()->routeIs($c['prefix'].'.*'),
            ];
        })->values()->all();

        return [
            'label'     => $m['label'],
            'icon'      => $m['icon'],
            'url'       => null,
            'active'    => collect($anak)->contains('active', true),
            'segera'    => false,
            'children'  => $anak,
        ];
    }
}

