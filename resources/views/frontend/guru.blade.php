<x-layouts.frontend>

<section class="py-10 px-4 sm:px-6 md:px-10 max-w-6xl mx-auto"
    x-data="{ search: '', category: 'all', mapel: 'all' }">

    <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center text-[#0A2A43] mb-8" data-aos="fade-up">
        Tim SMK ANGKASA
    </h1>

    {{-- FILTER BAR --}}
    <div class="mb-8 space-y-3" data-aos="fade-up" data-aos-delay="100">

        {{-- Search Input --}}
        <input type="text"
               placeholder="Cari guru berdasarkan nama..."
               class="w-full p-3 border rounded-lg shadow-sm"
               x-model="search">

        {{-- Dropdown Mapel --}}
        <select x-model="mapel"
            class="p-3 border rounded-lg w-full sm:w-1/2 md:w-64 shadow-sm">
            <option value="all">Semua Mata Pelajaran</option>
            @foreach($mapels as $m)
                <option value="{{ $m }}">{{ $m }}</option>
            @endforeach
        </select>

        {{-- Chips kategori --}}
        <div class="flex flex-wrap gap-2 justify-center">
            <template x-for="(label, key) in { all:'Semua', kepala:'Kepala & Wakil', guru:'Guru', staf:'Staf TU', satpam:'Satpam', ob:'OB / Penjaga' }">
                <button @click="category = key"
                    :class="category === key ? 'bg-[#0A2A43] text-white' : 'bg-white text-[#0A2A43]'"
                    class="px-4 py-1 rounded-full border border-[#0A2A43] text-sm transition font-semibold">
                    <span x-text="label"></span>
                </button>
            </template>
        </div>
    </div>

    {{-- KEPALA & WAKIL --}}
    @if($kepala->count() || $wakil->count())
    <div x-show="category === 'all' || category === 'kepala'" x-cloak>
        <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-[#0A2A43] mb-6" data-aos="fade-up">
            Kepala Sekolah & Wakilnya
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 mb-10">
            @foreach($kepala as $g)
                <div x-show="(mapel === 'all' || mapel === '{{ $g->mapel }}') &&
                             (search === '' || '{{ strtolower($g->nama) }}'.includes(search.toLowerCase()))"
                     x-cloak>
                     @include('frontend.partials.card-guru', ['g'=>$g, 'delay'=>100])
                </div>
            @endforeach
            @foreach($wakil as $g)
                <div x-show="(mapel === 'all' || mapel === '{{ $g->mapel }}') &&
                             (search === '' || '{{ strtolower($g->nama) }}'.includes(search.toLowerCase()))"
                     x-cloak>
                     @include('frontend.partials.card-guru', ['g'=>$g, 'delay'=>150])
                </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- GURU --}}
    @if($guru->count())
    <div x-show="category === 'all' || category === 'guru'" x-cloak>
        <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-[#0A2A43] mb-6" data-aos="fade-up">
            Guru
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 mb-10">
            @foreach($guru as $g)
                <div x-show="(mapel === 'all' || mapel === '{{ $g->mapel }}') &&
                             (search === '' || '{{ strtolower($g->nama) }}'.includes(search.toLowerCase()))"
                     x-cloak>
                     @include('frontend.partials.card-guru', ['g'=>$g, 'delay'=>200])
                </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- STAF TU --}}
    @if($staf->count())
    <div x-show="category === 'all' || category === 'staf'" x-cloak>
        <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-[#0A2A43] mb-6" data-aos="fade-up">
            Staf Tata Usaha
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 mb-10">
            @foreach($staf as $g)
                <div x-show="(mapel === 'all' || mapel === '{{ $g->mapel }}') &&
                            (search === '' || '{{ strtolower($g->nama) }}'.includes(search.toLowerCase()))"
                     x-cloak>
                     @include('frontend.partials.card-guru', ['g'=>$g, 'delay'=>250])
                </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- SATPAM --}}
    @if($satpam->count())
    <div x-show="category === 'all' || category === 'satpam'" x-cloak>
        <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-[#0A2A43] mb-6" data-aos="fade-up">
            Satpam
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 mb-10">
            @foreach($satpam as $g)
                <div x-show="(mapel === 'all' || mapel === '{{ $g->mapel }}') &&
                            (search === '' || '{{ strtolower($g->nama) }}'.includes(search.toLowerCase()))"
                     x-cloak>
                     @include('frontend.partials.card-guru', ['g'=>$g, 'delay'=>300])
                </div>
            @endforeach
        </div>
    </div>
    @endif

</section>

</x-layouts.frontend>