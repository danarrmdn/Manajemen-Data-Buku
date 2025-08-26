<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Penerbit;
use Illuminate\Http\Request;

class SupervisorController extends Controller
{
    // Menampilkan dashboard validasi
    public function index()
    {
        $kategoriMenunggu = Kategori::where('status', 'Menunggu Persetujuan')->get();
        $penerbitMenunggu = Penerbit::where('status', 'Menunggu Persetujuan')->get();

        return view('supervisor.dashboard', compact('kategoriMenunggu', 'penerbitMenunggu'));
    }

    // Memvalidasi Kategori
    public function validasiKategori(Request $request, Kategori $kategori)
    {
        $kategori->update(['status' => $request->status]);
        return redirect()->route('supervisor.dashboard')->with('success', 'Status kategori berhasil diperbarui.');
    }

    // Memvalidasi Penerbit
    public function validasiPenerbit(Request $request, Penerbit $penerbit)
    {
        $penerbit->update(['status' => $request->status]);
        return redirect()->route('supervisor.dashboard')->with('success', 'Status penerbit berhasil diperbarui.');
    }
}