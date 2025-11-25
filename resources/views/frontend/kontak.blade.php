<x-layouts.frontend>

<section class="py-16 px-6 max-w-6xl mx-auto">

    <h1 class="text-4xl font-bold text-center text-[#0A2A43] mb-10" data-aos="fade-up">
        Kontak Kami
    </h1>

    {{-- NOTIFIKASI BERHASIL --}}
    @if(session('success'))
        <div class="max-w-xl mx-auto mb-6 bg-green-500 text-white p-3 rounded text-center" data-aos="fade-up">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

        {{-- FORM KONTAK --}}
        <div class="bg-white rounded-2xl shadow-lg p-6" data-aos="fade-right">
            <h2 class="text-2xl font-bold text-[#0A2A43] mb-4">Kirim Pesan</h2>

            <form action="{{ route('kontak.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-semibold mb-1">Nama *</label>
                    <input type="text" name="nama"
                        class="w-full p-2 border rounded"
                        value="{{ old('nama') }}" required>
                    @error('nama')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Email</label>
                    <input type="email" name="email"
                        class="w-full p-2 border rounded"
                        value="{{ old('email') }}">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Subjek</label>
                    <input type="text" name="subjek"
                        class="w-full p-2 border rounded"
                        value="{{ old('subjek') }}">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Pesan *</label>
                    <textarea name="pesan" rows="4"
                        class="w-full p-2 border rounded">{{ old('pesan') }}</textarea>
                    @error('pesan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    class="bg-[#0A2A43] text-white px-5 py-2 rounded hover:opacity-80 transition">
                    Kirim Pesan
                </button>
            </form>
        </div>

        {{-- INFO SEKOLAH + MAPS --}}
        <div data-aos="fade-left">
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-4">
                <h2 class="text-2xl font-bold text-[#0A2A43] mb-3">Informasi Sekolah</h2>
                <p class="mb-1"><strong>{{ $profil->nama_sekolah ?? 'Nama Sekolah' }}</strong></p>
                <p class="text-gray-700 mb-2">📍 {{ $profil->alamat }}  Jalan cagak alam</p>
                <p class="text-gray-700 mb-1">📞 {{ $profil->telepon }} 0899342479274</p>
                <p class="text-gray-700 mb-1">✉ {{ $profil->email }}Angkasa@gmail.com</p>
            </div>

            <div class="rounded-2xl overflow-hidden shadow-lg h-64">
                <iframe
                    src="https://www.google.com/maps?q={{ urlencode($profil->alamat) }}&output=embed"
                    class="w-full h-full border-0"></iframe>
            </div>
        </div>

    </div>

</section>

</x-layouts.frontend>