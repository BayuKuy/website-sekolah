<x-layouts.admin>
<h1 class="text-2xl font-bold mb-6">Tambah Guru</h1>

<form action="{{ route('admin.guru.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf

    <input type="text" name="nama" placeholder="Nama" class="w-full p-2 border rounded" required>
    <input type="text" name="jabatan" placeholder="Jabatan" class="w-full p-2 border rounded" required>
    <input type="file" name="foto" class="w-full p-2 border rounded">
    <input type="text" name="nip" placeholder="NIP / NUPTK"
    class="w-full p-2 border rounded">

<input type="text" name="mapel" placeholder="Bidang Studi / Mapel"
    class="w-full p-2 border rounded">

<input type="email" name="email" placeholder="Email"
    class="w-full p-2 border rounded">

<input type="text" name="telepon" placeholder="Telepon / WhatsApp"
    class="w-full p-2 border rounded">

<textarea name="pendidikan" rows="3" class="w-full p-2 border rounded"
    placeholder="Riwayat Pendidikan"></textarea>

<textarea name="motto" rows="2" class="w-full p-2 border rounded"
    placeholder="Motto / Quotes"></textarea>

    <select name="kategori" class="w-full p-2 border rounded">
    <option value="kepala sekolah">Kepala Sekolah</option>
    <option value="wakil kepala sekolah">Wakil Kepala Sekolah</option>
    <option value="guru" selected>Guru</option>
    <option value="staf">Staf TU</option>
    <option value="satpam">Satpam</option>
    <option value="ob">OB / Penjaga Sekolah</option>
</select>


    <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Simpan</button>
</form>
</x-layouts.admin>
