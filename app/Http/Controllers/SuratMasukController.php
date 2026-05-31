<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Bidang;

class SuratMasukController extends Controller
{
    public function index(Request $request)
    {
        $query = SuratMasuk::query();

        // 🔍 SEARCH
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nomor', 'like', '%' . $request->search . '%')
                  ->orWhere('perihal', 'like', '%' . $request->search . '%')
                  ->orWhere('asal', 'like', '%' . $request->search . '%');
            });
        }

        // ✅ DATA + PAGINATION
        $data = $query->oldest()->paginate(10);

        return view('suratmasuk.index', compact('data'))
                ->with('search', $request->search);
    }

   public function create()
{
    $bidang = Bidang::all(); // ambil data bidang
    return view('suratmasuk.create', compact('bidang'));
}

    public function store(Request $request)
    {
        $request->validate([
            'nomor' => 'required',
            'tanggal' => 'required',
            'perihal' => 'required',
            'asal' => 'required',
        ]);

        $kode = '0.1.1.7.1';
        $tahun = date('Y', strtotime($request->tanggal));

        $noUrut = $request->nomor;

        $nomor = $noUrut . '/' . $kode . '/DIKBUD/' . $tahun;

        // upload file
        $fileName = null;
        if ($request->file('file')) {
            $fileName = time().'.'.$request->file->extension();
            $request->file('file')->move(public_path('uploads'), $fileName);
        }

        SuratMasuk::create([
            'nomor' => $nomor,
            'kode' => $noUrut,
            'tanggal' => $request->tanggal,
            'perihal' => $request->perihal,
            'asal' => $request->asal,
            'file' => $fileName,
            'bidang_id' => $request->bidang_id, 
        ]);

        return redirect('/suratmasuk')->with('success','Berhasil tambah data');
    }

    public function edit($id)
    {
        $data = SuratMasuk::findOrFail($id);
        return view('suratmasuk.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = SuratMasuk::findOrFail($id);

        $kode = '0.1.1.7.1';
        $tahun = date('Y', strtotime($request->tanggal));

        $noUrut = $request->nomor;

        $nomor = $noUrut . '/' . $kode . '/DIKBUD/' . $tahun;

        if ($request->file('file')) {
            $fileName = time().'.'.$request->file->extension();
            $request->file->move(public_path('uploads'), $fileName);
            $data->file = $fileName;
        }

        $data->update([
            'nomor' => $nomor,
            'kode' => $noUrut,
            'tanggal' => $request->tanggal,
            'perihal' => $request->perihal,
            'asal' => $request->asal,
        ]);

        return redirect('/suratmasuk')->with('success','Berhasil update');
    }

    public function destroy($id)
    {
        SuratMasuk::destroy($id);
        return redirect('/suratmasuk')->with('success', 'Berhasil hapus');
    }

    // 📄 EXPORT PDF (SUDAH SIAP)
    public function exportPdf(Request $request)
    {
        $query = SuratMasuk::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nomor', 'like', '%' . $request->search . '%')
                  ->orWhere('perihal', 'like', '%' . $request->search . '%')
                  ->orWhere('asal', 'like', '%' . $request->search . '%');
            });
        }

        $data = $query->oldest()->get();

        $pdf = Pdf::loadView('suratmasuk.pdf', compact('data'));

        return $pdf->download('data_surat_masuk.pdf');
    }
}