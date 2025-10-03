<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Nasi Goreng Alif</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#d97706',
                        secondary: '#b45309',
                        accent: '#fef3c7'
                    }
                }
            }
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="min-h-screen flex">
        <!-- Left Side - Branding -->
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-amber-800 to-amber-800 items-center justify-center p-12">
            <div class="text-center text-white">
                <div class="mb-8">
                    <i class="fas fa-utensils text-6xl mb-4"></i>
                    <h1 class="text-4xl font-bold mb-2">Nasi Goreng Alif</h1>
                    <p class="text-xl text-amber-100">UMKM Digital Platform</p>
                </div>
                <div class="space-y-4 text-amber-100">
                    <div class="flex items-center justify-center space-x-3">
                        <i class="fas fa-check-circle"></i>
                        <span>Menu Nasi Goreng Terlengkap</span>
                    </div>
                    <div class="flex items-center justify-center space-x-3">
                        <i class="fas fa-check-circle"></i>
                        <span>Pesan Online Mudah & Cepat</span>
                    </div>
                    <div class="flex items-center justify-center space-x-3">
                        <i class="fas fa-check-circle"></i>
                        <span>Kualitas Rasa Terjamin</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Side - Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
            <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">
                <!-- Header -->
                <div class="text-center mb-8">
                    <div class="lg:hidden mb-6">
                        <i class="fas fa-utensils text-amber-800 text-4xl mb-2"></i>
                        <h2 class="text-xl font-bold text-gray-800">Nasi Goreng Alif</h2>
                    </div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2" id="form-title">Selamat Datang</h1>
                    <p class="text-gray-600" id="form-subtitle">Masuk ke akun Anda</p>
                </div>

                <!-- Messages -->
                @if(session('success'))
                    <div class="bg-green-50 border-l-4 border-green-400 text-green-700 p-4 mb-6 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-50 border-l-4 border-red-400 text-red-700 p-4 mb-6 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                <!-- Tab Navigation -->
                <div class="flex mb-8 bg-gray-100 rounded-lg p-1">
                    <button onclick="showLogin()" id="login-tab" class="flex-1 py-3 px-4 rounded-md font-semibold transition tab-active">
                        Masuk
                    </button>
                    <button onclick="showRegister()" id="register-tab" class="flex-1 py-3 px-4 rounded-md font-semibold transition tab-inactive">
                        Daftar
                    </button>
                </div>

                <!-- Login Form -->
                <form action="{{ route('login.submit') }}" method="POST" class="space-y-6" id="login-form">
                    @csrf
                    @if(request('intended'))
                        <input type="hidden" name="intended" value="{{ request('intended') }}">
                    @endif
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-envelope mr-2"></i>Email
                        </label>
                        <input type="email" id="email" name="email" required 
                               value="{{ old('email') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"
                               placeholder="Masukkan email Anda">
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock mr-2"></i>Password
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-600 focus:border-amber-800 transition pr-12"
                                   placeholder="Masukkan password">
                            <button type="button" onclick="togglePassword()" 
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <i class="fas fa-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" id="login-btn"
                            class="w-full bg-amber-800 text-white py-3 rounded-lg font-semibold hover:bg-amber-700 transition duration-200">
                        <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                    </button>
                </form>

                <!-- Register Form -->
                <form action="{{ route('register.submit') }}" method="POST" class="space-y-6 hidden" id="register-form">
                    @csrf
                    @if(request('intended'))
                        <input type="hidden" name="intended" value="{{ request('intended') }}">
                    @endif
                    
                    <div>
                        <label for="reg_name" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user mr-2"></i>Nama Lengkap
                        </label>
                        <input type="text" id="reg_name" name="name" required 
                               value="{{ old('name') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"
                               placeholder="Masukkan nama lengkap">
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="reg_email" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-envelope mr-2"></i>Email
                        </label>
                        <input type="email" id="reg_email" name="email" required 
                               value="{{ old('email') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"
                               placeholder="Masukkan email Anda">
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="reg_password" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock mr-2"></i>Password
                        </label>
                        <input type="password" id="reg_password" name="password" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"
                               placeholder="Minimal 8 karakter">
                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock mr-2"></i>Konfirmasi Password
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-800 focus:border-amber-800 transition"
                               placeholder="Ulangi password">
                    </div>

                    <button type="submit" 
                            class="w-full bg-amber-800 text-white py-3 rounded-lg font-semibold hover:bg-amber-800 transition duration-200">
                        <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                    </button>
                </form>

                <!-- Google Login -->
                <div class="mt-6">
                    <div class="relative mb-4">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-3 bg-white text-gray-500">atau</span>
                        </div>
                    </div>
                    <a href="{{ route('auth.google') }}{{ request('intended') ? '?intended=' . urlencode(request('intended')) : '' }}" 
                       class="w-full bg-white border-2 border-gray-300 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-50 transition duration-200 flex items-center justify-center">
                        <i class="fab fa-google text-red-500 mr-3 text-lg"></i>
                        Masuk dengan Google
                    </a>
                </div>

                <!-- Back to Website -->
                <div class="text-center mt-8">
                    <a href="{{ route('home') }}" class="text-gray-500 hover:text-amber-800 text-sm transition">
                        <i class="fas fa-arrow-left mr-1"></i>Kembali ke Website
                    </a>
                </div>
            </div>
        </div>
    </div>

    <style>
        .tab-active {
            background-color: #d97706;
            color: white;
        }
        .tab-inactive {
            background-color: transparent;
            color: #4b5563;
        }
        .tab-inactive:hover {
            color: #d97706;
        }
    </style>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        function showLogin() {
            // Update tabs
            document.getElementById('login-tab').className = 'flex-1 py-3 px-4 rounded-md font-semibold transition tab-active';
            document.getElementById('register-tab').className = 'flex-1 py-3 px-4 rounded-md font-semibold transition tab-inactive';
            
            // Update forms
            document.getElementById('login-form').classList.remove('hidden');
            document.getElementById('register-form').classList.add('hidden');
            
            // Update text
            document.getElementById('form-title').textContent = 'Selamat Datang';
            document.getElementById('form-subtitle').textContent = 'Masuk ke akun Anda';
        }

        function showRegister() {
            // Update tabs
            document.getElementById('login-tab').className = 'flex-1 py-3 px-4 rounded-md font-semibold transition tab-inactive';
            document.getElementById('register-tab').className = 'flex-1 py-3 px-4 rounded-md font-semibold transition tab-active';
            
            // Update forms
            document.getElementById('login-form').classList.add('hidden');
            document.getElementById('register-form').classList.remove('hidden');
            
            // Update text
            document.getElementById('form-title').textContent = 'Buat Akun Baru';
            document.getElementById('form-subtitle').textContent = 'Daftar untuk mulai memesan';
        }
    </script>
</body>
</html>
