@extends('layouts.app')

@section('title', 'Tentang Kami - Nasi Goreng Alif')

@push('styles')
<link href="{{ asset('assets/css/pages/about.css') }}" rel="stylesheet">
@endpush

@section('content')
<!-- Hero Section -->
<section class="hero-section min-h-screen flex items-center relative overflow-hidden" style="background-image: url('{{ asset('assets/images/banner-contact.png') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
    <!-- Background overlay for better text readability -->
    <div class="absolute inset-0 bg-black bg-opacity-40 backdrop-blur-sm z-0"></div>
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16">
            <div class="inline-block bg-white bg-opacity-20 text-white px-6 py-3 rounded-full text-sm font-semibold mb-6 backdrop-blur-sm">
                Tentang Kami
            </div>
            <h1 class="text-4xl lg:text-6xl font-brand text-white mb-6">
                Cerita <span class="text-amber-800">Nasi Goreng Alif</span>
            </h1>
            <p class="text-xl text-gray-200 max-w-3xl mx-auto leading-relaxed">
                Perjalanan dari warung pasar tradisional menuju platform digital, 
                mempertahankan cita rasa autentik selama hampir 3 dekade
            </p>
        </div>
    </div>
</section>

@include('partials.breadcrumb', ['breadcrumbs' => [['title' => 'Tentang Kami', 'url' => route('about')]]])

<!-- Our Story Section -->
<section class="py-20 bg-gradient-to-br from-amber-900 via-amber-800 to-amber-900 text-white">
    <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-16 items-center max-w-6xl mx-auto">
            <!-- Left Content -->
            <div>
                <h2 class="text-4xl lg:text-5xl font-bold mb-8">Our Story</h2>
                
                <div class="space-y-6 text-lg leading-relaxed">
                    <p>
                        Nasi Goreng Alif adalah warung keluarga yang dikelola dengan cinta dan dedikasi sejak tahun 1995. Tim kami memiliki pengalaman gabungan selama 30 tahun dalam industri kuliner dan makanan tradisional Indonesia.
                    </p>
                    
                    <p>
                        Kami memasak dari hati dan mengeksekusi setiap hidangan dengan standar tertinggi. Baik kami melayani tamu-tamu istimewa di acara eksklusif atau mengantarkan nasi kotak ke kantor Anda, Anda akan merasakan perbedaan dari warung yang benar-benar peduli.
                    </p>
                    
                    <p>
                        Layanan pelanggan yang luar biasa adalah tempat kami benar-benar membedakan diri. Tujuan kami adalah melampaui ekspektasi setiap klien, dan kami berharap dapat menciptakan sesuatu yang benar-benar ajaib untuk Anda.
                    </p>
                </div>
            </div>
            
            <!-- Right Video -->
            <div>
                <div class="relative">
                    <video controls class="w-full rounded-2xl shadow-2xl">
                        <source src="{{ asset('assets/media/nasigoreng.mp4') }}" type="video/mp4">
                        Browser Anda tidak mendukung video HTML5.
                    </video>
                    <div class="absolute -bottom-4 -right-4 bg-amber-500 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                        Menu Spesial Kami
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Story Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <img src="{{ asset('assets/images/gallery-story.png') }}" alt="Gallery Story" class="w-full h-auto">
        </div>
    </div>
</section>

