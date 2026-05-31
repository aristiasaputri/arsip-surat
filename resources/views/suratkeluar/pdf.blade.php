<!DOCTYPE html>
<html>
<head>
    <title>Data Surat Keluar</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 12px;
        }

        .kop {
            text-align: center;
            position: relative;
        }

        .kop img {
            position: absolute;
            left: 0;
            top: 20px;
            width: 75px;
        }

        .kop h2, .kop h3 {
            margin: 0;
        }

        .kop p {
            margin: 2px;
            font-size: 11px;
        }

        .line1 {
            border-top: 3px solid black;
            margin-top: 10px;
        }

        .line2 {
            border-top: 1px solid black;
            margin-bottom: 15px;
        }

        .judul {
            text-align: center;
            font-weight: bold;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        .info {
            margin-bottom: 10px;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        table, th, td {
            border: 1px solid black;
        }

        th {
            background: #f0f0f0;
        }

        th, td {
            padding: 6px;
            text-align: center;
        }

    </style>
</head>
<body>

<!-- KOP SURAT -->
<div class="kop">
    <img src="{{ public_path('logo.png') }}" width="80">

    <h2>PEMERINTAH KABUPATEN LAHAT</h2>
    <h3>DINAS PENDIDIKAN DAN KEBUDAYAAN</h3>
    <p>Jln. Kol. H. Barlian Bandar Jaya - Lahat - Provinsi Sumatera Selatan - Telp: (0731) 322132</p>
    <p>Website: https://dikbud.lahatkab.go.id - Email: sekretdikbud@gmail.com</p>
</div>

<div class="line1"></div>
<div class="line2"></div>

<!-- JUDUL -->
<div class="judul">
    LAPORAN DATA SURAT KELUAR
</div>

<!-- INFO CETAK -->
<div class="info">
    Tanggal Cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
</div>

<!-- TABEL -->
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nomor Surat</th>
            <th>Tanggal</th>
            <th>Perihal</th>
            <th>Asal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nomor }}</td>
            <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td>
            <td>{{ $item->perihal }}</td>
            <td>{{ $item->asal }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>