@include('layout.header')

<div class="container mx-auto px-4 py-8">
    <h3 class="text-3xl font-bold text-gray-700 mb-6">Daftar Buku</h3>

    <form method="GET" action="{{ route('user.dashboard') }}" class="bg-white p-4 rounded-lg shadow-md mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="text" name="search" placeholder="Cari judul buku..." class="md:col-span-2 shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" value="{{ request('search') }}">
            
            {{-- Dropdown Kategori --}}
            <select name="kategori" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
                <option value="">Semua Kategori</option>
                {{-- Tambahkan ->where('status', 'Aktif') di sini --}}
                @foreach($kategoris->where('status', 'Aktif') as $kategori)
                    <option value="{{ $kategori->id }}" {{ request('kategori') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                @endforeach
            </select>
            
            {{-- Dropdown Penerbit --}}
            <select name="penerbit" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
                <option value="">Semua Penerbit</option>
                {{-- Tambahkan ->where('status', 'Aktif') di sini --}}
                @foreach($penerbits->where('status', 'Aktif') as $penerbit)
                    <option value="{{ $penerbit->id }}" {{ request('penerbit') == $penerbit->id ? 'selected' : '' }}>{{ $penerbit->nama_penerbit }}</option>
                @endforeach
            </select>

            <button type="submit" class="md:col-span-4 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md">
                Cari / Filter
            </button>
        </div>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse ($bukus as $buku)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="p-6">
                    <h4 class="font-bold text-xl mb-2">{{ $buku->judul }}</h4>
                    <p class="text-gray-700 text-base mb-2">
                        Oleh: {{ $buku->pengarang }}
                    </p>
                    <p class="text-gray-500 text-sm">
                        Penerbit: {{ $buku->penerbit->nama_penerbit }}
                    </p>
                </div>
                <div class="p-6 pt-0">
                    <a href="{{ route('user.buku.show', $buku->id) }}" class="inline-block bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2 px-4 rounded-lg w-full text-center">
                        Lihat Detail
                    </a>
                </div>
            </div>
        @empty
            <p class="col-span-4 text-center text-gray-500">Tidak ada buku yang ditemukan.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $bukus->appends(request()->query())->links() }}
    </div>
</div>

@include('layout.footer')