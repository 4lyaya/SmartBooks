@extends('layout.app')

@section('content')
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 max-w-4xl mx-auto">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
            <div>
                <h3 class="text-2xl font-bold text-gray-800">Detail Peminjaman</h3>
                <p class="text-gray-600 mt-1">Informasi lengkap transaksi peminjaman</p>
            </div>
            <a href="{{ route('peminjaman.index') }}"
                class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5 text-gray-500" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar
            </a>
        </div>

        {{-- Loan Information --}}
        <div class="bg-gray-50 rounded-lg p-6 border border-gray-200 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <p class="text-sm font-medium text-gray-500">Tanggal Peminjaman</p>
                    <p class="text-sm text-gray-900 mt-1 font-semibold">
                        {{ \Carbon\Carbon::parse($peminjaman->tgl_peminjaman)->format('d F Y') }}
                    </p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Nama Anggota</p>
                    <p class="text-sm text-gray-900 mt-1 font-semibold">
                        {{ $peminjaman->anggota->nama_anggota }}
                    </p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Status</p>
                    <span
                        class="mt-1 px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                    {{ $peminjaman->status_pengembalian == 'Dipinjam' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                        {{ $peminjaman->status_pengembalian }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Book List --}}
        <div class="mb-6">
            <h4 class="text-lg font-semibold text-gray-800 mb-3">Daftar Buku yang Dipinjam</h4>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul
                                Buku</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Pengarang</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($peminjaman->buku as $key => $buku)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $key + 1 }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $buku->judul }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $buku->pengarang }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Return Form --}}
        @if ($peminjaman->status_pengembalian == 'Dipinjam')
            <div class="bg-blue-50 rounded-lg p-6 border border-blue-200">
                <h4 class="text-lg font-semibold text-gray-800 mb-3">Proses Pengembalian</h4>
                <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                        <div>
                            <label for="tgl_kembali" class="block text-sm font-medium text-gray-700 mb-1">Tanggal
                                Pengembalian <span class="text-red-500">*</span></label>
                            <input type="date" name="tgl_kembali" id="tgl_kembali" value="{{ date('Y-m-d') }}"
                                max="{{ date('Y-m-d') }}"
                                class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                required>
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            Proses Pengembalian
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>
@endsection
