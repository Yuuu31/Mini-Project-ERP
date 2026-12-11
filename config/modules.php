<?php

return [

    'dashboard'  => [
        'label' => 'Dashboard',
        'icon' => 'bi-grid-1x2',
        'roles' => ['OWNER', 'MEMBER'],
        'status' => 'aktif',
        'builtin' => true,
        'catatan' => null],

    'penjualan'  => [
        'label' => 'Penjualan',
        'icon' => 'bi-cart3',
        'roles' => ['OWNER'],
        'status' => 'aktif',
        'builtin' => false,
        'catatan' => null],

    'stok'       => [
        'label' => 'Stok Barang',
        'icon' => 'bi-box-seam',
        'roles' => ['OWNER'],
        'status' => 'aktif',
        'builtin' => false,
        'catatan' => null],

    'pembelian_utang' => [
        'label'    => 'Pembelian & Utang',
        'icon'     => 'bi-truck',
        'roles'    => ['OWNER'],
        'status'   => 'aktif',
        'builtin'  => false,

        'children' => [
            'pembelian' => [
                'label' => 'Pembelian',
                'icon' => 'bi-bag-plus',
                'route' => 'pembelian.index',
                'prefix' => 'pembelian'],

            'utang'     => [
                'label' => 'Utang',
                'icon' => 'bi-wallet2',
                'route' => 'utang.index',
                'prefix' =>
                'utang'],

            'supplier'  => [
                'label' => 'Supplier',
                'icon' => 'bi-building',
                'route' => 'supplier.index',
                'prefix' => 'supplier'],
        ],
    ],

    'rab'        => [
        'label' => 'RAB',
        'icon' => 'bi-clipboard-data',
        'roles' => ['OWNER'],
        'status' => 'aktif',
        'builtin' => false],

    'laporan'    => [
        'label' => 'Laporan',
        'icon' => 'bi-file-earmark-bar-graph',
        'roles' => ['OWNER'],
        'status' => 'aktif',
        'builtin' => false,
        'catatan' => 'Rekap penjualan per bulan.'],

    'pelanggan'  => [
        'label' => 'Pelanggan & Member',
        'icon' => 'bi-people',
        'roles' => ['OWNER'],
        'status' => 'aktif',
        'builtin' => false,
        'catatan' => null],

    'pengaturan' => [
        'label' => 'Pengaturan',
        'icon' => 'bi-gear',
        'roles' => ['OWNER'],
        'status' => 'aktif',
        'builtin' => false,
        'catatan' => 'Aturan member dan diskon.'],

    'riwayat'    => [
        'label' => 'Riwayat Belanja',
        'icon' => 'bi-receipt',
        'roles' => ['MEMBER'],
        'status' => 'aktif',
        'builtin' => false,
        'catatan' => null],
];
