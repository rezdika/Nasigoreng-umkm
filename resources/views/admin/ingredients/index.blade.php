@extends('layouts.admin')

@section('title', 'Kelola Bahan Baku')

@section('content')
<div class="flex-1 p-8 bg-amber-50 nasgor-bg min-h-screen">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-amber-900 mb-2">Kelola Bahan Baku</h1>
                <p class="text-lg text-amber-700">Kelola harga dan stok bahan baku untuk menghitung keuntungan</p>
            </div>
            <a href="{{ route('admin.ingredients.create') }}" class="nasgor-btn bg-amber-800 text-white px-6 py-3 rounded-xl font-medium hover:bg-amber-900 transition-colors">
                <i class="fas fa-plus mr-2"></i>Tambah Bahan
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 opacity-10">
                <img src="{{ asset('assets/images/nasgor-image1-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
            </div>
            <div class="flex items-center relative z-10">
                <div class="bg-amber-100 p-4 rounded-xl">
                    <i class="fas fa-seedling text-amber-700 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-amber-700">Total Bahan</p>
                    <p class="text-2xl font-bold text-amber-900">{{ $ingredients->total() }}</p>
                </div>
            </div>
        </div>
        <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
                <img src="{{ asset('assets/images/nasgor-image6-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
            </div>
            <div class="flex items-center relative z-10">
                <div class="bg-amber-100 p-4 rounded-xl">
                    <i class="fas fa-boxes text-amber-700 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-amber-700">Stok Tersedia</p>
                    <p class="text-2xl font-bold text-amber-900">{{ $ingredients->where('stock_quantity', '>', 0)->count() }}</p>
                </div>
            </div>
        </div>
        <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
                <img src="{{ asset('assets/images/nasgor-image7-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
            </div>
            <div class="flex items-center relative z-10">
                <div class="bg-red-100 p-4 rounded-xl">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-amber-700">Stok Habis</p>
                    <p class="text-2xl font-bold text-amber-900">{{ $ingredients->where('stock_quantity', '<=', 0)->count() }}</p>
                </div>
            </div>
        </div>
        <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
                <img src="{{ asset('assets/images/nasgor-image2-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
            </div>
            <div class="flex items-center relative z-10">
                <div class="bg-amber-100 p-4 rounded-xl">
                    <i class="fas fa-money-bill text-amber-700 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-amber-700">Total Harga Stok</p>
                    <p class="text-2xl font-bold text-amber-900">Rp {{ number_format($ingredients->sum(function($item) { return $item->stock_quantity * $item->cost_per_unit; }), 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-amber-200 p-6 mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-amber-900">Filter & Pencarian</h2>
            <button onclick="toggleIngredientFilter()" class="text-amber-800 hover:text-amber-900">
                <i class="fas fa-filter mr-2"></i>Toggle Filter
            </button>
        </div>
        
        <form method="GET" action="{{ route('admin.ingredients.index') }}" id="ingredientFilterForm" class="hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                <!-- Search -->
                <div>
                    <label class="block text-sm font-medium text-amber-800 mb-2">Cari Bahan</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama atau deskripsi bahan" 
                           class="w-full px-3 py-2 border border-amber-300 rounded-lg focus:ring-2 focus:ring-amber-600 focus:border-amber-600">
                </div>
                
                <!-- Unit -->
                <div>
                    <label class="block text-sm font-medium text-amber-800 mb-2">Satuan</label>
                    <select name="unit" class="w-full px-3 py-2 border border-amber-300 rounded-lg focus:ring-2 focus:ring-amber-600 focus:border-amber-600">
                        <option value="">Semua Satuan</option>
                        <option value="kg" {{ request('unit') == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                        <option value="gram" {{ request('unit') == 'gram' ? 'selected' : '' }}>Gram (g)</option>
                        <option value="liter" {{ request('unit') == 'liter' ? 'selected' : '' }}>Liter (L)</option>
                        <option value="ml" {{ request('unit') == 'ml' ? 'selected' : '' }}>Mililiter (ml)</option>
                        <option value="pcs" {{ request('unit') == 'pcs' ? 'selected' : '' }}>Pieces (pcs)</option>
                    </select>
                </div>
                
                <!-- Stock Status -->
                <div>
                    <label class="block text-sm font-medium text-amber-800 mb-2">Status Stok</label>
                    <select name="stock_status" class="w-full px-3 py-2 border border-amber-300 rounded-lg focus:ring-2 focus:ring-amber-600 focus:border-amber-600">
                        <option value="">Semua Stok</option>
                        <option value="available" {{ request('stock_status') == 'available' ? 'selected' : '' }}>Tersedia (>10)</option>
                        <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Sedikit (≤10)</option>
                        <option value="empty" {{ request('stock_status') == 'empty' ? 'selected' : '' }}>Habis (≤0)</option>
                    </select>
                </div>
                
                <!-- Cost Range -->
                <div>
                    <label class="block text-sm font-medium text-amber-800 mb-2">Rentang Harga</label>
                    <div class="flex gap-2">
                        <input type="number" name="cost_min" value="{{ request('cost_min') }}" placeholder="Min" 
                               class="w-full px-3 py-2 border border-amber-300 rounded-lg focus:ring-2 focus:ring-amber-600 focus:border-amber-600">
                        <input type="number" name="cost_max" value="{{ request('cost_max') }}" placeholder="Max" 
                               class="w-full px-3 py-2 border border-amber-300 rounded-lg focus:ring-2 focus:ring-amber-600 focus:border-amber-600">
                    </div>
                </div>
            </div>
            
            <div class="flex gap-3">
                <button type="submit" class="nasgor-btn bg-amber-800 text-white px-6 py-2 rounded-lg hover:bg-amber-900 transition">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
                <a href="{{ route('admin.ingredients.index') }}" class="nasgor-btn bg-amber-600 text-white px-6 py-2 rounded-lg hover:bg-amber-700 transition">
                    <i class="fas fa-refresh mr-2"></i>Reset
                </a>
            </div>
        </form>
        
        <!-- Active Filters -->
        @if(request()->hasAny(['search', 'unit', 'stock_status', 'cost_min', 'cost_max']))
        <div class="mt-4 pt-4 border-t border-gray-200">
            <div class="flex flex-wrap gap-2">
                <span class="text-sm text-gray-600">Filter aktif:</span>
                @if(request('search'))
                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">Pencarian: {{ request('search') }}</span>
                @endif
                @if(request('unit'))
                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Satuan: {{ request('unit') }}</span>
                @endif
                @if(request('stock_status'))
                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-sm">
                        Stok: 
                        @if(request('stock_status') == 'available') Tersedia
                        @elseif(request('stock_status') == 'low') Sedikit
                        @elseif(request('stock_status') == 'empty') Habis
                        @endif
                    </span>
                @endif
                @if(request('cost_min') || request('cost_max'))
                    <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-sm">
                        Harga: Rp {{ number_format(request('cost_min', 0)) }} - Rp {{ number_format(request('cost_max', 999999)) }}
                    </span>
                @endif
            </div>
        </div>
        @endif
    </div>

    <!-- Ingredients Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-amber-200 overflow-hidden">
        <div class="px-8 py-6 border-b border-amber-200 bg-amber-50 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-20 h-20 opacity-10">
                <img src="{{ asset('assets/images/nasgor-image7-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
            </div>
            <h2 class="text-xl font-semibold text-amber-900 relative z-10">Daftar Bahan Baku</h2>
            <p class="text-sm text-amber-700 mt-1 relative z-10">Total: {{ $ingredients->total() }} bahan</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-amber-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">Nama Bahan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">Stok</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">Satuan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">Harga/Satuan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">Total Harga</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-amber-100">
                    @forelse($ingredients as $ingredient)
                    <tr class="hover:bg-amber-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div>
                                <div class="text-sm font-medium text-amber-900">{{ $ingredient->name }}</div>
                                @if($ingredient->description)
                                    <div class="text-sm text-amber-700">{{ Str::limit($ingredient->description, 40) }}</div>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <span class="text-sm font-bold text-amber-900">{{ number_format($ingredient->stock_quantity, 0, ',', '.') }}</span>
                                @if($ingredient->stock_quantity <= 0)
                                    <span class="ml-2 bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">Habis</span>
                                @elseif($ingredient->stock_quantity < 10)
                                    <span class="ml-2 bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">Sedikit</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="bg-amber-100 text-amber-800 px-2 py-1 rounded-full text-sm">{{ $ingredient->unit }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-amber-900">
                            Rp {{ number_format($ingredient->cost_per_unit, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-amber-900">
                            Rp {{ number_format($ingredient->stock_quantity * $ingredient->cost_per_unit, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.ingredients.edit', $ingredient) }}" class="nasgor-btn bg-amber-700 text-white px-3 py-1 rounded text-sm hover:bg-amber-800">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.ingredients.destroy', $ingredient) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin hapus bahan ini?')" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            @if(request()->hasAny(['search', 'unit', 'stock_status', 'cost_min', 'cost_max']))
                                <i class="fas fa-search text-4xl mb-4 text-amber-400"></i>
                                <p class="text-amber-700">Tidak ada bahan yang sesuai dengan filter</p>
                            @else
                                <i class="fas fa-seedling text-4xl mb-4 text-amber-400"></i>
                                <p class="text-amber-700">Belum ada bahan baku</p>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($ingredients->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $ingredients->links() }}
        </div>
        @endif
    </div>
</div>

<script>
function toggleIngredientFilter() {
    const filterForm = document.getElementById('ingredientFilterForm');
    filterForm.classList.toggle('hidden');
}

// Auto show filter if there are active filters
@if(request()->hasAny(['search', 'unit', 'stock_status', 'cost_min', 'cost_max']))
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('ingredientFilterForm').classList.remove('hidden');
});
@endif
</script>

<style>
/* Efek Hover Kecap Menetes */
.nasgor-card {
    transition: all 0.3s ease;
    position: relative;
}

.nasgor-card::before {
    content: '';
    position: absolute;
    top: -5px;
    left: 50%;
    width: 0;
    height: 0;
    background: linear-gradient(45deg, #8B4513, #654321);
    border-radius: 50%;
    transform: translateX(-50%);
    transition: all 0.5s ease;
    opacity: 0;
    z-index: 5;
}

.nasgor-card:hover::before {
    width: 8px;
    height: 15px;
    opacity: 0.8;
    animation: kecapDrip 1.5s ease-in-out infinite;
}

.nasgor-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(139, 69, 19, 0.2);
}

@keyframes kecapDrip {
    0% {
        top: -5px;
        opacity: 0;
    }
    50% {
        opacity: 0.8;
    }
    100% {
        top: 10px;
        opacity: 0;
    }
}

/* Efek Hover untuk Tombol */
.nasgor-btn {
    position: relative;
    overflow: hidden;
}

.nasgor-btn::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(139, 69, 19, 0.2), transparent);
    transition: left 0.5s ease;
}

.nasgor-btn:hover::after {
    left: 100%;
}

/* Background Pattern Nasi Goreng */
.nasgor-bg {
    background-image: 
        radial-gradient(circle at 20% 80%, rgba(255, 193, 7, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(139, 69, 19, 0.1) 0%, transparent 50%);
}
</style>
@endsection