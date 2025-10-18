<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - CokroTani</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('storage/home/logohijauu.png') }}">
     <link rel="icon" type="image/png" href="{{ asset('storage/home/logohijauu.png') }}">


    <style>
        /* Background dengan gambar yang sama seperti home dan login - lebih natural */
        .bg-agriculture {
            background: linear-gradient(135deg, rgba(22, 101, 52, 0.85) 0%, rgba(21, 128, 61, 0.85) 100%),
                        url('{{ asset("storage/home/bghijau.jpg") }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(8px);
            box-shadow: 0 8px 32px 0 rgba(22, 101, 52, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .input-focus:focus {
            border-color: #16a34a;
            ring-color: #16a34a;
            outline: none;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.15);
        }
        .btn-primary {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #15803d 0%, #166534 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(22, 163, 74, 0.4);
        }
        .leaf-icon {
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        /* Tambahan untuk memperkuat kontras teks */
        .text-green-100 {
            color: rgba(255, 255, 255, 0.9);
        }
    </style>
</head>
<body class="bg-agriculture min-h-screen flex items-center justify-center p-4">
    
    <div class="w-full" style="max-width: 450px;">
        <!-- Logo & Brand -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white rounded-2xl shadow-lg mb-4 leaf-icon">
                <img class="rounded-2xl w-16 h-16 object-contain" src="{{ asset('storage/home/logohijau.png') }}" alt="CakraTani Logo">
            </div>
            <h1 class="text-4xl font-bold text-white mb-2 drop-shadow-lg">CokroTani</h1>
            <p class="text-green-100 font-medium drop-shadow">Sistem Monitoring & Keputusan Distribusi Pupuk Jawa Timur</p>
        </div>

        <!-- Register Card -->
        <div class="glass-effect rounded-2xl p-8 shadow-xl">
            <h2 class="text-2xl font-bold text-gray-800 mb-2 text-center">Buat Akun Baru</h2>
            <p class="text-gray-600 text-center mb-6">Daftar untuk mulai menggunakan layanan kami</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="mb-4">
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-user text-green-600 mr-2"></i>Nama Lengkap
                    </label>
                    <input 
                        id="name" 
                        type="text" 
                        name="name" 
                        value="{{ old('name') }}" 
                        required 
                        autofocus 
                        autocomplete="name"
                        class="input-focus w-full px-4 py-3 border-2 border-gray-300 rounded-lg transition-all duration-300"
                        placeholder="Masukkan nama lengkap"
                    />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- Email Address -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-envelope text-green-600 mr-2"></i>Email
                    </label>
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autocomplete="username"
                        class="input-focus w-full px-4 py-3 border-2 border-gray-300 rounded-lg transition-all duration-300"
                        placeholder="nama@email.com"
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Wilayah Dropdown -->
                <div class="mb-4">
                    <label for="wilayah_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-map-marker-alt text-green-600 mr-2"></i>Wilayah (Kabupaten / Kota)
                    </label>
                    <select id="wilayah_id" name="wilayah_id" required
                        class="input-focus w-full px-4 py-3 border-2 border-gray-300 rounded-lg transition-all duration-300 bg-white">
                        <option value="">-- Pilih Wilayah --</option>
                        @foreach($wilayah as $w)
                            <option value="{{ $w->id }}" {{ old('wilayah_id') == $w->id ? 'selected' : '' }}>
                                {{ $w->nama_kabupaten }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('wilayah_id')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-lock text-green-600 mr-2"></i>Password
                    </label>
                    <input 
                        id="password" 
                        type="password" 
                        name="password" 
                        required 
                        autocomplete="new-password"
                        class="input-focus w-full px-4 py-3 border-2 border-gray-300 rounded-lg transition-all duration-300"
                        placeholder="Masukkan password"
                    />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirm Password -->
                <div class="mb-6">
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-lock text-green-600 mr-2"></i>Konfirmasi Password
                    </label>
                    <input 
                        id="password_confirmation" 
                        type="password" 
                        name="password_confirmation" 
                        required 
                        autocomplete="new-password"
                        class="input-focus w-full px-4 py-3 border-2 border-gray-300 rounded-lg transition-all duration-300"
                        placeholder="Ulangi password Anda"
                    />
                </div>

                <!-- Register Button -->
                <button 
                    type="submit" 
                    class="btn-primary w-full py-3 px-4 text-white font-semibold rounded-lg shadow-lg"
                >
                    <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                </button>

                <!-- Login Link -->
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="text-green-600 hover:text-green-700 font-semibold transition-colors">
                            Masuk di sini
                        </a>
                    </p>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <div class="text-center mt-6 text-white text-sm drop-shadow">
            <p>&copy; 2025 CokroTani. Semua hak dilindungi.</p>
        </div>
    </div>

</body>
</html>