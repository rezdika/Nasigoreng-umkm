<!-- Footer -->
<footer class="bg-gray-900 text-white">
    <div class="container mx-auto px-4 py-16">
        <div class="grid md:grid-cols-4 gap-8">
            <!-- Brand Section -->
            <div class="md:col-span-2">
                <div class="flex items-center mb-6">
                    <div class="bg-primary p-3 rounded-xl mr-4">
                        <i class="fas fa-utensils text-white text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-brand text-white">Nasi Goreng Alif</h3>
                        </div>
                </div>
                <p class="text-gray-300 leading-relaxed mb-6 max-w-md font-body">
                    Dari warung pasar tradisional kini hadir secara online. Melayani dengan cita rasa autentik sejak 1995 dan dipercaya ribuan pelanggan.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="bg-gray-800 p-3 rounded-lg hover:bg-primary transition">
                        <i class="fab fa-facebook-f text-white"></i>
                    </a>
                    <a href="#" class="bg-gray-800 p-3 rounded-lg hover:bg-primary transition">
                        <i class="fab fa-instagram text-white"></i>
                    </a>
                    <a href="#" class="bg-gray-800 p-3 rounded-lg hover:bg-primary transition">
                        <i class="fab fa-whatsapp text-white"></i>
                    </a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div>
                <h4 class="text-lg font-bold mb-6 text-white font-body">Menu Cepat</h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-amber-400 transition flex items-center">
                        <i class="fas fa-home w-5 mr-2"></i>Beranda
                    </a></li>
                    <li><a href="{{ route('menu') }}" class="text-gray-300 hover:text-amber-400 transition flex items-center">
                        <i class="fas fa-utensils w-5 mr-2"></i>Menu
                    </a></li>
                    <li><a href="{{ route('about') }}" class="text-gray-300 hover:text-amber-400 transition flex items-center">
                        <i class="fas fa-info-circle w-5 mr-2"></i>Tentang Kami
                    </a></li>
                    <li><a href="{{ route('contact') }}" class="text-gray-300 hover:text-amber-400 transition flex items-center">
                        <i class="fas fa-phone w-5 mr-2"></i>Kontak
                    </a></li>
                    <li><a href="{{ route('order.create') }}" class="text-gray-300 hover:text-amber-400 transition flex items-center">
                        <i class="fas fa-shopping-cart w-5 mr-2"></i>Pesan Sekarang
                    </a></li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div>
                <h4 class="text-lg font-bold mb-6 text-white font-body">Hubungi Kami</h4>
                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="bg-primary p-2 rounded-lg mr-3 mt-1">
                            <i class="fas fa-phone text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="text-gray-300 text-sm">Telepon</p>
                            <a href="tel:08123456789" class="text-white font-semibold hover:text-amber-400 transition">
                                0812-3456-7890
                            </a>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="bg-primary p-2 rounded-lg mr-3 mt-1">
                            <i class="fas fa-map-marker-alt text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="text-gray-300 text-sm">Alamat</p>
                            <p class="text-white font-semibold">Pasar Tradisional<br>Jakarta Pusat</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="bg-primary p-2 rounded-lg mr-3 mt-1">
                            <i class="fas fa-clock text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="text-gray-300 text-sm">Jam Buka</p>
                            <p class="text-white font-semibold">Senin - Minggu<br>06:00 - 22:00 WIB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bottom Bar -->
    <div class="border-t border-gray-800">
        <div class="container mx-auto px-4 py-6">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 text-sm mb-4 md:mb-0 ">
                    &copy; 2024 Nasi Goreng Alif. Semua hak dilindungi undang-undang.
                </p>
              
            </div>
        </div>
    </div>
</footer>
