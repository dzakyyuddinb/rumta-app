<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        $settings = Setting::allMap();

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'pendaftaran_dibuka' => ['nullable', 'in:0,1'],
            'biaya_pendaftaran' => ['required', 'integer', 'min:0', 'max:100000000'],
            'biaya_spp' => ['required', 'integer', 'min:0', 'max:100000000'],
            'bank_nama' => ['nullable', 'string', 'max:100'],
            'bank_rekening' => ['nullable', 'string', 'max:100'],
            'bank_atas_nama' => ['nullable', 'string', 'max:150'],
            'wa_bendahara' => ['nullable', 'string', 'max:25'],
            'instruksi_pembayaran' => ['nullable', 'string', 'max:1000'],
        ]);

        if (! array_key_exists('pendaftaran_dibuka', $data) || $data['pendaftaran_dibuka'] === null) {
            unset($data['pendaftaran_dibuka']);
        }

        Setting::setMany($data);

        return back()->with('ok', 'Pengaturan berhasil disimpan.');
    }

    public function togglePendaftaran()
    {
        $next = Setting::isPendaftaranDibuka() ? '0' : '1';
        Setting::setMany(['pendaftaran_dibuka' => $next]);

        return back()->with(
            'ok',
            $next === '1'
                ? 'Pendaftaran santri baru berhasil DIBUKA.'
                : 'Pendaftaran santri baru berhasil DITUTUP.'
        );
    }
}
