<x-layouts.admin>
<h1 class="text-2xl font-bold mb-6">Data Guru & Staf</h1>

<a href="{{ route('admin.guru.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
+ Tambah Guru
</a>

@if(session('success'))
    <div class="bg-green-500 text-white p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<table class="w-full bg-white rounded shadow">
    <thead>
        <tr class="bg-gray-200">
            <th class="p-3 text-left">Foto</th>
            <th class="p-3 text-left">Nama</th>
            <th class="p-3 text-left">Jabatan</th>
            <th class="p-3 text-left">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($gurus as $guru)
        <tr class="border-t">
            <td class="p-3">
                @if($guru->foto)
                    <img src="{{ asset('storage/'.$guru->foto) }}" class="h-16 rounded object-cover">
                @endif
            </td>
            <td class="p-3">{{ $guru->nama }}</td>
            <td class="p-3">{{ $guru->jabatan }}</td>
            <td class="p-3">
                <form action="{{ route('admin.guru.destroy', $guru->id) }}" method="POST"
                    onsubmit="return confirm('Yakin hapus?')">
                    @csrf @method('DELETE')
                    <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</x-layouts.admin>
