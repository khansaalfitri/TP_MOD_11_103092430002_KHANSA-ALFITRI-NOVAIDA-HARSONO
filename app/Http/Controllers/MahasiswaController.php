<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function form()
    {
        return view('mahasiswa.form');
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'nim'  => 'required|digits_between:8,15',
        ]);

        Mahasiswa::simpan($data);

        return redirect()->route('mahasiswa.tampil');
    }

    public function tampil()
    {
        return view('mahasiswa.tampil', ['mahasiswa' => Mahasiswa::ambil()]);
    }
}