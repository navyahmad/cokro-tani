@extends('layouts.admin')

@section('page-title', 'Alokasi Pupuk')

@section('content')

    <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 rounded-xl shadow-lg p-6 mb-6 text-white">
        <h1 class="text-3xl font-bold mb-2">Manajemen Alokasi Pupuk</h1>
        <p class="text-cyan-100">Kelola alokasi pupuk untuk setiap wilayah di Jawa Timur</p>
    </div>

    <!-- Action Buttons -->
    <div class="flex flex-col sm:flex-row gap-3 mb-6">
        <a href="{{ route('admin.alokasi-pupuk.create') }}" 
           class="bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700 transition inline-flex items-center justify-center sm:justify-start">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Tambah Alokasi
        </a>

        <a href="{{ route('admin.alokasi-pupuk.bulk-create') }}" 
           class="bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 transition inline-flex items-center justify-center sm:justify-start">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            Input Bulk (Semua Wilayah)
        </a>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <!-- Desktop Table -->
            <table class="min-w-full divide-y divide-gray-200 hidden md:table">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tahun</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Wilayah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alokasi Urea (ton)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alokasi NPK (ton)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total (ton)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($alokasi as $index => $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $alokasi->firstItem() + $index }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                            {{ $item->tahun }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $item->wilayah->nama_kabupaten }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ number_format($item->alokasi_urea, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ number_format($item->alokasi_npk, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                            {{ number_format($item->alokasi_urea + $item->alokasi_npk, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.alokasi-pupuk.edit', $item->id) }}" 
                                   class="text-blue-600 hover:text-blue-900 transition">Edit</a>
                                <span class="text-gray-300">|</span>
                                <form action="{{ route('admin.alokasi-pupuk.destroy', $item->id) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus alokasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 transition">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            Belum ada data alokasi pupuk
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Mobile Cards -->
            <div class="md:hidden space-y-4 p-4">
                @forelse($alokasi as $index => $item)
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h3 class="font-semibold text-gray-900">{{ $item->wilayah->nama_kabupaten }}</h3>
                            <p class="text-sm text-gray-500">Tahun: {{ $item->tahun }}</p>
                        </div>
                        <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                            #{{ $alokasi->firstItem() + $index }}
                        </span>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 mb-3">
                        <div>
                            <p class="text-xs text-gray-500">Urea</p>
                            <p class="text-sm font-medium text-gray-900">{{ number_format($item->alokasi_urea, 2) }} ton</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">NPK</p>
                            <p class="text-sm font-medium text-gray-900">{{ number_format($item->alokasi_npk, 2) }} ton</p>
                        </div>
                    </div>
                    
                    <div class="border-t pt-3">
                        <div class="flex justify-between items-center mb-2">
                            <p class="text-xs text-gray-500">Total Alokasi</p>
                            <p class="text-sm font-semibold text-gray-900">
                                {{ number_format($item->alokasi_urea + $item->alokasi_npk, 2) }} ton
                            </p>
                        </div>
                        
                        <div class="flex space-x-2 pt-2">
                            <a href="{{ route('admin.alokasi-pupuk.edit', $item->id) }}" 
                               class="flex-1 bg-blue-600 text-white text-center py-2 px-3 rounded text-sm hover:bg-blue-700 transition">
                                Edit
                            </a>
                            <form action="{{ route('admin.alokasi-pupuk.destroy', $item->id) }}" method="POST" class="flex-1"
                                  onsubmit="return confirm('Yakin ingin menghapus alokasi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full bg-red-600 text-white py-2 px-3 rounded text-sm hover:bg-red-700 transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-12 text-gray-500">
                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                    <p class="text-lg font-medium mb-2">Belum ada data alokasi pupuk</p>
                    <p class="text-sm">Silakan tambah data alokasi pupuk baru</p>
                </div>
                @endforelse
            </div>
        </div>
        
        <!-- Pagination -->
        @if($alokasi->hasPages())
        <div class="px-4 py-4 bg-gray-50 border-t border-gray-200">
            <div class="flex justify-center">
                {{ $alokasi->links() }}
            </div>
        </div>
        @endif
    </div>


<style>
    /* Custom styling untuk pagination di mobile */
    @media (max-width: 768px) {
        .pagination {
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .pagination .page-item {
            margin: 2px;
        }
        
        .pagination .page-link {
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
        }
    }
</style>
@endsection