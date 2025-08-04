<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Aplikasi Manajemen Data Buku')</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Icons+Round" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-50 font-['Inter']">
    <div class="flex h-screen overflow-hidden">
        {{-- sidebar --}}
        <aside
            class="w-64 bg-gradient-to-b from-blue-700 to-blue-800 text-white flex flex-col transform transition-all duration-300 ease-in-out z-10">
            <div
                class="p-5 text-center text-xl font-bold bg-blue-800 border-b border-blue-600 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mr-2 text-blue-200" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <span>SmartBooks</span>
            </div>
            <nav class="flex-1 overflow-y-auto py-4">
                <ul class="space-y-1 px-3">
                    <li>
                        <a href="{{ route('dashboard') }}"
                            class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition duration-200 group">
                            <span class="material-icons-round text-blue-200 group-hover:text-white">dashboard</span>
                            <span class="ml-3">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('kategori.index') }}"
                            class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition duration-200 group">
                            <span class="material-icons-round text-blue-200 group-hover:text-white">category</span>
                            <span class="ml-3">Kategori</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('penerbit.index') }}"
                            class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition duration-200 group">
                            <span class="material-icons-round text-blue-200 group-hover:text-white">business</span>
                            <span class="ml-3">Penerbit</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('buku.index') }}"
                            class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition duration-200 group">
                            <span class="material-icons-round text-blue-200 group-hover:text-white">library_books</span>
                            <span class="ml-3">Buku</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('anggota.index') }}"
                            class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition duration-200 group">
                            <span class="material-icons-round text-blue-200 group-hover:text-white">people</span>
                            <span class="ml-3">Anggota</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('peminjaman.index') }}"
                            class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition duration-200 group">
                            <span class="material-icons-round text-blue-200 group-hover:text-white">receipt_long</span>
                            <span class="ml-3">Peminjaman</span>
                        </a>
                    </li>
                </ul>
            </nav>

            @if (Auth::check())
                <div class="p-4 border-t border-blue-600">
                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center justify-center gap-2 bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded-lg transition duration-200">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            @endif
        </aside>

        {{-- main content area --}}
        <div class="flex-1 flex flex-col overflow-hidden">
            {{-- header --}}
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="flex items-center justify-between px-6 py-4">
                    <h1 class="text-xl font-semibold text-gray-800">@yield('title', 'Aplikasi Manajemen Data Buku')</h1>
                    <div class="flex items-center space-x-4">
                        <div class="relative group">
                            <button class="flex items-center focus:outline-none">
                                <div class="relative">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=3b82f6&color=ffffff"
                                        alt="Profil" class="w-10 h-10 rounded-full border-2 border-blue-100">
                                    <span
                                        class="absolute bottom-0 right-0 block h-2.5 w-2.5 rounded-full bg-green-400 ring-2 ring-white"></span>
                                </div>
                                <span class="ml-2 text-gray-700 font-medium">{{ Auth::user()->name }}</span>
                                <i class="fas fa-chevron-down ml-1 text-gray-500 text-sm"></i>
                            </button>

                            {{-- dropdown --}}
                            <div
                                class="absolute right-0 mt-2 w-56 bg-white rounded-md shadow-lg z-20 border border-gray-200 hidden group-hover:block">
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="text-sm font-medium text-gray-800">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                                </div>
                                <div class="py-1">
                                    <a href="#"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition duration-150">
                                        <i class="fas fa-user-cog mr-2 text-blue-500"></i> Edit Profil
                                    </a>
                                    <a href="#"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition duration-150">
                                        <i class="fas fa-cog mr-2 text-blue-500"></i> Settings
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- main-content --}}
            <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    @include('sweetalert::alert')
</body>

</html>
