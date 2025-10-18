<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CakraTani</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     <link rel="icon" type="image/png" href="{{ asset('storage/home/logohijauu.png') }}">

    <style>
        /* Background dengan gambar yang sama seperti home - lebih natural */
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
    
    <div class="w-full" style="max-width: 400px;">
        <!-- Logo & Brand -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white rounded-2xl shadow-lg mb-4 leaf-icon">
                <img class="rounded-2xl w-16 h-16 object-contain" src="{{ asset('storage/home/logohijau.png') }}" alt="CakraTani Logo">
            </div>
            <h1 class="text-4xl font-bold text-white mb-2 drop-shadow-lg">CakraTani</h1>
            <p class="text-green-100 font-medium drop-shadow">Sistem Monitoring & Keputusan Distribusi Pupuk Jawa Timur</p>
        </div>

        <!-- Login Card -->
        <div class="glass-effect rounded-2xl p-8 shadow-xl">
            <h2 class="text-2xl font-bold text-gray-800 mb-2 text-center">Selamat Datang</h2>
            <p class="text-gray-600 text-center mb-6">Silakan login ke akun Anda</p>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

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
                        autofocus 
                        autocomplete="username"
                        class="input-focus w-full px-4 py-3 border-2 border-gray-300 rounded-lg transition-all duration-300"
                        placeholder="nama@email.com"
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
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
                        autocomplete="current-password"
                        class="input-focus w-full px-4 py-3 border-2 border-gray-300 rounded-lg transition-all duration-300"
                        placeholder="Masukkan password Anda"
                    />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between mb-6">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <!-- Opsional: Tambahkan checkbox "Ingat Saya" jika diperlukan -->
                    </label>
                </div>

                <!-- Login Button -->
                <button 
                    type="submit" 
                    class="btn-primary w-full py-3 px-4 text-white font-semibold rounded-lg shadow-lg"
                >
                    <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                </button>

                <!-- Register Link -->
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">
                        Belum punya akun? 
                        <a href="{{ route('register') }}" class="text-green-600 hover:text-green-700 font-semibold transition-colors">
                            Daftar sekarang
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

    @if (session('error'))
    <script>
        const message = "{{ session('error') }}";

        // CASE 1: Akun belum diverifikasi
        if (message === "UNVERIFIED") {
            Swal.fire({
                title: 'Akun Belum Terverifikasi 🌿',
                text: 'Akun Anda belum diverifikasi oleh admin pemerintah provinsi.',
                icon: 'warning',
                confirmButtonText: 'Mengerti',
                confirmButtonColor: '#16a34a',
                background: '#ffffff',
                color: '#166534',
                allowOutsideClick: true,
                allowEscapeKey: true,
                showClass: { popup: 'animate__animated animate__fadeInDown' },
                hideClass: { popup: 'animate__animated animate__fadeOutUp' }
            });

        // CASE 2: Gagal login biasa (kurang dari 3 kali)
        } else if (message.startsWith("FAILED")) {
            const attempts = parseInt(message.split(':')[1]);
            Swal.fire({
                title: 'Login Gagal ⚠️',
                text: `Percobaan login ke-${attempts}. Periksa kembali username atau password Anda.`,
                icon: 'warning',
                confirmButtonText: 'Mengerti',
                confirmButtonColor: '#16a34a',
                background: '#ffffff',
                color: '#166534',
                showClass: { popup: 'animate__animated animate__fadeInDown' },
                hideClass: { popup: 'animate__animated animate__fadeOutUp' }
            });

        // CASE 3: Sudah gagal 3 kali atau lebih (LOCKDOWN)
        } else if (message.startsWith("LOCKDOWN")) {
            let seconds = parseInt(message.split(':')[1]);
            let timerInterval;

            Swal.fire({
                title: 'Terlalu Banyak Percobaan ⚠️',
                html: `Tunggu <b>${seconds}</b> detik sebelum mencoba login lagi.`,
                icon: 'warning',
                background: '#ffffff',
                color: '#166534',
                showConfirmButton: false, // 🚫 TANPA tombol
                allowOutsideClick: false, // 🚫 Gak bisa klik di luar
                allowEscapeKey: false,    // 🚫 Gak bisa tekan ESC
                didOpen: () => {
                    const b = Swal.getHtmlContainer().querySelector('b');
                    timerInterval = setInterval(() => {
                        seconds--;
                        b.textContent = seconds;
                        if (seconds <= 0) {
                            clearInterval(timerInterval);
                            Swal.close(); // otomatis hilang setelah selesai
                        }
                    }, 1000);
                },
                willClose: () => {
                    clearInterval(timerInterval);
                }
            });
        }
    </script>
    @endif
</body>
</html>