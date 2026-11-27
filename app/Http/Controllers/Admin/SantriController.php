<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Santri;
use Illuminate\Http\Request;

class SantriController extends Controller
{
    public function index(Request $request)
    {
        $santris = Santri::with('user')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $counts = Santri::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.santri.index', compact('santris', 'counts'));
    }

    public function show(Santri $santri)
    {
        $santri->load('user', 'payments');

        return view('admin.santri.show', compact('santri'));
    }

    /** Ubah status: pending -> trial -> lanjut | tidak_lanjut */
    public function updateStatus(Request $request, Santri $santri)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,trial,lanjut,tidak_lanjut'],
            'catatan_guru' => ['nullable', 'string'],
            'trial_mulai' => ['nullable', 'date'],
            'trial_selesai' => ['nullable', 'date', 'after_or_equal:trial_mulai'],
        ]);

        $santri->update($data + ['direview_oleh' => $request->user()->id]);

        // Santri yang dinyatakan lanjut otomatis dibuatkan tagihan (jumlah diatur nanti).
        if ($data['status'] === 'lanjut' && $santri->payments()->doesntExist()) {
            Payment::create([
                'santri_id' => $santri->id,
                'jumlah' => (int) config('rumta.biaya_pendaftaran', 0),
            ]);
        }

        return back()->with('ok', 'Status diperbarui.');
    }

    public function verifyPayment(Payment $payment)
    {
        $payment->update(['status' => 'lunas']);

        return back()->with('ok', 'Pembayaran diverifikasi.');
    }
}
