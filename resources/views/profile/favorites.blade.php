@extends('layouts.app')

@section('title', 'Menu Favorit - Nasi Goreng Alif')

@section('content')
<!-- Hero Header -->
<section class="hero-section min-h-96 flex items-center relative overflow-hidden" style="background-image: url('{{ asset('assets/images/banner-menu.png') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
    <!-- Background overlay for better text readability -->
    <div class="absolute inset-0 bg-black bg-opacity-40 backdrop-blur-sm z-0"></div>
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center">
            <h1 class="text-4xl lg:text-5xl font-brand text-white mb-4">Menu Favorit Saya</h1>
            <p class="text-xl text-gray-200 max-w-2xl mx-auto">
                Koleksi menu favorit yang telah Anda pilih dengan penuh cinta
            </p>
        </div>
    </div>
</section>

@include('partials.breadcrumb', ['breadcrumbs' => [
    ['title' => 'Profile', 'url' => route('profile.show')],
    ['title' => 'Menu Favorit', 'url' => route('profile.favorites')]
]])

<div class="container mx-auto px-4 py-12">
    <div class="max-w-6xl mx-auto">

        @if($favorites->count() > 0)
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($favorites as $favorite)
                <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition overflow-hidden group">
                    <div class="product-image-container relative h-48 bg-gray-100 overflow-hidden">
                        @if($favorite->product->image)
                            @if(str_starts_with($favorite->product->image, 'assets/'))
                                <img src="{{ asset($favorite->product->image) }}" alt="{{ $favorite->product->name }}" 
                                     class="w-full h-full object-cover transition duration-300">
                            @else
                                <img src="{{ asset('storage/' . $favorite->product->image) }}" alt="{{ $favorite->product->name }}" 
                                     class="w-full h-full object-cover transition duration-300">
                            @endif
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <i class="fas fa-utensils text-4xl text-gray-400"></i>
                            </div>
                        @endif
                        
                        <!-- Hover Overlay -->
                        <div class="product-overlay absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="flex gap-3">
                                <button class="icon-btn bg-white w-12 h-12 rounded-full flex items-center justify-center hover:bg-gray-100 transition" 
                                        onclick="addToCartQuick({{ $favorite->product->id }})" title="Tambah ke Keranjang">
                                    <i class="fas fa-shopping-cart text-gray-700"></i>
                                </button>
                                <button class="icon-btn bg-white w-12 h-12 rounded-full flex items-center justify-center hover:bg-gray-100 transition" 
                                        onclick="removeFavorite({{ $favorite->product->id }})" title="Hapus dari Favorit">
                                    <i class="fas fa-heart text-red-500"></i>
                                </button>
                                <button class="icon-btn bg-white w-12 h-12 rounded-full flex items-center justify-center hover:bg-gray-100 transition" 
                                        onclick="window.location.href='{{ route('menu') }}'" title="Lihat Detail">
                                    <i class="fas fa-eye text-gray-700"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $favorite->product->name }}</h3>
                        <div class="text-2xl font-bold text-primary mb-2">Rp {{ number_format($favorite->product->price, 0, ',', '.') }}</div>
                        <p class="text-gray-600 text-sm leading-relaxed">{{ Str::limit($favorite->product->description, 60) }}</p>
                        <div class="text-xs text-gray-500 mt-2">Ditambahkan {{ $favorite->created_at->diffForHumans() }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <i class="fas fa-heart text-6xl text-gray-300 mb-6"></i>
                <h3 class="text-2xl font-heading text-gray-900 mb-4">Belum Ada Menu Favorit</h3>
                <p class="text-gray-600 mb-6">Mulai tambahkan menu favorit Anda dengan mengklik ikon hati pada menu</p>
                <a href="{{ route('menu') }}" class="bg-primary text-white px-6 py-3 rounded-lg hover:bg-secondary transition">
                    <i class="fas fa-utensils mr-2"></i>Jelajahi Menu
                </a>
            </div>
        @endif
    </div>
</div>

<script>
function removeFavorite(productId) {
    if (confirm('Hapus dari menu favorit?')) {
        fetch('/favorites/toggle', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ product_id: productId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
}

function addToCartQuick(productId) {
    alert('Produk ditambahkan ke keranjang!');
}
</script>
@endsection