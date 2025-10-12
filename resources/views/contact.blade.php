@extends('layouts.app')

@section('title', 'Kontak - Nasi Goreng Alif')

@push('styles')
<link href="{{ asset('assets/css/pages/contact.css') }}" rel="stylesheet">
@endpush

@section('content')
<!-- Hero Section -->
<section class="hero-section min-h-screen flex items-center relative overflow-hidden" style="background-image: url('{{ asset('assets/images/banner-tentang.png') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
    <!-- Background overlay for better text readability -->
    <div class="absolute inset-0 bg-black bg-opacity-40 backdrop-blur-sm z-0"></div>
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16">
            <div class="inline-block bg-white bg-opacity-20 text-white px-6 py-3 rounded-full text-sm font-semibold mb-6 backdrop-blur-sm">
                Hubungi Kami
            </div>
            <h1 class="text-4xl lg:text-6xl font-brand text-white mb-6">
                Mari <span class="text-amber-800">Terhubung</span>
            </h1>
            <p class="text-xl text-gray-200 max-w-3xl mx-auto leading-relaxed">
                Kami siap melayani Anda dengan sepenuh hati. Jangan ragu untuk menghubungi kami 
                kapan saja untuk pertanyaan, saran, atau pemesanan khusus.
            </p>
        </div>
    </div>
</section>

@include('partials.breadcrumb', ['breadcrumbs' => [['title' => 'Kontak', 'url' => route('contact')]]])

