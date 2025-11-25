<?php
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BeritaController;
use App\Models\Berita;
use App\Http\Controllers\Frontend\BeritaFrontendController;
use App\Http\Controllers\Admin\ProfilSekolahController;
use App\Models\ProfilSekolah;
use App\Http\Controllers\Admin\GuruController;
use App\Models\Guru;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\PrestasiController;
use App\Models\Prestasi;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Models\Keahlian;
// FRONTEND
Route::get('/', function () {
    $beritas = Berita::latest()->take(3)->get();
    $profil = ProfilSekolah::first();
    return view('frontend.home', compact('beritas', 'profil'));
});
Route::get('/berita', function () {
    $beritas = \App\Models\Berita::latest()->paginate(6);
    return view('frontend.berita-index', compact('beritas'));
})->name('berita.index');

Route::get('/berita',[BeritaFrontendController::class,'index'])->name('berita.index');

Route::get('/profil', function () {
    return view('frontend.profil');
})->name('profil');

Route::get('/sejarah', function () {
    return view('frontend.sejarah');
})->name('sejarah');

Route::get('/prestasi', function() {
    $prestasis = Prestasi::latest()->get();
    return view('frontend.prestasi', compact('prestasis'));
})->name('prestasi');



Route::get('/kontak', [ContactMessageController::class, 'index'])->name('kontak.index');


Route::get('/guru', function () {
    $kepala = Guru::where('kategori', 'kepala sekolah')->get();
    $wakil  = Guru::where('kategori', 'wakil kepala sekolah')->get();
    $guru   = Guru::where('kategori', 'guru')->get();
    $staf   = Guru::where('kategori', 'staf')->get();
    $satpam = Guru::where('kategori', 'satpam')->get();
    $ob     = Guru::where('kategori', 'ob')->get();

    // ambil distinct mapel untuk dropdown
    $mapels = Guru::select('mapel')
        ->whereNotNull('mapel')
        ->where('mapel', '!=', '')
        ->distinct()
        ->pluck('mapel');

    return view('frontend.guru', compact(
        'kepala', 'wakil', 'guru', 'staf', 'satpam', 'ob', 'mapels'
    ));
})->name('guru');

Route::get('/galeri', function () {
    $galeri = \App\Models\Galeri::all();
    return view('frontend.galeri', compact('galeri'));
})->name('galeri');


Route::get('/berita/{slug}', [BeritaFrontendController::class, 'show'])->name('berita.detail');



Route::get('/', function () {
    $beritas = Berita::latest()->take(3)->get();
    $profil = ProfilSekolah::first();
    $keahlian = Keahlian::latest()->take(6)->get(); // paling banyak 6 jurusan

    return view('frontend.home', compact('beritas', 'profil', 'keahlian'));
});



Route::get('/kontak', [ContactController::class, 'index'])->name('kontak');
Route::post('/kontak', [ContactController::class, 'store'])->name('kontak.store');

// ADMIN ROUTES
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('berita', BeritaController::class);

    Route::get('/profil', [ProfilSekolahController::class, 'index'])->name('profil.index');
    Route::post('/profil', [ProfilSekolahController::class, 'update'])->name('profil.update');
    Route::resource('guru', GuruController::class);
    Route::resource('galeri', GaleriController::class);
    Route::get('/kontak',[ContactMessageController::class, 'index'])->name('kontak.index');
    Route::resource('prestasi', PrestasiController::class);
    Route::resource('keahlian', \App\Http\Controllers\Admin\KeahlianController::class);
});

require __DIR__.'/auth.php';
