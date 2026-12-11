<?php

namespace App\Http\Controllers;

use App\Http\Requests\PelangganRequest;
use App\Models\User;
use App\Services\PelangganService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelangganController extends Controller
{
    public function __construct(private PelangganService $pelanggan) {}

    public function index(Request $request): View
    {
        return view('pelanggan.index', [
            'daftar' => User::member()
            ->cari($request->query('q'))
            ->orderBy('nama')
            ->paginate(20)
            ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('pelanggan.form', ['pelanggan' => new User()]);
    }

    public function store(PelangganRequest $request): RedirectResponse
    {
        $this->pelanggan->buat($request->validated());

        return $this->berhasil('pelanggan.index', 'Pelanggan ditambahkan.');
    }

    public function edit(User $pelanggan): View
    {
        return view('pelanggan.form', ['pelanggan' => $pelanggan]);
    }

    public function update(PelangganRequest $request, User $pelanggan): RedirectResponse
    {
        $this->pelanggan->ubah($pelanggan, $request->validated());

        return $this->berhasil('pelanggan.index', 'Data pelanggan diperbarui.');
    }

    public function angkat(User $pelanggan): View
    {
        return view('pelanggan.angkat', ['pelanggan' => $pelanggan]);
    }

    public function angkatSimpan(Request $request, User $pelanggan): RedirectResponse
    {
        $data = $request->validate(['password' => ['nullable', 'string', 'min:8']]);

        $this->pelanggan->angkatMember($pelanggan, $data['password'] ?? null);

        return $this->berhasil('pelanggan.index', "{$pelanggan->nama} sekarang member.");
    }

    public function toggle(Request $request, User $pelanggan): RedirectResponse
    {
        $this->pelanggan->toggleAktif($pelanggan, $request->user());

        return $this->berhasil('pelanggan.index', 'Status akun diperbarui.');
    }

    public function destroy(User $pelanggan): RedirectResponse
    {
        $this->pelanggan->hapus($pelanggan);

        return $this->berhasil('pelanggan.index', 'Pelanggan dihapus.');
    }
}
