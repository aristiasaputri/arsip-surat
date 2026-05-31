@extends('template')

@section('title', 'Tambah Surat Keluar')

@section('content')

<div class="card shadow mb-4">

    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">
            📤 Tambah Surat Keluar
        </h6>
    </div>

    <div class="card-body">

        <form action="/suratkeluar" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">

            <!-- NOMOR SURAT -->
            <div class="col-md-6 mb-3">
                <label>No Surat</label>
                <input type="number"
                       name="nomor"
                       id="nomor"
                       class="form-control"
                       placeholder="Contoh: 10"
                       required>
            </div>

            <!-- KODE OTOMATIS -->
            <div class="col-md-6 mb-3">
                <label>Kode Surat</label>
                <input type="text"
                       id="kode"
                       class="form-control"
                       readonly>
                <small class="text-muted">
                    Otomatis mengikuti nomor surat
                </small>
            </div>

            <!-- TANGGAL -->
            <div class="col-md-6 mb-3">
                <label>Tanggal</label>
                <input type="date"
                       name="tanggal"
                       class="form-control"
                       required>
            </div>

            <!-- ASAL -->
            <div class="col-md-6 mb-3">
                <label>Asal Surat</label>
                <input type="text"
                       name="asal"
                       class="form-control"
                       placeholder="Contoh: Dinas Pendidikan"
                       required>
            </div>

            <!-- PERIHAL -->
            <div class="col-md-12 mb-3">
                <label>Perihal</label>
                <input type="text"
                       name="perihal"
                       class="form-control"
                       placeholder="Masukkan perihal"
                       required>
            </div>

            <!-- FILE -->
            <div class="col-md-12 mb-3">
                <label>File (PDF/JPG)</label>
                <input type="file"
                       name="file"
                       class="form-control-file">
            </div>

        </div>

        <button class="btn btn-primary">
            <i class="fas fa-save"></i> Simpan
        </button>

        <a href="/suratkeluar" class="btn btn-secondary">
            Kembali
        </a>

        </form>

    </div>
</div>

<!-- SCRIPT AUTO KODE -->
<script>
document.getElementById('nomor').addEventListener('input', function() {
    let nomor = this.value;

    // samakan dengan kode
    document.getElementById('kode').value = nomor;
});
</script>

@endsection