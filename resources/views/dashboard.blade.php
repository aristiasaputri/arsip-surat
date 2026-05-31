@extends('template')

@section('title', 'Dashboard')

@section('content')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
.header-dashboard {
    background: linear-gradient(135deg,#4e73df,#1cc88a);
    color: white;
    border-radius: 12px;
    padding: 20px;
}

.card-box {
    border-radius: 12px;
    border: none;
    transition: 0.2s;
}
.card-box:hover {
    transform: translateY(-3px);
}

.icon-box {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>

<!-- HEADER -->
<div class="header-dashboard mb-4">
    <h5 class="mb-1">Halo, {{ auth()->user()->name }} 👋</h5>
    <small>Sistem Persuratan Dinas Pendidikan</small>
</div>

<!-- STATISTIK -->
<div class="row">

    <div class="col-md-6 mb-3">
        <div class="card card-box shadow">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <small class="text-primary">Surat Masuk</small>
                    <h4>{{ $masuk }}</h4>
                    <small>Hari ini: {{ $hariIniMasuk }}</small>
                </div>
                <div class="icon-box bg-primary text-white">
                    <i class="fas fa-envelope"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card card-box shadow">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <small class="text-success">Surat Keluar</small>
                    <h4>{{ $keluar }}</h4>
                    <small>Hari ini: {{ $hariIniKeluar }}</small>
                </div>
                <div class="icon-box bg-success text-white">
                    <i class="fas fa-paper-plane"></i>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- GRAFIK + AKTIVITAS -->
<div class="row">

    <!-- GRAFIK (DIKECILKAN) -->
    <div class="col-md-7 mb-4">
        <div class="card shadow">
            <div class="card-header">
                Statistik Surat
            </div>
            <div class="card-body" style="height: 250px;">
                <canvas id="chartSurat"></canvas>
            </div>
        </div>
    </div>

    <!-- AKTIVITAS -->
    <div class="col-md-5 mb-4">
        <div class="card shadow">
            <div class="card-header">
                Aktivitas Terbaru
            </div>
            <div class="card-body">

                <ul class="list-unstyled mb-0">
                    <li>📥 Surat masuk hari ini: {{ $hariIniMasuk }}</li>
                    <li>📤 Surat keluar hari ini: {{ $hariIniKeluar }}</li>
                    <li>📊 Total surat: {{ $masuk + $keluar }}</li>
                    <li>🕒 <span id="jam"></span></li>
                </ul>

            </div>
        </div>
    </div>

</div>

<!-- MENU -->
<div class="row text-center">

    <div class="col-md-4 mb-3">
        <a href="{{ route('suratmasuk.index') }}" class="btn btn-primary w-100">
            Surat Masuk
        </a>
    </div>

    <div class="col-md-4 mb-3">
        <a href="{{ route('suratkeluar.index') }}" class="btn btn-success w-100">
            Surat Keluar
        </a>
    </div>

    <div class="col-md-4 mb-3">
        <a href="#" class="btn btn-warning w-100">
            Disposisi
        </a>
    </div>

</div>

<!-- SCRIPT -->
<script>
new Chart(document.getElementById('chartSurat'), {
    type: 'line',
    data: {
        labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
        datasets: [
            {
                label: 'Masuk',
                data: @json($grafikMasuk),
                borderWidth: 2
            },
            {
                label: 'Keluar',
                data: @json($grafikKeluar),
                borderWidth: 2
            }
        ]
    },
    options: {
        maintainAspectRatio: false
    }
});

// JAM
setInterval(() => {
    document.getElementById('jam').innerHTML =
        new Date().toLocaleTimeString();
}, 1000);
</script>

@endsection