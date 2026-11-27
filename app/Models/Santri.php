<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Santri extends Model
{
    protected $fillable = [
        'user_id', 'nama_lengkap', 'status',
        'trial_mulai', 'trial_selesai', 'catatan_guru', 'direview_oleh',
    ];

    protected $casts = [
        'trial_mulai' => 'date',
        'trial_selesai' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
