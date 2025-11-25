<x-layouts.frontend>

<section class="relative h-[65vh] overflow-hidden">

    <div class="absolute inset-0 pointer-events-none">
        <iframe class="w-full h-full"
            src="https://www.youtube.com/embed/eJVXlQYNqa0?autoplay=1&mute=1&controls=0&loop=1&playlist=eJVXlQYNqa0&modestbranding=1&showinfo=0&rel=0"
            title="Sejarah Sekolah" frameborder="0"
            allow="autoplay; encrypted-media; picture-in-picture"
            allowfullscreen>
        </iframe>
    </div>

    <!-- Overlay Gelap -->
    <div class="absolute inset-0 bg-black bg-opacity-60"></div>

    <!-- Text Overlay -->
    <div class="relative z-10 flex flex-col items-center justify-center h-full text-center text-white"
         data-aos="zoom-in">
        <h1 class="text-3x1 sm:text-4x1 md:text-5xl font-extrabold mb-6 drop-shadow-lg">
            SEJARAH PERJALAN {{ $profil->nama_sekolah }}
        </h1>
        <p class="text-lg max-w-3xl mx-auto drop-shadow-lg">
            Mencetak generasi unggul, berkarakter & berprestasi sejak awal berdiri
        </p>

        <div class="mt-6">
            <a href="https://youtu.be/yGMyMiUMKzc" target="_blank"
               class="bg-white/20 backdrop-blur-lg px-6 py-2 rounded-lg border border-white/30 hover:bg-white/30 transition">
                🎬 Tonton Video Lengkap
            </a>
        </div>
    </div>

</section>

<section class="bg-fixed bg-center bg-cover h-[250px] mt-10 flex items-center justify-center"
         style="background-image: url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1400&q=60">
    <h2 class="text-white text-4xl font-bold backdrop-blur-sm bg-white/10 p-4 rounded-xl shadow-xl"
        data-aos="fade-up">
        “Membangun Generasi Berprestasi & Berkarakter”
    </h2>
</section>
<section class="py-20 max-w-6xl mx-auto px-6">

@foreach([2020,2021,2023] as $index => $year)
<div class="mb-16 flex {{ $index % 2 == 0 ? '' : 'flex-row-reverse' }} items-center gap-10"
     data-aos="{{ $index % 2 == 0 ? 'fade-right' : 'fade-left' }}" data-aos-delay="{{ $index * 200 }}">

    <div class="w-1/2 tilt bg-white/40 backdrop-blur-lg p-8 rounded-3xl shadow-[0_0_30px_rgba(0,0,0,0.15)] border border-white/40">
        <h2 class="text-4xl font-bold text-[#0A2A43] mb-2">{{ $year }}</h2>
        <p class="text-gray-700 leading-relaxed">
            Lorem ipsum karangan sejarah event taun {{ $year }}
        </p>
    </div>

    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1400&q=60"
         class="w-1/2 h-60 object-cover rounded-3xl shadow-xl">
</div>
@endforeach

</section>

<script>
VanillaTilt.init(document.querySelectorAll(".tilt"), {
    max: 12,
    speed: 400,
    glare: true,
    "max-glare": 0.3,
});
</script>



</x-layouts.frontend>
