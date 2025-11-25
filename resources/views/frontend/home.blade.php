<x-layouts.frontend>

    {{-- HERO SECTION --}}
    <section class="h-[80vh] bg-cover bg-center relative"
        style="background-image: url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1400&q=60');">

        <div class="absolute inset-0 bg-black bg-opacity-50"></div>

        <div class="relative z-10 flex flex-col items-center justify-center text-center text-white h-full px-6"
            data-aos="fade-up" data-aos-duration="1200">

            <h1 class="text-3x1 md:text-5x1 font-extrabold text-white mb-4">
    Selamat Datang di {{ $profil->nama_sekolah ?? 'Nama Sekolah' }}
</h1>

            <p class="text-white text-sm md:text-lg max-w-2x1 mx-auto">
                Mencetak generasi berprestasi dengan pendidikan berkualitas dan karakter unggul.
            </p>

            <a href="#berita" class="bg-[#FFD447] text-black px-6 py-3 rounded font-semibold hover:opacity-80 transition">
                Lihat Berita Terbaru
            </a>
        </div>
    </section>

{{-- TENTANG SEKOLAH --}}
<section class="py-16 px-10 max-w-6xl mx-auto">
    <h2 class="text-3xl font-bold text-center text-[#0A2A43] mb-8" data-aos="fade-up">
        Tentang Sekolah
    </h2>

    <p class="text-gray-700 text-center max-w-3xl mx-auto mb-6"
        data-aos="fade-up" data-aos-delay="200">
        {{ Str::limit($profil->deskripsi ?? 'Belum ada data profil sekolah', 250) }}
    </p>

    <div class="text-center" data-aos="fade-up" data-aos-delay="300">
        <a href="{{ route('profil') }}" class="bg-[#0A2A43] text-white px-5 py-2 rounded hover:opacity-80 transition">
            Selengkapnya →
        </a>
    </div>
</section>

{{-- KOMPETENSI KEAHLIAN --}}
<section class="py-20 px-6 max-w-6xl mx-auto">
    <h2 class="text-3xl font-bold text-center text-[#0A2A43] mb-10" data-aos="fade-up">
        Kompetensi Keahlian
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

        @forelse ($keahlian as $index => $k)
            <div class="relative bg-white rounded-xl p-6 text-center shadow-lg hover:-translate-y-2 transition-all duration-300"
                data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">

                {{-- Badge Singkatan --}}
                <div class="absolute top-3 right-3 px-3 py-1 text-sm font-bold rounded-full backdrop-blur bg-white/40 shadow">
                    {{ $k->singkatan }}
                </div>

                {{-- Icon Jurusan --}}
                @if($k->icon)
                    <img src="{{ asset('storage/' . $k->icon) }}"
                        class="w-20 h-20 mx-auto mb-4 object-contain">
                @else
                    <div class="text-6xl mb-4">{{ $k->emoji ?? '📘' }}</div>
                @endif

                {{-- Nama Jurusan --}}
                <h3 class="text-xl font-bold text-[#0A2A43] mb-2">{{ $k->nama }}</h3>

                {{-- Deskripsi --}}
                <p class="text-gray-600 text-sm line-clamp-3">
                    {{ $k->deskripsi }}
                </p>
            </div>

        @empty
            <p class="text-center text-gray-600 col-span-3">Belum ada data kompetensi keahlian.</p>
        @endforelse

    </div>
</section>

    {{-- SECTION BERITA TERBARU --}}
   {{-- SECTION BERITA TERBARU (MAGAZINE STYLE) --}}
<section id="berita" class="py-16 px-10 bg-gray-50">
    <h2 class="text-3xl font-bold mb-10 text-center text-[#0A2A43]" data-aos="fade-up">
        Berita Terbaru
    </h2>

    @php
        $featured = $beritas->first();
        $others = $beritas->slice(1);
    @endphp

    @if($featured)
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">

        {{-- BERITA UTAMA BESAR --}}
        <div class="md:col-span-2 bg-white rounded-2xl shadow-lg overflow-hidden"
             data-aos="fade-right" data-aos-delay="100">
            <a href="{{ route('berita.detail', $featured->slug) }}" class="block group">

                <img src="{{ asset('storage/' . $featured->gambar) }}"
                     class="w-full h-72 object-cover group-hover:scale-105 transition-transform duration-500">

                <div class="p-6">
                    <p class="text-xs text-gray-500 mb-1">
                        {{ $featured->created_at->format('d M Y') }}
                    </p>
                    <h3 class="text-2xl font-bold text-[#0A2A43] mb-2 group-hover:underline">
                        {{ $featured->judul }}
                    </h3>
                    <p class="text-gray-600 text-sm line-clamp-3">
                        {!! Str::limit(strip_tags($featured->konten), 200) !!}
                    </p>
                    <span class="inline-block mt-3 text-sm font-semibold text-[#0A2A43] group-hover:underline">
                        Baca Selengkapnya →
                    </span>
                </div>
            </a>
        </div>

        {{-- BERITA LAIN (LIST SAMPING) --}}
        <div class="space-y-5" data-aos="fade-left" data-aos-delay="200">
            @forelse($others as $b)
                <a href="{{ route('berita.detail', $b->slug) }}"
                   class="flex gap-4 bg-white rounded-xl shadow-md overflow-hidden hover:-translate-y-1 hover:shadow-lg transition">

                    <img src="{{ asset('storage/' . $b->gambar) }}"
                         class="w-28 h-24 object-cover">

                    <div class="py-3 pr-4">
                        <p class="text-xs text-gray-500 mb-1">
                            {{ $b->created_at->format('d M Y') }}
                        </p>
                        <h4 class="text-sm font-bold text-[#0A2A43] line-clamp-2">
                            {{ $b->judul }}
                        </h4>
                        <p class="text-xs text-gray-600 line-clamp-2 mt-1">
                            {!! Str::limit(strip_tags($b->konten), 80) !!}
                        </p>
                    </div>
                </a>
            @empty
                <p class="text-gray-500 text-sm">Belum ada berita lainnya.</p>
            @endforelse

            <div class="pt-2">
                <a href="{{ route('berita.index') ?? '#' }}"
                   class="text-sm font-semibold text-[#0A2A43] hover:underline">
                    Lihat Semua Berita →
                </a>
            </div>
        </div>

    </div>
    @else
        <p class="text-center text-gray-500">Belum ada berita.</p>
    @endif
</section>

</x-layouts.frontend>
