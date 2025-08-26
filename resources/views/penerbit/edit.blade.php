@include('layout.header')

<h3 class="text-2xl font-semibold mb-6">Edit Penerbit</h3>

<form action="{{ route('penerbit.update', $penerbit->id) }}" method="POST" class="max-w-lg">
    @csrf
    @method('PUT')
    <div class="mb-4">
        <label for="nama_penerbit" class="block text-gray-700 text-sm font-bold mb-2">Nama Penerbit:</label>
        <input type="text" name="nama_penerbit" id="nama_penerbit" value="{{ $penerbit->nama_penerbit }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
    </div>

    <div class="flex items-center">
        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md">
            Update
        </button>
    </div>
</form>

@include('layout.footer')