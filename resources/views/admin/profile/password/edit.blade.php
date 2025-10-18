@extends('layouts.admin')

@section('title', 'Ubah Password')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-xl shadow-lg p-6 md:p-8">
    <!-- Header dengan back button -->
    <div class="flex items-center mb-6">
        <a href="{{ route('admin.profile') }}" class="text-gray-500 hover:text-gray-700 mr-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
        </a>
        <h2 class="text-2xl font-bold text-gray-900">Ubah Password</h2>
    </div>

    <!-- Form Section -->
    <form action="{{ route('profile.password.update') }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="space-y-6">
            <!-- Password Lama -->
            <div>
                <label class="block text-gray-700 mb-3 font-medium">Password Lama</label>
                <input type="password" name="old_password" 
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                       placeholder="Masukkan password lama" required>
                @error('old_password')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Password Baru -->
            <div>
                <label class="block text-gray-700 mb-3 font-medium">Password Baru</label>
                <input type="password" name="new_password" 
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                       placeholder="Masukkan password baru" required>
                <p class="text-sm text-gray-500 mt-2">Minimal 8 karakter</p>
                @error('new_password')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Konfirmasi Password -->
            <div>
                <label class="block text-gray-700 mb-3 font-medium">Konfirmasi Password Baru</label>
                <input type="password" name="new_password_confirmation" 
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                       placeholder="Konfirmasi password baru" required>
            </div>
        </div>
        
        <!-- Tombol dengan spacing yang lebih baik -->
        <div class="flex flex-col sm:flex-row gap-4 mt-8">
            <a href="{{ route('admin.profile') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white font-medium px-6 py-3 rounded-lg transition text-center flex-1">
                Batal
            </a>
            <button type="submit" 
                    class="bg-green-600 hover:bg-green-700 text-white font-medium px-6 py-3 rounded-lg transition flex-1">
                Ubah Password
            </button>
        </div>
    </form>
</div>
@endsection