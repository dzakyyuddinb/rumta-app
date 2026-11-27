<?php

namespace App\Http\Controllers\Santri;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $santri = $request->user()->santri->load('payments');

        return view('santri.dashboard', compact('santri'));
    }

    public function editForm(Request $request)
    {
        return view('santri.formulir', ['santri' => $request->user()->santri]);
    }

    public function updateForm(Request $request)
    {
        // TODO: tambah field data diri saat daftar kolom sudah final.
        $data = $request->validate(['nama_lengkap' => ['required', 'string', 'max:255']]);
        $request->user()->santri->update($data);

        return redirect()->route('santri.dashboard')->with('ok', 'Data disimpan.');
    }

    public function uploadBukti(Request $request, Payment $payment)
    {
        $santri = $request->user()->santri;
        abort_unless($payment->santri_id === $santri->id && $santri->status === 'lanjut', 403);

        $request->validate(['bukti' => ['required', 'image', 'max:2048']]);

        $payment->update([
            'bukti_transfer' => $request->file('bukti')->store('bukti', 'public'),
            'status' => 'menunggu_verifikasi',
            'tanggal_bayar' => now(),
        ]);

        return back()->with('ok', 'Bukti terkirim, menunggu verifikasi.');
    }
}
