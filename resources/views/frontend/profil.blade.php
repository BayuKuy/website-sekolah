<x-layouts.frontend>

<section class="py-16 px-10 max-w-6xl mx-auto">

    <h1 class="text-4xl font-bold text-center text-[#0A2A43] mb-10"
        data-aos="fade-up" data-aos-duration="800">
        Profil Sekolah
    </h1>

    @if($profil && $profil->logo)
    <div class="flex justify-center mb-6" data-aos="fade-up">
        <img src="{{ asset('storage/' . $profil->logo) }}" alt="Logo Sekolah"
            class="w-32 h-32 object-contain">
    </div>
@endif

    <p class="text-gray-700 text-lg leading-relaxed text-center max-w-4xl mx-auto mb-12"
        data-aos="fade-up" data-aos-delay="200">
        {{ $profil->deskripsi ?? '' }}
    </p>

    {{-- GRID 3 Kartu --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        {{-- VISI --}}
        <div class="bg-white rounded-xl shadow-md p-6 text-center"
            data-aos="fade-up" data-aos-delay="100">
            <div class="text-[#0A2A43] text-4xl mb-3">🎯</div>
            <h3 class="text-2xl font-bold text-[#0A2A43] mb-2">Visi</h3>
            <p class="text-gray-600">{{ $profil->visi ?? '' }}</p>
        </div>

        {{-- MISI --}}
        <div class="bg-white rounded-xl shadow-md p-6 text-center"
            data-aos="fade-up" data-aos-delay="250">
            <div class="text-[#0A2A43] text-4xl mb-3">📚</div>
            <h3 class="text-2xl font-bold text-[#0A2A43] mb-2">Misi</h3>
            <ul class="text-gray-600 text-left list-disc pl-6 space-y-1">
                @foreach(explode("\n", $profil->misi ?? '') as $misi)
                    <li>{{ $misi }}</li>
                @endforeach
            </ul>
        </div>

        {{-- TUJUAN --}}
        <div class="bg-white rounded-xl shadow-md p-6 text-center"
            data-aos="fade-up" data-aos-delay="400">
            <div class="text-[#0A2A43] text-4xl mb-3">🏆</div>
            <h3 class="text-2xl font-bold text-[#0A2A43] mb-2">Tujuan</h3>
            <p class="text-gray-600">{{ $profil->tujuan ?? '' }}</p>
        </div>

    </div>

</section>


</x-layouts.frontend>
