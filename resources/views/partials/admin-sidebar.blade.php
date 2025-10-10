<!-- Admin Sidebar -->
<div class="bg-amber-800 text-amber-50 w-64 flex-shrink-0 overflow-y-auto">
    <div class="p-6">
        <h1 class="text-xl font-bold text-white">Admin Panel</h1>
        <p class="text-amber-200 text-sm">Nasi Goreng Alif</p>
    </div>
    <nav class="mt-6">
        <a href="{{ route('admin.dashboard') }}" 
           class="flex items-center px-6 py-3 hover:bg-amber-700 text-amber-100 {{ request()->routeIs('admin.dashboard') ? 'bg-amber-700 text-white' : '' }}">
            <i class="fas fa-tachometer-alt mr-3"></i>
            Dashboard
        </a>
        <a href="{{ route('admin.products.index') }}" 
           class="flex items-center px-6 py-3 hover:bg-amber-700 text-amber-100 {{ request()->routeIs('admin.products.*') ? 'bg-amber-700 text-white' : '' }}">
            <i class="fas fa-utensils mr-3"></i>
            Produk
        </a>
        <a href="{{ route('admin.ingredients.index') }}" 
           class="flex items-center px-6 py-3 hover:bg-amber-700 text-amber-100 {{ request()->routeIs('admin.ingredients.*') ? 'bg-amber-700 text-white' : '' }}">
            <i class="fas fa-seedling mr-3"></i>
            Bahan Baku
        </a>
        <a href="{{ route('admin.orders.index') }}" 
           class="flex items-center px-6 py-3 hover:bg-amber-700 text-amber-100 {{ request()->routeIs('admin.orders.*') ? 'bg-amber-700 text-white' : '' }}">
            <i class="fas fa-shopping-cart mr-3"></i>
            Pesanan
            @php
                $newOrders = \App\Models\Order::where('is_new', true)->count();
            @endphp
            @if($newOrders > 0)
                <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full ml-auto">{{ $newOrders }}</span>
            @endif
        </a>
        <a href="{{ route('admin.payments.index') }}" 
           class="flex items-center px-6 py-3 hover:bg-amber-700 text-amber-100 {{ request()->routeIs('admin.payments.*') ? 'bg-amber-700 text-white' : '' }}">
            <i class="fas fa-credit-card mr-3"></i>
            Pembayaran
        </a>
        <a href="{{ route('admin.customers.index') }}" 
           class="flex items-center px-6 py-3 hover:bg-amber-700 text-amber-100 {{ request()->routeIs('admin.customers.*') ? 'bg-amber-700 text-white' : '' }}">
            <i class="fas fa-users mr-3"></i>
            Pelanggan
        </a>
        <a href="{{ route('admin.messages.index') }}" 
           class="flex items-center px-6 py-3 hover:bg-amber-700 text-amber-100 {{ request()->routeIs('admin.messages.*') ? 'bg-amber-700 text-white' : '' }}">
            <i class="fas fa-envelope mr-3"></i>
            Pesan Kontak
            @php
                $newMessages = \App\Models\Contact::whereDate('created_at', today())->count();
            @endphp
            @if($newMessages > 0)
                <span class="bg-blue-500 text-white text-xs px-2 py-1 rounded-full ml-auto">{{ $newMessages }}</span>
            @endif
        </a>
        <a href="{{ route('admin.reports.index') }}" 
           class="flex items-center px-6 py-3 hover:bg-amber-700 text-amber-100 {{ request()->routeIs('admin.reports.*') ? 'bg-amber-700 text-white' : '' }}">
            <i class="fas fa-chart-bar mr-3"></i>
            Laporan
        </a>
        <a href="{{ route('admin.settings.index') }}" 
           class="flex items-center px-6 py-3 hover:bg-amber-700 text-amber-100 {{ request()->routeIs('admin.settings.*') ? 'bg-amber-700 text-white' : '' }}">
            <i class="fas fa-cog mr-3"></i>
            Pengaturan
        </a>
        <div class="border-t border-amber-600 mt-6 pt-6">
            <a href="{{ route('home') }}" class="flex items-center px-6 py-3 hover:bg-amber-700 text-amber-100">
                <i class="fas fa-external-link-alt mr-3"></i>
                Lihat Website
            </a>
            <form action="{{ route('logout') }}" method="POST" class="mt-2">
                @csrf
                <button type="submit" class="flex items-center px-6 py-3 hover:bg-red-600 w-full text-left text-amber-100">
                    <i class="fas fa-sign-out-alt mr-3"></i>
                    Logout
                </button>
            </form>
        </div>
    </nav>
</div>
