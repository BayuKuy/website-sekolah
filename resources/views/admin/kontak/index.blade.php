<x-layouts.admin>
    <h1 class="text-2xl font-bold mb-6">Pesan Masuk</h1>

    <table class="w-full bg-white rounded shadow">
        <thead>
        <tr class="bg-gray-200">
            <th class="p-3 text-left">Nama</th>
            <th class="p-3 text-left">Email</th>
            <th class="p-3 text-left">Subjek</th>
            <th class="p-3 text-left">Pesan</th>
            <th class="p-3 text-left">Waktu</th>
        </tr>
        </thead>
        <tbody>
        @foreach($messages as $m)
            <tr class="border-t align-top">
                <td class="p-3">{{ $m->nama }}</td>
                <td class="p-3">{{ $m->email }}</td>
                <td class="p-3">{{ $m->subjek }}</td>
                <td class="p-3 text-sm">{{ $m->pesan }}</td>
                <td class="p-3 text-xs text-gray-500">{{ $m->created_at->format('d M Y H:i') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</x-layouts.admin>