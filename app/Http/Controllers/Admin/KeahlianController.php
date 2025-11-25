<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keahlian;
use Illuminate\Http\Request;

class KeahlianController extends Controller
{
    public function index()
    {
        $keahlian = Keahlian::all();
        return view('admin.keahlian.index', compact('keahlian'));
    }

    public function create()
    {
        return view('admin.keahlian.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required',
            'singkatan' => 'required',
            'deskripsi' => 'required',
            'emoji' => 'nullable|string',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        ]);

        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('keahlian', 'public');
        }

        Keahlian::create($data);

        return redirect()->route('admin.keahlian.index')
            ->with('success', 'Kompetensi Keahlian berhasil ditambahkan!');
    }

    public function edit(Keahlian $keahlian)
    {
        return view('admin.keahlian.edit', compact('keahlian'));
    }

    public function update(Request $request, Keahlian $keahlian)
    {
        $data = $request->validate([
            'nama' => 'required',
            'singkatan' => 'required',
            'deskripsi' => 'required',
            'emoji' => 'nullable|string',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        ]);

        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('keahlian', 'public');
        }

        $keahlian->update($data);

        return redirect()->route('admin.keahlian.index')
            ->with('success', 'Kompetensi Keahlian berhasil diperbarui!');
    }
}