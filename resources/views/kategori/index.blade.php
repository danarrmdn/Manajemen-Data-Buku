@include('layout.header')

<div x-data="{ openModal: false }">

    <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-semibold">Daftar Kategori</h3>
        
        {{-- BAGIAN 1: Sembunyikan Tombol Tambah dari Operator --}}
        @if(Auth::user()->role == 'admin')
            <button @click="openModal = true" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-md">
                + Tambah Kategori
            </button>
        @endif
    </div>

    @if ($message = Session::get('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ $message }}</span>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                <tr>
                    <th class="py-3 px-6 text-left">No</th>
                    <th class="py-3 px-6 text-left">Kategori</th>
                    <th class="py-3 px-6 text-left">Status</th>
                    
                    {{-- BAGIAN 2: Sembunyikan Header Kolom Aksi dari Operator --}}
                    @if(Auth::user()->role == 'admin')
                        <th class="py-3 px-6 text-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                @foreach ($kategori as $item)
                <tr class="border-b border-gray-200 hover:bg-gray-100">
                    <td class="py-3 px-6 text-left whitespace-nowrap">{{ $loop->iteration }}</td>
                    <td class="py-3 px-6 text-left">{{ $item->nama_kategori }}</td>
                    <td class="py-3 px-6 text-left">{{ $item->status }}</td>

                    {{-- BAGIAN 3: Sembunyikan Isi Kolom Aksi dari Operator --}}
                    @if(Auth::user()->role == 'admin')
                    <td class="py-3 px-6 text-center">
                        <div class="flex item-center justify-center space-x-2">
                            <a href="{{ route('kategori.show', $item->id) }}" class="bg-blue-500 hover:bg-blue-700 text-white py-1 px-3 rounded-md text-xs">Show</a>
                            <a href="{{ route('kategori.edit', $item->id) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white py-1 px-3 rounded-md text-xs">Edit</a>
                            <form action="{{ route('kategori.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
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

    {{-- Modal ini hanya relevan untuk admin --}}
    @if(Auth::user()->role == 'admin')
        <div x-show="openModal" x-transition class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50" style="display: none;">
            <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-lg" @click.outside="openModal = false">
                <div class="flex justify-between items-center mb-4">
                    <h4 class="text-xl font-semibold">Tambah Kategori Baru</h4>
                    <button @click="openModal = false" class="text-gray-500 hover:text-gray-800">&times;</button>
                </div>
                <form action="{{ route('kategori.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="nama_kategori" class="block text-gray-700 text-sm font-bold mb-2">Nama Kategori:</label>
                        <input type="text" name="nama_kategori" id="nama_kategori" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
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