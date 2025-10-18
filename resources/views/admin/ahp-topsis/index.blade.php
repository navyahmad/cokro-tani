@extends('layouts.admin')

@section('page-title', 'AHP & TOPSIS')

@section('content')
<div class="bg-gradient-to-r from-emerald-600 to-emerald-700 rounded-xl shadow-lg p-8 mb-8 text-white">
    <h1 class="text-3xl font-bold mb-2">AHP & TOPSIS - Data Real</h1>
    <p class="text-emerald-100">Sistem Pendukung Keputusan Supplay Chain Management Pupuk (AHP + TOPSIS) Jawa Timur</p>
    <p class="text-emerald-200 text-sm mt-2">Distribusi pupuk berbasis AHP & TOPSIS dengan data real.</p>
</div>

<!-- Step 1: Pilih Tahun & Komoditas -->
<div class="bg-white rounded-xl shadow-lg p-8 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Step 1: Pilih Tahun & Komoditas</h2>
    
    <form action="{{ route('admin.ahp-topsis.getData') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="tahun" class="block text-gray-700 font-semibold mb-2">
                    Tahun <span class="text-red-500">*</span>
                </label>
                <select name="tahun" id="tahun" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                    <option value="">-- Pilih Tahun --</option>
                    @foreach($tahunList as $tahun)
                        <option value="{{ $tahun }}" {{ isset($input) && $input['tahun'] == $tahun ? 'selected' : '' }}>
                            {{ $tahun }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="komoditas_id" class="block text-gray-700 font-semibold mb-2">
                    Komoditas <span class="text-red-500">*</span>
                </label>
                <select name="komoditas_id" id="komoditas_id" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                    <option value="">-- Pilih Komoditas --</option>
                    @foreach($komoditasList as $komoditas)
                        <option value="{{ $komoditas->id }}" {{ isset($selectedKomoditas) && $selectedKomoditas->id == $komoditas->id ? 'selected' : '' }}>
                            {{ $komoditas->nama_komoditas }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <button type="submit" 
                class="bg-emerald-600 text-white px-8 py-3 rounded-lg hover:bg-emerald-700 transition font-semibold">
            Ambil Data
        </button>
    </form>
</div>

<!-- Step 2: Data Real & Hitung Bobot AHP -->
@if(isset($dataReal))
<div class="bg-white rounded-xl shadow-lg p-8 mb-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-4">Step 2: Bobot Kriteria (AHP) - Input Data Se-Jawa Timur</h2>
    <p class="text-gray-600 mb-6">Data diambil dari database. Masukkan data real, sistem otomatis mengubah ke bobot (total = 1).</p>

    <form action="{{ route('admin.ahp-topsis.hitungBobot') }}" method="POST" id="formBobot">
        @csrf
        
        <input type="hidden" name="tahun" value="{{ $tahun }}">
        <input type="hidden" name="komoditas_id" value="{{ $komoditasId }}">
        
        <div class="grid grid-cols-2 md:grid-cols-3 gap-6 mb-6">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Luas Lahan (ha):</label>
                <input type="number" name="luas_lahan" step="0.01" min="0" 
                       value="{{ $dataReal['luas_lahan'] }}" required
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500">
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">Alokasi Urea (ton):</label>
                <input type="number" name="alokasi_urea" step="0.01" min="0" 
                       value="{{ $dataReal['alokasi_urea'] }}" required
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500">
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">Distribusi Urea (ton):</label>
                <input type="number" name="distribusi_urea" step="0.01" min="0" 
                       value="{{ $dataReal['distribusi_urea'] }}" required
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Alokasi NPK (ton):</label>
                <input type="number" name="alokasi_npk" step="0.01" min="0" 
                       value="{{ $dataReal['alokasi_npk'] }}" required
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Distribusi NPK (ton):</label>
                <input type="number" name="distribusi_npk" step="0.01" min="0" 
                       value="{{ $dataReal['distribusi_npk'] }}" required
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500">
            </div>
        </div>

        <button type="submit" 
                class="bg-emerald-600 text-white px-8 py-3 rounded-lg hover:bg-emerald-700 transition font-semibold">
            Konversi ke Bobot AHP
        </button>
    </form>
</div>
@endif

<!-- Hasil Bobot AHP -->
@if(isset($bobot))
<div class="bg-green-50 border-l-4 border-green-500 rounded-lg p-6 mb-8">
    <h3 class="text-xl font-bold text-green-900 mb-4">Bobot AHP Otomatis</h3>
    <ul class="grid grid-cols-2 md:grid-cols-3 gap-4 text-green-800">
        <li><strong>Luas Lahan:</strong> {{ $bobot['luas_lahan'] }}</li>
        <li><strong>Alokasi Urea:</strong> {{ $bobot['alokasi_urea'] }}</li>
        <li><strong>Distribusi Urea:</strong> {{ $bobot['distribusi_urea'] }}</li>
        <li><strong>Alokasi NPK:</strong> {{ $bobot['alokasi_npk'] }}</li>
        <li><strong>Distribusi NPK:</strong> {{ $bobot['distribusi_npk'] }}</li>
    </ul>
    <p class="mt-4 text-green-900 font-bold text-lg">Total = {{ $bobot['total'] }}</p>
</div>
@endif

<!-- Step 3: Data Kabupaten (Dinamis dari Database) -->
@if(isset($bobot))
<div class="bg-white rounded-xl shadow-lg p-8 mb-8">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <h2 class="text-2xl font-bold text-gray-900">
            Step 3: Data Kabupaten 
        </h2>

        <button type="button" onclick="tambahKabupaten()" 
                class="bg-blue-600 text-white px-5 py-3 rounded-lg hover:bg-blue-700 transition font-semibold w-full sm:w-auto text-center shadow-md">
            + Tambah Kabupaten
        </button>
    </div>
    <form action="{{ route('admin.ahp-topsis.calculate') }}" method="POST" id="formRanking">
        @csrf
        
        <!-- Hidden fields -->
        <input type="hidden" name="tahun" value="{{ $input['tahun'] }}" id="hidden_tahun">
        <input type="hidden" name="komoditas_id" value="{{ $input['komoditas_id'] }}" id="hidden_komoditas_id">
        <input type="hidden" name="input_luas_lahan" value="{{ $input['luas_lahan'] }}">
        <input type="hidden" name="input_alokasi_urea" value="{{ $input['alokasi_urea'] }}">
        <input type="hidden" name="input_distribusi_urea" value="{{ $input['distribusi_urea'] }}">
        <input type="hidden" name="input_alokasi_npk" value="{{ $input['alokasi_npk'] }}">
        <input type="hidden" name="input_distribusi_npk" value="{{ $input['distribusi_npk'] }}">
        
        <input type="hidden" name="bobot[luas_lahan]" value="{{ $bobot['luas_lahan'] }}">
        <input type="hidden" name="bobot[alokasi_urea]" value="{{ $bobot['alokasi_urea'] }}">
        <input type="hidden" name="bobot[distribusi_urea]" value="{{ $bobot['distribusi_urea'] }}">
        <input type="hidden" name="bobot[alokasi_npk]" value="{{ $bobot['alokasi_npk'] }}">
        <input type="hidden" name="bobot[distribusi_npk]" value="{{ $bobot['distribusi_npk'] }}">
        <input type="hidden" name="bobot[total]" value="{{ $bobot['total'] }}">

        <div class="overflow-x-auto mb-6">
            <table class="min-w-full divide-y divide-gray-200" id="kabupatenTable">
                <thead class="bg-emerald-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Wilayah</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Luas Lahan (ha)</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Alokasi Urea</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Distribusi Urea</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Alokasi NPK</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Distribusi NPK</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-700 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody id="kabupatenContainer" class="bg-white divide-y divide-gray-200">
                    <!-- Default 1 row -->
                    <tr class="kabupaten-row" data-index="0">
                        <td class="px-4 py-3">
                            <select name="wilayah_id[]" class="wilayah-select w-full px-3 py-2 border border-gray-300 rounded-lg text-sm" 
                                    data-index="0" required onchange="loadWilayahData(this)">
                                <option value="">-- Pilih Wilayah --</option>
                                @php
                                    $wilayahList = \App\Models\Wilayah::orderBy('nama_kabupaten')->get();
                                @endphp
                                @foreach($wilayahList as $wilayah)
                                    <option value="{{ $wilayah->id }}">{{ $wilayah->nama_kabupaten }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="kabupaten[]" class="kabupaten-name" value="">
                        </td>
                        <td class="px-4 py-3">
                            <input type="number" name="data[0][luas_lahan]" class="luas-lahan w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-gray-100" 
                                   value="0" step="0.01" readonly required>
                        </td>
                        <td class="px-4 py-3">
                            <input type="number" name="data[0][alokasi_urea]" class="alokasi-urea w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-gray-100" 
                                   value="0" step="0.01" readonly required>
                        </td>
                        <td class="px-4 py-3">
                            <input type="number" name="data[0][distribusi_urea]" class="distribusi-urea w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-gray-100" 
                                   value="0" step="0.01" readonly required>
                        </td>
                        <td class="px-4 py-3">
                            <input type="number" name="data[0][alokasi_npk]" class="alokasi-npk w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-gray-100" 
                                   value="0" step="0.01" readonly required>
                        </td>
                        <td class="px-4 py-3">
                            <input type="number" name="data[0][distribusi_npk]" class="distribusi-npk w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-gray-100" 
                                   value="0" step="0.01" readonly required>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button type="button" onclick="hapusRow(this)" 
                                    class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-xs">
                                Hapus
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <button type="submit"
                class="w-full bg-gradient-to-r from-emerald-600 to-emerald-700 text-white py-4 rounded-xl text-lg font-bold hover:from-emerald-700 hover:to-emerald-800 transition shadow-lg">
            Hitung Ranking TOPSIS & Simpan ke Data
        </button>
    </form>

    <div class="mt-6 bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded">
        <div class="flex items-start">
            <svg class="w-5 h-5 text-yellow-600 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
            <p class="text-yellow-800 text-sm">
                <strong>Penting:</strong> Pilih wilayah dan komoditas terlebih dahulu, data akan otomatis terisi dari database. Data yang Anda input akan disimpan ke database dan dapat dilihat di riwayat perhitungan.
            </p>
        </div>
    </div>
</div>
@endif

<!-- Info Box -->
<div class="bg-blue-50 border-l-4 border-blue-500 p-6 rounded-lg">
    <div class="flex items-start">
        <svg class="w-6 h-6 text-blue-600 mr-3 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <div>
            <h4 class="font-semibold text-blue-900 mb-2">Cara Penggunaan</h4>
            <ol class="text-blue-800 space-y-1 text-sm list-decimal list-inside">
                <li>Pilih tahun dan komoditas, klik "Ambil Data dari Database"</li>
                <li>Data akan otomatis terisi dari database hasil panen, alokasi, dan distribusi pupuk</li>
                <li>Klik "Konversi ke Bobot AHP" untuk menghitung bobot kriteria</li>
                <li>Di tabel kabupaten, pilih wilayah dan komoditas dari dropdown</li>
                <li>Data luas lahan, alokasi, dan distribusi akan otomatis terisi</li>
                <li>Tambah/kurangi kabupaten sesuai kebutuhan</li>
                <li>Klik "Hitung Ranking TOPSIS & Simpan ke Database"</li>
                <li>Hasil akan disimpan dan bisa dilihat di menu "Riwayat"</li>
            </ol>
        </div>
    </div>
</div>
@push('scripts')
<script>
let kabupatenIndex = 1;
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

// Data wilayah untuk dropdown dinamis
const wilayahData = @json(\App\Models\Wilayah::orderBy('nama_kabupaten')->get());

function tambahKabupaten() {
    const tbody = document.getElementById('kabupatenContainer');
    if (!tbody) {
        console.error('kabupatenContainer not found');
        return;
    }
    
    const newRow = document.createElement('tr');
    newRow.className = 'kabupaten-row';
    newRow.setAttribute('data-index', kabupatenIndex);
    
    // Build wilayah options
    let wilayahOptions = '<option value="">-- Pilih Wilayah --</option>';
    wilayahData.forEach(wilayah => {
        wilayahOptions += `<option value="${wilayah.id}">${wilayah.nama_kabupaten}</option>`;
    });
    
    
    newRow.innerHTML = `
        <td class="px-4 py-3">
            <select name="wilayah_id[]" class="wilayah-select w-full px-3 py-2 border border-gray-300 rounded-lg text-sm" 
                    data-index="${kabupatenIndex}" required onchange="loadWilayahData(this)">
                ${wilayahOptions}
            </select>
        </td>
        <td class="px-4 py-3">
            <input type="number" name="data[${kabupatenIndex}][luas_lahan]" class="luas-lahan w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-gray-100" 
                   value="0" step="0.01" readonly required>
        </td>
        <td class="px-4 py-3">
            <input type="number" name="data[${kabupatenIndex}][alokasi_urea]" class="alokasi-urea w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-gray-100" 
                   value="0" step="0.01" readonly required>
        </td>
        <td class="px-4 py-3">
            <input type="number" name="data[${kabupatenIndex}][distribusi_urea]" class="distribusi-urea w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-gray-100" 
                   value="0" step="0.01" readonly required>
        </td>
        <td class="px-4 py-3">
            <input type="number" name="data[${kabupatenIndex}][alokasi_npk]" class="alokasi-npk w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-gray-100" 
                   value="0" step="0.01" readonly required>
        </td>
        <td class="px-4 py-3">
            <input type="number" name="data[${kabupatenIndex}][distribusi_npk]" class="distribusi-npk w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-gray-100" 
                   value="0" step="0.01" readonly required>
        </td>
        <td class="px-4 py-3 text-center">
            <button type="button" onclick="hapusRow(this)" 
                    class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-xs">
                Hapus
            </button>
        </td>
    `;
    
    tbody.appendChild(newRow);
    kabupatenIndex++;
}

function hapusRow(button) {
    const row = button.closest('tr');
    const tbody = document.getElementById('kabupatenContainer');
    
    if (!tbody || !row) {
        console.error('Element not found');
        return;
    }
    
    if (tbody.querySelectorAll('.kabupaten-row').length > 1) {
        row.remove();
    } else {
        alert('Minimal harus ada 1 kabupaten!');
    }
}

function loadWilayahData(selectElement) {
    const row = selectElement.closest('tr');
    if (!row) {
        console.error('Row not found');
        return;
    }
    
    const wilayahSelect = row.querySelector('.wilayah-select');
    
    if (!wilayahSelect) {
        console.error('Wilayah select not found');
        return;
    }
    
    const wilayahId = wilayahSelect.value;
    const tahunInput = document.getElementById('hidden_tahun');
    
    if (!tahunInput) {
        console.error('Tahun input not found');
        return;
    }
    
    const tahun = tahunInput.value;
    
    
    if (!wilayahId) {
        // Reset all fields if wilayah not selected
        row.querySelectorAll('input[type="number"]').forEach(input => {
            input.value = '0';
        });
        return;
    }
    
    // Show loading
    row.querySelectorAll('input[type="number"]').forEach(input => {
        input.value = '...';
        input.disabled = true;
    });
    
    
    // Fetch data from server
    fetch('{{ route("admin.ahp-topsis.getWilayahData") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({
            wilayah_id: wilayahId,
            tahun: tahun
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        const luasLahanInput = row.querySelector('.luas-lahan');
        const alokasiUreaInput = row.querySelector('.alokasi-urea');
        const distribusiUreaInput = row.querySelector('.distribusi-urea');
        const alokasiNpkInput = row.querySelector('.alokasi-npk');
        const distribusiNpkInput = row.querySelector('.distribusi-npk');
        
        if (luasLahanInput) luasLahanInput.value = data.luas_lahan || 0;
        if (alokasiUreaInput) alokasiUreaInput.value = data.alokasi_urea || 0;
        if (distribusiUreaInput) distribusiUreaInput.value = data.distribusi_urea || 0;
        if (alokasiNpkInput) alokasiNpkInput.value = data.alokasi_npk || 0;
        if (distribusiNpkInput) distribusiNpkInput.value = data.distribusi_npk || 0;
        
        // Re-enable inputs
        row.querySelectorAll('input[type="number"]').forEach(input => {
            input.disabled = false;
        });
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Gagal mengambil data. Silakan coba lagi. Error: ' + error.message);
        row.querySelectorAll('input[type="number"]').forEach(input => {
            input.value = '0';
            input.disabled = false;
        });
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page loaded');
    console.log('Wilayah data:', wilayahData);
});
</script>
@endpush
@endsection