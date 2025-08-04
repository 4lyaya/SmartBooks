@extends('frontend.master')
@section('title', $buku->judul . ' - Detail Buku')

@section('content')
    {{-- breadcrumb navigation --}}
    <div class="container max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2">
                <li class="inline-flex items-center">
                    <a href="{{ route('homepage') }}"
                        class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-800">
                        <svg class="w-3 h-3 mr-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            viewBox="0 0 20 20">
                            <path
                                d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z" />
                        </svg>
                        Home
                    </a>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4" />
                        </svg>
                        <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">{{ $buku->judul }}</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    {{-- section detail buku --}}
    <section class="container max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="flex flex-col lg:flex-row">
                {{-- Book Cover --}}
                <div class="lg:w-1/3 p-6 flex justify-center bg-gray-50">
                    @if ($buku->cover)
                        <img src="{{ asset('storage/' . $buku->cover) }}" alt="Cover Buku {{ $buku->judul }}"
                            class="w-full max-w-xs h-auto rounded-lg shadow-md object-cover">
                    @else
                        <img src="{{ asset('img/default_cover.jpg') }}" alt="Cover Buku Default"
                            class="w-full max-w-xs h-auto rounded-lg shadow-md object-cover">
                    @endif
                </div>

                {{-- Book Details --}}
                <div class="lg:w-2/3 p-8">
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">{{ $buku->judul }}</h1>

                    <div class="flex flex-wrap gap-4 mb-6">
                        <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                            {{ $buku->kategori->nama_kategori }}
                        </span>
                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                            Stok: {{ $buku->stok }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-500">Pengarang</h3>
                            <p class="text-gray-800">{{ $buku->pengarang }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-500">Penerbit</h3>
                            <p class="text-gray-800">{{ $buku->penerbit->nama_penerbit }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-500">Tahun Terbit</h3>
                            <p class="text-gray-800">{{ $buku->tahun_terbit }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-500">ISBN</h3>
                            <p class="text-gray-800">{{ $buku->isbn ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Deskripsi</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Atque, nihil quaerat iusto aliquid
                            officiis,
                            unde laudantium eum doloribus odit obcaecati rerum quas, magni blanditiis debitis adipisci.
                            Magnam
                            dolorem laborum enim. Lorem ipsum dolor, sit amet consectetur adipisicing elit. Reiciendis,
                            tempora
                            excepturi inventore iure earum id temporibus iusto. Amet quaerat repellat, ipsum accusamus
                            doloremque
                            tempora laborum, delectus commodi atque, alias a.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('homepage') }}"
                            class="px-5 py-2.5 text-sm font-medium text-center text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 transition duration-200">
                            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Katalog
                        </a>
                        @if ($buku->stok > 0)
                            <button
                                class="px-5 py-2.5 text-sm font-medium text-center text-white bg-green-600 rounded-lg hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-green-300 transition duration-200">
                                <i class="fas fa-bookmark mr-2"></i> Pinjam Buku
                            </button>
                        @else
                            <button
                                class="px-5 py-2.5 text-sm font-medium text-center text-white bg-gray-400 rounded-lg cursor-not-allowed"
                                disabled>
                                Stok Habis
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
