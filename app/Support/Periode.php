<?php

namespace App\Support;

use Carbon\Carbon;

class Periode
{
    /**
     * Mengambil rentang hari ini.
     */
    public static function hariIni(): array
    {
        $awal = now()->startOfDay();

        return [
            $awal,
            $awal->copy()->endOfDay(),
        ];
    }

    /**
     * Mengambil rentang kemarin.
     */
    public static function kemarin(): array
    {
        $awal = now()->subDay()->startOfDay();

        return [
            $awal,
            $awal->copy()->endOfDay(),
        ];
    }

    /**
     * Mengambil rentang minggu ini (Senin - Minggu).
     */
    public static function mingguIni(): array
    {
        $awal = now()->startOfWeek(Carbon::MONDAY);

        return [
            $awal,
            $awal->copy()->endOfWeek(Carbon::SUNDAY),
        ];
    }

    /**
     * Mengambil rentang minggu lalu (Senin - Minggu).
     */
    public static function mingguLalu(): array
    {
        $awal = now()
            ->startOfWeek(Carbon::MONDAY)
            ->subWeek();

        return [
            $awal,
            $awal->copy()->endOfWeek(Carbon::SUNDAY),
        ];
    }

    /**
     * Mengambil rentang bulan ini.
     */
    public static function bulanIni(): array
    {
        $awal = now()->startOfMonth();

        return [
            $awal,
            $awal->copy()->endOfMonth(),
        ];
    }

    /**
     * Mengambil rentang bulan lalu.
     */
    public static function bulanLalu(): array
    {
        $awal = now()->subMonthNoOverflow()->startOfMonth();

        return [
            $awal,
            $awal->copy()->endOfMonth(),
        ];
    }

    /**
     * Menentukan indeks minggu dalam bulan (0-3).
     * Minggu 1 = tanggal 1-7.
     * Minggu 2 = tanggal 8-14.
     * Minggu 3 = tanggal 15-21.
     * Minggu 4 = tanggal 22 sampai akhir bulan.
     */
    public static function indexMinggu($tanggal): int
    {
        return min(
            intdiv(Carbon::parse($tanggal)->day - 1, 7),
            3
        );
    }
}
