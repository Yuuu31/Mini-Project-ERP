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

    /**
     * Menentukan rentang periode berdasarkan filter dashboard.
     */
    public static function dariFilter(
        ?string $preset = 'bulan_ini',
        ?string $tanggal = null,
        ?string $jenis = 'hari'
    ): array {
        $presetValid = [
            'hari_ini',
            'hari_kemarin',
            'minggu_ini',
            'minggu_kemarin',
            'bulan_ini',
            'bulan_kemarin',
            'pilih',
        ];

        $jenisValid = ['hari', 'minggu', 'bulan', 'tahun'];

        if (! in_array($preset, $presetValid, true)) {
            $preset = 'bulan_ini';
        }

        if (! in_array($jenis, $jenisValid, true)) {
            $jenis = 'hari';
        }

        $tanggal = $tanggal ?: now()->toDateString();

        if ($preset === 'pilih') {
            validator(
                compact('tanggal'),
                [
                    'tanggal' => [
                        'required',
                        'date_format:Y-m-d',
                        'before_or_equal:today',
                    ],
                ]
            )->validate();

            $tanggalPilihan = Carbon::createFromFormat('!Y-m-d', $tanggal);

            [$awal, $akhir] = match ($jenis) {
                'hari' => [
                    $tanggalPilihan->copy()->startOfDay(),
                    $tanggalPilihan->copy()->endOfDay(),
                ],

                'minggu' => [
                    $tanggalPilihan->copy()->startOfWeek(Carbon::MONDAY),
                    $tanggalPilihan->copy()->endOfWeek(Carbon::SUNDAY),
                ],

                'bulan' => [
                    $tanggalPilihan->copy()->startOfMonth(),
                    $tanggalPilihan->copy()->endOfMonth(),
                ],

                'tahun' => [
                    $tanggalPilihan->copy()->startOfYear(),
                    $tanggalPilihan->copy()->endOfYear(),
                ],
            };
        } else {
            [$awal, $akhir] = match ($preset) {
                'hari_ini' => self::hariIni(),
                'hari_kemarin' => self::kemarin(),
                'minggu_ini' => self::mingguIni(),
                'minggu_kemarin' => self::mingguLalu(),
                'bulan_ini' => self::bulanIni(),
                'bulan_kemarin' => self::bulanLalu(),
            };
        }

        return [
            'awal' => $awal,
            'akhir' => $akhir,
            'preset' => $preset,
            'tanggal' => $tanggal,
            'jenis' => $jenis,
        ];
    }

    /**
     * Mengambil batas awal dan akhir untuk query database.
     */
    public static function rentang(array $filter): array
    {
        return [
            $filter['awal'],
            $filter['akhir'],
        ];
    }
}
