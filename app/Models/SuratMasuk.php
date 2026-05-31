<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratMasuk extends Model
{
    protected $table = 'surat_masuk';

    protected $fillable = [
        'nomor',
        'tanggal',
        'kode',
        'perihal',
        'asal',
        'file',
        'bidang_id',

        
    ];

    public function bidang()
{
    return $this->belongsTo(\App\Models\Bidang::class);
}
}