@include('layout.header')

<h3 class="text-2xl font-semibold mb-6">Dashboard Validasi Supervisor</h3>

@if ($message = Session::get('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
        <span class="block sm:inline">{{ $message }}</span>
    </div>
@endif

<div class="mb-8">
    <h4 class="text-xl font-semibold mb-4">Validasi Kategori</h4>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                <tr>
                    <th class="py-3 px-6 text-left">Nama Kategori</th>
                    <th class="py-3 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                @forelse ($kategoriMenunggu as $item)
                <tr class="border-b border-gray-200 hover:bg-gray-100">
                    <td class="py-3 px-6 text-left">{{ $item->nama_kategori }}</td>
                    <td class="py-3 px-6 text-center">
                        <div class="flex item-center justify-center space-x-2">
                            <form action="{{ route('supervisor.kategori.validasi', $item->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="Aktif">
                                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white py-1 px-3 rounded-md text-xs">Setujui</button>
                            </form>
                            <form action="{{ route('supervisor.kategori.validasi', $item->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="Tidak Aktif">
                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white py-1 px-3 rounded-md text-xs">Tolak</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="py-3 px-6 text-center">Tidak ada kategori yang menunggu persetujuan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div>
    <h4 class="text-xl font-semibold mb-4">Validasi Penerbit</h4>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                <tr>
                    <th class="py-3 px-6 text-left">Nama Penerbit</th>
                    <th class="py-3 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                {{-- Gunakan variabel $penerbitMenunggu --}}
                @forelse ($penerbitMenunggu as $item)
                <tr class="border-b border-gray-200 hover:bg-gray-100">
                    <td class="py-3 px-6 text-left">{{ $item->nama_penerbit }}</td>
                    <td class="py-3 px-6 text-center">
                        <div class="flex item-center justify-center space-x-2">
                            {{-- Ubah rute ke supervisor.penerbit.validasi --}}
                            <form action="{{ route('supervisor.penerbit.validasi', $item->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="Aktif">
                                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white py-1 px-3 rounded-md text-xs">Setujui</button>
                            </form>
                            {{-- Ubah rute ke supervisor.penerbit.validasi --}}
                            <form action="{{ route('supervisor.penerbit.validasi', $item->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="Tidak Aktif">
                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white py-1 px-3 rounded-md text-xs">Tolak</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="py-3 px-6 text-center">Tidak ada penerbit yang menunggu persetujuan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('layout.footer')