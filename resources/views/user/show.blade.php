@include('layout.header')

<div class="container mx-auto px-4 py-8">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-3xl font-bold text-gray-800 mb-4">{{ $buku->judul }}</h3>

        <div class="text-gray-600">
            <p class="mb-2"><strong>Pengarang:</strong> {{ $buku->pengarang }}</p>
            <p class="mb-2"><strong>Tahun Terbit:</strong> {{ $buku->tahun_terbit }}</p>
            <p class="mb-2"><strong>Penerbit:</strong> {{ $buku->penerbit->nama_penerbit }}</p>
            <p class="mb-4"><strong>Kategori:</strong> {{ $buku->kategori->nama_kategori }}</p>
        </div>

        <a href="{{ route('user.dashboard') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md">
            &larr; Kembali ke Daftar Buku
        </a>
    </div>
</div>

@include('layout.footer')