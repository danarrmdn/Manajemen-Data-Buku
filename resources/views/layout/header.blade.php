<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Aplikasi Manajemen Data Buku</title>
    @vite('resources/css/app.css')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 text-gray-800">

<div class="container mx-auto px-4 py-8">
    <header class="bg-white shadow-md rounded-lg p-6 mb-8">
        <h1 class="text-3xl font-bold text-gray-700">Manajemen Data Buku</h1>
        <nav class="mt-4">
            <ul class="flex items-center space-x-4">
                
                {{-- Blok ini hanya akan berjalan jika pengguna sudah login --}}
                @auth
                    {{-- Tampilkan tautan navigasi berdasarkan peran --}}
                    @if(in_array(Auth::user()->role, ['admin', 'operator']))
                        <li><a href="/kategori" class="text-blue-500 hover:text-blue-700">Kategori</a></li>
                        <li><a href="/penerbit" class="text-blue-500 hover:text-blue-700">Penerbit</a></li>
                        <li><a href="/buku" class="text-blue-500 hover:text-blue-700">Buku</a></li>
                    @endif

                    {{-- Spacer agar elemen berikutnya ke pojok kanan --}}
                    <li class="flex-grow"></li>

                    {{-- Tampilkan sambutan dan tombol Logout --}}
                    <li><span class="text-gray-600">Welcome, {{ Auth::user()->name }} ({{ Auth::user()->role }})</span></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-md">Logout</button>
                        </form>
                    </li>
                @endauth

            </ul>
        </nav>
    </header>

    <main class="bg-white shadow-md rounded-lg p-6">