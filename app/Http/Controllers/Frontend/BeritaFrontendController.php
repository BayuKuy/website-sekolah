<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Berita;

class BeritaFrontendController extends Controller
{
    public function show($slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();
        return view('frontend.berita-detail', compact('berita'));
    }
    public function index() {
        $beritas = Berita::latest()->paginate(10);
        return view('frontend.berita.index', compact('beritas'));
    }
}
