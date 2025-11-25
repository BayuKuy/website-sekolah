<x-layouts.admin>
<h1 class="text-2xl font-bold mb-6">Galeri Foto</h1>

<a href="{{ route('admin.galeri.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
+ Tambah Foto
</a>

@if(session('success'))
    <div class="bg-green-500 text-white p-3 rounded mb-4">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-2 md:grid-cols-4 gap-6">
@foreach($galeri as $g)
    <div class="relative">
        <img src="{{ asset('storage/'.$g->foto) }}" class="rounded shadow-md">

        <form action="{{ route('admin.galeri.destroy', $g->id) }}" method="POST"
              class="absolute top-2 right-2">
            @csrf @method('DELETE')
            <button class="bg-red-600 text-white px-2 py-1 rounded text-sm"
                    onclick="return confirm('Hapus foto ini?')">X</button>
        </form>
    </div>
@endforeach
</div>

</x-layouts.admin>
