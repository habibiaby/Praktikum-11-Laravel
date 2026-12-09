<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BiodataController extends Controller
{
    public function index()
    {
        return view('form');
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:50',
        ]);

        session([
            'nama' => $request->nama,
            'nim' => $request->nim,
        ]);

        return redirect()->route('biodata.tampil');
    }

    public function tampil()
    {
        $nama = session('nama');
        $nim = session('nim');

        if (!$nama || !$nim) {
            return redirect()->route('biodata.form')
                ->with('error', 'Silakan isi form biodata terlebih dahulu.');
        }

        return view('tampil', compact('nama', 'nim'));
    }
}
