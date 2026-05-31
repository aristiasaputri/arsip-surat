@extends('template')

@section('title', 'Data Surat Masuk')

@section('content')

<div class="card shadow mb-4">

    <!-- HEADER -->
    <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">

        <h6 class="m-0 font-weight-bold text-primary mb-2">
            📥 Data Surat Masuk
        </h6>

        <div class="d-flex flex-wrap">

            <!-- SEARCH -->
            <form method="GET" action="/suratmasuk" class="form-inline mr-2 mb-2">
                <input type="text" name="search"
                    class="form-control form-control-sm mr-2"
                    placeholder="Cari nomor / perihal..."
                    value="{{ request('search') }}">
                <button class="btn btn-primary btn-sm">
                    <i class="fas fa-search"></i>
                </button>
            </form>

            <!-- PDF -->
            <a href="/suratmasuk/pdf" class="btn btn-danger btn-sm mr-2 mb-2">
                <i class="fas fa-file-pdf"></i> PDF
            </a>

            <!-- TAMBAH -->
            <a href="/suratmasuk/create" class="btn btn-primary btn-sm mb-2">
                <i class="fas fa-plus"></i> Tambah
            </a>

        </div>
    </div>

    <!-- TABLE -->
    <div class="card-body">
        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="bg-primary text-white text-center">
                    <tr>
                        <th width="50">No</th>
                        <th width="80">Kode</th>
                        <th>No Surat</th>
                        <th>Tanggal</th>
                        <th>Perihal</th>
                        <th>Asal</th>
                        <th>Bidang</th>
                        <th width="80">File</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>

                <tbody>
@forelse($data as $d)
    <tr>

        <!-- NOMOR -->
        <td class="text-center">
            {{ $loop->iteration + ($data->firstItem() - 1) }}
        </td>

        <!-- KODE -->
        <td class="text-center">
            <span class="badge badge-info">
                {{ $d->kode }}
            </span>
        </td>

        <!-- NOMOR SURAT -->
        <td>
            <strong>{{ $d->nomor }}</strong>
        </td>

        <!-- TANGGAL -->
        <td>
            {{ \Carbon\Carbon::parse($d->tanggal)->format('d-m-Y') }}
        </td>

        <!-- PERIHAL -->
        <td>{{ $d->perihal }}</td>

        <!-- ASAL -->
        <td>{{ $d->asal }}</td>

        <!-- BIDANG -->
        <td>
            {{ $d->bidang->nama_bidang ?? '-' }}
        </td>

        <!-- FILE -->
        <td class="text-center">
            @if($d->file)
                <a href="{{ asset('uploads/'.$d->file) }}"
                   target="_blank"
                   class="btn btn-success btn-sm">
                   <i class="fas fa-file"></i>
                </a>
            @else
                <span class="text-muted">-</span>
            @endif
        </td>

        <!-- AKSI -->
        <td class="text-center">

            <a href="/suratmasuk/{{ $d->id }}/edit"
               class="btn btn-warning btn-sm">
               <i class="fas fa-edit"></i>
            </a>

            <form action="/suratmasuk/{{ $d->id }}"
                  method="POST"
                  class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm"
                    onclick="return confirm('Yakin hapus data?')">
                    <i class="fas fa-trash"></i>
                </button>
            </form>

        </td>

    </tr>

@empty
    <tr>
        <td colspan="9" class="text-center text-muted">
            Belum ada data surat
        </td>
    </tr>
@endforelse
                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->
        <div class="mt-3">
            {{ $data->appends(request()->query())->links() }}
        </div>

    </div>

</div>

@endsection