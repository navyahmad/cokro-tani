@extends('layouts.admin')

@section('page-title', 'Edit Alokasi Pupuk')

@section('content')
<div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-xl shadow-lg p-8 mb-8 text-black">
    <h1 class="text-3xl text-white font-bold mb-2">Edit Alokasi Pupuk</h1>
    <p class="text-blue-100">Update data alokasi pupuk</p>
</div>

<div class="max-w-4xl">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <form action="{{ route('admin.alokasi-pupuk.update', $alokasi->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="tahun" class="block text-gray-700 font-semibold mb-2">
                        Tahun <span class="text-red-500">*</span>
                    </label>
                    <select name="tahun" id="tahun" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">-- Pilih Tahun --</option>
                        @foreach($tahunList as $tahun)
                            <option value="{{ $tahun }}" {{ $alokasi->tahun == $tahun ? 'selected' : '' }}>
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
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">-- Pilih Wilayah --</option>
                        @foreach($wilayahList as $wilayah)
                            <option value="{{ $wilayah->id }}" {{ $alokasi->wilayah_id == $wilayah->id ? 'selected' : '' }}>
                                {{ $wilayah->nama_kabupaten }}
                            </option>
                        @endforeach
                    </select>
                    @error('wilayah_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="bg-blue-50 rounded-xl p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Alokasi Pupuk</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="alokasi_urea" class="block text-gray-700 font-medium mb-2">
                            Alokasi Urea (ton) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="alokasi_urea" id="alokasi_urea" 
                               value="{{ $alokasi->alokasi_urea }}"
                               step="0.01" min="0" required
                               class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @error('alokasi_urea')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="alokasi_npk" class="block text-gray-700 font-medium mb-2">
                            Alokasi NPK (ton) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="alokasi_npk" id="alokasi_npk" 
                               value="{{ $alokasi->alokasi_npk }}"
                               step="0.01" min="0" required
                               class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @error('alokasi_npk')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex gap-4">
                <button type="submit" 
                        class="flex-1 bg-green-600 text-white py-4 rounded-xl text-lg font-bold hover:bg-blue-700 transition shadow-lg">
                    Update
                </button>
                <a href="{{ route('admin.alokasi-pupuk.index') }}" 
                   class="flex-1 bg-gray-300 text-gray-700 py-4 rounded-xl text-lg font-bold hover:bg-gray-400 transition text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection