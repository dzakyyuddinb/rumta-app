<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Santri;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class SantriController extends Controller
{
    public function index(Request $request)
    {
        $santris = $this->filteredQuery($request)
            ->with(['user', 'payments'])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $counts = Santri::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $trialExpiringCount = Santri::where('status', 'trial')
            ->whereNotNull('trial_selesai')
            ->whereDate('trial_selesai', '<=', today()->addDays(7))
            ->count();

        return view('admin.santri.index', compact('santris', 'counts', 'trialExpiringCount'));
    }

    public function export(Request $request)
    {
        $santris = $this->filteredQuery($request)
            ->with(['user', 'payments'])
            ->latest()
            ->get();

        $filename = 'santri-rumta-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($santris) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar Microsoft Excel membaca teks dengan benar.
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'No', 'Nama Lengkap', 'Nama Panggilan', 'Jenis Kelamin',
                'Tempat Lahir', 'Tanggal Lahir', 'Umur', 'Pendidikan', 'Alamat',
                'Nama Wali', 'No. WhatsApp', 'Pekerjaan Wali',
                'Program', 'Kemampuan Awal', 'Email Akun',
                'Status', 'Mulai Percobaan', 'Selesai Percobaan',
                'Status Bayar Pendaftaran', 'Tanggal Daftar',
            ]);

            foreach ($santris as $i => $s) {
                $daftarPay = $s->payments->firstWhere('jenis', Payment::JENIS_PENDAFTARAN);
                fputcsv($out, array_map([$this, 'safeCsv'], [
                    $i + 1,
                    $s->nama_lengkap,
                    $s->nama_panggilan ?: '-',
                    $s->jenisKelaminLabel(),
                    $s->tempat_lahir ?: '-',
                    $s->tanggal_lahir?->format('Y-m-d') ?? '-',
                    $s->umur !== null ? $s->umur.' th' : '-',
                    $s->pendidikan ?: '-',
                    $s->alamat ?: '-',
                    $s->nama_wali ?: '-',
                    $s->no_wa ?: '-',
                    $s->pekerjaan_wali ?: '-',
                    $s->programLabel(),
                    $s->kemampuan_awal ?: '-',
                    $s->user?->email ?? '-',
                    $s->statusLabel(),
                    $s->trial_mulai?->format('Y-m-d') ?? '-',
                    $s->trial_selesai?->format('Y-m-d') ?? '-',
                    $daftarPay ? $daftarPay->statusLabel() : '-',
                    $s->created_at->format('Y-m-d'),
                ]));
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function show(Santri $santri)
    {
        $santri->load(['user', 'reviewer', 'payments.verifier']);
        $defaultSpp = (int) Setting::getValue('biaya_spp', 0);

        return view('admin.santri.show', compact('santri', 'defaultSpp'));
    }

    /** Ubah status: pending -> trial -> lanjut | tidak_lanjut */
    public function updateStatus(Request $request, Santri $santri)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,trial,lanjut,tidak_lanjut'],
            'catatan_guru' => ['nullable', 'string', 'max:1000'],
            'trial_mulai' => ['nullable', 'date'],
            'trial_selesai' => ['nullable', 'date', 'after_or_equal:trial_mulai'],
        ]);

        if ($data['status'] === 'trial') {
            if (empty($data['trial_mulai'])) {
                $data['trial_mulai'] = today()->toDateString();
            }
            if (empty($data['trial_selesai'])) {
                $data['trial_selesai'] = \Illuminate\Support\Carbon::parse($data['trial_mulai'])->addMonth()->toDateString();
            }
        }

        $santri->update($data + ['direview_oleh' => $request->user()->id]);

        // Santri yang dinyatakan lanjut otomatis dibuatkan tagihan pendaftaran sekali saja.
        if ($data['status'] === 'lanjut' && $santri->payments()->where('jenis', Payment::JENIS_PENDAFTARAN)->doesntExist()) {
            Payment::create([
                'santri_id' => $santri->id,
                'jenis' => Payment::JENIS_PENDAFTARAN,
                'jumlah' => (int) Setting::getValue('biaya_pendaftaran', config('rumta.biaya_pendaftaran', 0)),
            ]);
        }

        return back()->with('ok', 'Status santri berhasil diperbarui.');
    }

    public function verifyPayment(Request $request, Payment $payment)
    {
        abort_if($payment->isLunas(), 400, 'Pembayaran sudah lunas.');

        $payment->markAsLunas($request->user()->id, 'transfer');

        return back()->with('ok', 'Pembayaran transfer diverifikasi lunas. Struk '.$payment->nomor_struk.' diterbitkan.');
    }

    public function rejectPayment(Request $request, Payment $payment)
    {
        abort_if($payment->isLunas(), 400, 'Pembayaran yang sudah lunas tidak dapat ditolak.');

        $data = $request->validate([
            'catatan' => ['required', 'string', 'max:500'],
        ]);

        $payment->update([
            'status' => 'ditolak',
            'catatan' => $data['catatan'],
            'diverifikasi_oleh' => $request->user()->id,
        ]);

        return back()->with('ok', 'Bukti transfer ditolak. Santri dapat mengunggah ulang bukti baru.');
    }

    public function markTunai(Request $request, Payment $payment)
    {
        abort_if($payment->isLunas(), 400, 'Pembayaran sudah lunas.');

        $data = $request->validate([
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $payment->markAsLunas(
            $request->user()->id,
            'tunai',
            ($data['catatan'] ?? null) ?: 'Pembayaran tunai diterima guru'
        );

        return back()->with('ok', 'Pembayaran tunai dicatat lunas. Struk '.$payment->nomor_struk.' diterbitkan.');
    }

    public function storeSpp(Request $request, Santri $santri)
    {
        abort_unless($santri->status === 'lanjut', 403, 'Tagihan SPP hanya untuk santri berstatus Lanjut.');

        $data = $request->validate([
            'periode' => ['required', 'regex:/^\d{4}-\d{2}$/'],
            'jumlah' => ['required', 'integer', 'min:0', 'max:100000000'],
            'status_awal' => ['required', 'in:belum_bayar,lunas_tunai'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $exists = $santri->payments()
            ->where('jenis', Payment::JENIS_SPP)
            ->where('periode', $data['periode'])
            ->exists();

        if ($exists) {
            return back()->with('err', 'Tagihan SPP untuk periode '.$data['periode'].' sudah ada.');
        }

        $payment = Payment::create([
            'santri_id' => $santri->id,
            'jenis' => Payment::JENIS_SPP,
            'periode' => $data['periode'],
            'jumlah' => $data['jumlah'],
            'status' => 'belum_bayar',
        ]);

        if ($data['status_awal'] === 'lunas_tunai') {
            $payment->markAsLunas(
                $request->user()->id,
                'tunai',
                ($data['catatan'] ?? null) ?: 'Pembayaran SPP tunai diterima guru'
            );

            return back()->with('ok', 'SPP '.$payment->periodeLabel().' dicatat lunas tunai (Struk '.$payment->nomor_struk.').');
        }

        return back()->with('ok', 'Tagihan SPP '.$payment->periodeLabel().' berhasil dibuat.');
    }

    public function struk(Payment $payment)
    {
        abort_unless($payment->isLunas(), 404);

        $payment->load(['santri.user', 'verifier']);
        $settings = Setting::allMap();

        return view('payments.struk', [
            'payment' => $payment,
            'settings' => $settings,
            'backUrl' => route('admin.santri.show', $payment->santri_id),
        ]);
    }

    private function filteredQuery(Request $request): Builder
    {
        return Santri::query()
            ->when($request->filled('status'), fn (Builder $q) => $q->where('status', $request->string('status')))
            ->when($request->filled('program'), fn (Builder $q) => $q->where('program', $request->string('program')))
            ->when($request->filled('q'), function (Builder $q) use ($request) {
                $term = '%'.trim((string) $request->input('q')).'%';
                $q->where(function (Builder $sub) use ($term) {
                    $sub->where('nama_lengkap', 'like', $term)
                        ->orWhere('nama_panggilan', 'like', $term)
                        ->orWhere('nama_wali', 'like', $term)
                        ->orWhere('no_wa', 'like', $term)
                        ->orWhereHas('user', fn (Builder $u) => $u->where('email', 'like', $term));
                });
            });
    }

    private function safeCsv(mixed $value): string
    {
        $str = (string) $value;
        if ($str !== '' && in_array($str[0], ['=', '+', '-', '@'], true)) {
            return "'".$str;
        }

        return $str;
    }
}
