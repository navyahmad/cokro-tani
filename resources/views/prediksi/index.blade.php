@extends('layouts.app')

@section('title', 'Prediksi Pupuk')

@section('content')
<!-- Header -->
<section class="bg-gradient-to-r from-green-700 to-green-600 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl font-bold text-white mb-4">Prediksi Kebutuhan Pupuk</h1>
        <p class="text-xl text-green-50">Hitung kebutuhan pupuk untuk lahan Anda</p>
    </div>
</section>

<!-- Form Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <form action="{{ route('prediksi.hitung') }}" method="POST">
                @csrf
                
                <div class="mb-6">
                    <label for="kabupaten" class="block text-gray-700 font-semibold mb-3 text-lg">
                        Pilih Kabupaten/Kota
                    </label>
                    <select name="kabupaten" id="kabupaten" required
                            class="w-full px-4 py-4 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent text-lg">
                        <option value="">-- Pilih Kabupaten/Kota --</option>
                        @foreach($kabupatenList as $kab)
                            <option value="{{ $kab->kabupaten }}">{{ $kab->kabupaten }}</option>
                        @endforeach
                    </select>
                    @error('kabupaten')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="komoditas" class="block text-gray-700 font-semibold mb-3 text-lg">
                        Pilih Komoditas
                    </label>
                    <select name="komoditas" id="komoditas" required
                            class="w-full px-4 py-4 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent text-lg">
                        <option value="">-- Pilih Komoditas --</option>
                        @foreach($komoditasList as $kom)
                            <option value="{{ $kom }}">{{ $kom }}</option>
                        @endforeach
                    </select>
                    @error('komoditas')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-8">
                    <label for="luas_lahan" class="block text-gray-700 font-semibold mb-3 text-lg">
                        Luas Lahan (Hektar)
                    </label>
                    <input type="number" name="luas_lahan" id="luas_lahan" step="0.01" min="0.1" required
                           class="w-full px-4 py-4 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent text-lg"
                           placeholder="Contoh: 2.5">
                    @error('luas_lahan')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" 
                        class="w-full bg-green-600 text-white py-4 rounded-xl text-lg font-bold hover:bg-green-700 transition shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    Hitung Kebutuhan Pupuk
                </button>
            </form>
        </div>

        <!-- Info Box -->
        <div class="mt-8 bg-blue-50 border-l-4 border-blue-500 p-6 rounded-lg">
            <div class="flex items-start">
                <svg class="w-6 h-6 text-blue-500 mr-3 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <h4 class="font-semibold text-blue-900 mb-2">Informasi</h4>
                    <p class="text-blue-800">
                        Sistem ini menghitung kebutuhan pupuk Urea dan NPK berdasarkan data standar untuk wilayah Jawa Timur. 
                        Hasil prediksi dapat disesuaikan dengan kondisi lahan masing-masing.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection