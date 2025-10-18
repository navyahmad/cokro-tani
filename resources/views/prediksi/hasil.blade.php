@extends('layouts.app')

@section('title', 'Hasil Prediksi')

@section('content')
<!-- Header -->
<section class="bg-gradient-to-r from-green-700 to-green-600 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl font-bold text-white mb-4">Hasil Prediksi</h1>
        <p class="text-xl text-green-50">Kebutuhan pupuk untuk lahan Anda</p>
    </div>
</section>

<!-- Result Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Success Alert -->
        <div class="bg-green-100 border-l-4 border-green-500 p-6 rounded-lg mb-8">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-green-800 font-semibold">Prediksi berhasil dihitung!</p>
            </div>
        </div>

        <!-- Input Summary -->
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Data Input</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-gray-50 p-6 rounded-xl">
                    <p class="text-gray-600 mb-2">Kabupaten/Kota</p>
                    <p class="text-xl font-bold text-gray-900">{{ $kabupaten }}</p>
                </div>
                <div class="bg-gray-50 p-6 rounded-xl">
                    <p class="text-gray-600 mb-2">Komoditas</p>
                    <p class="text-xl font-bold text-green-600">{{ $komoditas }}</p>
                </div>
                <div class="bg-gray-50 p-6 rounded-xl">
                    <p class="text-gray-600 mb-2">Luas Lahan</p>
                    <p class="text-xl font-bold text-gray-900">{{ number_format($luas_lahan, 2) }} Ha</p>
                </div>
            </div>
        </div>

 
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Kebutuhan Pupuk</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- pupuk urea -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 p-8 rounded-2xl border-2 border-green-200">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold text-gray-900">Pupuk Urea</h3>
                        <div class="bg-green-600 p-3 rounded-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-5xl font-bold text-green-600 mb-2">{{ number_format($urea, 2) }}</p>
                    <p class="text-gray-600 text-lg">Kilogram (Kg)</p>
                </div>

                <!-- pupuk npk -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-2xl border-2 border-blue-200">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold text-gray-900">Pupuk NPK</h3>
                        <div class="bg-blue-600 p-3 rounded-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-5xl font-bold text-blue-600 mb-2">{{ number_format($npk, 2) }}</p>
                    <p class="text-gray-600 text-lg">Kilogram (Kg)</p>
                </div>
            </div>
        </div>

        <!-- Recommendations -->
        <div class="bg-blue-50 border-l-4 border-blue-500 p-6 rounded-lg mb-8">
            <h3 class="font-semibold text-blue-900 mb-3 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                </svg>
                Rekomendasi
            </h3>
            <ul class="text-blue-800 space-y-2 ml-7">
                <li>• Aplikasikan pupuk secara bertahap sesuai fase pertumbuhan tanaman</li>
                <li>• Lakukan pemupukan di pagi atau sore hari</li>
                <li>• Hindari pemupukan saat hujan deras</li>
                <li>• Konsultasikan dengan penyuluh pertanian untuk hasil optimal</li>
            </ul>
        </div>

        <!-- Actions -->
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ route('prediksi.index') }}" 
               class="flex-1 bg-green-600 text-white text-center py-4 rounded-xl font-bold hover:bg-green-700 transition">
                Hitung Lagi
            </a>
            <button onclick="window.print()" 
                    class="flex-1 bg-gray-600 text-white text-center py-4 rounded-xl font-bold hover:bg-gray-700 transition">
                Cetak Hasil
            </button>
        </div>
    </div>
</section>
@endsection