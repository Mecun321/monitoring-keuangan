<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TargetTabungan extends Model
{
    protected $fillable = [
        'user_id',
        'nama_target',
        'target_nominal',
        'nominal_terkumpul',
        'tanggal_target',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function detail()
{
    return $this->hasMany(DetailTargetTabungan::class);
}
}