<!-- Contact Section -->
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-16">
            <!-- Contact Info -->
            <div>
                <h2 class="text-3xl font-heading text-gray-900 mb-8">Informasi Kontak</h2>
                
                <div class="space-y-8">
                    <div class="flex items-start space-x-4">
                        <div class="bg-amber-100 w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-map-marker-alt text-amber-700 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Alamat Warung</h3>
                            <p class="text-gray-600 leading-relaxed">
                                3P5J+24M, Cinunuk<br>
                                Kec. Cileunyi, Kabupaten Bandung<br>
                                Jawa Barat 40624
                            </p>
                            <a href="https://maps.app.goo.gl/jNqCQQS5cCTXEioA7" target="_blank" 
                               class="inline-flex items-center text-primary hover:text-amber-700 font-semibold mt-2">
                                <i class="fas fa-external-link-alt mr-2"></i>Lihat di Maps
                            </a>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="bg-amber-200 w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-phone text-amber-800 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Telepon</h3>
                            <div class="space-y-1">
                                <p class="text-gray-600">
                                    <a href="https://wa.me/{{ \App\Models\Setting::get('contact_whatsapp', '6289520201383') }}" target="_blank" class="hover:text-primary transition">{{ \App\Models\Setting::get('contact_phone_primary', '089520201383') }}</a>
                                    <span class="text-sm text-gray-500 ml-2">(WhatsApp)</span>
                                </p>
                                <p class="text-gray-600">
                                    <a href="tel:{{ \App\Models\Setting::get('contact_phone_secondary', '089520201383') }}" class="hover:text-primary transition">{{ \App\Models\Setting::get('contact_phone_secondary', '089520201383') }}</a>
                                    <span class="text-sm text-gray-500 ml-2">(Telepon)</span>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="bg-amber-300 w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-envelope text-amber-900 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Email</h3>
                            <p class="text-gray-600">
                                <a href="mailto:{{ \App\Models\Setting::get('contact_email', 'info@nasigorengalif.com') }}" class="hover:text-primary transition">
                                    {{ \App\Models\Setting::get('contact_email', 'info@nasigorengalif.com') }}
                                </a>
                            </p>
                            <p class="text-sm text-gray-500 mt-1">Respon dalam 24 jam</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="bg-amber-100 w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-clock text-amber-700 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Jam Operasional</h3>
                            <div class="space-y-2">
                                <p class="text-gray-600">
                                    <span class="font-semibold">Senin - Minggu:</span> {{ \App\Models\Setting::get('contact_hours', '06:00 - 22:00 WIB') }}
                                </p>
                                <div class="inline-flex items-center bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm font-semibold">
                                    <i class="fas fa-circle text-amber-600 mr-2 text-xs"></i>
                                    Buka Setiap Hari
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="mt-12">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Hubungi Langsung</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <a href="https://wa.me/{{ \App\Models\Setting::get('contact_whatsapp', '6289520201383') }}?text=Halo, saya ingin bertanya tentang menu" 
                           target="_blank" 
                           class="bg-green-600 text-white p-4 rounded-xl hover:bg-green-700 transition text-center">
                            <i class="fab fa-whatsapp text-2xl mb-2"></i>
                            <div class="font-semibold">WhatsApp</div>
                            <div class="text-sm text-green-100">Chat Langsung</div>
                        </a>
                        <a href="tel:{{ \App\Models\Setting::get('contact_phone_primary', '089520201383') }}" 
                           class="bg-amber-700 text-white p-4 rounded-xl hover:bg-amber-800 transition text-center">
                            <i class="fas fa-phone text-2xl mb-2"></i>
                            <div class="font-semibold">Telepon</div>
                            <div class="text-sm text-amber-100">Panggil Sekarang</div>
                        </a>
                    </div>
                </div>
                
                <!-- Social Media -->
                <div class="mt-12">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Ikuti Media Sosial Kami</h3>
                    <div class="flex space-x-4">
                        <a href="{{ \App\Models\Setting::get('social_facebook', '#') }}" class="bg-amber-600 text-white w-12 h-12 rounded-xl flex items-center justify-center hover:bg-amber-700 transition">
                            <i class="fab fa-facebook-f text-lg"></i>
                        </a>
                        <a href="{{ \App\Models\Setting::get('social_instagram', '#') }}" class="bg-amber-700 text-white w-12 h-12 rounded-xl flex items-center justify-center hover:bg-amber-800 transition">
                            <i class="fab fa-instagram text-lg"></i>
                        </a>
                        <a href="{{ \App\Models\Setting::get('social_youtube', '#') }}" class="bg-amber-800 text-white w-12 h-12 rounded-xl flex items-center justify-center hover:bg-amber-900 transition">
                            <i class="fab fa-youtube text-lg"></i>
                        </a>
                        <a href="{{ \App\Models\Setting::get('social_twitter', '#') }}" class="bg-amber-900 text-white w-12 h-12 rounded-xl flex items-center justify-center hover:bg-amber-950 transition">
                            <i class="fab fa-twitter text-lg"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div>
                <div class="bg-amber-50 rounded-2xl p-6 lg:p-8 border border-amber-200">
                    <h2 class="text-2xl lg:text-3xl font-heading text-gray-900 mb-2">Kirim Pesan</h2>
                    <p class="text-gray-600 mb-8">Sampaikan pertanyaan, saran, atau kritik Anda kepada kami.</p>
                    
                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6" id="contact-form">
                        @csrf
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-user mr-2"></i>Nama Lengkap
                                </label>
                                <input type="text" id="name" name="name" required 
                                       value="{{ old('name') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition"
                                       placeholder="Masukkan nama lengkap">
                                @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-envelope mr-2"></i>Email
                                </label>
                                <input type="email" id="email" name="email" required 
                                       value="{{ old('email') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition"
                                       placeholder="nama@email.com">
                                @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-phone mr-2"></i>Nomor Telepon
                            </label>
                            <input type="tel" id="phone" name="phone" 
                                   value="{{ old('phone') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition"
                                   placeholder="0812-3456-7890">
                            @error('phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="subject" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-tag mr-2"></i>Subjek
                            </label>
                            <select id="subject" name="subject" required 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition">
                                <option value="">Pilih subjek pesan</option>
                                <option value="Pertanyaan Menu" {{ old('subject') == 'Pertanyaan Menu' ? 'selected' : '' }}>Pertanyaan Menu</option>
                                <option value="Pemesanan Khusus" {{ old('subject') == 'Pemesanan Khusus' ? 'selected' : '' }}>Pemesanan Khusus</option>
                                <option value="Keluhan" {{ old('subject') == 'Keluhan' ? 'selected' : '' }}>Keluhan</option>
                                <option value="Saran" {{ old('subject') == 'Saran' ? 'selected' : '' }}>Saran</option>
                                <option value="Kerjasama" {{ old('subject') == 'Kerjasama' ? 'selected' : '' }}>Kerjasama</option>
                                <option value="Lainnya" {{ old('subject') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('subject')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="message" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-comment mr-2"></i>Pesan
                            </label>
                            <textarea id="message" name="message" rows="5" required 
                                      class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition resize-none"
                                      placeholder="Tulis pesan Anda di sini...">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <button type="submit" 
                                class="w-full bg-primary text-white py-4 rounded-xl font-semibold hover:bg-secondary transition duration-200 flex items-center justify-center">
                            <i class="fas fa-paper-plane mr-2"></i>
                            <span id="submit-text">Kirim Pesan</span>
                            <div id="loading-spinner" class="hidden ml-2">
                                <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></div>
                            </div>
                        </button>
                    </form>
                    
                    <div class="mt-8 p-4 bg-amber-100 rounded-xl border border-amber-300">
                        <div class="flex items-start space-x-3">
                            <i class="fas fa-info-circle text-amber-700 mt-1"></i>
                            <div class="text-sm text-amber-900">
                                <p class="font-semibold mb-1">Informasi Penting:</p>
                                <ul class="space-y-1 text-amber-800">
                                    <li>• Kami akan merespon dalam 24 jam</li>
                                    <li>• Untuk pemesanan urgent, hubungi WhatsApp</li>
                                    <li>• Semua data Anda akan dijaga kerahasiaannya</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-20 bg-amber-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-heading text-gray-900 mb-4">Lokasi Warung Kami</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Temukan kami di lokasi strategis di pusat kota. Mudah dijangkau dengan transportasi umum.
            </p>
        </div>
        
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.5654852383404!2d107.7277170719489!3d-6.942417993057633!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68c3fe481ab53b%3A0x7987ea011d96f56!2sNasi%20goreng%20Alif!5e0!3m2!1sid!2sid!4v1760066344553!5m2!1sid!2sid" 
                    width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
            </iframe>
            
            <div class="p-6">
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="bg-amber-600 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-map-marker-alt text-white"></i>
                        </div>
                        <h3 class="font-bold text-amber-900 mb-1">Alamat</h3>
                        <p class="text-sm text-amber-700">3P5J+24M, Cinunuk, Kec. Cileunyi, Kabupaten Bandung, Jawa Barat 40624</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-amber-700 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-car text-white"></i>
                        </div>
                        <h3 class="font-bold text-amber-900 mb-1">Parkir</h3>
                        <p class="text-sm text-amber-700">Tersedia parkir luas</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-amber-800 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-bus text-white"></i>
                        </div>
                        <h3 class="font-bold text-amber-900 mb-1">Transportasi</h3>
                        <p class="text-sm text-amber-700">Dekat halte TransJakarta</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-8">
            <a href="https://maps.app.goo.gl/jNqCQQS5cCTXEioA7" target="_blank" 
               class="inline-flex items-center bg-amber-700 text-white px-6 py-3 rounded-xl hover:bg-amber-800 transition font-semibold">
                <i class="fas fa-directions mr-2"></i>
                Dapatkan Petunjuk Arah
            </a>
        </div>
    </div>
</section>

<!-- Success/Error Messages -->
@if(session('success'))
    <div id="success-toast" class="fixed top-4 right-4 bg-green-600 text-white px-6 py-4 rounded-xl shadow-lg z-50 transform translate-x-full transition-transform">
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    </div>
@endif

@if(session('error'))
    <div id="error-toast" class="fixed top-4 right-4 bg-red-600 text-white px-6 py-4 rounded-xl shadow-lg z-50 transform translate-x-full transition-transform">
        <div class="flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
        </div>
    </div>
@endif

<script>
// Show toast messages
document.addEventListener('DOMContentLoaded', function() {
    const successToast = document.getElementById('success-toast');
    const errorToast = document.getElementById('error-toast');
    
    if (successToast) {
        setTimeout(() => successToast.classList.remove('translate-x-full'), 100);
        setTimeout(() => successToast.classList.add('translate-x-full'), 5000);
    }
    
    if (errorToast) {
        setTimeout(() => errorToast.classList.remove('translate-x-full'), 100);
        setTimeout(() => errorToast.classList.add('translate-x-full'), 5000);
    }
});

// Form submission with loading state
document.getElementById('contact-form').addEventListener('submit', function() {
    const submitBtn = this.querySelector('button[type="submit"]');
    const submitText = document.getElementById('submit-text');
    const loadingSpinner = document.getElementById('loading-spinner');
    
    submitBtn.disabled = true;
    submitText.textContent = 'Mengirim...';
    loadingSpinner.classList.remove('hidden');
});
</script>
@endsection
