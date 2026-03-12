<!-- resources/views/dashboard/layouts/app.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Market Management' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('app.css') }}">
</head>
<body class="background-image bg-no-repeat bg-cover" style="background-image: url('{{ asset('bg.png') }}');">
    <!-- Navbar -->
    <header class="bg-white shadow">
        <nav class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="text-lg font-semibold">Market Management</div>
            <ul class="flex space-x-4">
                @auth
                    <li><a href="{{ route('konfigurasi.index') }}" class="text-gray-700 px-3 py-2">Konfigurasi</a></li>
                    <li><a href="{{ route('kota.index') }}" class="text-gray-700 px-3 py-2">Kota</a></li>
                    <li><a href="{{ route('pasar.index') }}" class="text-gray-700 px-3 py-2">Pasar</a></li>
                    <li><a href="{{ route('pemilik.index') }}" class="text-gray-700 px-3 py-2">Pemilik</a></li>
                    <li><a href="{{ route('pengelola.index') }}" class="text-gray-700 px-3 py-2">Pengelola</a></li>
                    <li><a href="{{ route('riwayatIuran.index') }}" class="text-gray-700 px-3 py-2">Riwayat Iuran</a></li>
                    <li><a href="{{ route('riwayatPemilikan.index') }}" class="text-gray-700 px-3 py-2">Riwayat Pemilikan</a></li>
                    <li><a href="{{ route('tenant.index') }}" class="text-gray-700 px-3 py-2">Tenant</a></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-white bg-red-500 px-3 py-2 rounded hover:bg-red-500 hover:text-white">Logout</button>
                        </form>
                    </li>
                @elseif (Auth::guard('local_admin')->check())
                    <li><a href="{{ route('pemilik.index') }}" class="text-gray-700 px-3 py-2">Pemilik</a></li>
                    <li><a href="{{ route('riwayatIuran.index') }}" class="text-gray-700 px-3 py-2">Riwayat Iuran</a></li>
                    <li><a href="{{ route('riwayatPemilikan.index') }}" class="text-gray-700 px-3 py-2">Riwayat Pemilikan</a></li>
                    <li><a href="{{ route('tenant.index') }}" class="text-gray-700 px-3 py-2">Tenant</a></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-white bg-red-500 px-3 py-2 rounded hover:bg-red-500 hover:text-white">Logout</button>
                        </form>
                    </li>
             
                @else
                    <li><a href="{{ route('register') }}" class="text-white bg-blue-500 px-3 py-2 rounded hover:bg-blue-500 hover:text-white">Register</a></li>
                    <li><a href="{{ route('login') }}" class="text-white bg-green-500 px-3 py-2 rounded hover:bg-green-500 hover:text-white">Login</a></li>
                @endauth
            </ul>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8" style="min-height: 80vh;">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div class="container mx-auto px-4 py-4 text-center">
            &copy; {{ date('Y') }} Market Management. All rights reserved.
        </div>
    </footer>
    @yield('scripts')

</body>
</html>
