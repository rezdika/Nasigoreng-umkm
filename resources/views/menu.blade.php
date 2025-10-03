@extends('layouts.app')

@section('title', 'Menu - Nasi Goreng Alif')

@push('styles')
<link href="{{ asset('assets/css/pages/menu.css') }}" rel="stylesheet">
@endpush



@section('content')
<!-- Header Section -->
<section class="hero-section min-h-screen flex items-center relative overflow-hidden" style="background-image: url('{{ asset('assets/images/banner-menu.png') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
    <!-- Background overlay for better text readability -->
    <div class="absolute inset-0 bg-black bg-opacity-40 backdrop-blur-sm z-0"></div>
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-8">
            <h1 class="text-4xl lg:text-5xl font-brand text-white mb-4">Menu Kami</h1>
            <p class="text-xl text-gray-200 max-w-2xl mx-auto">
                Pilihan nasi goreng terbaik dengan cita rasa autentik yang sudah dipercaya puluhan tahun
            </p>
        </div>
        
        <!-- Search Bar -->
        <div class="max-w-lg mx-auto">
            <div class="relative">
                <input type="text" id="search-menu" placeholder="Cari menu favorit Anda..." 
                       class="w-full px-6 py-4 pl-14 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-lg">
                <i class="fas fa-search absolute left-5 top-1/2 transform -translate-y-1/2 text-gray-400 text-lg"></i>
            </div>
        </div>
    </div>
</section>

@include('partials.breadcrumb', ['breadcrumbs' => [['title' => 'Menu', 'url' => route('menu')]]])

<!-- Filter & Sort Section -->
<section class="py-8 bg-gray-50 sticky top-0 z-10 border-b border-gray-200">
    <div class="container mx-auto px-4">
        <div class="flex flex-col lg:flex-row justify-between items-center gap-6">
            <!-- Category Filters -->
            <div class="flex flex-wrap justify-center gap-3">
                <button onclick="filterMenu('all')" class="filter-btn active px-6 py-3 rounded-xl font-semibold transition">
                    <i class="fas fa-th-large mr-2"></i>Semua Menu
                </button>
                @foreach($categories->where('name', '!=', 'Tambahan')->sortBy(function($category) {
                    return $category->name == 'Nasi Goreng' ? 0 : ($category->name == 'Minuman' ? 2 : 1);
                }) as $category)
                <button onclick="filterMenu('{{ $category->id }}')" class="filter-btn px-6 py-3 rounded-xl font-semibold transition" data-category="{{ $category->id }}">
                    <i class="fas fa-{{ $category->name == 'Nasi Goreng' ? 'utensils' : ($category->name == 'Minuman' ? 'coffee' : 'plus') }} mr-2"></i>{{ $category->name }}
                </button>
                @endforeach
            </div>
            
            <!-- Sort & Stats -->
            <div class="flex items-center gap-4">
                <div class="text-sm text-gray-600">
                    <span id="menu-count">{{ $products->count() }} menu</span>
                </div>
                <select id="sort-menu" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary bg-white">
                    <option value="name">Nama A-Z</option>
                    <option value="price-low">Harga Terendah</option>
                    <option value="price-high">Harga Tertinggi</option>
                    <option value="popular">Terpopuler</option>
                </select>
            </div>
        </div>
    </div>
</section>

