<x-layouts.admin>
    <h1 class="text-2xl font-bold mb-6">Kompetensi Keahlian</h1>

    <a href="{{ route('admin.keahlian.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mb-4 inline-block">
        + Tambah Kompetensi
    </a>

    <table class="w-full bg-white rounded shadow">
        <thead class="bg-gray-200 font-semibold">
            <tr>
                <th class="p-3">Icon</th>
                <th class="p-3">Nama</th>
                <th class="p-3">Singkatan</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($keahlian as $k)
                <tr class="border-t">
                    <td class="p-3 text-center text-2xl">
                        @if($k->icon)
                            <img src="{{ asset('storage/' . $k->icon) }}" class="w-10 h-10 mx-auto">
                        @else
                            {{ $k->emoji }}
                        @endif
                    </td>
                    <td class="p-3">{{ $k->nama }}</td>
                    <td class="p-3">{{ $k->singkatan }}</td>
                    <td class="p-3">
                        <a href="{{ route('admin.keahlian.edit', $k->id) }}"
                           class="text-blue-600 hover:underline">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-layouts.admin>