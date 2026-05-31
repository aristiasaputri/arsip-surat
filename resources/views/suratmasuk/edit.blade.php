@extends('template')

@section('title', 'Edit Surat Masuk')

@section('content')

<div class="card shadow mb-4">

    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">
            ✏️ Edit Surat Masuk
        </h6>
    </div>

    <div class="card-body">

        <form action="/suratmasuk/{{ $data->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">

            <!-- NOMOR (AMBIL ANGKA DEPAN SAJA) -->
            <div class="col-md-6 mb-3">
                <label>No Surat</label>
                <input type="number"
                       name="nomor"
                       id="nomor"
                       class="form-control"
                       value="{{ explode('/', $data->nomor)[0] }}"
                       required>
            </div>

            <!-- KODE OTOMATIS -->
            <div class="col-md-6 mb-3">
                <label>Kode Surat</label>
                <input type="text"
                       id="kode"
                       class="form-control"
                       value="{{ $data->kode }}"
                       readonly>
            </div>

            <!-- TANGGAL -->
            <div class="col-md-6 mb-3">
                <label>Tanggal</label>
                <input type="date"
                       name="tanggal"
                       class="form-control"
                       value="{{ $data->tanggal }}"
                       required>
            </div>

            <!-- ASAL -->
            <div class="col-md-6 mb-3">
                <label>Asal Surat</label>
                <input type="text"
                       name="asal"
                       class="form-control"
                       value="{{ $data->asal }}"
                       required>
            </div>

            <!-- PERIHAL -->
            <div class="col-md-12 mb-3">
                <label>Perihal</label>
                <input type="text"
                       name="perihal"
                       class="form-control"
                       value="{{ $data->perihal }}"
                       required>
            </div>

            <!-- FILE -->
            <div class="col-md-12 mb-3">
                <label>File</label><br>

                @if($data->file)
                    <a href="{{ asset('uploads/'.$data->file) }}"
                       target="_blank"
                       class="btn btn-success btn-sm mb-2">
                        <i class="fas fa-file"></i> Lihat File Lama
                    </a>
                @endif

                <input type="file"
                       name="file"
                       class="form-control-file">
                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti file
                </small>
            </div>

        </div>

        <button class="btn btn-primary">
            <i class="fas fa-save"></i> Update
        </button>

        <a href="/suratmasuk" class="btn btn-secondary">
            Kembali
        </a>

        </form>

    </div>
</div>

<!-- SCRIPT AUTO KODE -->
<script>
document.getElementById('nomor').addEventListener('input', function() {
    document.getElementById('kode').value = this.value;
});
</script>

@endsection