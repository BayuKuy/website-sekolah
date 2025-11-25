<x-layouts.frontend>
<section class="py-16 px-10 max-w-6xl mx-auto">
    <h1 class="text-4xl font-bold mb-10 text-center text-[#0A2A43]">Berita Sekolah</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($beritas as $b)
        <a href="{{ route('berita.detail', $b->slug) }}"
           class="bg-white shadow-md rounded-lg p-4 hover:shadow-xl transition">
            <img src="{{ asset('storage/'.$b->gambar) }}" class="rounded mb-3 h-40 w-full object-cover">
            <h3 class="font-bold text-xl text-[#0A2A43]">{{ $b->judul }}</h3>
        </a>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $beritas->links() }}
    </div>
</section>
</x-layouts.frontend>
