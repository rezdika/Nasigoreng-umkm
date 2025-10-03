@extends('layouts.admin')

@section('title', 'Kelola Produk')

@section('content')
<div class="p-4 md:p-6 lg:p-8 w-full max-w-full bg-amber-50 nasgor-bg">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-amber-900 mb-2">Kelola Produk</h1>
                <p class="text-lg text-amber-700">Kelola menu dan produk yang dijual</p>
            </div>
            <a href="{{ route('admin.products.create') }}" 
               class="nasgor-btn bg-amber-800 text-white px-6 py-3 rounded-xl font-medium hover:bg-amber-900 transition-colors">
                <i class="fas fa-plus mr-2"></i>Tambah Produk
            </a>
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
                    <i class="fas fa-utensils text-amber-700 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-amber-700 text-sm">Total Produk</p>
                    <p class="text-2xl font-bold text-amber-900">{{ $products->total() }}</p>
                </div>
            </div>
        </div>
        <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
                <img src="{{ asset('assets/images/nasgor-image2-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
            </div>
            <div class="flex items-center relative z-10">
                <div class="bg-green-100 p-3 rounded-lg">
                    <i class="fas fa-check text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-amber-700 text-sm">Tersedia</p>
                    <p class="text-2xl font-bold text-amber-900">{{ $products->where('is_available', true)->count() }}</p>
                </div>
            </div>
        </div>
        <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
                <img src="{{ asset('assets/images/nasgor-image3-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
            </div>
            <div class="flex items-center relative z-10">
                <div class="bg-red-100 p-3 rounded-lg">
                    <i class="fas fa-times text-red-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-amber-700 text-sm">Tidak Tersedia</p>
                    <p class="text-2xl font-bold text-amber-900">{{ $products->where('is_available', false)->count() }}</p>
                </div>
            </div>
        </div>
        <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
                <img src="{{ asset('assets/images/nasgor-image4-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
            </div>
            <div class="flex items-center relative z-10">
                <div class="bg-amber-100 p-3 rounded-lg">
                    <i class="fas fa-boxes text-amber-700 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-amber-700 text-sm">Total Stok</p>
                    <p class="text-2xl font-bold text-amber-900">{{ $products->sum('stock') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-amber-200 p-6 mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-amber-900">Filter & Pencarian</h2>
            <button onclick="toggleProductFilter()" class="text-amber-800 hover:text-amber-900">
                <i class="fas fa-filter mr-2"></i>Toggle Filter
            </button>
        </div>
        
        <form method="GET" action="{{ route('admin.products.index') }}" id="productFilterForm" class="hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                <!-- Search -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cari Produk</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama atau deskripsi produk" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                </div>
                
                <!-- Category -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <select name="category_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Availability -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ketersediaan</label>
                    <select name="availability" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                        <option value="">Semua Status</option>
                        <option value="1" {{ request('availability') == '1' ? 'selected' : '' }}>Tersedia</option>
                        <option value="0" {{ request('availability') == '0' ? 'selected' : '' }}>Tidak Tersedia</option>
                    </select>
                </div>
                
                <!-- Price Range -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Rentang Harga</label>
                    <div class="flex gap-2">
                        <input type="number" name="price_min" value="{{ request('price_min') }}" placeholder="Min" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                        <input type="number" name="price_max" value="{{ request('price_max') }}" placeholder="Max" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                    </div>
                </div>
            </div>
            
            <div class="flex gap-3">
                <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-secondary transition">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
                <a href="{{ route('admin.products.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">
                    <i class="fas fa-refresh mr-2"></i>Reset
                </a>
            </div>
        </form>
        
        <!-- Active Filters -->
        @if(request()->hasAny(['search', 'category_id', 'availability', 'price_min', 'price_max']))
        <div class="mt-4 pt-4 border-t border-gray-200">
            <div class="flex flex-wrap gap-2">
                <span class="text-sm text-gray-600">Filter aktif:</span>
                @if(request('search'))
                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">Pencarian: {{ request('search') }}</span>
                @endif
                @if(request('category_id'))
                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">
                        Kategori: {{ $categories->find(request('category_id'))->name ?? 'Unknown' }}
                    </span>
                @endif
                @if(request('availability') !== null && request('availability') !== '')
                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-sm">
                        Status: {{ request('availability') == '1' ? 'Tersedia' : 'Tidak Tersedia' }}
                    </span>
                @endif
                @if(request('price_min') || request('price_max'))
                    <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-sm">
                        Harga: Rp {{ number_format(request('price_min', 0)) }} - Rp {{ number_format(request('price_max', 999999)) }}
                    </span>
                @endif
            </div>
        </div>
        @endif
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-amber-200 overflow-hidden">
        <div class="px-8 py-6 border-b border-amber-200 bg-amber-50 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-20 h-20 opacity-10">
                <img src="{{ asset('assets/images/nasgor-image5-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
            </div>
            <h2 class="text-xl font-semibold text-amber-900 relative z-10">Daftar Produk</h2>
            <p class="text-sm text-amber-700 mt-1 relative z-10">Total: {{ $products->total() }} produk</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 relative">
                <div class="absolute bottom-4 left-4 w-32 h-32 opacity-15 z-0 pointer-events-none">
                    <img src="{{ asset('assets/images/nasgor-image7-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
                </div>
                <thead class="bg-amber-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                            Produk
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                            Kategori
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                            Harga
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                            Stok
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-amber-100">
                    @forelse($products as $product)
                    <tr class="hover:bg-amber-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-12 w-12">
                                    @if($product->image)
                                        @if(str_starts_with($product->image, 'assets/'))
                                            <img class="h-12 w-12 rounded-xl object-cover" src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                                        @else
                                            <img class="h-12 w-12 rounded-xl object-cover" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                        @endif
                                    @else
                                        <div class="h-12 w-12 rounded-xl bg-gray-200 flex items-center justify-center">
                                            <i class="fas fa-utensils text-gray-400"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-amber-900">{{ $product->name }}</div>
                                    <div class="text-sm text-amber-700">{{ Str::limit($product->description, 40) }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="bg-amber-100 text-amber-800 px-2 py-1 rounded-full text-sm">{{ $product->category->name }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-amber-900">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-amber-900">
                            {{ $product->stock }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                {{ $product->is_available ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $product->is_available ? 'Tersedia' : 'Tidak Tersedia' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.products.edit', $product) }}" 
                                   class="nasgor-btn bg-amber-700 text-white px-3 py-1 rounded text-sm hover:bg-amber-800">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            onclick="return confirm('Yakin ingin menghapus produk ini?')"
                                            class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            @if(request()->hasAny(['search', 'category_id', 'availability', 'price_min', 'price_max']))
                                <i class="fas fa-search text-4xl mb-4 text-amber-400"></i>
                                <p class="text-amber-700">Tidak ada produk yang sesuai dengan filter</p>
                            @else
                                <i class="fas fa-utensils text-4xl mb-4 text-amber-400"></i>
                                <p class="text-amber-700">Belum ada produk</p>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($products->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $products->links() }}
        </div>
        @endif
    </div>
</div>

<script>
function toggleProductFilter() {
    const filterForm = document.getElementById('productFilterForm');
    filterForm.classList.toggle('hidden');
}

// Auto show filter if there are active filters
@if(request()->hasAny(['search', 'category_id', 'availability', 'price_min', 'price_max']))
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('productFilterForm').classList.remove('hidden');
});
@endif
</script>
@endsection