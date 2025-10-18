@extends('layouts.admin')

@section('title', 'Profil Admin')

@section('content')
<div class="max-w-screen-sm mx-auto bg-white rounded-xl shadow-lg p-4 md:p-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 md:mb-8">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 text-center sm:text-left">Profil Saya</h2>
        <a href="{{ route('profile.password.edit') }}" 
            class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-lg transition">
            Ubah Password
        </a>
    </div>

    <!-- Profile Info -->
    <div class="grid grid-cols-1 gap-4 md:gap-6">
        <!-- Nama -->
        <div class="bg-gray-50 rounded-xl p-4 md:p-6 shadow-inner">
            <p class="text-gray-500 text-xs md:text-sm mb-1">Nama Lengkap</p>
            <p class="text-lg md:text-xl font-semibold text-gray-800 break-words">{{ Auth::user()->name }}</p>
        </div>

        <!-- Email -->
        <div class="bg-gray-50 rounded-xl p-4 md:p-6 shadow-inner">
            <p class="text-gray-500 text-xs md:text-sm mb-1">Alamat Email</p>
            <p class="text-lg md:text-xl font-semibold text-gray-800 break-all">{{ Auth::user()->email }}</p>
        </div>

        <!-- Role -->
        <div class="bg-gray-50 rounded-xl p-4 md:p-6 shadow-inner">
            <p class="text-gray-500 text-xs md:text-sm mb-1">Role Pengguna</p>
            <p class="text-lg md:text-xl font-semibold text-gray-800 capitalize">
                {{ Auth::user()->role ?? 'admin' }}
            </p>
        </div>

        <!-- Bergabung -->
        <div class="bg-gray-50 rounded-xl p-4 md:p-6 shadow-inner">
            <p class="text-gray-500 text-xs md:text-sm mb-1">Bergabung Sejak</p>
            <p class="text-lg md:text-xl font-semibold text-gray-800">
                {{ Auth::user()->created_at->format('d M Y') }}
            </p>
        </div>
    </div>

    <!-- Logout -->
    <div class="mt-8 md:mt-10 flex justify-center sm:justify-end">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" 
                    class="bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-lg transition w-full sm:w-auto text-center">
                Logout
            </button>
        </form>
    </div>
</div>
@endsection