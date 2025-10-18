@extends('layouts.admin')

@section('page-title', 'Input Bulk Alokasi Pupuk')

@section('content')
<div class="bg-gradient-to-r from-emerald-600 to-emerald-700 rounded-xl shadow-lg p-8 mb-8 text-black">
    <h1 class="text-3xl text-cyan-100 font-bold mb-2">Input Bulk Alokasi Pupuk</h1>
    <p class="text-indigo-100">Input alokasi pupuk untuk semua wilayah sekaligus</p>
</div>

<div class="bg-white rounded-xl shadow-lg p-8">
    <form action="{{ route('admin.alokasi-pupuk.bulk-store') }}" method="POST" id="bulkForm">
        @csrf
        
        <div class="mb-8">
            <label for="tahun" class="block text-gray-700 font-semibold mb-2 text-lg">
                Tahun <span class="text-red-500">*</span>
            </label>
            <select name="tahun" id="tahun" required
                    class="w-full max-w-md px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <option value="">-- Pilih Tahun --</option>
                @foreach($tahunList as $tahun)
                    <option value="{{ $tahun }}">{{ $tahun }}</option>
                @endforeach
            </select>
            @error('tahun')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Data Alokasi per Wilayah</h3>
            <p class="text-gray-600 mb-6">Masukkan alokasi pupuk untuk setiap kabupaten/kota di Jawa Timur</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-indigo-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Kabupaten/Kota</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Alokasi Urea (ton)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Alokasi NPK (ton)</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($wilayahList as $index => $wilayah)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $index + 1 }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $wilayah->nama_kabupaten }}
                            <input type="hidden" name="alokasi[{{ $index }}][wilayah_id]" value="{{ $wilayah->id }}">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <input type="number" 
                                   name="alokasi[{{ $index }}][alokasi_urea]" 
                                   step="0.01" 
                                   min="0" 
                                   placeholder="0.00"
                                   required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <input type="number" 
                                   name="alokasi[{{ $index }}][alokasi_npk]" 
                                   step="0.01" 
                                   min="0" 
                                   placeholder="0.00"
                                   required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-8 flex flex-col sm:flex-row gap-4">
    <!-- Tombol Simpan -->
    <button type="submit" 
        class="flex-1 bg-green-600 text-white py-4 rounded-xl text-lg font-bold hover:bg-green-700 transition shadow-lg w-full">
        <span class="flex items-center justify-center">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            Simpan Semua Data
        </span>
    </button>

    <!-- Tombol Batal -->
    <a href="{{ route('admin.alokasi-pupuk.index') }}" 
       class="flex-1 bg-gray-300 text-gray-700 py-4 rounded-xl text-lg font-bold hover:bg-gray-400 transition text-center w-full">
        Batal
    </a>
</div>

    </form>
</div>

<div class="bg-blue-50 border-l-4 border-blue-500 p-6 rounded-lg mt-8">
    <div class="flex items-start">
        <svg class="w-6 h-6 text-blue-600 mr-3 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <div>
            <h4 class="font-semibold text-blue-900 mb-2">Tips Pengisian</h4>
            <ul class="text-blue-800 space-y-1 text-sm">
                <li>• Pastikan memilih tahun terlebih dahulu</li>
                <li>• Masukkan angka dalam satuan ton (gunakan desimal jika perlu)</li>
                <li>• Semua field harus diisi untuk semua wilayah</li>
                <li>• Data yang sudah ada untuk tahun yang sama akan diupdate otomatis</li>
            </ul>
        </div>
    </div>
</div>
@endsection