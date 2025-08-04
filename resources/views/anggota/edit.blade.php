@extends('layout.app')

@section('content')
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 max-w-2xl mx-auto">
        <div class="mb-6">
            <h3 class="text-2xl font-bold text-gray-800">Edit Data Anggota</h3>
            <p class="text-gray-600 mt-1">Perbarui informasi anggota perpustakaan</p>
        </div>

        <form action="{{ route('anggota.update', $anggota->id) }}" method="post">
            @csrf
            @method('PUT')

            <div class="space-y-5">
                <div>
                    <label for="nama_anggota" class="block text-sm font-medium text-gray-700 mb-1">Nama Anggota <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="nama_anggota" id="nama_anggota"
                        value="{{ old('nama_anggota', $anggota->nama_anggota) }}"
                        class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('nama_anggota') border-red-300 text-red-900 focus:ring-red-500 focus:border-red-500 @enderror"
                        required>
                    @error('nama_anggota')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat <span
                            class="text-red-500">*</span></label>
                    <textarea name="alamat" id="alamat" rows="3"
                        class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('alamat') border-red-300 text-red-900 focus:ring-red-500 focus:border-red-500 @enderror"
                        required>{{ old('alamat', $anggota->alamat) }}</textarea>
                    @error('alamat')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="no_telpon" class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon <span
                            class="text-red-500">*</span></label>
                    <input type="tel" name="no_telpon" id="no_telpon"
                        value="{{ old('no_telpon', $anggota->no_telpon) }}" placeholder="Contoh: 081234567890"
                        class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('no_telpon') border-red-300 text-red-900 focus:ring-red-500 focus:border-red-500 @enderror"
                        required>
                    @error('no_telpon')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6">
                <a href="{{ route('anggota.index') }}"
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
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
