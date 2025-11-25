<x-layouts.admin>
<h1 class="text-2xl font-bold mb-6">Tambah Foto Galeri</h1>

<form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf

    <input type="text" name="judul" placeholder="Judul Foto (optional)" class="w-full p-2 border rounded">
    <input type="file" name="foto" required class="w-full p-2 border rounded">
    <textarea name="deskripsi" rows="3" class="w-full p-2 border rounded"
    placeholder="Deskripsi kegiatan (optional)"></textarea>


    <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Simpan</button>
</form>
</x-layouts.admin>
