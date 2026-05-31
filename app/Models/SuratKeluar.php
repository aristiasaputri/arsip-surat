<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratKeluar extends Model
{
    protected $fillable = [
        'kode',
        'nomor',
        'tanggal',
        'asal',
        'perihal',
        'file'
    ];
}