@extends('layouts.app')

@section('title', 'Input Data Panen & Distribusi Pupuk')

@section('content')
    <!-- Header -->
    <section class="relative bg-gradient-to-r from-green-700 to-green-600 py-20 overflow-hidden">
    <!-- Background gambar dengan overlay -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('storage/home/bghijau.jpg') }}" 
             alt="Agriculture Background" 
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-green-900/80 to-green-600/60"></div>
    </div>
    
    <!-- Konten utama -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h1 class="text-4xl font-bold text-white mb-4">Input Data Panen & Distribusi Pupuk</h1>
        <p class="text-lg text-green-50">Kelola data hasil panen dan distribusi pupuk untuk wilayah
            {{ Auth::user()->wilayah->nama_kabupaten ?? 'Anda' }}</p>
    </div>
</section>




    <!-- Main Content -->
    <section class="py-12 bg-gray-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Export Data Section -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-2 flex items-center">
                            <svg class="w-6 h-6 text-green-600 mr-3" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            Export Data
                        </h2>
                        <p class="text-gray-600">Export data hasil panen dan distribusi pupuk ke CSV berdasarkan tahun dan
                            wilayah</p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <!-- Tahun Selection -->
                        <div>
                            <label for="export_tahun" class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
                            <select id="export_tahun"
                                class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="">-- Pilih Tahun --</option>
                                <option value="2023">2023</option>
                                <option value="2024">2024</option>
                                <option value="2025">2025</option>
                                <option value="all">Semua Tahun</option>
                            </select>
                        </div>

                        <!-- Export Button -->
                        <div class="flex items-end">
                            <button type="button" id="exportExcelBtn"
                                class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition font-semibold flex items-center disabled:opacity-50 disabled:cursor-not-allowed"
                                disabled>
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                                <span id="exportBtnText">Export CSV</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Info Wilayah -->
                <div class="mt-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span class="text-green-800 font-medium">Wilayah:
                            {{ Auth::user()->wilayah->nama_kabupaten ?? 'Tidak terdeteksi' }}</span>
                    </div>
                </div>
            </div>

            <!-- Info Tahun Terinput -->
            <div class="mb-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Info Tahun Hasil Panen -->
                @if (!empty($tahunTerinputPanen))
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4">
                                </path>
                            </svg>
                            <span class="text-green-800 font-semibold">Tahun Hasil Panen:</span>
                            <div class="ml-2 flex flex-wrap gap-2">
                                @foreach ($tahunTerinputPanen as $tahun)
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">
                                        {{ $tahun }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Info Tahun Distribusi Pupuk -->
                @if (!empty($tahunTerinputPupuk))
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-blue-500 mr-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z">
                                </path>
                            </svg>
                            <span class="text-blue-800 font-semibold">Tahun Distribusi Pupuk:</span>
                            <div class="ml-2 flex flex-wrap gap-2">
                                @foreach ($tahunTerinputPupuk as $tahun)
                                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                                        {{ $tahun }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Form Data Hasil Panen -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                    <svg class="w-6 h-6 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                    </svg>
                    Input Data Hasil Panen
                </h2>

                <form action="{{ route('komoditas.simpan-panen') }}" method="POST" id="formPanen">
                    @csrf
                    <input type="hidden" name="action" id="actionPanen" value="">

                    <!-- Tahun & Info Wilayah -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Tahun -->
                        <div>
                            <label for="tahun_panen" class="block text-gray-700 font-semibold mb-3">
                                Tahun *
                            </label>
                            <select name="tahun_panen" id="tahun_panen" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="">-- Pilih Tahun --</option>
                                <option value="2023"
                                    {{ in_array('2023', $tahunTerinputPanen ?? []) ? 'data-exists="true"' : '' }}>2023
                                </option>
                                <option value="2024"
                                    {{ in_array('2024', $tahunTerinputPanen ?? []) ? 'data-exists="true"' : '' }}>2024
                                </option>
                                <option value="2025"
                                    {{ in_array('2025', $tahunTerinputPanen ?? []) ? 'data-exists="true"' : '' }}>2025
                                </option>
                            </select>
                        </div>

                        <!-- Info Wilayah -->
                        <div>
                            <label class="block text-gray-700 font-semibold mb-3">
                                Wilayah
                            </label>
                            <div
                                class="bg-green-50 border-2 border-green-200 rounded-xl px-4 py-3 text-green-800 font-semibold text-center">
                                {{ Auth::user()->wilayah->nama_kabupaten ?? 'Tidak terdeteksi' }}
                            </div>
                        </div>
                    </div>

                    <!-- Input Komoditas -->
                    <div class="space-y-6 mb-8">
                        <!-- Padi -->
                        <div class="border border-gray-200 rounded-xl overflow-hidden">
                            <div class="bg-green-100 px-4 py-3 border-b border-green-200">
                                <span class="text-lg font-semibold text-green-800">Padi</span>
                            </div>
                            <div class="p-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-gray-600 text-sm mb-2">Luas Lahan (hektar)</label>
                                        <input type="number" name="padi_luas_lahan" step="0.01" min="0"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                            placeholder="0.00">
                                    </div>
                                    <div>
                                        <label class="block text-gray-600 text-sm mb-2">Hasil Panen (ton)</label>
                                        <input type="number" name="padi_hasil_panen" step="0.01" min="0"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                            placeholder="0.00">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Jagung -->
                        <div class="border border-gray-200 rounded-xl overflow-hidden">
                            <div class="bg-yellow-100 px-4 py-3 border-b border-yellow-200">
                                <span class="text-lg font-semibold text-yellow-800">Jagung</span>
                            </div>
                            <div class="p-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-gray-600 text-sm mb-2">Luas Lahan (hektar)</label>
                                        <input type="number" name="jagung_luas_lahan" step="0.01" min="0"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                            placeholder="0.00">
                                    </div>
                                    <div>
                                        <label class="block text-gray-600 text-sm mb-2">Hasil Panen (ton)</label>
                                        <input type="number" name="jagung_hasil_panen" step="0.01" min="0"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                            placeholder="0.00">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Kedelai -->
                        <div class="border border-gray-200 rounded-xl overflow-hidden">
                            <div class="bg-orange-100 px-4 py-3 border-b border-orange-200">
                                <span class="text-lg font-semibold text-orange-800">Kedelai</span>
                            </div>
                            <div class="p-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-gray-600 text-sm mb-2">Luas Lahan (hektar)</label>
                                        <input type="number" name="kedelai_luas_lahan" step="0.01" min="0"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                            placeholder="0.00">
                                    </div>
                                    <div>
                                        <label class="block text-gray-600 text-sm mb-2">Hasil Panen (ton)</label>
                                        <input type="number" name="kedelai_hasil_panen" step="0.01" min="0"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                            placeholder="0.00">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-green-600 text-white py-3 rounded-xl font-bold hover:bg-green-700 transition shadow-lg hover:shadow-xl transform hover:-translate-y-1 flex items-center justify-center"
                        id="submitBtnPanen">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        <span id="submitTextPanen">Simpan Data Hasil Panen</span>
                    </button>
                </form>
            </div>

            <!-- Form Data Distribusi Pupuk -->
            <!-- Form Data Distribusi Pupuk -->
<div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
        <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z">
            </path>
        </svg>
        Input Data Distribusi Pupuk
    </h2>

    <form action="{{ route('komoditas.simpan-pupuk') }}" method="POST" id="formPupuk">
        @csrf
        <input type="hidden" name="action" id="actionPupuk" value="">

        <!-- Tahun & Info Wilayah -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Tahun -->
            <div>
                <label for="tahun_pupuk" class="block text-gray-700 font-semibold mb-3">
                    Tahun *
                </label>
                <select name="tahun_pupuk" id="tahun_pupuk" required
                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- Pilih Tahun --</option>
                    @forelse($tahunTersediaAlokasi ?? [] as $year)
                        <option value="{{ $year }}"
                            {{ in_array($year, $tahunTerinputPupuk ?? []) ? 'data-exists="true"' : '' }}>
                            {{ $year }}
                            @if(in_array($year, $tahunTerinputPupuk ?? []))
                                (Sudah diinput)
                            @endif
                        </option>
                    @empty
                        <option value="" disabled>Tidak ada alokasi tersedia</option>
                    @endforelse
                </select>
                @if(empty($tahunTersediaAlokasi))
                    <p class="text-red-600 text-sm mt-2 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        <strong>Tidak ada alokasi pupuk tersedia.</strong> Hubungi admin provinsi untuk mengalokasikan pupuk terlebih dahulu.
                    </p>
                @endif
            </div>

            <!-- Info Wilayah -->
            <div>
                <label class="block text-gray-700 font-semibold mb-3">
                    Wilayah
                </label>
                <div class="bg-blue-50 border-2 border-blue-200 rounded-xl px-4 py-3 text-blue-800 font-semibold text-center">
                    {{ Auth::user()->wilayah->nama_kabupaten ?? 'Tidak terdeteksi' }}
                </div>
            </div>
        </div>

        <!-- Info Alokasi (dinamis berdasarkan tahun yang dipilih) -->
        <div id="infoAlokasi" class="hidden mb-6">
            <div class="bg-yellow-50 border-2 border-yellow-200 rounded-xl p-4">
                <h4 class="font-semibold text-yellow-800 mb-2 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    Alokasi Pupuk Tersedia
                </h4>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-600">Alokasi Urea:</span>
                        <span class="font-bold text-yellow-800" id="alokasiUrea">-</span> ton
                    </div>
                    <div>
                        <span class="text-gray-600">Alokasi NPK:</span>
                        <span class="font-bold text-yellow-800" id="alokasiNpk">-</span> ton
                    </div>
                </div>
            </div>
        </div>

        <!-- Input Distribusi Pupuk -->
        <div class="space-y-6 mb-8">
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                <h4 class="font-semibold text-blue-800 mb-4 text-lg">Total Distribusi Pupuk per Tahun</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-3">
                            Total Distribusi Urea (ton) *
                        </label>
                        <input type="number" name="total_urea" id="total_urea" step="0.01" min="0" required
                            class="w-full px-4 py-3 border-2 border-blue-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="0.00">
                        <p class="text-gray-600 text-sm mt-2">Jumlah total pupuk Urea yang terpakai di semua komoditas</p>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-3">
                            Total Distribusi NPK (ton) *
                        </label>
                        <input type="number" name="total_npk" id="total_npk" step="0.01" min="0" required
                            class="w-full px-4 py-3 border-2 border-blue-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="0.00">
                        <p class="text-gray-600 text-sm mt-2">Jumlah total pupuk NPK yang terpakai di semua komoditas</p>
                    </div>
                </div>
            </div>
        </div>

        <button type="submit"
            class="w-full bg-blue-600 text-white py-3 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg hover:shadow-xl transform hover:-translate-y-1 flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
            id="submitBtnPupuk"
            {{ empty($tahunTersediaAlokasi) ? 'disabled' : '' }}>
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            <span id="submitTextPupuk">Simpan Data Distribusi Pupuk</span>
        </button>
    </form>
</div>

            <!-- Info Box -->
            <div class="bg-green-50 border-l-4 border-green-500 p-6 rounded-lg">
                <div class="flex items-start">
                    <svg class="w-6 h-6 text-green-500 mr-3 flex-shrink-0 mt-1" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <h4 class="font-semibold text-green-900 mb-2">Panduan Pengisian</h4>
                        <ul class="text-green-800 list-disc list-inside space-y-1">
                            <li><strong>Data Hasil Panen:</strong> Input luas lahan dan hasil panen untuk masing-masing
                                komoditas</li>
                            <li><strong>Data Distribusi Pupuk:</strong> Input total pupuk Urea dan NPK yang terpakai di
                                semua komoditas</li>
                            <li>Setiap form memiliki tombol simpan terpisah</li>
                            <li>Data dapat diperbarui dengan memilih tahun yang sama</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- JavaScript -->
    <script>
        // Handle form submission panen
        document.getElementById('formPanen').addEventListener('submit', function(e) {
            e.preventDefault();
            handleFormSubmit(this, 'panen');
        });

        // Handle form submission pupuk
        document.getElementById('formPupuk').addEventListener('submit', function(e) {
            e.preventDefault();
            handleFormSubmit(this, 'pupuk');
        });

        function handleFormSubmit(form, type) {
            const submitBtn = document.getElementById(`submitBtn${type.charAt(0).toUpperCase() + type.slice(1)}`);
            const submitText = document.getElementById(`submitText${type.charAt(0).toUpperCase() + type.slice(1)}`);
            const tahunField = type === 'panen' ? 'tahun_panen' : 'tahun_pupuk';
            const tahun = document.getElementById(tahunField).value;

            console.log('Form type:', type);
            console.log('Form action:', form.getAttribute('action')); // PERBAIKAN: gunakan getAttribute
            console.log('Tahun field:', tahunField);
            console.log('Tahun value:', tahun);

            if (!tahun) {
                showAlert('error', 'Peringatan!', 'Harap pilih tahun terlebih dahulu.');
                return;
            }

            // Ubah tombol ke state loading
            submitBtn.disabled = true;
            submitText.innerHTML = 'Mengirim Data...';
            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');

            // PERBAIKAN: Dapatkan URL yang benar dari form action
            const formAction = form.getAttribute('action');

            // Kirim data via AJAX
            fetch(formAction, { // PERBAIKAN: gunakan formAction bukan form.action
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    console.log('Response URL:', response.url);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Response data:', data);

                    if (data.status === 'confirm') {
                        Swal.fire({
                            title: 'Data Sudah Ada',
                            text: data.message,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: type === 'panen' ? '#16a34a' : '#2563eb',
                            cancelButtonColor: '#dc2626',
                            confirmButtonText: 'Ya, Perbarui!',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                prosesUpdateData(type);
                            } else {
                                batalkanUpdate(type);
                                resetSubmitButton(type);
                            }
                        });
                    } else if (data.status === 'success') {
                        showAlert('success', 'Sukses!', data.message);
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    } else if (data.status === 'warning') {
                        showAlert('warning', 'Peringatan!', data.message);
                        resetSubmitButton(type);
                    } else if (data.status === 'error') {
                        showAlert('error', 'Error!', data.message);
                        resetSubmitButton(type);
                    }
                })
                .catch(error => {
                    console.error('Fetch Error:', error);
                    showAlert('error', 'Error!', 'Terjadi kesalahan: ' + error.message);
                    resetSubmitButton(type);
                });
        }

        // Proses update data
        function prosesUpdateData(type) {
            // PERBAIKAN: Gunakan route yang benar dari Laravel
            const route = type === 'panen' ?
                '{{ route('komoditas.proses-update-panen') }}' :
                '{{ route('komoditas.proses-update-pupuk') }}';

            console.log('Proses update route:', route);

            fetch(route, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({}) // PERBAIKAN: tambahkan body kosong
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.status === 'success') {
                        showAlert('success', 'Sukses!', data.message);
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    } else {
                        showAlert('error', 'Error!', data.message);
                        resetSubmitButton(type);
                    }
                })
                .catch(error => {
                    console.error('Update Error:', error);
                    showAlert('error', 'Error!', 'Terjadi kesalahan: ' + error.message);
                    resetSubmitButton(type);
                });
        }

        // Batalkan update
        function batalkanUpdate(type) {
            const route = type === 'panen' ?
                '{{ route('komoditas.batalkan-update-panen') }}' :
                '{{ route('komoditas.batalkan-update-pupuk') }}';

            fetch(route, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({}) // PERBAIKAN: tambahkan body kosong
                })
                .then(response => response.json())
                .then(data => {
                    showAlert('info', 'Dibatalkan', data.message);
                })
                .catch(error => {
                    console.error('Cancel Error:', error);
                });
        }

        // Reset tombol submit
        function resetSubmitButton(type) {
            const submitBtn = document.getElementById(`submitBtn${type.charAt(0).toUpperCase() + type.slice(1)}`);
            const submitText = document.getElementById(`submitText${type.charAt(0).toUpperCase() + type.slice(1)}`);

            submitBtn.disabled = false;
            submitText.textContent = type === 'panen' ? 'Simpan Data Hasil Panen' : 'Simpan Data Distribusi Pupuk';
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        }

        // Update teks tombol berdasarkan tahun
        document.getElementById('tahun_panen').addEventListener('change', function() {
            updateButtonText(this, 'Panen');
        });

        document.getElementById('tahun_pupuk').addEventListener('change', function() {
            updateButtonText(this, 'Pupuk');
        });

        function updateButtonText(selectElement, type) {
            const tahun = selectElement.value;
            const option = selectElement.options[selectElement.selectedIndex];
            const isExisting = option.getAttribute('data-exists') === 'true';
            const submitText = document.getElementById(`submitText${type}`);

            if (isExisting && tahun) {
                submitText.textContent = `Perbarui Data ${type} Tahun ${tahun}`;
            } else if (tahun) {
                submitText.textContent = `Simpan Data ${type} Tahun ${tahun}`;
            } else {
                submitText.textContent = type === 'panen' ? 'Simpan Data Hasil Panen' : 'Simpan Data Distribusi Pupuk';
            }
        }

        // SweetAlert function
        function showAlert(icon, title, text) {
            Swal.fire({
                icon: icon,
                title: title,
                text: text,
                confirmButtonColor: '#16a34a',
                confirmButtonText: 'OK'
            });
        }

        // Export Excel functionality
        document.getElementById('export_tahun').addEventListener('change', function() {
            const tahun = this.value;
            const exportBtn = document.getElementById('exportExcelBtn');
            const exportBtnText = document.getElementById('exportBtnText');

            if (tahun) {
                exportBtn.disabled = false;
                if (tahun === 'all') {
                    exportBtnText.textContent = 'Export Semua Data';
                } else {
                    exportBtnText.textContent = `Export Data ${tahun}`;
                }
            } else {
                exportBtn.disabled = true;
                exportBtnText.textContent = 'Export CSV';
            }
        });

        document.getElementById('exportExcelBtn').addEventListener('click', function() {
            const tahun = document.getElementById('export_tahun').value;

            if (!tahun) {
                showAlert('warning', 'Peringatan!', 'Silakan pilih tahun terlebih dahulu.');
                return;
            }

            // Show loading state
            const exportBtn = this;
            const exportBtnText = document.getElementById('exportBtnText');
            const originalText = exportBtnText.textContent;

            exportBtn.disabled = true;
            exportBtnText.innerHTML =
                '<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Memproses...';

            // Create download link
            const exportUrl = `{{ route('komoditas.export-excel') }}?tahun=${tahun}`;

            // Create temporary link and trigger download
            const link = document.createElement('a');
            link.href = exportUrl;
            link.download =
                `Data_Komoditas_${tahun === 'all' ? 'Semua_Tahun' : tahun}_${new Date().toISOString().split('T')[0]}.csv`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            // Reset button state after a delay
            setTimeout(() => {
                exportBtn.disabled = false;
                exportBtnText.textContent = originalText;
            }, 2000);
        });

        // Debug info
        console.log('JavaScript komoditas loaded successfully');

        // PERBAIKAN: Tambahkan debug info untuk routes
        console.log('Routes available:');
        console.log('- Panen Save: {{ route('komoditas.simpan-panen') }}');
        console.log('- Panen Update: {{ route('komoditas.proses-update-panen') }}');
        console.log('- Pupuk Save: {{ route('komoditas.simpan-pupuk') }}');
        console.log('- Pupuk Update: {{ route('komoditas.proses-update-pupuk') }}');
        console.log('- Export Excel: {{ route('komoditas.export-excel') }}');
    </script>
@endsection
