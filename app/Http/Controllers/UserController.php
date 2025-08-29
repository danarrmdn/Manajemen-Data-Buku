<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Penerbit;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::whereHas('kategori', function ($q) {
            $q->where('status', 'Aktif');
        })->whereHas('penerbit', function ($q) {
            $q->where('status', 'Aktif');
        });

        // Logika Pencarian
        if ($request->has('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        // Logika Filter Kategori
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori_id', $request->kategori);
        }

        // Logika Filter Penerbit
        if ($request->has('penerbit') && $request->penerbit != '') {
            $query->where('penerbit_id', $request->penerbit);
        }

        $bukus = $query->latest()->paginate(12); // Menampilkan 12 buku per halaman
        $kategoris = Kategori::where('status', 'Aktif')->get();
        $penerbits = Penerbit::where('status', 'Aktif')->get();

        return view('user.dashboard', compact('bukus', 'kategoris', 'penerbits'));
    }

    public function show(Buku $buku)
    {
        return view('user.show', compact('buku'));
    }
}