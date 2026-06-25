<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Models\Kue;
use Illuminate\Http\Request;

class KueController extends Controller
{
    // Menampilkan semua data kue
    public function index()
    {
        $kues = Kue::all();

        return view('index', compact('kues'));
    }

    // Form tambah data
    public function create()
    {
        return view('create');
    }

    // Simpan data
    public function store(Request $request)
    {
        $request->validate([
            'nama_kue' => 'required',
            'harga' => 'required',
            'stok' => 'required',
            'deskripsi' => 'required'
        ]);

        Kue::create($request->all());

        return redirect()->route('kue.index')
            ->with('success', 'Data kue berhasil ditambahkan');
    }

    // Detail data
    public function show(Kue $kue)
    {
        return view('show', compact('kue'));
    }

    // Form edit
    public function edit(Kue $kue)
    {
        return view('edit', compact('kue'));
    }

    // Update data
    public function update(Request $request, Kue $kue)
    {
        $request->validate([
            'nama_kue' => 'required',
            'harga' => 'required',
            'stok' => 'required',
            'deskripsi' => 'required'
        ]);

        $kue->update($request->all());

        return redirect()->route('kue.index')
            ->with('success', 'Data kue berhasil diupdate');
    }

    // Hapus data
    public function destroy(Kue $kue)
    {
        $kue->delete();

        return redirect()->route('kue.index')
            ->with('success', 'Data kue berhasil dihapus');
    }

    public function cetakPdf()
{
    $kues = Kue::all();

    $pdf = Pdf::loadView('pdf', compact('kues'));

    return $pdf->download('data-kue.pdf');
}
}