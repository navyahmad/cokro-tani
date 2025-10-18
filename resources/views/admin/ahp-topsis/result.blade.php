@extends('layouts.admin')

@section('page-title', 'Hasil AHP & TOPSIS')

@section('content')
<div class="bg-gradient-to-r from-green-600 to-green-700 rounded-xl shadow-lg p-8 mb-8 text-white">
    <h1 class="text-3xl font-bold mb-2">Hasil Perhitungan AHP & TOPSIS</h1>
    <p class="text-green-100">{{ $komoditas->nama_komoditas }} - Tahun {{ $tahun }}</p>
</div>

<!-- Data AHP -->
<div class="bg-white rounded-xl shadow-lg p-8 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Data AHP (Bobot Kriteria)</h2>
    
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-blue-50 p-6 rounded-xl">
            <p class="text-sm text-gray-600 mb-2">Total Luas Lahan</p>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($ahp->luas_lahan, 2) }}</p>
            <p class="text-xs text-gray-500">hektar</p>
        </div>

        <div class="bg-green-50 p-6 rounded-xl">
            <p class="text-sm text-gray-600 mb-2">Alokasi Urea</p>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($ahp->alokasi_urea, 2) }}</p>
            <p class="text-xs text-gray-500">ton</p>
        </div>

        <div class="bg-green-50 p-6 rounded-xl">
            <p class="text-sm text-gray-600 mb-2">Distribusi Urea</p>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($ahp->distribusi_urea, 2) }}</p>
            <p class="text-xs text-gray-500">ton</p>
        </div>

        <div class="bg-purple-50 p-6 rounded-xl">
            <p class="text-sm text-gray-600 mb-2">Alokasi NPK</p>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($ahp->alokasi_npk, 2) }}</p>
            <p class="text-xs text-gray-500">ton</p>
        </div>

        <div class="bg-purple-50 p-6 rounded-xl">
            <p class="text-sm text-gray-600 mb-2">Distribusi NPK</p>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($ahp->distribusi_npk, 2) }}</p>
            <p class="text-xs text-gray-500">ton</p>
        </div>
    </div>

    <h3 class="text-xl font-bold text-gray-900 mb-4">Bobot Normalisasi AHP</h3>
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="bg-gray-50 p-4 rounded-lg text-center">
            <p class="text-xs text-gray-600 mb-1">Luas Lahan</p>
            <p class="text-lg font-bold text-green-600">{{ $ahp->bobot_luas_lahan }}</p>
        </div>
        <div class="bg-gray-50 p-4 rounded-lg text-center">
            <p class="text-xs text-gray-600 mb-1">Alokasi Urea</p>
            <p class="text-lg font-bold text-green-600">{{ $ahp->bobot_alokasi_urea }}</p>
        </div>
        <div class="bg-gray-50 p-4 rounded-lg text-center">
            <p class="text-xs text-gray-600 mb-1">Distribusi Urea</p>
            <p class="text-lg font-bold text-green-600">{{ $ahp->bobot_distribusi_urea }}</p>
        </div>
        <div class="bg-gray-50 p-4 rounded-lg text-center">
            <p class="text-xs text-gray-600 mb-1">Alokasi NPK</p>
            <p class="text-lg font-bold text-green-600">{{ $ahp->bobot_alokasi_npk }}</p>
        </div>
        <div class="bg-gray-50 p-4 rounded-lg text-center">
            <p class="text-xs text-gray-600 mb-1">Distribusi NPK</p>
            <p class="text-lg font-bold text-green-600">{{ $ahp->bobot_distribusi_npk }}</p>
        </div>
    </div>
    <p class="mt-4 text-center text-gray-600">
        <strong>Total Bobot:</strong> <span class="text-green-600 font-bold">{{ $ahp->total }}</span>
    </p>
</div>

<!-- Hasil Ranking TOPSIS -->
<div class="bg-white rounded-xl shadow-lg p-8 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Hasil Ranking TOPSIS</h2>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gradient-to-r from-green-600 to-green-700 text-white">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase">Ranking</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase">Kabupaten/Kota</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase">Nilai Preferensi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($topsis as $item)
                <tr class="{{ $item->ranking == 1 ? 'bg-yellow-50' : ($item->ranking <= 3 ? 'bg-green-50' : '') }}">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-4 py-2 inline-flex text-lg leading-5 font-bold rounded-full 
                            {{ $item->ranking == 1 ? 'bg-yellow-200 text-yellow-800' : 
                               ($item->ranking == 2 ? 'bg-gray-200 text-gray-800' : 
                               ($item->ranking == 3 ? 'bg-orange-200 text-orange-800' : 'bg-gray-100 text-gray-600')) }}">
                            {{ $item->ranking }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            @if($item->ranking == 1)
                                <span class="text-2xl mr-2">🏆</span>
                            @elseif($item->ranking == 2)
                                <span class="text-2xl mr-2">🥈</span>
                            @elseif($item->ranking == 3)
                                <span class="text-2xl mr-2">🥉</span>
                            @endif
                            <span class="text-sm font-bold text-gray-900">{{ $item->wilayah->nama_kabupaten }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-lg font-bold text-gray-900">
                        {{ $item->nilai_preferensi }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($item->ranking <= 5)
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Prioritas Tinggi
                            </span>
                        @else
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                Prioritas Normal
                            </span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Detail Data per Wilayah -->
<div class="bg-white rounded-xl shadow-lg p-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Detail Data per Wilayah</h2>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kabupaten</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Luas (ha)</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Alok. Urea</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dist. Urea</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Alok. NPK</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dist. NPK</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($wilayahDetails as $detail)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        <div class="flex items-center">
                            <span class="mr-2 text-gray-500">#{{ $detail['ranking'] }}</span>
                            {{ $detail['wilayah']->nama_kabupaten }}
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ number_format($detail['luas_lahan'], 2) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ number_format($detail['alokasi_urea'], 2) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ number_format($detail['distribusi_urea'], 2) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ number_format($detail['alokasi_npk'], 2) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ number_format($detail['distribusi_npk'], 2) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Action Buttons -->
<div class="mt-8 flex gap-4">
    <a href="{{ route('admin.ahp-topsis.index') }}" 
       class="flex-1 bg-green-600 text-white py-4 rounded-xl text-lg font-bold hover:bg-green-700 transition text-center">
        Hitung Lagi
    </a>
    <button onclick="window.print()" 
            class="flex-1 bg-gray-600 text-white py-4 rounded-xl text-lg font-bold hover:bg-gray-700 transition">
        Cetak Hasil
    </button>
</div>
@endsection