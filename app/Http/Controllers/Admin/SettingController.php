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
            'biaya_pendaftaran' => ['required', 'integer', 'min:0', 'max:100000000'],
            'biaya_spp' => ['required', 'integer', 'min:0', 'max:100000000'],
            'bank_nama' => ['nullable', 'string', 'max:100'],
            'bank_rekening' => ['nullable', 'string', 'max:100'],
            'bank_atas_nama' => ['nullable', 'string', 'max:150'],
            'wa_bendahara' => ['nullable', 'string', 'max:25'],
            'instruksi_pembayaran' => ['nullable', 'string', 'max:1000'],
        ]);

        Setting::setMany($data);

        return back()->with('ok', 'Pengaturan biaya & pembayaran berhasil disimpan.');
    }
}