<!-- Pembuat Section -->
<section class="py-20 bg-gradient-to-br from-amber-900 via-amber-800 to-amber-900">
    <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-16 items-center max-w-6xl mx-auto">
            <!-- Photo -->
            <div>
                <img src="{{ asset('assets/images/pembuat.jpg') }}" alt="Pak Alif - Pembuat Nasi Goreng" class="w-full h-auto rounded-2xl shadow-lg">
            </div>
            
            <!-- Content -->
            <div>
                <h2 class="text-3xl lg:text-4xl font-bold text-white mb-6">Pak Alif</h2>
                <h3 class="text-xl text-amber-200 font-semibold mb-6">Founder & Master Chef</h3>
                
                <div class="space-y-4 text-gray-200 leading-relaxed">
                    <p>
                        Pak Alif adalah sosok di balik kelezatan Nasi Goreng Alif yang telah mengabdikan hidupnya selama lebih dari 30 tahun dalam dunia kuliner nasi goreng. Dimulai dari sebuah warung kecil di pasar tradisional pada tahun 1995, beliau membangun usaha ini dari nol dengan modal seadanya namun tekad yang luar biasa besar.
                    </p>
                    
                    <p>
                        Dengan resep rahasia keluarga yang diwariskan turun temurun dan dedikasi tinggi terhadap kualitas, Pak Alif berhasil menciptakan cita rasa nasi goreng yang unik dan tak terlupakan. Setiap hidangan yang beliau buat selalu menggunakan bahan-bahan segar pilihan dan bumbu-bumbu berkualitas tinggi.
                    </p>
                    
                    <p>
                        Filosofi memasak Pak Alif sangat sederhana namun mendalam: "Memasak dengan hati akan menghasilkan rasa yang menyentuh hati". Inilah yang membuat setiap pelanggan selalu kembali lagi untuk merasakan kehangatan dan kelezatan nasi goreng buatan beliau.
                    </p>
                    
                    <p>
                        Kini, di era digital, Pak Alif dengan bangga membawa warung tradisionalnya ke platform online, memungkinkan lebih banyak orang untuk menikmati kelezatan nasi goreng legendaris yang telah dipercaya ribuan pelanggan selama hampir tiga dekade.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonial Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Testimonials</h2>
        </div>
        
        <div class="relative max-w-4xl mx-auto">
            <!-- Slider Container -->
            <div class="testimonial-slider overflow-hidden">
                <div class="testimonial-track flex transition-transform duration-500 ease-in-out" id="testimonialTrack">
                    <!-- Testimonial 1 -->
                    <div class="testimonial-slide w-full flex-shrink-0 px-8">
                        <div class="text-center">
                            <div class="border-l-4 border-blue-600 pl-8 mb-8">
                                <p class="text-xl lg:text-2xl text-gray-700 leading-relaxed mb-6 italic">
                                    "Nasi goreng terenak yang pernah saya coba! Bumbu meresap sempurna dan porsinya juga pas. Sudah langganan hampir 2 tahun dan tidak pernah kecewa. Terima kasih Pak Alif!"
                                </p>
                            </div>
                            <p class="text-lg font-semibold text-gray-900">– Budi Santoso (Pelanggan Setia)</p>
                        </div>
                    </div>
                    
                    <!-- Testimonial 2 -->
                    <div class="testimonial-slide w-full flex-shrink-0 px-8">
                        <div class="text-center">
                            <div class="border-l-4 border-blue-600 pl-8 mb-8">
                                <p class="text-xl lg:text-2xl text-gray-700 leading-relaxed mb-6 italic">
                                    "Pelayanannya cepat dan ramah. Nasi gorengnya benar-benar autentik dengan cita rasa yang khas. Recommended banget untuk yang suka makanan tradisional!"
                                </p>
                            </div>
                            <p class="text-lg font-semibold text-gray-900">– Sari Dewi (Ibu Rumah Tangga)</p>
                        </div>
                    </div>
                    
                    <!-- Testimonial 3 -->
                    <div class="testimonial-slide w-full flex-shrink-0 px-8">
                        <div class="text-center">
                            <div class="border-l-4 border-blue-600 pl-8 mb-8">
                                <p class="text-xl lg:text-2xl text-gray-700 leading-relaxed mb-6 italic">
                                    "Dari dulu sampai sekarang rasanya tetap konsisten enak. Platform online-nya juga memudahkan untuk pesan. Sangat puas dengan layanannya!"
                                </p>
                            </div>
                            <p class="text-lg font-semibold text-gray-900">– Ahmad Rizki (Karyawan Swasta)</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Navigation Arrows -->
            <button class="absolute left-0 top-1/2 transform -translate-y-1/2 bg-white rounded-full p-3 shadow-lg hover:bg-gray-50 transition" onclick="previousTestimonial()">
                <i class="fas fa-chevron-left text-gray-600"></i>
            </button>
            <button class="absolute right-0 top-1/2 transform -translate-y-1/2 bg-white rounded-full p-3 shadow-lg hover:bg-gray-50 transition" onclick="nextTestimonial()">
                <i class="fas fa-chevron-right text-gray-600"></i>
            </button>
            
            <!-- Dots Indicator -->
            <div class="flex justify-center mt-8 space-x-2">
                <button class="dot w-3 h-3 rounded-full bg-gray-800 transition" onclick="currentTestimonial(1)"></button>
                <button class="dot w-3 h-3 rounded-full bg-gray-400 transition" onclick="currentTestimonial(2)"></button>
                <button class="dot w-3 h-3 rounded-full bg-gray-400 transition" onclick="currentTestimonial(3)"></button>
            </div>
        </div>
    </div>
    
    <script>
        let currentSlide = 0;
        const totalSlides = 3;
        
        function showTestimonial(n) {
            const track = document.getElementById('testimonialTrack');
            const dots = document.querySelectorAll('.dot');
            
            if (n >= totalSlides) currentSlide = 0;
            if (n < 0) currentSlide = totalSlides - 1;
            
            track.style.transform = `translateX(-${currentSlide * 100}%)`;
            
            dots.forEach((dot, index) => {
                dot.classList.toggle('bg-gray-800', index === currentSlide);
                dot.classList.toggle('bg-gray-400', index !== currentSlide);
            });
        }
        
        function nextTestimonial() {
            currentSlide++;
            showTestimonial(currentSlide);
        }
        
        function previousTestimonial() {
            currentSlide--;
            showTestimonial(currentSlide);
        }
        
        function currentTestimonial(n) {
            currentSlide = n - 1;
            showTestimonial(currentSlide);
        }
        
        // Auto slide
        setInterval(nextTestimonial, 5000);
    </script>
</section>
@endsection
