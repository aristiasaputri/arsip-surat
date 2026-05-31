<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use App\Models\Disposisi;
use App\Models\Arsip;

class DashboardController extends Controller
{
    public function index()
{
    // TOTAL
    $masuk = \App\Models\SuratMasuk::count();
    $keluar = \App\Models\SuratKeluar::count();

    // HARI INI
    $hariIniMasuk = \App\Models\SuratMasuk::whereDate('tanggal', now())->count();
    $hariIniKeluar = \App\Models\SuratKeluar::whereDate('tanggal', now())->count();

    // GRAFIK
    $grafikMasuk = [];
    $grafikKeluar = [];

    for ($i = 1; $i <= 12; $i++) {
        $grafikMasuk[] = \App\Models\SuratMasuk::whereMonth('tanggal', $i)->count();
        $grafikKeluar[] = \App\Models\SuratKeluar::whereMonth('tanggal', $i)->count();
    }

    return view('dashboard', compact(
        'masuk',
        'keluar',
        'hariIniMasuk',
        'hariIniKeluar',
        'grafikMasuk',
        'grafikKeluar'
    ));
}
}