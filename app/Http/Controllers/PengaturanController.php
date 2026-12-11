<?php

namespace App\Http\Controllers;

use App\Http\Requests\PengaturanRequest;
use App\Models\MemberSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function index(): View
    {
        return view('pengaturan.index', ['setting' => MemberSetting::aktif()]);
    }

    public function update(PengaturanRequest $request): RedirectResponse
    {
        MemberSetting::ubah($request->toData());

        return $this->berhasil('pengaturan.index', 'Aturan member diperbarui.');
    }
}
