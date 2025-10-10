<!-- Navigation -->
<nav class="bg-white/95 text-gray-800 shadow-lg border-b border-gray-200 sticky top-0 z-50 backdrop-blur-sm">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <div class="flex items-center space-x-3">
                    <img src="{{ asset('assets/images/logo.svg') }}" alt="Logo" class="w-20 h-20 text-white">
                <div>
                    <h1 class="text-xl font-brand text-gray-800">Nasi Goreng Alif</h1>
                  
                </div>
            </div>
            <div class="hidden md:flex items-center space-x-6">
                <a href="{{ route('home') }}" class="px-3 py-2 rounded-md font-medium hover:text-primary hover:bg-gray-50 transition {{ request()->routeIs('home') ? 'text-primary bg-amber-50' : 'text-gray-700' }}">Beranda</a>
                <a href="{{ route('menu') }}" class="px-3 py-2 rounded-md font-medium hover:text-primary hover:bg-gray-50 transition {{ request()->routeIs('menu') ? 'text-primary bg-amber-50' : 'text-gray-700' }}">Menu</a>
                <a href="{{ route('about') }}" class="px-3 py-2 rounded-md font-medium hover:text-primary hover:bg-gray-50 transition {{ request()->routeIs('about') ? 'text-primary bg-amber-50' : 'text-gray-700' }}">Tentang</a>
                <a href="{{ route('contact') }}" class="px-3 py-2 rounded-md font-medium hover:text-primary hover:bg-gray-50 transition {{ request()->routeIs('contact') ? 'text-primary bg-amber-50' : 'text-gray-700' }}">Kontak</a>
                
                <!-- Cart Icon -->
                <div class="relative">
                    <a href="{{ route('order.create') }}" class="p-3 hover:bg-gray-50 rounded-xl transition relative group">
                        <i class="fas fa-shopping-cart text-xl text-gray-700 group-hover:text-primary transition"></i>
                        <span id="cart-count" class="absolute -top-2 -right-2 bg-gradient-to-r from-red-500 to-red-600 text-white text-xs rounded-full h-6 w-6 flex items-center justify-center font-bold shadow-lg border-2 border-white hidden animate-pulse">0</span>
                    </a>
                </div>
                
                @auth
                    <!-- User Dropdown -->
                    <div class="relative">
                        <button onclick="toggleDropdown()" class="flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-gray-50 transition">
                            <img src="{{ auth()->user()->avatar_url }}" 
                                 alt="{{ auth()->user()->name }}" class="w-8 h-8 rounded-full border-2 border-gray-200 object-cover">
                            <span class="font-medium text-gray-700">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down text-sm text-gray-500"></i>
                        </button>
                        <div id="user-dropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50 hidden">
                            <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                                <i class="fas fa-user mr-2"></i>Profile Saya
                            </a>
                            <a href="{{ route('profile.orders') }}" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                                <i class="fas fa-history mr-2"></i>Riwayat Pesanan
                            </a>
                            <a href="{{ route('profile.favorites') }}" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                                <i class="fas fa-heart mr-2"></i>Menu Favorit
                            </a>
                            <a href="{{ route('order.create') }}" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                                <i class="fas fa-shopping-cart mr-2"></i>Pesan Sekarang
                            </a>
                            @if(auth()->user()->is_admin)
                                <hr class="my-1">
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                                    <i class="fas fa-cog mr-2"></i>Admin Panel
                                </a>
                            @endif
                            <hr class="my-1">
                            <form action="{{ route('logout') }}" method="POST" class="block">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-gray-800 hover:bg-gray-100">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- Login Button -->
                    <a href="{{ route('login') }}" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-secondary font-semibold flex items-center transition">
                        <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                    </a>
                @endauth
            </div>
            <div class="md:hidden">
                <button id="mobile-menu-btn" class="text-gray-700 p-2 hover:bg-gray-50 rounded-lg">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden pb-4 border-t border-gray-200 mt-4 pt-4">
            <div class="space-y-2">
                <a href="{{ route('home') }}" class="block py-3 px-4 rounded-lg font-medium hover:bg-gray-100 transition {{ request()->routeIs('home') ? 'text-primary bg-amber-50' : 'text-gray-700' }}">Beranda</a>
                <a href="{{ route('menu') }}" class="block py-3 px-4 rounded-lg font-medium hover:bg-gray-100 transition {{ request()->routeIs('menu') ? 'text-primary bg-amber-50' : 'text-gray-700' }}">Menu</a>
                <a href="{{ route('about') }}" class="block py-3 px-4 rounded-lg font-medium hover:bg-gray-100 transition {{ request()->routeIs('about') ? 'text-primary bg-amber-50' : 'text-gray-700' }}">Tentang</a>
                <a href="{{ route('contact') }}" class="block py-3 px-4 rounded-lg font-medium hover:bg-gray-100 transition {{ request()->routeIs('contact') ? 'text-primary bg-amber-50' : 'text-gray-700' }}">Kontak</a>
                
                <!-- Cart in Mobile -->
                <a href="{{ route('order.create') }}" class="flex items-center py-3 px-4 rounded-lg font-medium hover:bg-gray-100 transition text-gray-700 relative">
                    <i class="fas fa-shopping-cart mr-3 text-lg"></i>
                    Keranjang
                    <span id="mobile-cart-count" class="ml-auto bg-gradient-to-r from-red-500 to-red-600 text-white text-xs rounded-full h-6 w-6 flex items-center justify-center font-bold shadow-md border border-white hidden">0</span>
                </a>
            </div>
            
            @auth
                <div class="border-t border-gray-200 mt-4 pt-4">
                    <div class="flex items-center space-x-3 py-3 px-4">
                        <img src="{{ auth()->user()->avatar_url }}" 
                             alt="{{ auth()->user()->name }}" class="w-8 h-8 rounded-full border-2 border-gray-200 object-cover">
                        <div>
                            <div class="font-medium text-gray-800">{{ auth()->user()->name }}</div>
                            <div class="text-sm text-gray-500">{{ auth()->user()->email }}</div>
                        </div>
                    </div>
                    <div class="space-y-2 mt-2">
                        <a href="{{ route('profile.show') }}" class="block py-2 px-4 text-gray-700 hover:bg-gray-100 rounded-lg">
                            <i class="fas fa-user mr-3"></i>Profile Saya
                        </a>
                        <a href="{{ route('profile.orders') }}" class="block py-2 px-4 text-gray-700 hover:bg-gray-100 rounded-lg">
                            <i class="fas fa-history mr-3"></i>Riwayat Pesanan
                        </a>
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="block py-2 px-4 text-gray-700 hover:bg-gray-100 rounded-lg">
                                <i class="fas fa-cog mr-3"></i>Admin Panel
                            </a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="mt-2">
                            @csrf
                            <button type="submit" class="w-full text-left py-2 px-4 text-red-600 hover:bg-red-50 rounded-lg">
                                <i class="fas fa-sign-out-alt mr-3"></i>Logout
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="border-t border-gray-200 mt-4 pt-4 space-y-2">
                    <a href="{{ route('login') }}" class="block py-3 px-4 bg-primary text-white rounded-lg text-center font-semibold hover:bg-secondary transition">
                        <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>

<script>
function toggleDropdown() {
    const dropdown = document.getElementById('user-dropdown');
    dropdown.classList.toggle('hidden');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('user-dropdown');
    const button = event.target.closest('button[onclick="toggleDropdown()"]');
    
    if (!button && dropdown && !dropdown.contains(event.target)) {
        dropdown.classList.add('hidden');
    }
});

// Simple mobile menu toggle
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');
    
    btn.addEventListener('click', function() {
        const isHidden = menu.classList.contains('hidden');
        const icon = btn.querySelector('i');
        
        if (isHidden) {
            menu.classList.remove('hidden');
            icon.classList.remove('fa-bars');
            icon.classList.add('fa-times');
        } else {
            menu.classList.add('hidden');
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
        }
    });
});
</script>