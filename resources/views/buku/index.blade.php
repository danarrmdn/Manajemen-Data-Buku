@include('layout.header')

<div x-data="{ openModal: false }">

    {{-- Header dengan Tombol Tambah --}}
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-semibold">Daftar Buku</h3>
        {{-- Tombol ini hanya untuk Admin --}}
        @if(Auth::user()->role == 'admin')
            <button @click="openModal = true" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-md">
                + Tambah Buku
            </button>
        @endif
    </div>

    @if ($message = Session::get('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ $message }}</span>
        </div>
    @endif

    {{-- Tabel Daftar Buku --}}
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
              <thead class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                <tr>
                    <th class="py-3 px-6 text-left">No.</th>
                    <th class="py-3 px-6 text-left">Judul Buku</th>
                    <th class="py-3 px-6 text-left">Pengarang</th>
                    <th class="py-3 px-6 text-center">Tahun</th>
                    <th class="py-3 px-6 text-left">Penerbit</th>
                    <th class="py-3 px-6 text-left">Kategori</th>
                    {{-- Kolom Aksi hanya untuk Admin --}}
                    @if(Auth::user()->role == 'admin')
                        <th class="py-3 px-6 text-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                @foreach ( $allBuku as $key => $r )
                <tr class="border-b border-gray-200 hover:bg-gray-100">
                    <td class="py-3 px-6 text-left whitespace-nowrap">{{ $key + 1 }}</td>
                    <td class="py-3 px-6 text-left">{{ $r->judul }}</td>
                    <td class="py-3 px-6 text-left">{{ $r->pengarang }}</td>
                    <td class="py-3 px-6 text-center">{{ $r->tahun_terbit }}</td>
                    <td class="py-3 px-6 text-left">{{ $r->penerbit->nama_penerbit }}</td>
                    <td class="py-3 px-6 text-left">{{ $r->kategori->nama_kategori }}</td>
                    {{-- Tombol Aksi hanya untuk Admin --}}
                    @if(Auth::user()->role == 'admin')
                    <td class="py-3 px-6 text-center">
                        <div class="flex item-center justify-center space-x-2">
                            {{-- ===================== PERUBAHAN DI SINI ===================== --}}
                            <a href="{{ route('admin.buku.show', $r->id) }}" class="bg-blue-500 hover:bg-blue-700 text-white py-1 px-3 rounded-md text-xs">Show</a>
                            <a href="{{ route('admin.buku.edit', $r->id) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white py-1 px-3 rounded-md text-xs">Edit</a>
                            <form action="{{ route('admin.buku.destroy', $r->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                            {{-- ============================================================= --}}
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white py-1 px-3 rounded-md text-xs">Delete</button>
                            </form>
                        </div>
                    </td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Modal hanya untuk Admin --}}
    @if(Auth::user()->role == 'admin')
    <div x-show="openModal" x-transition class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50" style="display: none;">
        <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-lg" @click.outside="openModal = false">
            <div class="flex justify-between items-center mb-4">
                <h4 class="text-xl font-semibold">Tambah Buku Baru</h4>
                <button @click="openModal = false" class="text-gray-500 hover:text-gray-800">&times;</button>
            </div>
            {{-- ===================== PERUBAHAN DI SINI ===================== --}}
            <form action="{{ route('admin.buku.store') }}" method="POST">
            {{-- ============================================================= --}}
                @csrf
                <div class="mb-4">
                    <label for="judul" class="block text-gray-700 text-sm font-bold mb-2">Judul Buku:</label>
                    <input type="text" name="judul" id="judul" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                </div>
                <div class="mb-4">
                    <label for="pengarang" class="block text-gray-700 text-sm font-bold mb-2">Pengarang:</label>
                    <input type="text" name="pengarang" id="pengarang" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                </div>
                <div class="mb-4">
                    <label for="tahun_terbit" class="block text-gray-700 text-sm font-bold mb-2">Tahun Terbit:</label>
                    <input type="number" name="tahun_terbit" id="tahun_terbit" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                </div>
                <div class="mb-4">
                    <label for="penerbit_id" class="block text-gray-700 text-sm font-bold mb-2">Penerbit:</label>
                    <select name="penerbit_id" id="penerbit_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                        @foreach ($allPenerbit as $penerbit)
                            <option value="{{ $penerbit->id }}">{{ $penerbit->nama_penerbit }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label for="kategori_id" class="block text-gray-700 text-sm font-bold mb-2">Kategori:</label>
                    <select name="kategori_id" id="kategori_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                        @foreach ($allKategori as $kategori)
                            <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end">
                    <button type="button" @click="openModal = false" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-md mr-2">Batal</button>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    @endif

</div>

@include('layout.footer')