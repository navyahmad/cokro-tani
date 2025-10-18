@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<section class="relative h-screen flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 z-0">
         <img src="{{ asset('storage/home/bghijau.jpg') }}" 
         alt="Agriculture" 
         class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-green-900/80 to-green-600/60"></div>
    </div>
    
    <div class="relative z-10 text-center text-white px-4 max-w-4xl mx-auto">
        <h1 class="text-5xl md:text-6xl font-bold mb-6 animate-fade-in">
            CokroTani
        </h1>
        <p class="text-xl md:text-2xl mb-8 text-green-50">
            Sistem Monitoring & Keputusan Distribusi Pupuk Jawa Timur
        </p>
        <p class="text-lg mb-10 text-green-100 max-w-2xl mx-auto">
            Platform kolaboratif antara Dinas Pertanian Provinsi dan Kabupaten/Kota 
            untuk memantau distribusi pupuk dan mendata hasil panen komoditas pangan utama.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('peta.index') }}" 
               class="bg-green-600 text-white px-8 py-4 rounded-xl font-semibold text-lg hover:bg-green-700 transition border-2 border-white shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                Lihat Peta GIS
            </a>
        </div>
    </div>
</section>

<!-- Tentang Sistem Section -->
<section class="py-20 bg-gradient-to-b from-white to-green-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Tentang CokroTani</h2>
            <div class="w-24 h-1 bg-green-600 mx-auto"></div>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Apa itu CokroTani?</h3>
                <p class="text-gray-700 mb-4 leading-relaxed text-lg">
                    CokroTani adalah sistem informasi terintegrasi yang dirancang khusus untuk mendukung 
                    <strong>ketahanan pangan di Provinsi Jawa Timur</strong> melalui pengelolaan distribusi pupuk yang lebih optimal dan berbasis data.
                </p>
                <p class="text-gray-700 mb-4 leading-relaxed text-lg">
                    Sistem ini memfasilitasi <strong>kolaborasi antara Dinas Pertanian Provinsi Jawa Timur 
                    dengan 38 Dinas Pertanian Kabupaten/Kota</strong> dalam memantau, mengevaluasi, dan 
                    mengambil keputusan strategis terkait alokasi pupuk bersubsidi (Urea dan NPK).
                </p>
                <p class="text-gray-700 leading-relaxed text-lg">
                    Dengan mengintegrasikan data hasil panen komoditas pangan utama (padi, jagung, kedelai), 
                    luas lahan pertanian, dan kebutuhan pupuk, CokroTani membantu memastikan bahwa 
                    <strong>distribusi pupuk tepat sasaran, tepat waktu, dan tepat jumlah</strong>.
                </p>
            </div>
            
            <div class="bg-white p-8 rounded-2xl shadow-xl border-4 border-green-100">
                <h4 class="text-xl font-bold text-green-700 mb-6">Tujuan Utama Sistem</h4>
                <ul class="space-y-4">
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-600 mr-3 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-gray-700"><strong>Mengoptimalkan distribusi pupuk bersubsidi</strong> ke wilayah-wilayah yang benar-benar membutuhkan</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-600 mr-3 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-gray-700"><strong>Memonitoring hasil panen</strong> komoditas pangan utama di seluruh Jawa Timur secara real-time</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-600 mr-3 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-gray-700"><strong>Menyediakan sistem pendukung keputusan</strong> berbasis metode AHP & TOPSIS untuk prioritas distribusi</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-600 mr-3 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-gray-700"><strong>Meningkatkan transparansi dan akuntabilitas</strong> dalam pengelolaan pupuk bersubsidi</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Cara Kerja Sistem Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Bagaimana Sistem Bekerja?</h2>
            <p class="text-xl text-gray-600">Alur Supply Chain pendistribusian pupuk subsidi yang terintegrasi dan terukur</p>
        </div>
        
        <div class="relative">
            <!-- Timeline Line -->
            <div class="hidden md:block absolute left-1/2 transform -translate-x-1/2 h-full w-1 bg-green-200"></div>
            
            <!-- Step 1 -->
            <div class="mb-12 flex flex-col md:flex-row items-center">
                <div class="flex-1 md:text-right md:pr-12">
                    <div class="bg-gradient-to-br from-green-50 to-white p-6 rounded-xl shadow-lg border-l-4 border-green-600">
                        <h3 class="text-xl font-bold text-gray-900 mb-3">1. Alokasi Pupuk dari Provinsi</h3>
                        <p class="text-gray-700">
                            <strong>Admin Pemerintah Provinsi Jawa Timur</strong> menginputkan data alokasi pupuk subsidi 
                            (Urea dan NPK) yang akan didistribusikan ke seluruh 38 Kabupaten/Kota di Jawa Timur 
                            untuk periode tahun berjalan. Data ini menjadi dasar supply chain pupuk subsidi.
                        </p>
                    </div>
                </div>
                <div class="my-4 md:my-0">
                    <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-lg relative z-10">
                        1
                    </div>
                </div>
                <div class="flex-1 md:pl-12"></div>
            </div>
            
            <!-- Step 2 -->
            <div class="mb-12 flex flex-col md:flex-row-reverse items-center">
                <div class="flex-1 md:text-left md:pl-12">
                    <div class="bg-gradient-to-br from-green-50 to-white p-6 rounded-xl shadow-lg border-r-4 border-green-600">
                        <h3 class="text-xl font-bold text-gray-900 mb-3">2. Pencatatan Penggunaan Pupuk</h3>
                        <p class="text-gray-700">
                            <strong>Admin Pemerintah Kabupaten/Kota</strong> masing-masing menginputkan data total 
                            penggunaan pupuk Urea dan NPK yang telah terpakai di wilayahnya pada tahun tersebut. 
                            Hal ini memastikan transparansi dan akuntabilitas distribusi pupuk subsidi hingga tingkat lokal.
                        </p>
                    </div>
                </div>
                <div class="my-4 md:my-0">
                    <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-lg relative z-10">
                        2
                    </div>
                </div>
                <div class="flex-1 md:pr-12"></div>
            </div>
            
            <!-- Step 3 -->
            <div class="mb-12 flex flex-col md:flex-row items-center">
                <div class="flex-1 md:text-right md:pr-12">
                    <div class="bg-gradient-to-br from-green-50 to-white p-6 rounded-xl shadow-lg border-l-4 border-green-600">
                        <h3 class="text-xl font-bold text-gray-900 mb-3">3. Pendataan Hasil Panen & Luas Lahan</h3>
                        <p class="text-gray-700">
                            Setiap Admin Kabupaten/Kota juga menginputkan <strong>data hasil panen komoditas utama</strong> 
                            (padi, jagung, kedelai) serta <strong>luas lahan pertanian</strong> di wilayahnya masing-masing. 
                            Data ini penting untuk menganalisis produktivitas dan efektivitas penggunaan pupuk per wilayah.
                        </p>
                    </div>
                </div>
                <div class="my-4 md:my-0">
                    <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-lg relative z-10">
                        3
                    </div>
                </div>
                <div class="flex-1 md:pl-12"></div>
            </div>
            
            <!-- Step 4 -->
            <div class="mb-12 flex flex-col md:flex-row-reverse items-center">
                <div class="flex-1 md:text-left md:pl-12">
                    <div class="bg-gradient-to-br from-green-50 to-white p-6 rounded-xl shadow-lg border-r-4 border-green-600">
                        <h3 class="text-xl font-bold text-gray-900 mb-3">4. Visualisasi Peta GIS & Analisis Data</h3>
                        <p class="text-gray-700">
                            Sistem menampilkan <strong>peta GIS interaktif</strong> yang memvisualisasikan wilayah 
                            penghasil panen terbanyak berdasarkan komoditas (padi, jagung, kedelai) per tahun. 
                            Pengguna dapat melihat distribusi spasial produktivitas pertanian dan tren hasil panen 
                            untuk mendukung perencanaan strategis.
                        </p>
                    </div>
                </div>
                <div class="my-4 md:my-0">
                    <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-lg relative z-10">
                        4
                    </div>
                </div>
                <div class="flex-1 md:pr-12"></div>
            </div>
            
            <!-- Step 5 -->
            <div class="mb-12 flex flex-col md:flex-row items-center">
                <div class="flex-1 md:text-right md:pr-12">
                    <div class="bg-gradient-to-br from-green-50 to-white p-6 rounded-xl shadow-lg border-l-4 border-green-600">
                        <h3 class="text-xl font-bold text-gray-900 mb-3">5. Analisis SPK (AHP & TOPSIS)</h3>
                        <p class="text-gray-700">
                            <strong>Fitur khusus Admin Provinsi:</strong> Sistem menggunakan metode Analytical Hierarchy 
                            Process (AHP) dan TOPSIS untuk melakukan perhitungan dan ranking wilayah penghasil komoditas 
                            tertinggi. Hasil analisis ini menentukan <strong>wilayah prioritas yang berhak mendapat 
                            perhatian khusus dan alokasi pupuk tambahan</strong> berdasarkan komoditas tertentu secara objektif.
                        </p>
                    </div>
                </div>
                <div class="my-4 md:my-0">
                    <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-lg relative z-10">
                        5
                    </div>
                </div>
                <div class="flex-1 md:pl-12"></div>
            </div>
            
            <!-- Step 6 -->
            <div class="flex flex-col md:flex-row-reverse items-center">
                <div class="flex-1 md:text-left md:pl-12">
                    <div class="bg-gradient-to-br from-green-50 to-white p-6 rounded-xl shadow-lg border-r-4 border-green-600">
                        <h3 class="text-xl font-bold text-gray-900 mb-3">6. Informasi & Edukasi Pertanian</h3>
                        <p class="text-gray-700">
                            Sistem menyediakan <strong>fitur blog dan artikel</strong> yang berisi berita-berita terkini 
                            seputar dunia pertanian, teknologi pupuk, kebijakan subsidi, dan best practices dalam 
                            pengelolaan lahan. Fitur ini mendukung edukasi dan penyebaran informasi kepada stakeholder pertanian.
                        </p>
                    </div>
                </div>
                <div class="my-4 md:my-0">
                    <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-lg relative z-10">
                        6
                    </div>
                </div>
                <div class="flex-1 md:pr-12"></div>
            </div>
        </div>
        
        <!-- Supply Chain Diagram -->
        <div class="mt-16 bg-gradient-to-r from-green-600 to-green-700 rounded-2xl p-8 text-white">
            <h3 class="text-2xl font-bold text-center mb-8">Alur Supply Chain Pupuk Subsidi</h3>
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex-1 text-center">
                    <div class="bg-white/20 backdrop-blur-sm rounded-xl p-6">
                        <div class="text-4xl mb-2">🏛️</div>
                        <h4 class="font-bold mb-2">Pemerintah Provinsi</h4>
                        <p class="text-sm text-green-100">Input Alokasi Pupuk Urea & NPK</p>
                    </div>
                </div>
                <div class="text-3xl">→</div>
                <div class="flex-1 text-center">
                    <div class="bg-white/20 backdrop-blur-sm rounded-xl p-6">
                        <div class="text-4xl mb-2">🏢</div>
                        <h4 class="font-bold mb-2">Kabupaten/Kota</h4>
                        <p class="text-sm text-green-100">Catat Penggunaan & Data Hasil Panen</p>
                    </div>
                </div>
                <div class="text-3xl">→</div>
                <div class="flex-1 text-center">
                    <div class="bg-white/20 backdrop-blur-sm rounded-xl p-6">
                        <div class="text-4xl mb-2">📊</div>
                        <h4 class="font-bold mb-2">Analisis & Evaluasi</h4>
                        <p class="text-sm text-green-100">SPK untuk Distribusi Optimal</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-gradient-to-b from-green-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Fitur Utama</h2>
            <p class="text-xl text-gray-600">Fungsi inti dalam mendukung rantai pasok pertanian yang berkelanjutan</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Distribusi Pupuk -->
            <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-2 border-t-4 border-green-600">
                <div class="bg-green-600 w-16 h-16 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Monitoring Distribusi Pupuk</h3>
                <p class="text-gray-600 mb-4">
                    Pantau alokasi dan realisasi distribusi pupuk Urea dan NPK dari tingkat provinsi hingga kabupaten/kota secara real-time.
                </p>
                <ul class="text-sm text-gray-600 space-y-2">
                    <li class="flex items-center">
                        <span class="w-2 h-2 bg-green-600 rounded-full mr-2"></span>
                        Tracking stok pupuk per wilayah
                    </li>
                    <li class="flex items-center">
                        <span class="w-2 h-2 bg-green-600 rounded-full mr-2"></span>
                        Riwayat distribusi bulanan & tahunan
                    </li>
                    <li class="flex items-center">
                        <span class="w-2 h-2 bg-green-600 rounded-full mr-2"></span>
                        Laporan penggunaan pupuk
                    </li>
                </ul>
            </div>

            <!-- Peta GIS -->
            <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-2 border-t-4 border-green-600">
                <div class="bg-green-600 w-16 h-16 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Peta GIS Komoditas</h3>
                <p class="text-gray-600 mb-4">
                    Visualisasi spasial hasil panen padi, jagung, dan kedelai di seluruh Jawa Timur dengan peta interaktif berbasis GIS.
                </p>
                <ul class="text-sm text-gray-600 space-y-2">
                    <li class="flex items-center">
                        <span class="w-2 h-2 bg-green-600 rounded-full mr-2"></span>
                        Peta produksi per kabupaten/kota
                    </li>
                    <li class="flex items-center">
                        <span class="w-2 h-2 bg-green-600 rounded-full mr-2"></span>
                        Grafik tren produksi tahunan
                    </li>
                    <li class="flex items-center">
                        <span class="w-2 h-2 bg-green-600 rounded-full mr-2"></span>
                        Analisis zona produktivitas
                    </li>
                </ul>
            </div>

            <!-- AHP & TOPSIS -->
            <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-2 border-t-4 border-green-600">
                <div class="bg-green-600 w-16 h-16 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">SPK AHP & TOPSIS</h3>
                <p class="text-gray-600 mb-4">
                    Sistem Pendukung Keputusan menggunakan metode ilmiah untuk menentukan prioritas distribusi pupuk secara objektif.
                </p>
                <ul class="text-sm text-gray-600 space-y-2">
                    <li class="flex items-center">
                        <span class="w-2 h-2 bg-green-600 rounded-full mr-2"></span>
                        Analisis multi-kriteria terstruktur
                    </li>
                    <li class="flex items-center">
                        <span class="w-2 h-2 bg-green-600 rounded-full mr-2"></span>
                        Ranking wilayah prioritas
                    </li>
                    <li class="flex items-center">
                        <span class="w-2 h-2 bg-green-600 rounded-full mr-2"></span>
                        Rekomendasi alokasi optimal
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Manfaat Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Manfaat CokroTani</h2>
            <p class="text-xl text-gray-600">Dampak positif bagi ekosistem pertanian Jawa Timur</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="bg-green-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h4 class="font-bold text-lg mb-2">Distribusi Tepat Sasaran</h4>
                <p class="text-gray-600 text-sm">Pupuk sampai ke daerah yang benar-benar membutuhkan</p>
            </div>
            
            <div class="text-center">
                <div class="bg-green-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <h4 class="font-bold text-lg mb-2">Peningkatan Produktivitas</h4>
                <p class="text-gray-600 text-sm">Mendukung peningkatan hasil panen komoditas pangan</p>
            </div>
            
            <div class="text-center">
                <div class="bg-green-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h4 class="font-bold text-lg mb-2">Efisiensi Anggaran</h4>
                <p class="text-gray-600 text-sm">Optimalisasi penggunaan subsidi pupuk</p>
            </div>
            
            <div class="text-center">
                <div class="bg-green-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                    </svg>
                </div>
                <h4 class="font-bold text-lg mb-2">Transparansi & Akuntabilitas</h4>
                <p class="text-gray-600 text-sm">Data terverifikasi dan dapat dipertanggungjawabkan</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-20 bg-gradient-to-r from-green-700 to-green-600">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-white mb-4">Cakupan Sistem</h2>
            <p class="text-xl text-green-100">Data terintegrasi dari seluruh Jawa Timur</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center text-white">
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-8">
                <div class="text-5xl font-bold mb-2">38</div>
                <div class="text-green-100 text-lg">Kabupaten/Kota Terintegrasi</div>
                <p class="text-sm text-green-200 mt-2">Mencakup seluruh wilayah Jawa Timur</p>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-8">
                <div class="text-5xl font-bold mb-2">3</div>
                <div class="text-green-100 text-lg">Komoditas Utama</div>
                <p class="text-sm text-green-200 mt-2">Padi, Jagung, dan Kedelai</p>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-8">
                <div class="text-5xl font-bold mb-2">100%</div>
                <div class="text-green-100 text-lg">Data Terverifikasi</div>
                <p class="text-sm text-green-200 mt-2">Oleh Dinas Pertanian berwenang</p>
            </div>
        </div>
    </div>
</section>

@endsection
