@extends('layouts.app')

@section('title', 'Peta GIS')

@push('styles')
<style>
    #map {
        height: 600px;
        border-radius: 1rem;
        z-index: 1; /* ⬅️ Ini penting */
    }

    /* Pastikan navbar selalu di atas */
    nav {
        position: relative;
        z-index: 1000; /* ⬅️ Lebih tinggi dari map */
    }

    /* Jika navbar fixed, tambahkan margin pada section pertama */
    body {
        scroll-behavior: smooth;
    }

    header.navbar-fixed, 
    nav.navbar-fixed {
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 1000;
    }

    /* Jaga agar konten tidak tertutup navbar fixed */
    main, section:first-of-type {
        /* margin-top: 80px; sesuaikan tinggi navbar kamu */
    }
</style>
@endpush

@section('content')
<!-- Header -->
<section class="relative bg-gradient-to-r from-green-700 to-green-600 py-20 overflow-hidden">
    <!-- Background gambar dengan overlay -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('storage/home/bghijau.jpg') }}" 
             alt="Agriculture" 
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-green-900/80 to-green-600/60"></div>
    </div>
    
    <!-- Konten yang sudah ada - TIDAK BERUBAH -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h1 class="text-5xl font-bold text-white mb-4">Peta GIS Jawa Timur</h1>
        <p class="text-xl text-green-50">Visualisasi wilayah unggulan komoditas pertanian</p>
    </div>
</section>

