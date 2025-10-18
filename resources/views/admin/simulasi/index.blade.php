@extends('layouts.admin')

@section('page-title', 'Simulasi AHP & TOPSIS')

@section('content')
    <div class="bg-gradient-to-r from-cyan-600 to-cyan-700 rounded-xl shadow-lg p-8 mb-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Simulasi AHP & TOPSIS</h1>
        <p class="text-cyan-100">Simulasi distribusi pupuk berbasis AHP & TOPSIS dengan data real.</p>
    </div>

    <!-- Form Input Bobot Kriteria AHP -->
    <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Bobot Kriteria (AHP) - Input Data Se-Jawa Timur</h2>
        <p class="text-gray-600 mb-6">Masukkan data real, sistem otomatis mengubah ke bobot (total = 1).</p>

        <form action="{{ route('admin.simulasi.hitungBobot') }}" method="POST" id="formBobot">
            @csrf

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-6">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Luas Lahan (ha):</label>
                    <input type="number" name="luas_lahan" step="0.01" min="0"
                        value="{{ isset($input) ? $input['luas_lahan'] : '10000' }}" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-cyan-500">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Alokasi Urea (ton):</label>
                    <input type="number" name="alokasi_urea" step="0.01" min="0"
                        value="{{ isset($input) ? $input['alokasi_urea'] : '10000' }}" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-cyan-500">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Distribusi Urea (ton):</label>
                    <input type="number" name="distribusi_urea" step="0.01" min="0"
                        value="{{ isset($input) ? $input['distribusi_urea'] : '12000' }}" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-cyan-500">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Alokasi ZA (ton):</label>
                    <input type="number" name="alokasi_za" step="0.01" min="0"
                        value="{{ isset($input) ? $input['alokasi_za'] : '5000' }}" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-cyan-500">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Distribusi ZA (ton):</label>
                    <input type="number" name="distribusi_za" step="0.01" min="0"
                        value="{{ isset($input) ? $input['distribusi_za'] : '4500' }}" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-cyan-500">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Alokasi NPK (ton):</label>
                    <input type="number" name="alokasi_npk" step="0.01" min="0"
                        value="{{ isset($input) ? $input['alokasi_npk'] : '7000' }}" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-cyan-500">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Distribusi NPK (ton):</label>
                    <input type="number" name="distribusi_npk" step="0.01" min="0"
                        value="{{ isset($input) ? $input['distribusi_npk'] : '6800' }}" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-cyan-500">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Komoditas Utama:</label>
                    <select name="komoditas" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-cyan-500">
                        <option value="Padi" {{ isset($input) && $input['komoditas'] == 'Padi' ? 'selected' : '' }}>Padi
                        </option>
                        <option value="Jagung" {{ isset($input) && $input['komoditas'] == 'Jagung' ? 'selected' : '' }}>
                            Jagung</option>
                        <option value="Kedelai" {{ isset($input) && $input['komoditas'] == 'Kedelai' ? 'selected' : '' }}>
                            Kedelai</option>
                    </select>
                </div>
            </div>

            <button type="submit"
                class="bg-cyan-600 text-white px-8 py-3 rounded-lg hover:bg-cyan-700 transition font-semibold">
                Konversi ke Bobot AHP
            </button>
        </form>
    </div>

    <!-- Hasil Bobot AHP Otomatis -->
    @if (isset($bobot))
        <div class="bg-green-50 border-l-4 border-green-500 rounded-lg p-6 mb-8">
            <h3 class="text-xl font-bold text-green-900 mb-4">Bobot AHP Otomatis</h3>
            <ul class="grid grid-cols-2 md:grid-cols-4 gap-4 text-green-800">
                <li><strong>Luas Lahan:</strong> {{ $bobot['luas_lahan'] }}</li>
                <li><strong>Alokasi Urea:</strong> {{ $bobot['alokasi_urea'] }}</li>
                <li><strong>Distribusi Urea:</strong> {{ $bobot['distribusi_urea'] }}</li>
                <li><strong>Alokasi ZA:</strong> {{ $bobot['alokasi_za'] }}</li>
                <li><strong>Distribusi ZA:</strong> {{ $bobot['distribusi_za'] }}</li>
                <li><strong>Alokasi NPK:</strong> {{ $bobot['alokasi_npk'] }}</li>
                <li><strong>Distribusi NPK:</strong> {{ $bobot['distribusi_npk'] }}</li>
                <li><strong>Komoditas:</strong> {{ $bobot['komoditas'] }}</li>
            </ul>
            <p class="mt-4 text-green-900 font-bold text-lg">Total = {{ $bobot['total'] }}</p>
        </div>
    @endif

    @if (isset($bobotDisplay))
        <div class="bg-green-50 border-l-4 border-green-500 rounded-lg p-6 mb-8">
            <h3 class="text-xl font-bold text-green-900 mb-4">Bobot AHP Otomatis</h3>
            <ul class="grid grid-cols-2 md:grid-cols-4 gap-4 text-green-800">
                <li><strong>Luas Lahan:</strong> {{ $bobotDisplay['luas_lahan'] }}</li>
                <li><strong>Alokasi Urea:</strong> {{ $bobotDisplay['alokasi_urea'] }}</li>
                <li><strong>Distribusi Urea:</strong> {{ $bobotDisplay['distribusi_urea'] }}</li>
                <li><strong>Alokasi ZA:</strong> {{ $bobotDisplay['alokasi_za'] }}</li>
                <li><strong>Distribusi ZA:</strong> {{ $bobotDisplay['distribusi_za'] }}</li>
                <li><strong>Alokasi NPK:</strong> {{ $bobotDisplay['alokasi_npk'] }}</li>
                <li><strong>Distribusi NPK:</strong> {{ $bobotDisplay['distribusi_npk'] }}</li>
                <li><strong>Komoditas:</strong> {{ $bobotDisplay['komoditas'] }}</li>
            </ul>
            <p class="mt-4 text-green-900 font-bold text-lg">Total = {{ $bobotDisplay['total'] }}</p>
        </div>
    @endif

    <!-- Data Kabupaten -->
    <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">
            <h2 class="text-xl md:text-2xl font-bold text-gray-900">Data Kabupaten</h2>
            <div class="flex flex-col sm:flex-row gap-3">
                @if (!isset($bobot) && !isset($bobotDisplay))
                    <div class="bg-yellow-100 border-l-4 border-yellow-500 p-3 rounded text-sm">
                        <p class="text-yellow-800">
                            <strong>Perhatian:</strong> Silakan hitung bobot AHP terlebih dahulu untuk melanjutkan ke perhitungan TOPSIS.
                        </p>
                    </div>
                @endif
                <button type="button" id="btnTambahKabupaten"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-semibold text-sm md:text-base {{ !isset($bobot) && !isset($bobotDisplay) ? 'opacity-50 cursor-not-allowed' : '' }}"
                    {{ !isset($bobot) && !isset($bobotDisplay) ? 'disabled' : '' }}>
                    + Tambah Kabupaten
                </button>
            </div>
        </div>

        @if (isset($bobot) || isset($bobotDisplay))
            <form action="{{ route('admin.simulasi.hitungRanking') }}" method="POST" id="formRanking">
                @csrf

                <!-- Hidden bobot fields -->
                @if (isset($bobot))
                    <input type="hidden" name="bobot[luas_lahan]" value="{{ $bobot['luas_lahan'] }}">
                    <input type="hidden" name="bobot[alokasi_urea]" value="{{ $bobot['alokasi_urea'] }}">
                    <input type="hidden" name="bobot[distribusi_urea]" value="{{ $bobot['distribusi_urea'] }}">
                    <input type="hidden" name="bobot[alokasi_za]" value="{{ $bobot['alokasi_za'] }}">
                    <input type="hidden" name="bobot[distribusi_za]" value="{{ $bobot['distribusi_za'] }}">
                    <input type="hidden" name="bobot[alokasi_npk]" value="{{ $bobot['alokasi_npk'] }}">
                    <input type="hidden" name="bobot[distribusi_npk]" value="{{ $bobot['distribusi_npk'] }}">
                    <input type="hidden" name="bobot[komoditas]" value="{{ $bobot['komoditas'] }}">
                    <input type="hidden" name="bobot[total]" value="{{ $bobot['total'] }}">
                @elseif(isset($bobotDisplay))
                    <input type="hidden" name="bobot[luas_lahan]" value="{{ $bobotDisplay['luas_lahan'] }}">
                    <input type="hidden" name="bobot[alokasi_urea]" value="{{ $bobotDisplay['alokasi_urea'] }}">
                    <input type="hidden" name="bobot[distribusi_urea]" value="{{ $bobotDisplay['distribusi_urea'] }}">
                    <input type="hidden" name="bobot[alokasi_za]" value="{{ $bobotDisplay['alokasi_za'] }}">
                    <input type="hidden" name="bobot[distribusi_za]" value="{{ $bobotDisplay['distribusi_za'] }}">
                    <input type="hidden" name="bobot[alokasi_npk]" value="{{ $bobotDisplay['alokasi_npk'] }}">
                    <input type="hidden" name="bobot[distribusi_npk]" value="{{ $bobotDisplay['distribusi_npk'] }}">
                    <input type="hidden" name="bobot[komoditas]" value="{{ $bobotDisplay['komoditas'] }}">
                    <input type="hidden" name="bobot[total]" value="{{ $bobotDisplay['total'] }}">
                @endif

                <div class="overflow-x-auto mb-6">
                    <table class="min-w-full divide-y divide-gray-200" id="kabupatenTable">
                        <thead class="bg-cyan-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Kabupaten</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Luas Lahan (ha)
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Alokasi Urea
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Distribusi Urea
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Alokasi ZA</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Distribusi ZA
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Alokasi NPK
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Distribusi NPK
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Komoditas</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-700 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="kabupatenContainer" class="bg-white divide-y divide-gray-200">
                            @if (isset($kabupatenData) && count($kabupatenData) > 0)
                                @foreach ($kabupatenData as $index => $kab)
                                    <tr class="kabupaten-row">
                                        <td class="px-4 py-3">
                                            <input type="text" name="kabupaten[]" value="{{ $kab['nama'] }}"
                                                required
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                        </td>
                                        <td class="px-4 py-3">
                                            <input type="number" name="data[{{ $index }}][luas_lahan]"
                                                value="{{ $kab['luas_lahan'] }}" step="0.01" required
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                        </td>
                                        <td class="px-4 py-3">
                                            <input type="number" name="data[{{ $index }}][alokasi_urea]"
                                                value="{{ $kab['alokasi_urea'] }}" step="0.01" required
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                        </td>
                                        <td class="px-4 py-3">
                                            <input type="number" name="data[{{ $index }}][distribusi_urea]"
                                                value="{{ $kab['distribusi_urea'] }}" step="0.01" required
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                        </td>
                                        <td class="px-4 py-3">
                                            <input type="number" name="data[{{ $index }}][alokasi_za]"
                                                value="{{ $kab['alokasi_za'] }}" step="0.01" required
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                        </td>
                                        <td class="px-4 py-3">
                                            <input type="number" name="data[{{ $index }}][distribusi_za]"
                                                value="{{ $kab['distribusi_za'] }}" step="0.01" required
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                        </td>
                                        <td class="px-4 py-3">
                                            <input type="number" name="data[{{ $index }}][alokasi_npk]"
                                                value="{{ $kab['alokasi_npk'] }}" step="0.01" required
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                        </td>
                                        <td class="px-4 py-3">
                                            <input type="number" name="data[{{ $index }}][distribusi_npk]"
                                                value="{{ $kab['distribusi_npk'] }}" step="0.01" required
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                        </td>
                                        <td class="px-4 py-3">
                                            <select name="data[{{ $index }}][komoditas]" required
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                                <option value="Jagung"
                                                    {{ $kab['komoditas'] == 'Jagung' ? 'selected' : '' }}>
                                                    Jagung</option>
                                                <option value="Padi"
                                                    {{ $kab['komoditas'] == 'Padi' ? 'selected' : '' }}>
                                                    Padi</option>
                                                <option value="Kedelai"
                                                    {{ $kab['komoditas'] == 'Kedelai' ? 'selected' : '' }}>Kedelai</option>
                                            </select>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <button type="button"
                                                class="btnHapus bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-xs">
                                                Hapus
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>

                <button type="submit"
                    class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white py-4 rounded-xl text-lg font-bold hover:from-green-700 hover:to-green-800 transition shadow-lg">
                    Hitung Ranking TOPSIS
                </button>
            </form>
        @else
            <div class="bg-gray-50 border-l-4 border-gray-400 p-6 rounded">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-gray-800">
                            Tabel Data Kabupaten
                        </h3>
                        <div class="mt-2 text-sm text-gray-700">
                            <p>Tabel akan muncul setelah Anda menghitung bobot AHP. Silakan isi form di atas dan klik tombol
                                "Konversi ke Bobot AHP" terlebih dahulu.</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Hasil Ranking TOPSIS -->
    @if (isset($topsis))
        <div class="bg-white rounded-xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Hasil Ranking TOPSIS</h2>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-green-600 to-green-700 text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Ranking</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Kabupaten</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Nilai Preferensi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($topsis as $item)
                            <tr
                                class="{{ $item['ranking'] == 1 ? 'bg-yellow-50' : ($item['ranking'] <= 3 ? 'bg-green-50' : '') }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="px-4 py-2 inline-flex text-lg leading-5 font-bold rounded-full 
                            {{ $item['ranking'] == 1
                                ? 'bg-yellow-200 text-yellow-800'
                                : ($item['ranking'] == 2
                                    ? 'bg-gray-200 text-gray-800'
                                    : ($item['ranking'] == 3
                                        ? 'bg-orange-200 text-orange-800'
                                        : 'bg-gray-100 text-gray-600')) }}">
                                        {{ $item['ranking'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                    @if ($item['ranking'] == 1)
                                        <span class="text-2xl mr-2">🏆</span>
                                    @elseif($item['ranking'] == 2)
                                        <span class="text-2xl mr-2">🥈</span>
                                    @elseif($item['ranking'] == 3)
                                        <span class="text-2xl mr-2">🥉</span>
                                    @endif
                                    {{ $item['nama'] }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-lg font-bold text-gray-900">
                                    {{ $item['nilai_preferensi'] }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                <p class="text-blue-800 text-sm">
                    <strong>Catatan:</strong> Ini adalah hasil simulasi dan tidak disimpan ke database. Gunakan menu "AHP &
                    TOPSIS" untuk menyimpan hasil perhitungan.
                </p>
            </div>
        </div>
    @endif

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                console.log('=== DOM LOADED - DEBUGGING START ===');
                console.log('DOM loaded, initializing functions...');

                // Debug: Cek apakah ada bobot
                console.log('Checking for bobot variables...');
                console.log('bobot exists:', {{ isset($bobot) ? 'true' : 'false' }});
                console.log('bobotDisplay exists:', {{ isset($bobotDisplay) ? 'true' : 'false' }});

                // Inisialisasi index berdasarkan jumlah row yang ada
                let kabupatenIndex = document.querySelectorAll('.kabupaten-row').length;
                console.log('Initial kabupatenIndex:', kabupatenIndex);

                // Debug: Cek elemen-elemen penting
                console.log('Checking DOM elements...');
                const btnTambah = document.getElementById('btnTambahKabupaten');
                const tbody = document.getElementById('kabupatenContainer');
                const table = document.getElementById('kabupatenTable');

                console.log('btnTambah found:', !!btnTambah);
                console.log('tbody found:', !!tbody);
                console.log('table found:', !!table);

                if (btnTambah) {
                    console.log('btnTambah disabled:', btnTambah.disabled);
                    console.log('btnTambah classes:', btnTambah.className);
                }

                // Tombol Tambah Kabupaten
                if (btnTambah) {
                    btnTambah.addEventListener('click', function(e) {
                        e.preventDefault();
                        console.log('=== TOMBOL TAMBAH DIKLIK ===');
                        console.log('Tombol tambah diklik!');
                        console.log('btnTambah.disabled:', btnTambah.disabled);

                        // Cek apakah tombol disabled
                        if (btnTambah.disabled) {
                            console.log('Tombol disabled - bobot belum dihitung');
                            alert('Silakan hitung bobot AHP terlebih dahulu sebelum menambah kabupaten!');
                            return;
                        }

                        console.log('Tombol tidak disabled, memanggil tambahKabupaten()...');
                        tambahKabupaten();
                    });
                    console.log('Tombol tambah ditemukan dan diinisialisasi');
                } else {
                    console.error('Tombol tambah tidak ditemukan!');
                }

                // Event delegation untuk tombol hapus
                document.addEventListener('click', function(e) {
                    if (e.target && e.target.classList.contains('btnHapus')) {
                        e.preventDefault();
                        hapusRow(e.target);
                    }
                });

                function tambahKabupaten() {
                    console.log('=== FUNGSI TAMBAH KABUPATEN DIPANGGIL ===');
                    console.log('Menambah kabupaten baru, index:', kabupatenIndex);

                    const tbody = document.getElementById('kabupatenContainer');
                    console.log('Mencari tbody dengan ID kabupatenContainer...');
                    console.log('tbody found:', !!tbody);

                    if (!tbody) {
                        console.error('kabupatenContainer not found');
                        console.error('Available elements with similar names:');
                        console.log('Elements with kabupaten in ID:', document.querySelectorAll('[id*="kabupaten"]'));
                        console.log('Elements with kabupaten in class:', document.querySelectorAll(
                            '[class*="kabupaten"]'));
                        return;
                    }

                    console.log('kabupatenContainer ditemukan:', tbody);
                    console.log('tbody children count:', tbody.children.length);

                    const newRow = document.createElement('tr');
                    newRow.className = 'kabupaten-row';

                    // Generate nama kabupaten otomatis berdasarkan jumlah row yang ada
                    const currentRowCount = tbody.querySelectorAll('.kabupaten-row').length;
                    const kabupatenName = `Kabupaten ${String.fromCharCode(65 + currentRowCount)}`;

                    console.log('Jumlah row saat ini:', currentRowCount);
                    console.log('Nama kabupaten baru:', kabupatenName);
                    console.log('kabupatenIndex yang akan digunakan:', kabupatenIndex);

                    newRow.innerHTML = `
            <td class="px-4 py-3">
                <input type="text" name="kabupaten[]" value="${kabupatenName}" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </td>
            <td class="px-4 py-3">
                <input type="number" name="data[${kabupatenIndex}][luas_lahan]" value="1000" step="0.01" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </td>
            <td class="px-4 py-3">
                <input type="number" name="data[${kabupatenIndex}][alokasi_urea]" value="1000" step="0.01" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </td>
            <td class="px-4 py-3">
                <input type="number" name="data[${kabupatenIndex}][distribusi_urea]" value="900" step="0.01" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </td>
            <td class="px-4 py-3">
                <input type="number" name="data[${kabupatenIndex}][alokasi_za]" value="500" step="0.01" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </td>
            <td class="px-4 py-3">
                <input type="number" name="data[${kabupatenIndex}][distribusi_za]" value="450" step="0.01" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </td>
            <td class="px-4 py-3">
                <input type="number" name="data[${kabupatenIndex}][alokasi_npk]" value="700" step="0.01" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </td>
            <td class="px-4 py-3">
                <input type="number" name="data[${kabupatenIndex}][distribusi_npk]" value="680" step="0.01" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </td>
            <td class="px-4 py-3">
                <select name="data[${kabupatenIndex}][komoditas]" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    <option value="Padi">Padi</option>
                    <option value="Jagung">Jagung</option>
                    <option value="Kedelai">Kedelai</option>
                </select>
            </td>
            <td class="px-4 py-3 text-center">
                <button type="button" class="btnHapus bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-xs">
                    Hapus
                </button>
            </td>
        `;

                    console.log('Row baru dibuat, menambahkan ke tbody...');
                    console.log('newRow element:', newRow);
                    console.log('newRow innerHTML length:', newRow.innerHTML.length);

                    try {
                        tbody.appendChild(newRow);
                        console.log('Row berhasil ditambahkan ke tbody');
                    } catch (error) {
                        console.error('Error saat menambahkan row:', error);
                        return;
                    }

                    kabupatenIndex++;

                    console.log('Kabupaten berhasil ditambah. Total sekarang:', kabupatenIndex);
                    console.log('Jumlah row setelah penambahan:', tbody.querySelectorAll('.kabupaten-row').length);
                    console.log('tbody children count setelah penambahan:', tbody.children.length);

                    // Scroll ke row baru
                    try {
                        newRow.scrollIntoView({
                            behavior: 'smooth',
                            block: 'nearest'
                        });
                        console.log('Scroll ke row baru berhasil');
                    } catch (error) {
                        console.error('Error saat scroll:', error);
                    }

                    console.log('=== FUNGSI TAMBAH KABUPATEN SELESAI ===');
                }

                function hapusRow(button) {
                    console.log('Menghapus row');

                    const row = button.closest('tr');
                    const tbody = document.getElementById('kabupatenContainer');

                    if (!tbody || !row) {
                        console.error('Element not found');
                        return;
                    }

                    // Hitung jumlah row saat ini
                    const currentRows = tbody.querySelectorAll('.kabupaten-row').length;

                    // Pastikan minimal ada 1 row
                    if (currentRows > 1) {
                        // Konfirmasi penghapusan
                        const kabupatenName = row.querySelector('input[name="kabupaten[]"]').value;
                        if (confirm(`Apakah Anda yakin ingin menghapus ${kabupatenName}?`)) {
                            row.remove();
                            console.log('Row berhasil dihapus. Sisa:', currentRows - 1);

                            // Update index untuk konsistensi
                            updateRowIndexes();

                            // Update nama kabupaten yang tersisa
                            updateKabupatenNames();
                        }
                    } else {
                        alert('Minimal harus ada 1 kabupaten!');
                    }
                }

                // Function untuk update index setelah penghapusan
                function updateRowIndexes() {
                    const rows = document.querySelectorAll('.kabupaten-row');
                    rows.forEach((row, index) => {
                        const inputs = row.querySelectorAll('input, select');
                        inputs.forEach(input => {
                            const name = input.getAttribute('name');
                            if (name && name.includes('data[')) {
                                // Update index dalam name attribute
                                const newName = name.replace(/data\[\d+\]/, `data[${index}]`);
                                input.setAttribute('name', newName);
                            }
                        });
                    });
                    console.log('Indexes updated');
                }

                // Function untuk update nama kabupaten setelah penghapusan
                function updateKabupatenNames() {
                    const rows = document.querySelectorAll('.kabupaten-row');
                    rows.forEach((row, index) => {
                        const kabupatenInput = row.querySelector('input[name="kabupaten[]"]');
                        if (kabupatenInput) {
                            const newName = `Kabupaten ${String.fromCharCode(65 + index)}`;
                            kabupatenInput.value = newName;
                        }
                    });
                    console.log('Kabupaten names updated');
                }

                // Test function untuk debugging
                window.testTambahKabupaten = function() {
                    console.log('=== TEST FUNCTION CALLED ===');
                    console.log('btnTambah exists:', !!btnTambah);
                    console.log('btnTambah disabled:', btnTambah ? btnTambah.disabled : 'N/A');
                    console.log('Calling tambahKabupaten directly...');
                    tambahKabupaten();
                };

                console.log('All functions initialized successfully');
                console.log('Test function available: window.testTambahKabupaten()');
            });
        </script>
    @endpush
@endsection