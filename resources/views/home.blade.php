@extends('layouts.app')

@section('title', 'Beranda - Nasi Goreng Alif')

@push('styles')
<link href="{{ asset('assets/css/pages/home.css') }}" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
@endpush

@section('content')
<!-- Hero Section -->
<section class="hero-section min-h-screen flex items-center relative overflow-hidden">
    <!-- Video Background -->
    <video autoplay muted loop class="absolute inset-0 w-full h-full object-cover z-0">
        <source src="{{ asset('assets/media/nasigoreng-cinematic.mp4') }}" type="video/mp4">
    </video>
    <!-- Background overlay for better text readability -->
    <div class="absolute inset-0 bg-black bg-opacity-50 z-10"></div>
    <div class="container mx-auto px-4 relative z-20">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div class="text-white">
                <h1 class="text-5xl lg:text-7xl font-bold mb-6 leading-tight">
                    NASI GORENG
                </h1>
                <p class="text-lg lg:text-xl mb-8 leading-relaxed opacity-90">
                    Kelezatan nasi goreng tradisional yang menggugah selera dengan bumbu rahasia turun temurun. Nikmati cita rasa autentik yang tak terlupakan dalam setiap suapan.
                </p>
                <button onclick="navigateToMenu()" class="bg-amber-500 hover:bg-amber-400 text-white px-8 py-4 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg">
                    Lihat Menu
                </button>
            </div>
            
            <!-- Right Images Container -->
            <div class="relative w-full h-[600px] lg:h-[700px]">
                <!-- Image 1 - Top Position -->
                <div class="hero-image top-pos" id="image1" onclick="moveToCenter(1)">
                    <img src="{{ asset('assets/images/download__8_-removebg-preview.png') }}" alt="Nasi Goreng 1" class="top-img object-contain cursor-pointer">
                </div>
                
                <!-- Image 2 - Center Position (Active) -->
                <div class="hero-image center-pos active" id="image2" onclick="moveToCenter(2)">
                    <img src="{{ asset('assets/images/nasgor-banner4-removebg-preview.png') }}" alt="Nasi Goreng 2" class="center-img object-contain cursor-pointer">
                </div>
                
                <!-- Image 3 - Bottom Position -->
                <div class="hero-image bottom-pos" id="image3" onclick="moveToCenter(3)">
                    <img src="{{ asset('assets/images/nasgor-banner5-removebg-preview.png') }}" alt="Nasi Goreng 3" class="bottom-img object-contain cursor-pointer">
                </div>
            </div>
        </div>
    </div>
    

</section>



<!-- Features Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl lg:text-4xl font-heading text-gray-900 mb-4">Mengapa Pilih Kami?</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto font-body">
                Komitmen kami untuk memberikan yang terbaik dalam setiap hidangan
            </p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card feature-1">
                <div class="bg-accent w-20 h-20 rounded-2xl flex items-center justify-center mb-8">
                    <i class="fas fa-fire text-primary text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-6 font-body">Selalu Fresh</h3>
                <p class="text-gray-600 leading-relaxed font-body text-lg">
                    Dimasak fresh setiap hari dengan bahan-bahan pilihan terbaik untuk menjaga kualitas dan cita rasa yang autentik
                </p>
            </div>
            
            <div class="feature-card feature-2">
                <div class="bg-accent w-20 h-20 rounded-2xl flex items-center justify-center mb-8">
                    <i class="fas fa-heart text-primary text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-6 font-body">Resep Turun Temurun</h3>
                <p class="text-gray-600 leading-relaxed font-body text-lg">
                    Menggunakan resep rahasia keluarga yang sudah teruji puluhan tahun dengan cita rasa autentik
                </p>
            </div>

            
            <div class="feature-card feature-3">
                <div class="bg-accent w-20 h-20 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-laptop text-primary text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4 font-body">Go Digital</h3>
                <p class="text-gray-600 leading-relaxed font-body">
                    Dari warung pasar tradisional kini hadir secara online untuk kemudahan dan kenyamanan Anda
                </p>
            </div>
            
            <div class="feature-card feature-4">
                <div class="bg-accent w-16 h-16 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-award text-primary text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-3 font-body">Terpercaya</h3>
                <p class="text-gray-600 leading-relaxed font-body text-sm">
                    Dipercaya ribuan pelanggan sejak 1995
                </p>
            </div>
        </div>

    </div>
</section>