<!-- Map Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">


        <!-- Search Form -->
        <div class="bg-white p-6 rounded-2xl shadow-lg mb-8">
            <div class="flex flex-col md:flex-row gap-4">
                
                <!-- Pilih Komoditas -->
                <div class="flex-1">
                    <label for="komoditas-search" class="block text-gray-700 font-semibold mb-2">Cari Komoditas</label>
                    <select id="komoditas-search" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <option value="">-- Pilih Komoditas --</option>
                        <option value="Padi">Padi</option>
                        <option value="Jagung">Jagung</option>
                        <option value="Kedelai">Kedelai</option>
                    </select>
                </div>

                <!-- Pilih Tahun -->
                <div class="flex-1">
                    <label for="tahun-search" class="block text-gray-700 font-semibold mb-2">Pilih Tahun</label>
                    <select id="tahun-search" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <option value="">-- Pilih Tahun --</option>
                        <option value="2023">2023</option>
                        <option value="2024">2024</option>
                        <option value="2025">2025</option>
                    </select>
                </div>

                <!-- Tombol Cari -->
                <div class="flex items-end">
                    <button 
                        onclick="searchKomoditas()" 
                        class="w-full md:w-auto bg-green-600 text-white px-8 py-3 rounded-xl hover:bg-green-700 transition font-semibold"
                    >
                        Cari
                    </button>
                </div>
            </div>
        </div>


        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Map -->
            <div class="lg:col-span-2">
                <div class="bg-white p-4 rounded-2xl shadow-lg">
                    <div id="map"></div>
                </div>
            </div>

            <!-- Chart & Info -->
            <div class="space-y-6">
                <!-- Info Card -->
                <div id="info-card" class="bg-white p-6 rounded-2xl shadow-lg hidden">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Informasi Wilayah</h3>
                    <div id="info-content"></div>
                </div>

                <!-- Chart Card -->
                <div id="chart-card" class="bg-white p-6 rounded-2xl shadow-lg hidden">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Grafik Produksi</h3>
                    <canvas id="productionChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    let map;
    let markers = [];
    let currentChart = null;

    document.addEventListener('DOMContentLoaded', function() {

        // 🟢 Jika user adalah admin_wilayah → fokus ke daerahnya
        @if(auth()->check() && auth()->user()->role === 'admin_wilayah' && auth()->user()->wilayah)
            let latitude = {{ auth()->user()->wilayah->latitude }};
            let longitude = {{ auth()->user()->wilayah->longitude }};
            let nama = "{{ auth()->user()->wilayah->nama_kabupaten }}";
            let komoditas = "{{ auth()->user()->wilayah->komoditas }}";

            map = L.map('map').setView([latitude, longitude], 11);
        @else
            // Default: tampilkan seluruh Jawa Timur
            map = L.map('map').setView([-7.5, 112.5], 10);
        @endif

        // 🗺️ Tambahkan tile layer (OpenStreetMap)
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // 🟩 Default marker Jawa Timur
        L.marker([-7.5, 112.5]).addTo(map)
            .bindPopup('<strong>Jawa Timur</strong><br>Provinsi dengan produksi pangan tinggi');

        // 🟢 Tambahkan marker wilayah jika admin_wilayah login
        @if(auth()->check() && auth()->user()->role === 'admin_wilayah' && auth()->user()->wilayah)
            L.marker([latitude, longitude]).addTo(map)
                .bindPopup(`<strong>${nama}</strong><br>Komoditas: ${komoditas}`)
                .openPopup();
        @endif
    });

    // ==============================
    // fungsi searchKomoditas()
    // ==============================
    function searchKomoditas() {
        const komoditas = document.getElementById('komoditas-search').value;
        const tahun = document.getElementById('tahun-search').value;

        if (!komoditas) { 
            alert('Silakan pilih komoditas terlebih dahulu');
            return; 
        }

        if (!tahun) { 
            alert('Silakan pilih tahun terlebih dahulu');
            return; 
        }

        markers.forEach(marker => map.removeLayer(marker));
        markers = [];

        fetch(`/peta/search?komoditas=${komoditas}&tahun=${tahun}`)
            .then(response => response.json())
            .then(data => {
                if (data.length === 0) {
                    alert('Data tidak ditemukan');
                    return;
                }

                data.forEach(wilayah => {
                    const marker = L.marker([wilayah.latitude, wilayah.longitude])
                        .addTo(map)
                        .bindPopup(`
                            <strong>${wilayah.nama_kabupaten}</strong><br>
                            Komoditas: ${wilayah.komoditas}<br>
                            Produksi: ${wilayah.produksi_ton.toLocaleString()} ton
                        `);

                    marker.on('click', function() {
                        showWilayahInfo(wilayah);
                    });

                    markers.push(marker);
                });

                if (markers.length > 0) {
                    const group = new L.featureGroup(markers);
                    map.fitBounds(group.getBounds().pad(0.1));
                }

                showChart(data);
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengambil data');
            });
    }

    // ==============================
    // fungsi showWilayahInfo()
    // ==============================
    function showWilayahInfo(wilayah) {
        const infoCard = document.getElementById('info-card');
        const infoContent = document.getElementById('info-content');

        infoContent.innerHTML = `
            <div class="space-y-4">
                <div class="pb-4 border-b border-gray-200">
                    <p class="text-sm text-gray-600 mb-1">Kabupaten/Kota</p>
                    <p class="text-xl font-bold text-gray-900">${wilayah.nama_kabupaten}</p>
                </div>
                <div class="pb-4 border-b border-gray-200">
                    <p class="text-sm text-gray-600 mb-1">Komoditas</p>
                    <p class="text-lg font-semibold text-green-600">${wilayah.komoditas}</p>
                </div>
                <div class="pb-4 border-b border-gray-200">
                    <p class="text-sm text-gray-600 mb-1">Luas Lahan</p>
                    <p class="text-lg font-semibold text-blue-600">${wilayah.luas_lahan.toLocaleString()} ha</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Total Produksi</p>
                    <p class="text-3xl font-bold text-gray-900">${wilayah.produksi_ton.toLocaleString()} <span class="text-lg text-gray-600">ton</span></p>
                </div>
            </div>
        `;
        
        infoCard.classList.remove('hidden');
    }

    // ==============================
    // fungsi showChart()
    // ==============================
    function showChart(data) {
        const chartCard = document.getElementById('chart-card');
        chartCard.classList.remove('hidden');

        if (currentChart) {
            currentChart.destroy();
        }

        const ctx = document.getElementById('productionChart').getContext('2d');

        // Data sudah diurutkan dari controller, ambil top 5
        const topData = data.slice(0, 5);

        currentChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: topData.map(d => d.nama_kabupaten),
                datasets: [{
                    label: 'Produksi (ton)',
                    data: topData.map(d => d.produksi_ton),
                    backgroundColor: [
                        'rgba(34, 197, 94, 0.8)',  
                        'rgba(34, 197, 94, 0.8)', 
                        'rgba(34, 197, 94, 0.8)', 
                        'rgba(34, 197, 94, 0.8)', 
                        'rgba(34, 197, 94, 0.8)',  
                    ],
                    borderColor: [
                        'rgba(34, 197, 94, 1)',
                        'rgba(34, 197, 94, 1)',
                        'rgba(34, 197, 94, 1)',
                        'rgba(34, 197, 94, 1)',
                        'rgba(34, 197, 94, 1)',
                    ],
                    borderWidth: 2,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { display: false },
                    title: {
                        display: true,
                        text: 'Top 5 Kabupaten/Kota',
                        font: { size: 16, weight: 'bold' },
                        color: '#374151'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        },
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString() + ' ton';
                            },
                            color: '#6B7280'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#6B7280',
                            maxRotation: 45
                        }
                    }
                }
            }
        });
    }
</script>

@endpush
@endsection