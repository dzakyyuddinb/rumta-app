<?php

namespace App\Http\Controllers\Santri;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $santri = $request->user()->santri->load([
            'payments' => fn ($q) => $q->select([
                'id', 'santri_id', 'jenis', 'periode', 'nomor_struk', 'jumlah',
                'metode', 'status', 'bukti_transfer', 'bukti_mime', 'catatan',
                'tanggal_bayar', 'diverifikasi_oleh', 'diverifikasi_pada',
                'created_at', 'updated_at',
            ])->with('verifier'),
        ]);
        $settings = Setting::allMap();

        return view('santri.dashboard', compact('santri', 'settings'));
    }

    public function editForm(Request $request)
    {
        return view('santri.formulir', ['santri' => $request->user()->santri]);
    }

    public function updateForm(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nama_panggilan' => ['nullable', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'pendidikan' => ['nullable', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:1000'],
            'nama_wali' => ['required', 'string', 'max:255'],
            'no_wa' => ['required', 'string', 'min:9', 'max:25', 'regex:/^[0-9+\-\s]+$/'],
            'pekerjaan_wali' => ['nullable', 'string', 'max:100'],
            'program' => ['required', 'in:iqro,alquran,diniyyah'],
            'kemampuan_awal' => ['nullable', 'string', 'max:255'],
        ], [
            'no_wa.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, tanda + atau -.',
        ]);

        $user = $request->user();
        $user->santri->update($data);

        if ($user->name !== $data['nama_lengkap']) {
            $user->update(['name' => $data['nama_lengkap']]);
        }

        return redirect()->route('santri.dashboard')->with('ok', 'Formulir data santri berhasil disimpan.');
    }

    public function uploadBukti(Request $request, Payment $payment)
    {
        $santri = $request->user()->santri;
        abort_unless(
            $payment->santri_id === $santri->id
                && $santri->status === 'lanjut'
                && $payment->canUploadBukti(),
            403
        );

        $request->validate(['bukti' => ['required', 'image', 'max:2048']]);

        $file = $request->file('bukti');
        $mime = $file->getMimeType() ?: 'image/jpeg';

        $payment->update([
            'bukti_transfer' => 'db:'.$file->hashName(),
            'bukti_mime' => $mime,
            'bukti_data' => base64_encode($file->get()),
            'metode' => 'transfer',
            'status' => 'menunggu_verifikasi',
            'catatan' => null,
            'tanggal_bayar' => now(),
        ]);

        return back()->with('ok', 'Bukti transfer terkirim, menunggu verifikasi guru.');
    }

    public function showBukti(Request $request, Payment $payment)
    {
        $santri = $request->user()->santri;
        abort_unless($santri && $payment->santri_id === $santri->id, 403);

        return $payment->buktiResponse();
    }

    public function struk(Request $request, Payment $payment)
    {
        $santri = $request->user()->santri;
        abort_unless($payment->santri_id === $santri->id && $payment->isLunas(), 403);

        $payment->load(['santri.user', 'verifier']);
        $settings = Setting::allMap();

        return view('payments.struk', [
            'payment' => $payment,
            'settings' => $settings,
            'backUrl' => route('santri.dashboard'),
        ]);
    }

    public function kartu(Request $request)
    {
        $santri = $request->user()->santri()->with('user')->firstOrFail();
        abort_unless($santri->hasKartuSantri(), 403, 'Kartu santri tersedia setelah lulus masa percobaan dan pembayaran pendaftaran lunas.');

        return view('santri.kartu', [
            'santri' => $santri,
            'settings' => Setting::allMap(),
            'backUrl' => route('santri.dashboard'),
        ]);
    }
}
