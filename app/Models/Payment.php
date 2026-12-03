<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    public const JENIS_PENDAFTARAN = 'pendaftaran';

    public const JENIS_SPP = 'spp';

    public const STATUS_LABELS = [
        'belum_bayar' => 'Belum bayar',
        'menunggu_verifikasi' => 'Menunggu verifikasi',
        'lunas' => 'Lunas',
        'ditolak' => 'Bukti ditolak',
    ];

    public const METODE_LABELS = [
        'transfer' => 'Transfer Bank',
        'tunai' => 'Tunai',
    ];

    private const BULAN_ID = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    protected $fillable = [
        'santri_id',
        'jenis',
        'periode',
        'nomor_struk',
        'jumlah',
        'metode',
        'status',
        'bukti_transfer',
        'bukti_mime',
        'bukti_data',
        'catatan',
        'tanggal_bayar',
        'diverifikasi_oleh',
        'diverifikasi_pada',
    ];

    protected $hidden = [
        'bukti_data',
    ];

    protected $casts = [
        'tanggal_bayar' => 'datetime',
        'diverifikasi_pada' => 'datetime',
    ];

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function isLunas(): bool
    {
        return $this->status === 'lunas';
    }

    public function canUploadBukti(): bool
    {
        return in_array($this->status, ['belum_bayar', 'ditolak'], true);
    }

    public function hasBukti(): bool
    {
        return filled($this->bukti_transfer) || filled($this->bukti_data);
    }

    public function buktiResponse()
    {
        if (filled($this->bukti_data)) {
            $binary = base64_decode($this->bukti_data, true);
            abort_if($binary === false, 404);

            return response($binary, 200, [
                'Content-Type' => $this->bukti_mime ?: 'image/jpeg',
                'Content-Disposition' => 'inline',
                'Cache-Control' => 'private, max-age=3600',
            ]);
        }

        if (
            filled($this->bukti_transfer)
            && ! str_starts_with($this->bukti_transfer, 'db:')
            && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->bukti_transfer)
        ) {
            return \Illuminate\Support\Facades\Storage::disk('public')->response($this->bukti_transfer);
        }

        abort(404, 'File bukti transfer tidak ditemukan.');
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? str_replace('_', ' ', $this->status);
    }

    public function metodeLabel(): string
    {
        return self::METODE_LABELS[$this->metode] ?? '-';
    }

    public function periodeLabel(): string
    {
        if (! $this->periode || ! preg_match('/^(\d{4})-(\d{2})$/', $this->periode, $m)) {
            return $this->periode ?: '-';
        }

        $bulan = self::BULAN_ID[(int) $m[2]] ?? $m[2];

        return $bulan.' '.$m[1];
    }

    public function jenisLabel(): string
    {
        if ($this->jenis === self::JENIS_SPP) {
            return 'SPP Bulan '.$this->periodeLabel();
        }

        return 'Biaya Pendaftaran';
    }

    /**
     * Buat nomor struk unik format RM-YYYYMM-XXXX dengan 4 huruf kapital berbeda (tanpa I & O).
     */
    public static function generateNomorStruk(?\DateTimeInterface $date = null): string
    {
        $ym = ($date ?? now())->format('Ym');
        $letters = str_split('ABCDEFGHJKLMNPQRSTUVWXYZ');
        $count = count($letters);

        for ($attempt = 0; $attempt < 50; $attempt++) {
            $pool = $letters;
            $suffix = '';
            for ($i = 0; $i < 4; $i++) {
                $idx = random_int($i, $count - 1);
                [$pool[$i], $pool[$idx]] = [$pool[$idx], $pool[$i]];
                $suffix .= $pool[$i];
            }

            $candidate = sprintf('RM-%s-%s', $ym, $suffix);
            if (! static::where('nomor_struk', $candidate)->exists()) {
                return $candidate;
            }
        }

        throw new \RuntimeException('Gagal membuat nomor struk unik.');
    }

    public function markAsLunas(int $verifierId, string $metode, ?string $catatan = null): void
    {
        $now = now();
        $nomorStruk = $this->nomor_struk ?: static::generateNomorStruk($now);

        $this->update([
            'status' => 'lunas',
            'metode' => $metode,
            'nomor_struk' => $nomorStruk,
            'tanggal_bayar' => $this->tanggal_bayar ?? $now,
            'diverifikasi_oleh' => $verifierId,
            'diverifikasi_pada' => $now,
            'catatan' => $catatan !== null ? $catatan : $this->catatan,
        ]);

        // Terbitkan NIS otomatis saat pembayaran pendaftaran santri lanjut sudah lunas.
        if ($this->jenis === self::JENIS_PENDAFTARAN) {
            $santri = $this->santri;
            if ($santri && $santri->status === 'lanjut' && blank($santri->nis)) {
                $santri->issueNis();
            }
        }
    }
}
