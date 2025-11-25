<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 flex">

    <!-- SIDEBAR -->
   <aside class="w-64 bg-[#0A2A43] text-white min-h-screen p-5">
    <h2 class="text-2xl font-bold mb-6">Admin Panel</h2>
    <ul class="space-y-3 font-medium">
        <li>
            <a href="{{ route('admin.dashboard') }}"
               class="block hover:bg-[#0F3A62] p-2 rounded transition">
               Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('admin.berita.index') }}"
               class="block hover:bg-[#0F3A62] p-2 rounded transition">
               Berita
            </a>
        </li>
        <li>
            <a href="{{ route('admin.galeri.index') }}" class="block hover:bg-[#0F3A62] p-2 rounded transition">Galeri</a>
        </li>
        <li><a href="{{ route('admin.profil.index') }}" class="block hover:bg-[#0F3A62] p-2 rounded transition">Profil Sekolah</a></li>

        <li>
            <a href="{{ route('admin.prestasi.index') }}" class="block hover:bg-[#0F3A62] p-2 rounded transition">Prestasi</a>
        </li>
        <li>
           <a href="{{ route('admin.guru.index') }}"
               class="block hover:bg-[#0F3A62] p-2 rounded transition">
               Info Guru & Staff
            </a>
        </li>
        <li>
            <a href="{{ route('admin.kontak.index') }}" class="black hover-bg-[#0F3A62] p-2 rounded transition">Pesan Kontak</a>
        </li>
        <li>
    <a href="{{ route('admin.keahlian.index') }}" class="block hover:bg-[#0F3A62] p-2 rounded transition">
        Kompetensi Keahlian
    </a>
</li>
    </ul>

</aside>

    <!-- CONTENT -->
    <main class="flex-1 p-8 bg-white">
        <h1 class="text-3xl font-semibold mb-4">Dashboard Admin</h1>
        {{ $slot }}
    </main>

</body>
</html>
