<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Sekolah</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- AOS CSS (animation on scroll) --}}
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />

    
</head>

<body class="bg-[#EEF3F8]">

    {{-- NAVBAR --}}
{{-- NAVBAR --}}
<nav x-data="{ open:false }"
     class="bg-[#0A2A43] text-white shadow-lg fixed top-0 left-0 w-full z-50">

    <div class="max-w-7xl mx-auto px-4 md:px-8">
        <div class="flex justify-between items-center h-16">

            {{-- LOGO & NAMA --}}
            <div class="flex items-center gap-3">
                @if($profil && $profil->logo)
                    <img src="{{ asset('storage/' . $profil->logo) }}" class="w-10 h-10 object-contain rounded">
                @endif

                <span class="font-bold text-lg md:text-xl tracking-wide">
                    {{ $profil->nama_sekolah }}
                </span>
            </div>

            {{-- DESKTOP MENU --}}
            <ul class="hidden md:flex space-x-8 font-semibold text-sm">
                <li><a href="/" class="hover:text-[#FFD447] transition">Home</a></li>
                <li><a href="/profil" class="hover:text-[#FFD447] transition">Profil</a></li>
                <li><a href="{{ route('guru') }}" class="hover:text-[#FFD447] transition">Guru & Staf</a></li>
                <li><a href="{{ route('berita.index') }}" class="hover:text-[#FFD447] transition">Berita</a></li>
                <li><a href="{{ route('galeri') }}" class="hover:text-[#FFD447] transition">Galeri</a></li>
                <li><a href="{{ route('sejarah') }}" class="hover:text-[#FFD447] transition">Sejarah</a></li>
                <li><a href="{{ route('prestasi') }}" class="hover:text-[#FFD447] transition">Prestasi</a></li>
                <li><a href="{{ route('kontak') }}" class="hover:text-[#FFD447] transition">Kontak</a></li>
            </ul>

            {{-- HAMBURGER BUTTON --}}
            <button @click="open = !open" class="md:hidden focus:outline-none">
                <svg x-show="!open" class="w-8 h-8" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>

                <svg x-show="open" class="w-8 h-8" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>

        </div>
    </div>

    {{-- MOBILE MENU --}}
    <div x-show="open" x-transition
         class="bg-[#0A2A43] bg-opacity-95 backdrop-blur-md md:hidden">

        <ul class="px-6 py-5 space-y-4 text-base font-semibold">
            <li><a @click="open=false" href="/">Home</a></li>
            <li><a @click="open=false" href="/profil">Profil</a></li>
            <li><a @click="open=false" href="{{ route('guru') }}">Guru & Staf</a></li>
            <li><a @click="open=false" href="{{ route('berita.index') }}">Berita</a></li>
            <li><a @click="open=false" href="{{ route('galeri') }}">Galeri</a></li>
            <li><a @click="open=false" href="{{ route('sejarah') }}">Sejarah</a></li>
            <li><a @click="open=false" href="{{ route('prestasi') }}">Prestasi</a></li>
            <li><a @click="open=false" href="{{ route('kontak') }}">Kontak</a></li>
        </ul>
    </div>
</nav>

    {{-- PAGE CONTENT --}}
    <main>
        {{ $slot }}
    </main>

    {{-- FOOTER --}}
   
<footer class="bg-[#0A2A43] text-white mt-16">
    <div class="max-w-6xl mx-auto px-10 py-14 grid grid-cols-1 md:grid-cols-3 gap-10">

        {{-- COLUMN 1 - INFO SEKOLAH --}}
        <div data-aos="fade-up">
            <h3 class="text-2xl font-bold mb-3">{{ $profil->nama_sekolah ?? 'Nama Sekolah' }}</h3>
            <p class="text-gray-300 text-sm">{{ Str::limit($profil->deskripsi, 120) }}</p>
        </div>

        {{-- COLUMN 2 - KONTAK & MAPS --}}
        <div data-aos="fade-up" data-aos-delay="200">
            <h3 class="text-xl font-bold mb-2">Kontak</h3>
            <p>📍 {{ $profil->alamat }}</p>
            <p>📞 {{ $profil->telepon }}</p>
            <p>✉ {{ $profil->email }}</p>

            

            <iframe
                src="https://www.google.com/maps?q={{ urlencode($profil->alamat) }}&output=embed"
                class="w-full h-32 rounded mt-3 border-2 border-white">
            </iframe>
        </div>

        {{-- COLUMN 3 - FOLLOW US --}}
        <div data-aos="fade-up" data-aos-delay="300">
            <h3 class="text-xl font-bold mb-2">Ikuti Kami</h3>
            <div class="flex gap-3 mt-3 text-3xl">
                <a href="#" class="hover:text-yellow-400 transition">📸</a>
                <a href="#" class="hover:text-yellow-400 transition">▶️</a>
                <a href="#" class="hover:text-yellow-400 transition">📘</a>
            </div>
        </div>
    </div>

    <div class="text-center bg-[#061624] py-3 text-sm text-gray-400">
        © {{ date('Y') }} {{ $profil->nama_sekolah }} — Pengabdian Kepada Masyarakat Universitas Teknologi Digital
    </div>
</footer>



    {{-- AOS JS --}}
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.2/vanilla-tilt.min.js"></script>


</body>
</html>
