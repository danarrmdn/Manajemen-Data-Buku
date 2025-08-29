<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    // 1. Ambil semua data dari Model Kategori
    $allKategori = Kategori::all();

    // 2. Kirim data tersebut ke view menggunakan 'compact'
    return view('kategori.index', compact('allKategori'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kategori.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validasi
        $validasiData = $request->validate([
            'nama_kategori' => 'required|max:100',
        ]);

        //simpan data
       Kategori::create($validasiData);
       
       //redirect ke index kategori
       return redirect()->route('kategori.index');

        // Di dalam metode store()
        $request->validate([
            'nama_kategori' => 'required',
            'status' => 'required', // Tambahkan ini
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Kategori $kategori)
    {
        return view('kategori.show', compact('kategori'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kategori $kategori)
    {
        return view('kategori.edit', compact('kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kategori $kategori)
    {
        //validasi
        $validasiData = $request->validate([
            'nama_kategori' => 'required|max:100',
        ]);

        //update data
       $kategori->update($validasiData);
       
       //redirect ke index kategori
       return redirect()->route('kategori.index');

       // Di dalam metode update()
        $request->validate([
            'nama_kategori' => 'required',
            'status' => 'required', // Tambahkan ini
        ]);
        $kategori->update($request->all());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kategori $kategori)
    {
        $kategori->delete();
        //redirect ke index kategori
        return redirect()->route('kategori.index');
    }
}
