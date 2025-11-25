<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    public function index()
    {
        $galeri = Galeri::all();
        return view('admin.galeri.index', compact('galeri'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $galeri = new Galeri();
        $galeri->judul = $request->judul;
        $galeri->deskripsi = $request->deskripsi;


        if ($request->hasFile('foto')) {
            $galeri->foto = $request->file('foto')->store('galeri', 'public');
        }

        $galeri->save();

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil ditambahkan');
    }

    public function destroy(Galeri $galeri)
    {
        $galeri->delete();
        return redirect()->back()->with('success', 'Foto galeri berhasil dihapus');
    }
}
