<x-layouts.frontend>



@php
    $featured = $beritas->first();
    $others = $beritas->slice(1);
@endphp






<section class="py-16 px-4 md:px-6 max-w-6xl mx-auto">

    {{-- FEATURED BIG NEWS --}}
    @if($featured)
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-12"
         data-aos="fade-up">

        <a href="{{ route('berita.detail', $featured->slug) }}" class="block group">
            <img src="{{ asset('storage/'.$featured->gambar) }}"
                 class="w-full h-[240px] sm:h-[320px] md:h-[420px] object-cover group-hover:scale-105 transition duration-500">

            <div class="p-4 sm:p-6">
                <p class="text-xs sm:text-sm text-gray-500">{{ $featured->created_at->format('d M Y') }}</p>

                <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-[#0A2A43] mt-2 mb-3 group-hover:underline">
                    {{ $featured->judul }}
                </h2>

                <p class="text-gray-600 text-sm sm:text-base line-clamp-3">
                    {!! Str::limit(strip_tags($featured->konten), 220) !!}
                </p>
            </div>
        </a>
    </div>
    @endif

    {{-- ALL OTHER NEWS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 md:gap-8">

        @foreach($others as $b)
        <a href="{{ route('berita.detail', $b->slug) }}"
           class="bg-white rounded-xl shadow-md overflow-hidden hover:-translate-y-1 hover:shadow-xl transition"
           data-aos="fade-up">

            <img src="{{ asset('storage/'.$b->gambar) }}"
                 class="w-full h-[180px] sm:h-[200px] md:h-[180px] object-cover">

            <div class="p-4">
                <p class="text-xs text-gray-500 mb-1">{{ $b->created_at->format('d M Y') }}</p>

                <h3 class="font-bold text-base sm:text-lg text-[#0A2A43] line-clamp-2">
                    {{ $b->judul }}
                </h3>

                <p class="text-gray-600 text-xs sm:text-sm line-clamp-2">
                    {!! Str::limit(strip_tags($b->konten), 80) !!}
                </p>
            </div>
        </a>
        @endforeach

    </div>

    {{-- PAGINATION --}}
    <div class="mt-10">
        {{ $beritas->links() }}
    </div>

</section>

</x-layouts.frontend>