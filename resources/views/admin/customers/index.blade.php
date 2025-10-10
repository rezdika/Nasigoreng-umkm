@extends('layouts.admin')

@section('title', 'Kelola Pelanggan')

@section('content')
<div class="p-4 md:p-6 lg:p-8 w-full max-w-full bg-amber-50 nasgor-bg">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-amber-900">Kelola Pelanggan</h1>
            <p class="text-amber-700 mt-2">Daftar dan statistik pelanggan</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
                <img src="{{ asset('assets/images/nasgor-image1-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
            </div>
            <div class="flex items-center relative z-10">
                <div class="bg-amber-100 p-3 rounded-lg">
                    <i class="fas fa-users text-amber-700 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-amber-700 text-sm">Total Pelanggan</p>
                    <p class="text-2xl font-bold text-amber-900">{{ $customers->total() }}</p>
                </div>
            </div>
        </div>
        <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
                <img src="{{ asset('assets/images/nasgor-image2-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
            </div>
            <div class="flex items-center relative z-10">
                <div class="bg-green-100 p-3 rounded-lg">
                    <i class="fas fa-shopping-cart text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-amber-700 text-sm">Pelanggan Aktif</p>
                    <p class="text-2xl font-bold text-amber-900">{{ $customers->where('orders_count', '>', 0)->count() }}</p>
                </div>
            </div>
        </div>
        <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
                <img src="{{ asset('assets/images/nasgor-image3-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
            </div>
            <div class="flex items-center relative z-10">
                <div class="bg-yellow-100 p-3 rounded-lg">
                    <i class="fas fa-star text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-amber-700 text-sm">Pelanggan Baru</p>
                    <p class="text-2xl font-bold text-amber-900">{{ $customers->where('created_at', '>=', now()->subMonth())->count() }}</p>
                </div>
            </div>
        </div>
        <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
                <img src="{{ asset('assets/images/nasgor-image4-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
            </div>
            <div class="flex items-center relative z-10">
                <div class="bg-purple-100 p-3 rounded-lg">
                    <i class="fas fa-heart text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-amber-700 text-sm">Repeat Customer</p>
                    <p class="text-2xl font-bold text-amber-900">{{ $customers->where('orders_count', '>', 1)->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-900">Filter & Pencarian</h2>
            <button onclick="toggleCustomerFilter()" class="text-primary hover:text-secondary">
                <i class="fas fa-filter mr-2"></i>Toggle Filter
            </button>
        </div>
        
        <form method="GET" action="{{ route('admin.customers.index') }}" id="customerFilterForm" class="hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
                <!-- Search -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cari Pelanggan</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama, email, atau telepon" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                </div>
                
                <!-- Order Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori Pelanggan</label>
                    <select name="order_filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                        <option value="">Semua Pelanggan</option>
                        <option value="active" {{ request('order_filter') == 'active' ? 'selected' : '' }}>Pernah Pesan</option>
                        <option value="inactive" {{ request('order_filter') == 'inactive' ? 'selected' : '' }}>Belum Pernah Pesan</option>
                        <option value="repeat" {{ request('order_filter') == 'repeat' ? 'selected' : '' }}>Repeat Customer</option>
                    </select>
                </div>
                
                <!-- Date From -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bergabung Dari</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                </div>
            </div>
            
            <div class="flex gap-3">
                <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-secondary transition">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
                <a href="{{ route('admin.customers.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">
                    <i class="fas fa-refresh mr-2"></i>Reset
                </a>
            </div>
        </form>
        
        <!-- Active Filters -->
        @if(request()->hasAny(['search', 'order_filter', 'date_from']))
        <div class="mt-4 pt-4 border-t border-gray-200">
            <div class="flex flex-wrap gap-2">
                <span class="text-sm text-gray-600">Filter aktif:</span>
                @if(request('search'))
                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">Pencarian: {{ request('search') }}</span>
                @endif
                @if(request('order_filter'))
                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">
                        Kategori: 
                        @if(request('order_filter') == 'active') Pernah Pesan
                        @elseif(request('order_filter') == 'inactive') Belum Pernah Pesan
                        @elseif(request('order_filter') == 'repeat') Repeat Customer
                        @endif
                    </span>
                @endif
                @if(request('date_from'))
                    <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-sm">Dari: {{ request('date_from') }}</span>
                @endif
            </div>
        </div>
        @endif
    </div>

    <!-- Customers Table -->
    <div class="bg-white rounded-xl shadow-sm border border-amber-200">
        <div class="p-6 border-b border-amber-200 bg-amber-50">
            <h2 class="text-xl font-semibold text-amber-900">Daftar Pelanggan</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full relative">
                <div class="absolute bottom-4 left-4 w-32 h-32 opacity-15 z-0 pointer-events-none">
                    <img src="{{ asset('assets/images/nasgor-image7-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
                </div>
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase w-1/4">Nama</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase w-1/5 hidden md:table-cell">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase w-1/6">Pesanan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase w-1/5">Belanja</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase w-1/6 hidden lg:table-cell">Bergabung</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase w-1/8">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($customers as $customer)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4">
                            <div class="flex items-center">
                                <div class="bg-primary text-white w-8 h-8 rounded-full flex items-center justify-center mr-2 text-sm">
                                    {{ strtoupper(substr($customer->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="font-medium text-gray-900 truncate">{{ $customer->name }}</div>
                                    <div class="text-gray-500 text-xs md:hidden">{{ $customer->orders_count }} pesanan</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4 hidden md:table-cell">
                            <div class="text-gray-900 text-sm truncate">{{ $customer->email }}</div>
                        </td>
                        <td class="px-4 py-4">
                            <div class="font-medium text-gray-900 text-sm">{{ $customer->orders_count }}</div>
                        </td>
                        <td class="px-4 py-4">
                            @php
                                $totalSpent = $customer->orders->sum('total_amount') ?? 0;
                            @endphp
                            <div class="font-medium text-gray-900 text-sm">Rp {{ number_format($totalSpent/1000, 0) }}k</div>
                        </td>
                        <td class="px-4 py-4 text-gray-500 text-xs hidden lg:table-cell">
                            {{ $customer->created_at->setTimezone('Asia/Jakarta')->format('d/m/Y') }}
                        </td>
                        <td class="px-4 py-4">
                            <a href="{{ route('admin.customers.show', $customer) }}" class="bg-blue-600 text-white px-2 py-1 rounded text-xs hover:bg-blue-700">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-users text-4xl mb-4"></i>
                            <p>Belum ada pelanggan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $customers->links() }}
        </div>
    </div>
</div>

<script>
function toggleCustomerFilter() {
    const filterForm = document.getElementById('customerFilterForm');
    filterForm.classList.toggle('hidden');
}

// Auto show filter if there are active filters
@if(request()->hasAny(['search', 'order_filter', 'date_from']))
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('customerFilterForm').classList.remove('hidden');
});
@endif
</script>
@endsection