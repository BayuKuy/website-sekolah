<x-layouts.admin>
    <h1 class="text-2xl font-bold mb-6">Prestasi Sekolah</h1>

    @if(session('success'))
        <div class="bg-green-500 text-white p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('admin.prestasi.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
        + Tambah Prestasi
    </a>

    <table class="w-full bg-white rounded shadow">
        <thead>
        <tr class="bg-gray-200">
            <th class="p-3 text-left">Judul</th>
            <th class="p-3 text-left">Tingkat</th>
            <th class="p-3 text-left">Tanggal</th>
            <th class="p-3 text-left">Aksi</th>
        </tr>
        </thead>
        <tbody>
        @foreach($prestasis as $p)
            <tr class="border-t">
                <td class="p-3">{{ $p->judul }}</td>
                <td class="p-3">{{ $p->tingkat }}</td>
                <td class="p-3">{{ optional($p->tanggal)->format('d M Y') }}</td>
                <td class="p-3 space-x-2">
                    <a href="{{ route('admin.prestasi.edit', $p->id) }}"
                       class="bg-yellow-500 text-white px-3 py-1 rounded text-sm">Edit</a>

                    <form action="{{ route('admin.prestasi.destroy', $p->id) }}"
                          method="POST" class="inline"
                          onsubmit="return confirm('Yakin hapus prestasi ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-600 text-white px-3 py-1 rounded text-sm">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</x-layouts.admin>