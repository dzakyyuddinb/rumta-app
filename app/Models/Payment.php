<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['santri_id', 'jumlah', 'status', 'bukti_transfer', 'tanggal_bayar'];

    protected $casts = ['tanggal_bayar' => 'datetime'];

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }
}
