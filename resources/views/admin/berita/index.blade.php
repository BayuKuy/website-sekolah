<x-layouts.admin>

    <div class="bg-white p-6 rounded-lg shadow mb-6 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-700">Manajemen Berita</h1>
        <a href="{{ route('admin.berita.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
            + Tambah Berita
        </a>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <table class="w-full table-auto">
            <thead>
                <tr class="bg-blue-700 text-white text-left">
                    <th class="p-3">Gambar</th>
                    <th class="p-3">Judul</th>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @if($beritas->count())
                    @foreach($beritas as $berita)
                        <tr class="border-b hover:bg-gray-100 transition">
                            <td class="p-3">
                                @if($berita->gambar)
                                    <img src="{{ asset('storage/' . $berita->gambar) }}" class="w-16 h-16 object-cover rounded shadow">
                                @else
                                    <span class="text-gray-400 italic">Tidak ada gambar</span>
                                @endif
                            </td>

                            <td class="p-3 font-semibold text-gray-800">
                                {{ $berita->judul }}
                            </td>

                            <td class="p-3">
                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">
                                    {{ $berita->created_at->format('d M Y') }}
                                </span>
                            </td>

                           <td class="p-3 text-center space-x-3">
    <a href="{{ route('admin.berita.edit', $berita->id) }}" class="text-blue-600 font-semibold hover:underline">Edit</a>

    <form action="{{ route('admin.berita.destroy', $berita->id) }}" method="POST" class="inline"
        onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-red-600 font-semibold hover:underline">Delete</button>
    </form>
</td>

                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td class="p-3 text-center text-gray-500" colspan="4">
                            Belum ada berita
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

</x-layouts.admin>