<!-- Menu Section -->
<section class="py-12">
    <div class="container mx-auto px-4">
        @foreach($categories->where('name', '!=', 'Tambahan')->sortBy(function($category) {
            return $category->name == 'Nasi Goreng' ? 0 : ($category->name == 'Minuman' ? 2 : 1);
        }) as $category)
        <div class="mb-16 category-section" data-category="{{ $category->id }}">
            <!-- Category Header -->
            <div class="text-center mb-12">
                <h2 class="text-3xl font-heading text-gray-900 mb-4">{{ $category->name }}</h2>
                @if($category->description)
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">{{ $category->description }}</p>
                @endif
            </div>
            
            <!-- Products Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach($category->products as $product)
                <div class="product-card bg-white rounded-2xl overflow-hidden group menu-item" 
                     data-category="{{ $category->id }}" data-name="{{ strtolower($product->name) }}" data-price="{{ $product->price }}">
                    
                    <!-- Product Image -->
                    <div class="product-image-container relative h-64 bg-gray-100 overflow-hidden">
                        @if($product->image)
                            @if(str_starts_with($product->image, 'assets/'))
                                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" 
                                     class="w-full h-full object-cover transition duration-300">
                            @else
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                                     class="w-full h-full object-cover transition duration-300">
                            @endif
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <i class="fas fa-utensils text-4xl text-gray-400"></i>
                            </div>
                        @endif
                        
                        <!-- Stock Badge -->
                        <div class="absolute top-3 right-3">
                            @if($product->stock > 0)
                                <span class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    Stok: {{ $product->stock }}
                                </span>
                            @else
                                <span class="bg-red-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    Habis
                                </span>
                            @endif
                        </div>
                        
                        <!-- Hover Overlay -->
                        <div class="product-overlay absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="absolute bottom-3 right-3 flex gap-2">
                                <button class="icon-btn bg-primary text-white w-12 h-12 rounded-full flex items-center justify-center hover:bg-secondary transition" 
                                        onclick="addToCartQuick({{ $product->id }})" title="Tambah ke Keranjang">
                                    <i class="fas fa-shopping-cart text-sm"></i>
                                </button>
                                <button class="icon-btn bg-white w-12 h-12 rounded-full flex items-center justify-center hover:bg-gray-100 transition" 
                                        onclick="toggleFavorite({{ $product->id }})" title="Tambah ke Favorit">
                                    <i class="far fa-heart text-gray-700 text-sm"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Product Info -->
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $product->name }}</h3>
                        <div class="text-2xl font-bold text-primary mb-2">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                        @if($product->description)
                            <p class="text-gray-600 text-sm leading-relaxed mb-4">{{ Str::limit($product->description, 60) }}</p>
                        @endif
                        
                        <!-- Action Button -->
                        @if($product->stock > 0 && $product->is_available)
                            <button onclick="addToCartQuick({{ $product->id }})" 
                                    class="w-full bg-primary text-white py-2 px-4 rounded-lg hover:bg-secondary transition font-semibold text-sm">
                                <i class="fas fa-shopping-cart mr-1"></i>Tambah ke Keranjang
                            </button>
                        @else
                            <button disabled class="w-full bg-gray-300 text-gray-500 py-2 px-4 rounded-lg cursor-not-allowed font-semibold text-sm">
                                <i class="fas fa-times mr-1"></i>{{ $product->stock <= 0 ? 'Stok Habis' : 'Tidak Tersedia' }}
                            </button>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
        
        <!-- Empty State -->
        <div id="empty-state" class="hidden text-center py-16">
            <div class="max-w-md mx-auto">
                <i class="fas fa-search text-6xl text-gray-300 mb-6"></i>
                <h3 class="text-2xl font-heading text-gray-900 mb-4">Menu Tidak Ditemukan</h3>
                <p class="text-gray-600 mb-6">Coba ubah kata kunci pencarian atau filter kategori</p>
                <button onclick="resetFilters()" class="bg-primary text-white px-6 py-3 rounded-xl hover:bg-secondary transition font-semibold">
                    <i class="fas fa-refresh mr-2"></i>Reset Filter
                </button>
            </div>
        </div>
    </div>
</section>



<!-- Order Summary (Fixed Bottom) -->
<div id="order-summary" class="fixed bottom-0 left-0 right-0 bg-white shadow-2xl border-t border-gray-200 hidden z-40">
    <div class="container mx-auto px-4 py-4">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-4">
                <div class="bg-accent p-2 rounded-lg">
                    <i class="fas fa-shopping-cart text-primary"></i>
                </div>
                <div>
                    <div class="font-semibold text-gray-900" id="order-count">0 item</div>
                    <div class="text-sm text-gray-600">Total: <span id="order-total" class="font-bold text-primary">Rp 0</span></div>
                </div>
            </div>
            <button onclick="checkLoginAndOrder()" id="checkout-btn" 
               class="bg-primary text-white px-8 py-3 rounded-xl hover:bg-secondary transition font-semibold">
                <i class="fas fa-arrow-right mr-2"></i>Pesan Sekarang
            </button>
        </div>
    </div>
</div>

<!-- Product Detail Modal -->
<div id="product-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-2xl p-6 max-w-2xl w-full mx-4 relative max-h-90vh overflow-y-auto">
        <button onclick="closeProductModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 z-10">
            <i class="fas fa-times text-xl"></i>
        </button>
        <div id="modal-content"></div>
    </div>
</div>

<!-- Login Modal -->
<div id="login-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4 relative">
        <button onclick="closeLoginModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
            <i class="fas fa-times text-xl"></i>
        </button>
        
        <div class="text-center mb-6">
            <div class="bg-red-100 p-3 rounded-full w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                <i class="fas fa-lock text-red-500 text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Login Diperlukan</h3>
            <p class="text-gray-600 mb-3">Anda harus login terlebih dahulu untuk dapat memesan menu</p>
            <div class="bg-blue-50 p-3 rounded-lg">
                <p class="text-sm text-blue-700">
                    <i class="fas fa-info-circle mr-1"></i>
                    Keranjang Anda akan tetap tersimpan setelah login
                </p>
            </div>
        </div>
        
        <div class="space-y-4">
            <a href="{{ route('login') }}?intended={{ urlencode(route('order.create')) }}" class="w-full bg-primary text-white py-3 px-6 rounded-xl hover:bg-secondary transition font-semibold text-center block">
                <i class="fas fa-sign-in-alt mr-2"></i>Login Sekarang
            </a>
            <button onclick="closeLoginModal()" class="w-full bg-gray-200 text-gray-700 py-3 px-6 rounded-xl hover:bg-gray-300 transition font-semibold">
                <i class="fas fa-times mr-2"></i>Batal
            </button>
        </div>
    </div>
</div>



@push('scripts')
<script>
    // Initialize products data
    window.products = @json($products);
    window.tambahanProducts = @json($categories->where('name', 'Tambahan')->first()->products ?? []);
    
    console.log('Products loaded:', window.products.length, window.products);
    console.log('Tambahan products loaded:', window.tambahanProducts.length, window.tambahanProducts);
    
    // Modal login hanya muncul saat user klik tombol pesan
</script>
<script src="{{ asset('assets/js/pages/menu.js') }}"></script>
@endpush
@endsection


