<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Santri extends Model
{
    public const PROGRAMS = [
        'iqro' => "Iqro'",
        'alquran' => "Al-Qur'an",
        'diniyyah' => 'Diniyyah',
    ];

    public const STATUS_LABELS = [
        'pending' => 'Pending',
        'trial' => 'Masa percobaan',
        'lanjut' => 'Lanjut',
        'tidak_lanjut' => 'Tidak lanjut',
    ];

    protected $fillable = [
        'user_id',
        'nis',
        'nis_diterbitkan_pada',
        'nama_lengkap',
        'nama_panggilan',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'pendidikan',
        'alamat',
        'nama_wali',
        'no_wa',
        'pekerjaan_wali',
        'program',
        'kemampuan_awal',
        'status',
        'trial_mulai',
        'trial_selesai',
        'catatan_guru',
        'direview_oleh',
    ];

    protected $casts = [
        'nis_diterbitkan_pada' => 'datetime',
        'tanggal_lahir' => 'date',
        'trial_mulai' => 'date',
        'trial_selesai' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'direview_oleh');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class)->latest();
    }

    public function isProfilLengkap(): bool
    {
        foreach ([
            'nama_lengkap',
            'jenis_kelamin',
            'tempat_lahir',
            'tanggal_lahir',
            'alamat',
            'nama_wali',
            'no_wa',
            'program',
        ] as $field) {
            if (blank($this->{$field})) {
                return false;
            }
        }

        return true;
    }

    public function getUmurAttribute(): ?int
    {
        return $this->tanggal_lahir?->age;
    }

    public function jenisKelaminLabel(): string
    {
        return match ($this->jenis_kelamin) {
            'L' => 'Laki-laki',
            'P' => 'Perempuan',
            default => '-',
        };
    }

    public function programLabel(): string
    {
        return self::PROGRAMS[$this->program] ?? '-';
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? str_replace('_', ' ', $this->status);
    }

    public function hasKartuSantri(): bool
    {
        return filled($this->nis) && $this->status === 'lanjut';
    }

    public function isPendaftaranLunas(): bool
    {
        if ($this->relationLoaded('payments')) {
            return $this->payments->contains(
                fn (Payment $p) => $p->jenis === Payment::JENIS_PENDAFTARAN && $p->isLunas()
            );
        }

        return $this->payments()
            ->where('jenis', Payment::JENIS_PENDAFTARAN)
            ->where('status', 'lunas')
            ->exists();
    }

    /**
     * Terbitkan Nomor Identitas Santri (NIS) angka sambung 8–12 digit (YYYY + nomor urut min 4 digit).
     * Contoh: 20260001 .. 20269999 (8 digit), otomatis melebar ke 202610000 .. 202699999999 (hingga 12 digit).
     */
    public function issueNis(): string
    {
        if (filled($this->nis)) {
            return $this->nis;
        }

        return \Illuminate\Support\Facades\DB::transaction(function () {
            $fresh = static::whereKey($this->id)->lockForUpdate()->first();
            if ($fresh && filled($fresh->nis)) {
                $this->nis = $fresh->nis;
                $this->nis_diterbitkan_pada = $fresh->nis_diterbitkan_pada;

                return $this->nis;
            }

            $year = now()->format('Y');

            $lastNis = static::where('nis', 'like', $year.'%')
                ->whereRaw('LENGTH(nis) BETWEEN 8 AND 12')
                ->orderByRaw('LENGTH(nis) DESC')
                ->orderByDesc('nis')
                ->lockForUpdate()
                ->get(['nis'])
                ->pluck('nis')
                ->first(fn ($v) => is_string($v) && ctype_digit($v));

            $next = $lastNis ? ((int) substr($lastNis, 4)) + 1 : 1;

            do {
                if ($next > 99999999) {
                    throw new \RuntimeException('Kapasitas nomor urut NIS (12 digit) untuk tahun '.$year.' telah penuh.');
                }
                $candidate = $year.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
                $next++;
            } while (static::where('nis', $candidate)->exists());

            $now = now();
            $this->forceFill([
                'nis' => $candidate,
                'nis_diterbitkan_pada' => $now,
            ])->save();

            return $candidate;
        });
    }

    /** Sisa hari masa percobaan; negatif jika sudah lewat batas. */
    public function trialDaysRemaining(): ?int
    {
        if ($this->status !== 'trial' || ! $this->trial_selesai) {
            return null;
        }

        return (int) today()->diffInDays($this->trial_selesai, false);
    }

    public function waNumber(): ?string
    {
        if (blank($this->no_wa)) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $this->no_wa);
        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62'.$digits;
        }

        return $digits;
    }

    public function waLink(?string $pesan = null): ?string
    {
        $number = $this->waNumber();
        if (! $number) {
            return null;
        }

        if ($pesan === null) {
            $wali = $this->nama_wali ?: 'Bapak/Ibu';
            $pesan = match ($this->status) {
                'trial' => "Assalamu'alaikum {$wali}, dari Madrasah Diniyyah Roudhatul Muta'alimin. Menginformasikan bahwa ananda {$this->nama_lengkap} saat ini dalam masa percobaan belajar"
                    .($this->trial_selesai ? ' hingga '.$this->trial_selesai->format('d/m/Y') : '').'.',
                'lanjut' => "Assalamu'alaikum {$wali}, dari Madrasah Diniyyah Roudhatul Muta'alimin. Alhamdulillah ananda {$this->nama_lengkap} dinyatakan lanjut belajar. Silakan cek dashboard untuk info pembayaran.",
                'tidak_lanjut' => "Assalamu'alaikum {$wali}, dari Madrasah Diniyyah Roudhatul Muta'alimin terkait kelanjutan belajar ananda {$this->nama_lengkap}. Jazakumullahu khairan.",
                default => "Assalamu'alaikum {$wali}, dari Madrasah Diniyyah Roudhatul Muta'alimin terkait pendaftaran ananda {$this->nama_lengkap}.",
            };
        }

        return 'https://wa.me/'.$number.'?text='.rawurlencode($pesan);
    }
}
