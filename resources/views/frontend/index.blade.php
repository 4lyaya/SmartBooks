@extends('frontend.master')
@section('title', 'Katalog Buku')

@section('content')
    {{-- hero section --}}
    <section class="bg-gradient-to-r from-blue-600 to-blue-500 text-white py-16 shadow-lg mb-3">
        <div class="container max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4 animate-fade-in-down">Selamat Datang di Katalog Buku</h1>
            <h2 class="text-3xl md:text-4xl font-bold mb-6">SmartBooks</h2>
            <p class="text-lg md:text-xl text-blue-100 max-w-2xl mx-auto">Jelajahi berbagai koleksi buku-buku terbaik dari
                kami.</p>
        </div>
    </section>

    {{-- section filter dan pencarian --}}
    <section class="container max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 -mt-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <form action="{{ route('homepage') }}" method="get"
                class="flex flex-col md:flex-row gap-4 items-end md:items-center">
                <div class="w-full md:w-auto flex-grow">
                    <input type="text" name="search"
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Cari judul buku, pengarang..." value="{{ request('search') }}">
                </div>

                <div class="w-full md:w-auto flex flex-col sm:flex-row gap-4">
                    <select name="kategori"
                        class="p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategori as $k)
                            <option value="{{ $k->id }}" {{ request('kategori') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kategori }}
                            </option>
                        @endforeach
                    </select>

                    <select name="penerbit"
                        class="p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Penerbit</option>
                        @foreach ($penerbit as $p)
                            <option value="{{ $p->id }}" {{ request('penerbit') == $p->id ? 'selected' : '' }}>
                                {{ $p->nama_penerbit }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit"
                    class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition duration-200 shadow">
                    Terapkan Filter
                </button>
            </form>
        </div>
    </section>

    {{-- section katalog --}}
    <section class="container max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($buku->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($buku as $b)
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                        <a href="{{ route('detail-buku', $b->id) }}" class="block">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    @if ($b->cover)
                                        <img src="{{ asset('storage/' . $b->cover) }}" alt="Cover Buku"
                                            class="h-40 w-28 object-cover">
                                    @else
                                        <img src="{{ asset('img/default_cover.jpg') }}" alt="Cover Buku"
                                            class="h-40 w-28 object-cover">
                                    @endif
                                </div>
                                <div class="p-5">
                                    <h3
                                        class="text-lg font-semibold text-gray-800 mb-1 hover:text-blue-600 transition duration-200">
                                        {{ $b->judul }}</h3>
                                    <p class="text-gray-600 text-sm mb-1"><span class="font-medium">Pengarang:</span>
                                        {{ $b->pengarang }}</p>
                                    <p class="text-gray-600 text-sm mb-1"><span class="font-medium">Penerbit:</span>
                                        {{ $b->penerbit->nama_penerbit }}</p>
                                    <p class="text-gray-600 text-sm"><span class="font-medium">Tahun:</span>
                                        {{ $b->tahun_terbit }}</p>
                                    <div class="mt-3">
                                        <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">Stok:
                                            {{ $b->stok }}</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $buku->links('vendor.pagination.tailwind') }}
            </div>
        @else
            <div class="bg-white rounded-lg shadow-md p-8 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400 mb-4" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <h3 class="text-xl font-medium text-gray-700 mb-2">Buku tidak ditemukan</h3>
                <p class="text-gray-500">Coba gunakan kata kunci atau filter yang berbeda</p>
            </div>
        @endif
    </section>
@endsection
