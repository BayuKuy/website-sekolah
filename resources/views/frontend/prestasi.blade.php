<x-layouts.frontend>

<section class="py-16 px-6 max-w-6xl mx-auto">

    <h1 class="text-4xl font-bold text-center text-[#0A2A43] mb-10"
        data-aos="fade-up">
        Prestasi Sekolah
    </h1>

    <style>
        .flip-card {
            perspective: 1000px;
        }
        .flip-inner {
            transform-style: preserve-3d;
            transition: transform 0.6s;
        }
        .flip-card:hover .flip-inner {
            transform: rotateY(180deg);
        }
        .flip-face {
            backface-visibility: hidden;
        }
        .flip-back {
            transform: rotateY(180deg);
        }
    </style>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
        @foreach($prestasis as $p)
        <div class="flip-card" data-aos="zoom-in" data-aos-delay="100">
            <div class="flip-inner bg-white/70 backdrop-blur-lg rounded-2xl shadow-xl p-6">

                {{-- FRONT --}}
                <div class="flip-face flex flex-col items-center text-center">
                    <div class="text-5xl mb-3">🏆</div>

                    <h3 class="text-xl font-bold text-[#0A2A43] mb-1">
                        {{ $p->judul }}
                    </h3>

                    <p class="text-sm text-gray-600">
                        {{ $p->tingkat }} •
                        {{ $p->tanggal ? \Carbon\Carbon::parse($p->tanggal)->format('d M Y') : 'Tanpa Tanggal' }}
                    </p>

                    @if($p->gambar)
                        <img src="{{ asset('storage/'.$p->gambar) }}"
                             class="mt-4 h-32 w-full object-cover rounded-xl shadow-md">
                    @endif

                    <p class="mt-3 text-xs text-gray-500">
                        Arahkan kursor / tap untuk lihat detail
                    </p>
                </div>

                {{-- BACK --}}
                <div class="flip-face flip-back absolute inset-0 bg-[#0A2A43] text-white rounded-2xl p-6 flex flex-col">
                    <h3 class="text-lg font-bold mb-2">{{ $p->judul }}</h3>

                    <p class="text-sm text-gray-100 flex-1">
                        {{ \Illuminate\Support\Str::limit($p->deskripsi, 180) }}
                    </p>

                    <p class="mt-3 text-xs text-gray-300">
                        Kategori: {{ $p->kategori ?? '-' }}
                    </p>
                </div>

            </div>
        </div>
        @endforeach
    </div>

</section>

</x-layouts.frontend>