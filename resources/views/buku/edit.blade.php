@extends('layout.app')

@section('content')
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 max-w-3xl mx-auto">
        <div class="mb-6">
            <h3 class="text-2xl font-bold text-gray-800">Edit Data Buku</h3>
            <p class="text-gray-600 mt-1">Perbarui informasi buku</p>
        </div>

        <form action="{{ route('buku.update', $buku->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Left Column --}}
                <div class="space-y-4">
                    <div>
                        <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">Judul Buku <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="judul" id="judul" value="{{ old('judul', $buku->judul) }}"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('judul') border-red-300 text-red-900 focus:ring-red-500 focus:border-red-500 @enderror"
                            required>
                        @error('judul')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="pengarang" class="block text-sm font-medium text-gray-700 mb-1">Pengarang <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="pengarang" id="pengarang"
                            value="{{ old('pengarang', $buku->pengarang) }}"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('pengarang') border-red-300 text-red-900 focus:ring-red-500 focus:border-red-500 @enderror"
                            required>
                        @error('pengarang')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tahun_terbit" class="block text-sm font-medium text-gray-700 mb-1">Tahun Terbit <span
                                class="text-red-500">*</span></label>
                        <input type="number" name="tahun_terbit" id="tahun_terbit"
                            value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" min="1900" max="{{ date('Y') + 5 }}"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('tahun_terbit') border-red-300 text-red-900 focus:ring-red-500 focus:border-red-500 @enderror"
                            required>
                        @error('tahun_terbit')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Right Column --}}
                <div class="space-y-4">
                    <div>
                        <label for="penerbit_id" class="block text-sm font-medium text-gray-700 mb-1">Penerbit <span
                                class="text-red-500">*</span></label>
                        <select name="penerbit_id" id="penerbit_id"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('penerbit_id') border-red-300 text-red-900 focus:ring-red-500 focus:border-red-500 @enderror"
                            required>
                            @foreach ($penerbit as $p)
                                <option value="{{ $p->id }}"
                                    {{ old('penerbit_id', $buku->penerbit_id) == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama_penerbit }}</option>
                            @endforeach
                        </select>
                        @error('penerbit_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="kategori_id" class="block text-sm font-medium text-gray-700 mb-1">Kategori <span
                                class="text-red-500">*</span></label>
                        <select name="kategori_id" id="kategori_id"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('kategori_id') border-red-300 text-red-900 focus:ring-red-500 focus:border-red-500 @enderror"
                            required>
                            @foreach ($kategori as $k)
                                <option value="{{ $k->id }}"
                                    {{ old('kategori_id', $buku->kategori_id) == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}</option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="file_cover" class="block text-sm font-medium text-gray-700 mb-1">Gambar Sampul</label>

                        @if ($buku->cover)
                            <div class="mb-2 flex items-center">
                                <img src="{{ asset('storage/' . $buku->cover) }}" alt="Cover Saat Ini"
                                    class="h-20 w-16 object-cover rounded shadow-sm mr-3">
                                <span class="text-sm text-gray-500">Cover saat ini</span>
                            </div>
                        @endif

                        <div class="mt-1 flex items-center">
                            <input type="file" name="file_cover" id="file_cover"
                                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                accept="image/*">
                        </div>
                        @error('file_cover')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG, JPEG (Maks. 2MB)</p>
                        <input type="hidden" name="cover_lama" value="{{ $buku->cover }}">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-8">
                <a href="{{ route('buku.index') }}"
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
