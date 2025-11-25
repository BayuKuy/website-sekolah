<x-layouts.admin>
    <h1 class="text-2xl font-bold mb-6">Tambah Berita</h1>

    <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label class="block font-medium">Judul Berita</label>
            <input type="text" name="judul" class="w-full p-2 border rounded" placeholder="Masukkan judul berita" required>
        </div>

                <div>
                <label class="block font-medium">Konten</label>
               <textarea id="editor" name="konten" class="w-full p-2 border rounded" rows="6"></textarea>

            </div>


        <div>
            <label class="block font-medium">Gambar Thumbnail (optional)</label>
            <input type="file" name="gambar" class="w-full p-2 border rounded">
        </div>

        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            Simpan
        </button>
    </form>
<script src="https://cdn.ckeditor.com/ckeditor5/41.0.0/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#editor'))
        .catch(error => {
            console.error(error);
        });
</script>

</x-layouts.admin>