<!-- Gallery Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl lg:text-4xl font-heading text-gray-900 mb-4">Galeri Kami</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto font-body">
                Momen-momen terbaik dari warung nasi goreng legendaris kami
            </p>
        </div>
        
        <div class="parent">
            <div class="div1">
                <img src="{{ asset('assets/images/foto1.jpg') }}" alt="Gallery 1" class="gallery-img">
            </div>
            <div class="div2">
                <img src="{{ asset('assets/images/foto2.jpg') }}" alt="Gallery 2" class="gallery-img">
            </div>
            <div class="div3">
                <img src="{{ asset('assets/images/foto3.jpg') }}" alt="Gallery 3" class="gallery-img">
            </div>
            <div class="div4">
                <img src="{{ asset('assets/images/foto4.jpg') }}" alt="Gallery 4" class="gallery-img">
            </div>
            <div class="div5">
                <img src="{{ asset('assets/images/foto5.jpg') }}" alt="Gallery 5" class="gallery-img">
            </div>
            <div class="div6">
                <img src="{{ asset('assets/images/foto6.jpg') }}" alt="Gallery 6" class="gallery-img">
            </div>
            <div class="div7">
                <img src="{{ asset('assets/images/foto7.jpg') }}" alt="Gallery 7" class="gallery-img">
            </div>
            <div class="div8">
                <img src="{{ asset('assets/images/foto8.jpg') }}" alt="Gallery 8" class="gallery-img">
            </div>
        </div>

    </div>
</section>

<!-- Popular Menu Items -->
<section class="py-20 popular-menu-section bg-gradient-to-br from-amber-800 to-yellow-700">
    <div class="container mx-auto px-4">
        <div class="text-white mb-16">
            <h2 class="text-4xl lg:text-5xl font-bold mb-6">Popular Menu Items</h2>
            <p class="text-lg leading-relaxed opacity-90 mb-4">
                Meskipun setiap menu yang kami sajikan disesuaikan dengan selera Anda, ada beberapa hidangan yang tidak bisa dilewatkan oleh pelanggan kami.
            </p>
            <p class="text-lg leading-relaxed opacity-90">
                Nasi goreng spesial kami selalu menjadi favorit di setiap acara. Kami menawarkan Nasi Goreng Seafood yang lezat untuk mereka yang mencari cita rasa istimewa, sementara Nasi Goreng Kampung kami adalah pilihan tradisional yang memuaskan. Tentu saja, tidak ada yang bisa menolak Nasi Goreng Spesial kami yang segar dan lezat. Tidak peduli jenis acara apa yang Anda adakan atau rasa yang Anda inginkan, pilihan menu fleksibel kami akan memenuhi kebutuhan semua orang.
            </p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            @foreach($featuredProducts->take(3) as $index => $product)
            <div class="bg-white rounded-lg overflow-hidden shadow-lg popular-menu-card">
                <div class="p-8 text-center">
                    <div class="w-32 h-32 mx-auto mb-6 rounded-full overflow-hidden popular-menu-image">
                        @if($product->image)
                            @if(str_starts_with($product->image, 'assets/'))
                                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" 
                                     class="w-full h-full object-cover">
                            @else
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                                     class="w-full h-full object-cover">
                            @endif
                        @else
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center rounded-full">
                                <i class="fas fa-utensils text-3xl text-gray-400"></i>
                            </div>
                        @endif
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">{{ $product->name }}</h3>
                    <p class="text-gray-600 leading-relaxed text-sm">
                        {{ Str::limit($product->description, 80) }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


<!-- CTA Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="bg-white rounded-2xl p-12 text-center shadow-sm">
            <h2 class="text-3xl lg:text-4xl font-heading text-gray-900 mb-4">
                Siap Menikmati Nasi Goreng Terenak?
            </h2>
            <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto font-body">
                Pesan sekarang dan rasakan kelezatan nasi goreng legendaris yang sudah dipercaya puluhan tahun
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('order.create') }}" class="bg-primary text-white px-8 py-4 rounded-lg font-semibold hover:bg-secondary transition inline-flex items-center justify-center">
                    <i class="fas fa-shopping-cart mr-2"></i>Pesan Sekarang
                </a>
                <a href="{{ route('contact') }}" class="border-2 border-gray-300 text-gray-700 px-8 py-4 rounded-lg font-semibold hover:border-amber-600 hover:text-primary transition inline-flex items-center justify-center">
                    <i class="fas fa-phone mr-2"></i>Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="{{ asset('assets/js/pages/home.js') }}"></script>
@endpush
@endsection
