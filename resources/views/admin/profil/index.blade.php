<x-layouts.admin>
    <h1 class="text-2xl font-bold mb-6">Profil Sekolah</h1>
    @if(session('success'))
    <div class="bg-green-500 text-white p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif


    <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        

        <input type="text" name="nama_sekolah" value="{{ $profil->nama_sekolah ?? '' }}" 
            class="w-full p-2 border rounded" placeholder="Nama Sekolah">

        <textarea name="deskripsi" rows="4" class="w-full p-2 border rounded">{{ $profil->deskripsi ?? '' }}</textarea>

        <textarea name="visi" rows="3" class="w-full p-2 border rounded">{{ $profil->visi ?? '' }}</textarea>

        <textarea name="misi" rows="4" placeholder="Pisahkan dengan ENTER per poin"
            class="w-full p-2 border rounded">{{ $profil->misi ?? '' }}</textarea>

        <textarea name="tujuan" rows="3" class="w-full p-2 border rounded">{{ $profil->tujuan ?? '' }}</textarea>

        <input type="file" name="logo">

        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded" type="submit">Simpan</button>
    </form>
</x-layouts.admin>
