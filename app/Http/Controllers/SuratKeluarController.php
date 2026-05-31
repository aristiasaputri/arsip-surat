<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SuratKeluarController extends Controller
{
    public function index(Request $request)
    {
        $query = SuratKeluar::query();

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

        return view('suratkeluar.index', compact('data'))
                ->with('search', $request->search);
    }

    public function create()
    {
        return view('suratkeluar.create');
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

        SuratKeluar::create([
            'nomor' => $nomor,
            'kode' => $noUrut,
            'tanggal' => $request->tanggal,
            'perihal' => $request->perihal,
            'asal' => $request->asal,
            'file' => $fileName
        ]);

        return redirect('/suratkeluar')->with('success','Berhasil tambah data');
    }

    public function edit($id)
    {
        $data = SuratKeluar::findOrFail($id);
        return view('suratkeluar.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = SuratKeluar::findOrFail($id);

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

        return redirect('/suratkeluar')->with('success','Berhasil update');
    }

    public function destroy($id)
    {
        SuratKeluar::destroy($id);
        return redirect('/suratkeluar')->with('success', 'Berhasil hapus');
    }

    // 📄 EXPORT PDF (SUDAH SIAP)
    public function exportPdf(Request $request)
    {
        $query = SuratKeluar::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nomor', 'like', '%' . $request->search . '%')
                  ->orWhere('perihal', 'like', '%' . $request->search . '%')
                  ->orWhere('asal', 'like', '%' . $request->search . '%');
            });
        }

        $data = $query->oldest()->get();

        $pdf = Pdf::loadView('suratkeluar.pdf', compact('data'));

        return $pdf->download('data_surat_keluar.pdf');
    }
}