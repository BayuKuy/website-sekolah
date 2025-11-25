<div x-data="{ open: false }">

    <!-- CARD -->
    <div @click="open = true"
        class="cursor-pointer bg-white rounded-xl shadow-lg p-6 text-center transform hover:-translate-y-2 hover:shadow-2xl transition duration-300"
        data-aos="zoom-in" data-aos-delay="{{ $delay }}">

        <img src="{{ asset('storage/'.$g->foto) }}"
            class="w-40 h-40 mx-auto rounded-full object-cover mb-4 shadow-md">

        <h3 class="text-2xl font-bold text-[#0A2A43] mb-1">{{ $g->nama }}</h3>
        <p class="text-gray-600">{{ $g->jabatan }}</p>
        <p class="text-gray-500">{{ $g->mapel }}</p>
    </div>

    <!-- MODAL DETAIL -->
   {{-- MODAL --}}
{{-- MODAL --}}
<div x-show="open"
     x-transition
     class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 p-3">

    <div @click.outside="open = false"
         class="bg-white rounded-2xl w-full max-w-[380px] sm:max-w-[400px] md:max-w-[420px]
                p-4 sm:p-5 shadow-2xl transform transition-all">

        {{-- PHOTO --}}
        <div class="flex justify-center mb-3">
            <img src="{{ asset('storage/'.$g->foto) }}"
                 class="w-24 h-24 sm:w-28 sm:h-28 object-cover rounded-full border-4 border-white shadow-md">
        </div>

        {{-- DATA --}}
        <h2 class="text-lg sm:text-xl font-bold text-center text-[#0A2A43]">{{ $g->nama }}</h2>
        <p class="text-center text-xs sm:text-sm text-gray-600 mb-3">{{ $g->jabatan }}</p>

        <div class="text-xs sm:text-sm text-gray-700 space-y-1 mb-4 text-center">
            <p><b>Pendidikan:</b> {{ $g->pendidikan }}</p>
            <p><b>NIP / NUPTK:</b> {{ $g->nip }}</p>
            
        </div>

        {{-- BUTTON --}}
        <div class="text-center">
            <button @click="open = false"
                class="bg-[#0A2A43] text-white px-4 py-2 rounded-lg text-sm sm:text-base
                       hover:bg-opacity-80 transition">
                Tutup
            </button>
        </div>

    </div>
</div>
</div>
