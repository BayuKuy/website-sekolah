<x-layouts.frontend>

<section class="pt-24 pb-16 px-4 sm:px-6 lg:px-10 max-w-6xl mx-auto">

    <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center text-[#0A2A43] mb-10"
        data-aos="fade-up">
        Galeri Foto Kegiatan Sekolah
    </h1>

    {{-- ALPINE STATE --}}
    <div x-data="{ modal:false, img:'', caption:'', desc:'' }">

        {{-- GALERI GRID RESPONSIF --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            @foreach($galeri as $g)
                <div class="bg-white rounded-xl shadow-md p-3 hover:-translate-y-1 hover:shadow-xl transition cursor-pointer"
                     data-aos="zoom-in">

                    <img src="{{ asset('storage/'.$g->foto) }}"
                        class="rounded-lg w-full h-40 sm:h-48 md:h-52 object-cover"
                        @click="modal=true; img='{{ asset('storage/'.$g->foto) }}'; caption='{{ $g->judul }}'; desc='{{ $g->deskripsi }}'">

                    <h3 class="font-bold text-sm sm:text-base text-[#0A2A43] mt-2 line-clamp-1">
                        {{ $g->judul }}
                    </h3>

                    <p class="text-gray-600 text-xs sm:text-sm line-clamp-2">
                        {{ $g->deskripsi }}
                    </p>
                </div>
            @endforeach
        </div>

        {{-- MODAL --}}
        <div x-show="modal"
             x-transition
             class="fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center z-50 p-3 sm:p-6 overflow-y-auto">

            <div @click.outside="modal = false"
                 class="bg-white rounded-xl shadow-2xl p-4 sm:p-6 w-full max-w-[600px]">

                {{-- CLOSE BUTTON --}}
                <button @click="modal=false"
                        class="absolute top-4 right-5 text-3xl text-white font-bold hover:text-gray-300">
                    &times;
                </button>

                {{-- FOTO --}}
                <img :src="img"
                    class="rounded-lg w-full max-h-[65vh] object-contain mb-4">

                {{-- CAPTION TEXT --}}
                <h3 class="text-center text-lg sm:text-2xl font-bold text-[#0A2A43] mb-2"
                    x-text="caption"></h3>

                <p class="text-gray-700 text-sm sm:text-base text-center"
                    x-text="desc"></p>

                {{-- BUTTON CLOSE --}}
                <div class="text-center mt-4">
                    <button @click="modal=false"
                        class="bg-[#0A2A43] text-white px-4 py-2 rounded-lg hover:bg-opacity-80 transition">
                        Tutup
                    </button>
                </div>

            </div>
        </div>
    </div>

</section>

</x-layouts.frontend>