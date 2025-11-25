<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = Guru::all();
        return view('admin.guru.index', compact('gurus'));
    }

    public function create()
    {
        return view('admin.guru.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'jabatan' => 'required'
        ]);

        $guru = new Guru();
        $guru->nama = $request->nama;
        $guru->jabatan = $request->jabatan;
        $guru->nip = $request->nip;
        $guru->mapel = $request->mapel;
        $guru->email = $request->email;
        $guru->telepon = $request->telepon;
        $guru->pendidikan = $request->pendidikan;
        $guru->motto = $request->motto;
        $guru->kategori = $request->kategori;


        if ($request->hasFile('foto')) {
            $guru->foto = $request->file('foto')->store('guru', 'public');
        }

        $guru->save();

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil ditambahkan');
    }

    public function destroy(Guru $guru)
    {
        $guru->delete();
        return redirect()->back()->with('success', 'Data guru berhasil dihapus');
    }
}
