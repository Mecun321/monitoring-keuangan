<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTargetTabungan extends Model
{
    protected $fillable = [
        'target_tabungan_id',
        'user_id',
        'tanggal',
        'nominal',
        'keterangan',
    ];

    public function targetTabungan()
    {
        return $this->belongsTo(TargetTabungan::class);
    }
}