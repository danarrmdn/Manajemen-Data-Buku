@include('layout.header')

<h3 class="text-2xl font-semibold mb-6">Edit Buku</h3>

<form action="{{ route('buku.update', $buku->id) }}" method="POST" class="max-w-lg">
    @csrf
    @method('PUT')
    <div class="mb-4">
        <label for="judul" class="block text-gray-700 text-sm font-bold mb-2">Judul Buku:</label>
        <input type="text" name="judul" id="judul" value="{{ $buku->judul }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
    </div>
    <div class="mb-4">
        <label for="pengarang" class="block text-gray-700 text-sm font-bold mb-2">Pengarang:</label>
        <input type="text" name="pengarang" id="pengarang" value="{{ $buku->pengarang }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
    </div>
    <div class="mb-4">
        <label for="tahun_terbit" class="block text-gray-700 text-sm font-bold mb-2">Tahun Terbit:</label>
        <input type="number" name="tahun_terbit" id="tahun_terbit" value="{{ $buku->tahun_terbit }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
    </div>
    <div class="mb-4">
        <label for="penerbit_id" class="block text-gray-700 text-sm font-bold mb-2">Penerbit:</label>
        <select name="penerbit_id" id="penerbit_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
            @foreach ($penerbit as $p)
                <option value="{{ $p->id }}" {{ $buku->penerbit_id == $p->id ? 'selected' : '' }}>
                    {{ $p->nama_penerbit }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-4">
        <label for="kategori_id" class="block text-gray-700 text-sm font-bold mb-2">Kategori:</label>
        <select name="kategori_id" id="kategori_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}" {{ $buku->kategori_id == $k->id ? 'selected' : '' }}>
                    {{ $k->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="flex items-center">
        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md">
            Update
        </button>
    </div>
</form>

@include('layout.footer')