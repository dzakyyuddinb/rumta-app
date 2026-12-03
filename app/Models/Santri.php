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
