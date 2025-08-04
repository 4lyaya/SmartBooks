@extends('layout.app')

@section('content')
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 max-w-4xl mx-auto">
        <div class="mb-6">
            <h3 class="text-2xl font-bold text-gray-800">Transaksi Peminjaman Buku</h3>
            <p class="text-gray-600 mt-1">Isi form berikut untuk mencatat peminjaman buku baru</p>
        </div>

        <form action="{{ route('peminjaman.store') }}" method="post">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="tgl_peminjaman" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Peminjaman <span
                            class="text-red-500">*</span></label>
                    <input type="date" name="tgl_peminjaman" id="tgl_peminjaman" value="{{ date('Y-m-d') }}"
                        class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('tgl_peminjaman') border-red-300 text-red-900 focus:ring-red-500 focus:border-red-500 @enderror"
                        required>
                    @error('tgl_peminjaman')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="anggota_id" class="block text-sm font-medium text-gray-700 mb-1">Pilih Anggota <span
                            class="text-red-500">*</span></label>
                    <select name="anggota_id" id="anggota_id"
                        class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('anggota_id') border-red-300 text-red-900 focus:ring-red-500 focus:border-red-500 @enderror"
                        required>
                        <option value="">-- Pilih Anggota --</option>
                        @foreach ($anggota as $a)
                            <option value="{{ $a->id }}" {{ old('anggota_id') == $a->id ? 'selected' : '' }}>
                                {{ $a->nama_anggota }}</option>
                        @endforeach
                    </select>
                    @error('anggota_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-3">Pilih Buku yang Dipinjam</h4>
                <div class="border border-gray-300 rounded-lg p-4 bg-gray-50 max-h-96 overflow-y-auto">
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach ($bukus as $buku)
                            <div
                                class="flex flex-col items-center p-3 border border-gray-200 rounded-lg bg-white hover:bg-blue-50 transition duration-150">
                                @if ($buku->cover)
                                    <img src="{{ asset('storage/' . $buku->cover) }}" alt="Cover {{ $buku->judul }}"
                                        class="w-16 h-20 object-cover mb-2 rounded shadow-sm">
                                @else
                                    <div class="w-16 h-20 bg-gray-200 mb-2 rounded flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                    </div>
                                @endif

                                <div class="flex items-center space-x-2">
                                    <input type="checkbox" name="buku_ids[]" value="{{ $buku->id }}"
                                        id="buku-{{ $buku->id }}"
                                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                    <label for="buku-{{ $buku->id }}"
                                        class="text-sm text-center text-gray-700">{{ $buku->judul }}</label>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Stok: {{ $buku->stok }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
                @error('buku_ids')
                    <p class="mt-2 text-sm text-red-600">Pilih minimal satu buku</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('peminjaman.index') }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5 text-gray-500" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Batal
                </a>
                <button type="submit"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Peminjaman
                </button>
            </div>
        </form>
    </div>
@endsection
