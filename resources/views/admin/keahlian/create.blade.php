<x-layouts.admin>
    <h1 class="text-2xl font-bold mb-6">Tambah Kompetensi Keahlian</h1>

    <form action="{{ route('admin.keahlian.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <input type="text" name="nama" class="w-full p-2 border rounded" placeholder="Nama Kompetensi (contoh: Rekayasa Perangkat Lunak)" required>

        <input type="text" name="singkatan" class="w-full p-2 border rounded" placeholder="Singkatan (contoh: RPL)" required>

        <textarea name="deskripsi" class="w-full p-2 border rounded" placeholder="Deskripsi singkat" required></textarea>

        <input type="text" name="emoji" class="w-full p-2 border rounded" placeholder="Emoji (contoh: 💻) — optional">

        <input type="file" name="icon" class="w-full p-2 border rounded">

        <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
    </form>
</x-layouts.admin>