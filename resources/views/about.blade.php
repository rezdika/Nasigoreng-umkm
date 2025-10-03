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

<!-- Story Section -->
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <!-- Content -->
            <div>
                <h2 class="text-3xl lg:text-4xl font-heading text-gray-900 mb-8">Sejarah Perjalanan Kami</h2>
                
                <div class="space-y-6 text-gray-600 leading-relaxed">
                    <div class="flex items-start space-x-4">
                        <div class="bg-accent p-2 rounded-lg flex-shrink-0 mt-1">
                            <i class="fas fa-calendar text-primary"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-2">1995 - Awal Mula</h3>
                            <p>Pak Alif memulai usaha dari sebuah warung kecil di pasar tradisional dengan modal seadanya namun tekad yang besar untuk menyajikan nasi goreng terenak.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="bg-orange-100 p-2 rounded-lg flex-shrink-0 mt-1">
                            <i class="fas fa-heart text-orange-600"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-2">Resep Turun Temurun</h3>
                            <p>Dengan resep rahasia keluarga dan dedikasi tinggi terhadap kualitas, Nasi Goreng Alif perlahan menjadi favorit para pedagang dan pembeli di pasar.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="bg-blue-100 p-2 rounded-lg flex-shrink-0 mt-1">
                            <i class="fas fa-laptop text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-2">2025 - Transformasi Digital</h3>
                            <p>Di era digital ini, kami berkomitmen membawa cita rasa nasi goreng legendaris dari pasar tradisional ke dunia online, memudahkan pelanggan memesan kapan saja.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="bg-green-100 p-2 rounded-lg flex-shrink-0 mt-1">
                            <i class="fas fa-trophy text-green-600"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-2">Pencapaian Hari Ini</h3>
                            <p>Setelah hampir 30 tahun beroperasi, kami bangga telah melayani ribuan pelanggan dan siap menjangkau lebih banyak orang melalui platform digital.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Image -->
            <div class="relative">
                <div class="bg-amber-50 rounded-2xl p-8">
                    <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                        <i class="fas fa-store text-primary text-6xl mb-6"></i>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Sejak 1995</h3>
                        <p class="text-gray-600 mb-6">Melayani dengan cinta dan dedikasi</p>
                        <div class="grid grid-cols-2 gap-4 text-center">
                            <div>
                                <div class="text-2xl font-bold text-primary">30+</div>
                                <div class="text-sm text-gray-600">Tahun</div>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-primary">5000+</div>
                                <div class="text-sm text-gray-600">Pelanggan</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vision Mission Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl lg:text-4xl font-heading text-gray-900 mb-4">Visi & Misi Kami</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Komitmen kami untuk terus berkembang dan memberikan yang terbaik
            </p>
        </div>
        
        <div class="grid lg:grid-cols-2 gap-12">
            <!-- Vision -->
            <div class="bg-white rounded-2xl p-8 shadow-sm">
                <div class="bg-accent w-16 h-16 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-eye text-primary text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Visi</h3>
                <p class="text-gray-600 leading-relaxed text-lg">
                    Menjadi UMKM nasi goreng terdepan yang berhasil bertransformasi dari pasar tradisional 
                    ke platform digital, memberikan kemudahan akses bagi pelanggan di era modern sambil 
                    mempertahankan kualitas dan cita rasa autentik.
                </p>
            </div>
            
            <!-- Mission -->
            <div class="bg-white rounded-2xl p-8 shadow-sm">
                <div class="bg-orange-100 w-16 h-16 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-bullseye text-orange-600 text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Misi</h3>
                <div class="text-gray-600 leading-relaxed space-y-3">
                    <p>• Memanfaatkan teknologi digital untuk memperluas jangkauan pasar</p>
                    <p>• Mempertahankan kualitas cita rasa autentik warisan keluarga</p>
                    <p>• Memberikan pengalaman pemesanan yang mudah dan nyaman</p>
                    <p>• Mendukung digitalisasi UMKM Indonesia</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl lg:text-4xl font-heading text-gray-900 mb-4">Nilai-Nilai Kami</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Prinsip yang menjadi fondasi dalam setiap langkah perjalanan kami
            </p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <div class="text-center group">
                <div class="bg-accent w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-amber-200 transition">
                    <i class="fas fa-heart text-primary text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Kualitas Terbaik</h3>
                <p class="text-gray-600 leading-relaxed">
                    Kami selalu menggunakan bahan-bahan segar dan berkualitas tinggi untuk setiap hidangan yang kami sajikan, 
                    memastikan setiap suapan memberikan kepuasan maksimal.
                </p>
            </div>
            
            <div class="text-center group">
                <div class="bg-orange-100 w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-orange-200 transition">
                    <i class="fas fa-handshake text-orange-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Pelayanan Ramah</h3>
                <p class="text-gray-600 leading-relaxed">
                    Setiap pelanggan adalah keluarga bagi kami. Kami berkomitmen memberikan pelayanan terbaik 
                    dengan keramahan dan kehangatan yang tulus dari hati.
                </p>
            </div>
            
            <div class="text-center group">
                <div class="bg-blue-100 w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-blue-200 transition">
                    <i class="fas fa-laptop text-blue-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Inovasi Digital</h3>
                <p class="text-gray-600 leading-relaxed">
                    Kami terus berinovasi dengan memanfaatkan teknologi digital untuk memberikan pengalaman terbaik, 
                    memudahkan akses dan meningkatkan kepuasan pelanggan.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl lg:text-4xl font-heading text-gray-900 mb-4">Tim Kami</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Orang-orang hebat di balik kelezatan setiap hidangan
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-4xl mx-auto">
            <div class="bg-white rounded-2xl p-8 text-center shadow-sm hover:shadow-md transition">
                <div class="bg-accent w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-user-tie text-primary text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Pak Alif</h3>
                <p class="text-primary font-semibold mb-4">Founder & Head Chef</p>
                <p class="text-gray-600 leading-relaxed">
                    Pendiri dan juru masak utama dengan pengalaman lebih dari 30 tahun di dunia kuliner nasi goreng. 
                    Penjaga resep rahasia keluarga.
                </p>
            </div>
            
            <div class="bg-white rounded-2xl p-8 text-center shadow-sm hover:shadow-md transition">
                <div class="bg-orange-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-user-friends text-orange-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Bu Sari</h3>
                <p class="text-orange-600 font-semibold mb-4">Operations Manager</p>
                <p class="text-gray-600 leading-relaxed">
                    Mengelola operasional harian dan memastikan setiap pesanan disiapkan dengan standar kualitas terbaik. 
                    Ahli dalam customer service.
                </p>
            </div>
            
            <div class="bg-white rounded-2xl p-8 text-center shadow-sm hover:shadow-md transition md:col-span-2 lg:col-span-1">
                <div class="bg-blue-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-users text-blue-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Tim Dapur</h3>
                <p class="text-blue-600 font-semibold mb-4">Kitchen Staff</p>
                <p class="text-gray-600 leading-relaxed">
                    Tim dapur yang berpengalaman dan terlatih, siap menyiapkan setiap pesanan dengan penuh dedikasi 
                    dan menjaga konsistensi rasa.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="bg-primary rounded-2xl p-12 text-center text-white">
            <h2 class="text-3xl lg:text-4xl font-heading mb-4">
                Siap Merasakan Kelezatan Kami?
            </h2>
            <p class="text-xl text-amber-100 mb-8 max-w-2xl mx-auto">
                Bergabunglah dengan ribuan pelanggan yang telah merasakan kelezatan nasi goreng legendaris kami
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('menu') }}" class="bg-white text-primary px-8 py-4 rounded-xl font-semibold hover:bg-gray-100 transition inline-flex items-center justify-center">
                    <i class="fas fa-utensils mr-2"></i>Lihat Menu
                </a>
                <a href="{{ route('contact') }}" class="border-2 border-white text-white px-8 py-4 rounded-xl font-semibold hover:bg-white hover:text-primary transition inline-flex items-center justify-center">
                    <i class="fas fa-phone mr-2"></i>Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
