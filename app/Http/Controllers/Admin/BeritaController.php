<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::latest()->paginate(10);
        return view('admin.berita.index', compact('beritas'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function edit($id)
{
    $berita = Berita::findOrFail($id);
    return view('admin.berita.edit', compact('berita'));
}

    public function store(Request $request)
{
    $request->validate([
        'judul' => 'required',
        'konten' => 'required',
        'gambar' => 'image|mimes:png,jpg,jpeg|max:2048'
    ]);

    $gambar = null;
    if ($request->hasFile('gambar')) {
        $gambar = $request->file('gambar')->store('berita', 'public');
    }

    Berita::create([
        'judul' => $request->judul,
        'slug' => \Illuminate\Support\Str::slug($request->judul),
        'konten' => $request->konten,
        'gambar' => $gambar,
    ]);

    return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan');
}

    public function update(Request $request, $id)
{
    $request->validate([
        'judul' => 'required',
        'konten' => 'required',
        'gambar' => 'image|mimes:png,jpg,jpeg|max:2048'
    ]);

    $berita = Berita::findOrFail($id);

    $gambar = $berita->gambar;

    if ($request->hasFile('gambar')) {
        $gambar = $request->file('gambar')->store('berita', 'public');
    }

    $berita->update([
        'judul' => $request->judul,
        'slug' => \Illuminate\Support\Str::slug($request->judul),
        'konten' => $request->konten,
        'gambar' => $gambar,
    ]);
return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui');
}

    public function destroy($id)
{
    $berita = Berita::findOrFail($id);
    $berita->delete();
    return redirect()->back()->with('success', 'Berita berhasil dihapus');
}

}
