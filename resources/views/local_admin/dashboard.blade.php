@extends('dashboard.layouts.local_admin')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-4">Welcome to Your Dashboard</h1>
    <p class="text-2xl mb-4">You are logged in!</p>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <a href="{{ route('pemilik.index') }}" class="block p-4 bg-white rounded shadow hover:bg-gray-400 hover:text-white flex items-center">
            <img src="{{ asset('pemilik.png') }}" alt="Icon" class="w-12 h-12 mr-3"> 
                <div>
                    <h2 class="text-xl font-bold">Pemilik</h2>
                    <p>Manage Pemilik</p>
                </div>
        </a>
        <a href="{{ route('riwayatIuran.index') }}" class="block p-4 bg-white rounded shadow hover:bg-gray-400 hover:text-white flex items-center">
            <img src="{{ asset('riwayatiuran.png') }}" alt="Icon" class="w-12 h-12 mr-3"> 
                <div>
                    <h2 class="text-xl font-bold">Riwayat Iuran</h2>
                    <p>Manage Riwayat Iuran</p>
                </div>
        </a>
        <a href="{{ route('riwayatPemilikan.index') }}" class="block p-4 bg-white rounded shadow hover:bg-gray-400 hover:text-white flex items-center">
            <img src="{{ asset('riwayatkepemilikan.png') }}" alt="Icon" class="w-12 h-12 mr-3"> 
                <div>
                    <h2 class="text-xl font-bold">Riwayat Pemilikan</h2>
                    <p>Manage Riwayat Pemilikan</p>
                </div>
        </a>
        <a href="{{ route('tenant.index') }}" class="block p-4 bg-white rounded shadow hover:bg-gray-400 hover:text-white flex items-center">
            <img src="{{ asset('tenant.png') }}" alt="Icon" class="w-12 h-12 mr-3"> 
                <div>
                    <h2 class="text-xl font-bold">Tenant</h2>
                    <p>Manage Tenant</p>
                </div>
        </a>
    </div>
</div>
@endsection
