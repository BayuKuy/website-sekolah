<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('frontend.kontak');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'   => 'required|string|max:100',
            'email'  => 'nullable|email|max:150',
            'subjek' => 'nullable|string|max:150',
            'pesan'  => 'required|string',
        ]);

        ContactMessage::create($data);

        return back()->with('success', 'Pesan Anda berhasil dikirim. Terima kasih!');
    }
}