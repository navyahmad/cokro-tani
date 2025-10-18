@extends('layouts.admin')

@section('page-title', 'Tambah Alokasi Pupuk')

@section('content')

    <!-- Header Section -->
    <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 rounded-xl shadow-lg p-6 mb-6 text-white">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold mb-2">Tambah Alokasi Pupuk</h1>
                <p class="text-purple-100 text-sm md:text-base">Input alokasi pupuk untuk wilayah tertentu</p>
            </div>
        </div>
    </div>

    <!-- Form Section -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <form action="{{ route('admin.alokasi-pupuk.store') }}" method="POST">
            @csrf
            
            <!-- Tahun dan Wilayah -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="tahun" class="block text-gray-700 font-semibold mb-2">
                        Tahun <span class="text-red-500">*</span>
                    </label>
                    <select name="tahun" id="tahun" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">-- Pilih Tahun --</option>
                        @foreach($tahunList as $tahun)
                            <option value="{{ $tahun }}" {{ old('tahun') == $tahun ? 'selected' : '' }}>
                                {{ $tahun }}
                            </option>
                        @endforeach
                    </select>
                    @error('tahun')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="wilayah_id" class="block text-gray-700 font-semibold mb-2">
                        Wilayah/Kabupaten <span class="text-red-500">*</span>
                    </label>
                    <select name="wilayah_id" id="wilayah_id" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">-- Pilih Wilayah --</option>
                        @foreach($wilayahList as $wilayah)
                            <option value="{{ $wilayah->id }}" {{ old('wilayah_id') == $wilayah->id ? 'selected' : '' }}>
                                {{ $wilayah->nama_kabupaten }}
                            </option>
                        @endforeach
                    </select>
                    @error('wilayah_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Alokasi Pupuk Section -->
            <div class="bg-purple-50 rounded-xl p-6 mb-6 border-2 border-purple-100">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Alokasi Pupuk</h3>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div>
                        <label for="alokasi_urea" class="block text-gray-700 font-medium mb-2">
                            Alokasi Urea (ton) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" name="alokasi_urea" id="alokasi_urea" 
                                   value="{{ old('alokasi_urea') }}"
                                   step="0.01" min="0" placeholder="0.00" required
                                   class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent pr-12">
                            <span class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 font-medium">
                                ton
                            </span>
                        </div>
                        @error('alokasi_urea')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="alokasi_npk" class="block text-gray-700 font-medium mb-2">
                            Alokasi NPK (ton) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" name="alokasi_npk" id="alokasi_npk" 
                                   value="{{ old('alokasi_npk') }}"
                                   step="0.01" min="0" placeholder="0.00" required
                                   class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent pr-12">
                            <span class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 font-medium">
                                ton
                            </span>
                        </div>
                        @error('alokasi_npk')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Total Preview - Hidden on mobile, shown on desktop -->
                <div class="hidden lg:block mt-4 p-4 bg-white rounded-lg border border-purple-200">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-700 font-medium">Total Alokasi:</span>
                        <span id="total-alokasi" class="text-lg font-bold text-purple-600">0.00 ton</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4">
                <button type="submit" 
                        class="flex-1 bg-green-600 text-white py-3 rounded-xl font-bold hover:bg-green-700 transition shadow-lg flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Simpan Alokasi
                </button>
                <a href="{{ route('admin.alokasi-pupuk.index') }}" 
                   class="flex-1 bg-gray-300 text-gray-700 py-3 rounded-xl font-bold hover:bg-gray-400 transition text-center flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    Batal
                </a>
            </div>
        </form>
    </div>


<script>
    // Real-time total calculation
    document.addEventListener('DOMContentLoaded', function() {
        const ureaInput = document.getElementById('alokasi_urea');
        const npkInput = document.getElementById('alokasi_npk');
        const totalElement = document.getElementById('total-alokasi');

        function calculateTotal() {
            const urea = parseFloat(ureaInput.value) || 0;
            const npk = parseFloat(npkInput.value) || 0;
            const total = urea + npk;
            if (totalElement) {
                totalElement.textContent = total.toFixed(2) + ' ton';
            }
        }

        if (ureaInput && npkInput) {
            ureaInput.addEventListener('input', calculateTotal);
            npkInput.addEventListener('input', calculateTotal);
            calculateTotal();
        }
    });
</script>

<style>
    /* Custom styling untuk desktop */
    @media (min-width: 768px) {
        .max-w-7xl {
            max-width: 80rem;
        }
    }

    /* Improve select dropdown appearance */
    select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 0.5rem center;
        background-repeat: no-repeat;
        background-size: 1.5em 1.5em;
        padding-right: 2.5rem;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    /* Focus states */
    input:focus, select:focus {
        outline: none;
        border-color: #8b5cf6;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
    }

    /* Responsive adjustments */
    @media (max-width: 1024px) {
        .lg\:grid-cols-2 {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection