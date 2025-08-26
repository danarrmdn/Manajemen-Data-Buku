<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Penerbit;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil data untuk tabel
        $data['allBuku'] = Buku::with(['penerbit', 'kategori'])->get();

        // Ambil data untuk dropdown di modal
        $data['allPenerbit'] = Penerbit::where('status', 'Aktif')->get();
        $data['allKategori'] = Kategori::where('status', 'Aktif')->get();

        return view('buku.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ganti nama variabelnya agar cocok dengan view
        $allPenerbit = Penerbit::where('status', 'Aktif')->get();
        $allKategori = Kategori::where('status', 'Aktif')->get();

        // Kirim data dengan nama yang sudah benar
        return view('buku.create', compact('allPenerbit', 'allKategori'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validasi
        $validasiData = $request->validate([
            'judul' => 'required|max:255',
            'pengarang' => 'required|max:100',
            'tahun_terbit' => 'required|integer:4',
            'kategori_id' => 'required',
            'penerbit_id' => 'required',
        ]);

        //simpan data
       Buku::create($validasiData);
       
       //redirect ke index buku
       return redirect()->route('buku.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Buku $buku)
    {
        return view('buku.show', compact('buku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Buku $buku)
    {
        // Ambil HANYA penerbit dan kategori yang statusnya "Aktif"
        $penerbit = Penerbit::where('status', 'Aktif')->get();
        $kategori = Kategori::where('status', 'Aktif')->get();

        return view('buku.edit', compact('buku', 'kategori', 'penerbit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Buku $buku)
    {
        //validasi
        $validasiData = $request->validate([
            'judul' => 'required|max:255',
            'pengarang' => 'required|max:100',
            'tahun_terbit' => 'required|integer:4',
            'kategori_id' => 'required',
            'penerbit_id' => 'required',
        ]);

        //update data
       $buku->update($validasiData);
       
       //redirect ke index buku
       return redirect()->route('buku.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Buku $buku)
    {
        $buku->delete();
        //redirect ke index buku
        return redirect()->route('buku.index');
    }
}
