<x-layouts.frontend>

    <section class="max-w-5xl mx-auto py-14 px-6">
        <h1 class="text-4xl font-bold text-[#0A2A43] mb-4" data-aos="fade-up">
            {{ $berita->judul }}
        </h1>

        <p class="text-gray-500 mb-6" data-aos="fade-up" data-aos-delay="200">
            {{ $berita->created_at->format('d M Y') }}
        </p>

        <img src="{{ asset('storage/' . $berita->gambar) }}" class="w-full rounded-lg shadow mb-6"
            data-aos="zoom-in">

        <div class="prose max-w-none" data-aos="fade-up" data-aos-delay="300">
            {!! $berita->konten !!}
        </div>

        <a href="/" class="inline-block mt-8 bg-[#0A2A43] text-white px-5 py-2 rounded hover:opacity-80 transition">
            ← Kembali
        </a>
    </section>

</x-layouts.frontend>
