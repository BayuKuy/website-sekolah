<x-layouts.admin>
    <h1 class="text-2xl font-bold mb-6">Edit Berita</h1>

    <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-medium">Judul Berita</label>
            <input type="text" name="judul" value="{{ $berita->judul }}" class="w-full p-2 border rounded" required>
        </div>

        <div>
            <label class="block font-medium">Konten</label>
           <textarea id="editor" name="konten" class="w-full p-2 border rounded" rows="6" required>{{ $berita->konten }}</textarea>

        </div>

        <div>
            <label class="block font-medium">Gambar Thumbnail</label>
            <input type="file" name="gambar" class="w-full p-2 border rounded">
            @if($berita->gambar)
                <img src="{{ asset('storage/' . $berita->gambar) }}" class="w-24 mt-2 rounded">
            @endif
        </div>

        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Update</button>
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
