<x-layouts.admin>
    <h1 class="text-2xl font-bold mb-6">Tambah Prestasi</h1>

    <form action="{{ route('admin.prestasi.store') }}" method="POST"
          enctype="multipart/form-data" class="space-y-4">
        @csrf

        <input type="text" name="judul" placeholder="Judul Prestasi"
               class="w-full p-2 border rounded" required>

        <input type="date" name="tanggal" class="w-full p-2 border rounded">

        <input type="text" name="tingkat" placeholder="Tingkat (Sekolah/Kota/Provinsi/Nasional)"
               class="w-full p-2 border rounded">

        <input type="text" name="kategori" placeholder="Kategori lomba (Sains, Olahraga, dll)"
               class="w-full p-2 border rounded">

        <textarea name="deskripsi" rows="4"
                  class="w-full p-2 border rounded"
                  placeholder="Deskripsi prestasi (opsional)"></textarea>

        <input type="file" name="gambar" class="w-full p-2 border rounded">

        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            Simpan
        </button>
    </form>
</x-layouts.admin>