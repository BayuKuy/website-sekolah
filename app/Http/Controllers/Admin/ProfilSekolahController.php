<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilSekolah;
use Illuminate\Http\Request;

class ProfilSekolahController extends Controller
{
    public function index()
    {
        $profil = ProfilSekolah::first();
        return view('admin.profil.index', compact('profil'));
    }

    public function update(Request $request)
    {
        $profil = ProfilSekolah::first() ?? new ProfilSekolah();

        if ($request->hasFile('logo')) {
            $profil->logo = $request->file('logo')->store('logo', 'public');
        }

        $profil->nama_sekolah = $request->nama_sekolah;
        $profil->deskripsi = $request->deskripsi;
        $profil->visi = $request->visi;
        $profil->misi = $request->misi;   // kita simpan raw untuk diproses nanti
        $profil->tujuan = $request->tujuan;
        $profil->telepon = $request->telepon;
        $profil->email = $request->email;
        $profil->alamat = $request->alamat;
        $profil->save();

        return redirect()->route('admin.profil.index')->with('success', 'Profil sekolah berhasil diperbarui');

    }
}
