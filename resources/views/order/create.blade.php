@extends('layouts.app')

@section('title', 'Buat Pesanan - Nasi Goreng Alif')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
<!-- Header Section -->
<section class="bg-gradient-to-r from-amber-800 via-orange-700 to-amber-900 py-16 relative overflow-hidden">
    <div class="absolute inset-0 bg-black bg-opacity-20"></div>
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center">
            <h1 class="text-4xl lg:text-5xl font-brand text-white mb-4">Buat Pesanan</h1>
            <p class="text-xl text-amber-100 max-w-2xl mx-auto">
                Lengkapi detail pesanan dan pilih metode pembayaran yang sesuai
            </p>
        </div>
    </div>
</section>

@include('partials.breadcrumb', ['breadcrumbs' => [
    ['title' => 'Menu', 'url' => route('menu')],
    ['title' => 'Buat Pesanan', 'url' => route('order.create')]
]])

<div class="min-h-screen bg-amber-50 py-12">
    <div class="max-w-7xl mx-auto px-4">
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <h4 class="font-semibold text-red-800 mb-2">Terjadi kesalahan:</h4>
            <ul class="text-red-600 text-sm space-y-1">
                @foreach($errors->all() as $error)
                <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        
        <form id="orderForm" action="{{ route('order.store') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Form Card (Left) -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-bold text-amber-900 mb-6">Detail Pesanan</h2>
                        
                        <!-- Customer Info -->
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-amber-800 mb-4">Informasi Pelanggan</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-amber-800 mb-2">Nama Lengkap</label>
                                    <input type="text" name="customer_name" value="{{ old('customer_name', $user->name ?? '') }}" 
                                           class="w-full px-4 py-3 border border-amber-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 bg-white" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-amber-800 mb-2">Nomor Telepon</label>
                                    <input type="tel" name="customer_phone" value="{{ old('customer_phone', $user->phone ?? '') }}" 
                                           class="w-full px-4 py-3 border border-amber-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 bg-white" required>
                                </div>
                            </div>
                        </div>

                        <!-- Delivery Option -->
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-amber-800 mb-4">Opsi Pengiriman</h3>
                            <div class="space-y-3">
                                <label class="flex items-center p-4 border border-amber-300 rounded-lg hover:bg-amber-50 cursor-pointer transition">
                                    <input type="radio" name="delivery_option" value="pickup" class="mr-4 text-amber-600 focus:ring-amber-500" checked>
                                    <div class="flex items-center">
                                        <i class="fas fa-store text-amber-600 mr-3"></i>
                                        <div>
                                            <span class="font-medium text-amber-900">Ambil di Tempat</span>
                                            <p class="text-sm text-amber-700">Gratis - Ambil langsung di warung</p>
                                        </div>
                                    </div>
                                </label>
                                <label class="flex items-center p-4 border border-amber-300 rounded-lg hover:bg-amber-50 cursor-pointer transition">
                                    <input type="radio" name="delivery_option" value="delivery" class="mr-4 text-amber-600 focus:ring-amber-500">
                                    <div class="flex items-center">
                                        <i class="fas fa-motorcycle text-amber-600 mr-3"></i>
                                        <div>
                                            <span class="font-medium text-amber-900">Antar ke Alamat</span>
                                            <p class="text-sm text-amber-700">Rp 15.000 - Zona pengiriman 10km (GPS otomatis)</p>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            
                            <div id="addressSection" class="mt-4 hidden">
                                <!-- Map Container -->
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-amber-800 mb-2">Pilih Lokasi Pengiriman</label>
                                    <div id="map" class="w-full h-80 rounded-lg border border-amber-300 mb-3"></div>
                                    <div class="flex flex-wrap gap-2 mb-3">
                                        <button type="button" id="getLocationBtn" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center text-sm">
                                            <i class="fas fa-crosshairs mr-2"></i>Lokasi Saya
                                        </button>
                                        <div class="relative flex-1 min-w-48">
                                            <input type="text" id="searchAddress" placeholder="Cari alamat..." 
                                                   class="w-full px-4 py-2 pl-10 border border-amber-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 text-sm">
                                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-amber-600"></i>
                                        </div>
                                        <button type="button" id="searchBtn" class="bg-amber-600 text-white px-4 py-2 rounded-lg hover:bg-amber-700 transition text-sm">
                                            <i class="fas fa-search mr-1"></i>Cari
                                        </button>
                                    </div>
                                    <div id="searchResults" class="hidden bg-white border border-amber-300 rounded-lg max-h-48 overflow-y-auto shadow-lg mb-3"></div>
                                    <p class="text-xs text-amber-700">🔴 Warung • 🔵 Lokasi Anda • Klik pada peta untuk memilih lokasi</p>
                                </div>
                                
                                <!-- Location Info -->
                                <div id="locationInfo" class="hidden mb-4 p-3 bg-green-50 border border-green-200 rounded-lg">
                                    <div class="flex items-center text-green-700">
                                        <i class="fas fa-check-circle mr-2"></i>
                                        <span>Lokasi berhasil dipilih</span>
                                    </div>
                                    <div class="text-sm text-green-600 mt-1">
                                        <div>Jarak: <span id="distanceDisplay">-</span> km</div>
                                        <div>Status: <span id="deliveryStatus">-</span></div>
                                    </div>
                                </div>
                                
                                <!-- Address Field -->
                                <label class="block text-sm font-medium text-amber-800 mb-2">Alamat Lengkap</label>
                                <textarea name="customer_address" id="customerAddress" rows="3" placeholder="Klik pada peta atau gunakan pencarian untuk mendapatkan alamat..."
                                          class="w-full px-4 py-3 border border-amber-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 bg-white"></textarea>
                                <input type="hidden" name="customer_lat" value="0">
                                <input type="hidden" name="customer_lng" value="0">
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-amber-800 mb-4">Metode Pembayaran</h3>
                            <div class="space-y-3">
                                <label class="flex items-center p-4 border border-amber-300 rounded-lg hover:bg-amber-50 cursor-pointer transition">
                                    <input type="radio" name="payment_method" value="cod" class="mr-4 text-amber-600 focus:ring-amber-500" checked>
                                    <div class="flex items-center">
                                        <i class="fas fa-money-bill-wave text-green-600 mr-3"></i>
                                        <div>
                                            <div class="font-medium text-amber-900">Bayar di Tempat (COD)</div>
                                            <div class="text-sm text-amber-700">Bayar saat pesanan diterima</div>
                                        </div>
                                    </div>
                                </label>
                                <label class="flex items-center p-4 border border-amber-300 rounded-lg hover:bg-amber-50 cursor-pointer transition">
                                    <input type="radio" name="payment_method" value="bank_transfer" class="mr-4 text-amber-600 focus:ring-amber-500">
                                    <div class="flex items-center flex-1">
                                        <i class="fas fa-university text-blue-600 mr-3"></i>
                                        <div class="flex-1">
                                            <div class="font-medium text-amber-900">Transfer Bank</div>
                                            <div class="text-sm text-amber-700">Pilih bank tujuan</div>
                                        </div>
                                    </div>
                                </label>
                                <div id="bankOptions" class="hidden ml-8 mt-2 space-y-2">
                                    <select name="bank_type" class="w-full px-3 py-2 border border-amber-300 rounded-lg focus:ring-2 focus:ring-amber-500">
                                        <option value="">Pilih Bank</option>
                                        <option value="bca">BCA - 1234567890 (Nasi Goreng Alif)</option>
                                        <option value="bri">BRI - 0987654321 (Nasi Goreng Alif)</option>
                                        <option value="bni">BNI - 1122334455 (Nasi Goreng Alif)</option>
                                        <option value="mandiri">Mandiri - 5566778899 (Nasi Goreng Alif)</option>
                                    </select>
                                </div>
                                
                                <label class="flex items-center p-4 border border-amber-300 rounded-lg hover:bg-amber-50 cursor-pointer transition">
                                    <input type="radio" name="payment_method" value="ewallet" class="mr-4 text-amber-600 focus:ring-amber-500">
                                    <div class="flex items-center flex-1">
                                        <i class="fas fa-qrcode text-purple-600 mr-3"></i>
                                        <div class="flex-1">
                                            <div class="font-medium text-amber-900">E-Wallet</div>
                                            <div class="text-sm text-amber-700">Pilih e-wallet</div>
                                        </div>
                                    </div>
                                </label>
                                <div id="ewalletOptions" class="hidden ml-8 mt-2 space-y-2">
                                    <select name="ewallet_type" class="w-full px-3 py-2 border border-amber-300 rounded-lg focus:ring-2 focus:ring-amber-500">
                                        <option value="">Pilih E-Wallet</option>
                                        <option value="gopay">GoPay - 081234567890</option>
                                        <option value="ovo">OVO - 081234567890</option>
                                        <option value="dana">DANA - 081234567890</option>
                                        <option value="shopeepay">ShopeePay - 081234567890</option>
                                        <option value="qris">QRIS (Semua E-Wallet)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-amber-800 mb-4">Catatan Pesanan</h3>
                            <textarea name="notes" rows="3" placeholder="Tambahkan catatan khusus untuk pesanan Anda..."
                                      class="w-full px-4 py-3 border border-amber-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 bg-white resize-none"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Order Summary Card (Right) -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-md p-6 sticky top-8">
                        <h2 class="text-xl font-bold text-amber-900 mb-6">Ringkasan Pesanan</h2>
                        
                        <div id="orderSummary" class="mb-6">
                            <div class="text-center text-amber-600 py-8">
                                <i class="fas fa-shopping-cart text-4xl mb-4 text-amber-300"></i>
                                <p class="text-amber-700 mb-4">Keranjang Anda kosong</p>
                                <a href="{{ route('menu') }}" class="bg-gradient-to-r from-amber-600 to-orange-600 text-white px-6 py-3 rounded-xl font-semibold hover:from-amber-700 hover:to-orange-700 transform hover:scale-105 transition duration-200 inline-flex items-center shadow-lg">
                                    <i class="fas fa-utensils mr-2"></i>Lihat Menu Kami
                                </a>
                            </div>
                        </div>

                        <!-- Total Section -->
                        <div id="totalSection" class="hidden">
                            <div class="border-t pt-4">
                                <div class="space-y-2 mb-4">
                                    <div class="flex justify-between text-sm">
                                        <span class="text-amber-700">Subtotal</span>
                                        <span id="subtotalDisplay">Rp 0</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-amber-700">Ongkos Kirim</span>
                                        <span id="deliveryFeeDisplay">Rp 0</span>
                                    </div>
                                </div>
                                <div class="border-t pt-2">
                                    <div class="flex justify-between text-lg font-bold">
                                        <span class="text-amber-900">Total</span>
                                        <span class="text-orange-700" id="totalDisplay">Rp 0</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" id="submitOrder" 
                                class="w-full bg-gradient-to-r from-amber-600 to-orange-600 text-white py-4 px-8 rounded-xl font-bold text-lg hover:from-amber-700 hover:to-orange-700 transform hover:scale-105 transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none shadow-lg mt-6"
                                disabled>
                            <span id="submitText" class="flex items-center justify-center">
                                <i class="fas fa-credit-card mr-2"></i>
                                Lanjut ke Pembayaran
                            </span>
                            <span id="submitLoading" class="hidden flex items-center justify-center">
                                <i class="fas fa-spinner fa-spin mr-2"></i>Memproses...
                            </span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Hidden fields -->
            <input type="hidden" name="subtotal_amount" id="subtotalAmount">
            <input type="hidden" name="delivery_fee" id="deliveryFee" value="0">
            <input type="hidden" name="total_amount" id="totalAmount">
            <input type="hidden" name="customer_address" value="" id="hiddenAddress">
            <div id="itemsContainer"></div>
        </form>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// Initialize products data
window.products = @json($products);

// Map variables
let map = null;
let customerMarker = null;
let warungMarker = null;
let routeLine = null;

document.addEventListener('DOMContentLoaded', function() {
    const deliveryOptions = document.querySelectorAll('input[name="delivery_option"]');
    const addressSection = document.getElementById('addressSection');
    const deliveryFeeInput = document.getElementById('deliveryFee');
    const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
    
    // Warung coordinates
    const warungLat = -6.9419;
    const warungLng = 107.7306;
    
    // Handle delivery option change
    deliveryOptions.forEach(option => {
        option.addEventListener('change', function() {
            if (this.value === 'delivery') {
                addressSection.classList.remove('hidden');
                deliveryFeeInput.value = '15000';
                document.getElementById('hiddenAddress').disabled = true;
                // Initialize map when delivery is selected
                setTimeout(() => initializeMap(), 100);
            } else {
                addressSection.classList.add('hidden');
                deliveryFeeInput.value = '0';
                document.getElementById('hiddenAddress').disabled = false;
                document.getElementById('hiddenAddress').value = 'Ambil di tempat';
            }
            updateOrderSummary();
        });
    });
    
    // Handle payment method change
    paymentMethods.forEach(method => {
        method.addEventListener('change', function() {
            const bankOptions = document.getElementById('bankOptions');
            const ewalletOptions = document.getElementById('ewalletOptions');
            
            // Hide all options first
            bankOptions.classList.add('hidden');
            ewalletOptions.classList.add('hidden');
            
            // Show relevant options
            if (this.value === 'bank_transfer') {
                bankOptions.classList.remove('hidden');
            } else if (this.value === 'ewallet') {
                ewalletOptions.classList.remove('hidden');
            }
        });
    });
    
    // Address search functionality
    const searchInput = document.getElementById('searchAddress');
    const searchBtn = document.getElementById('searchBtn');
    const searchResults = document.getElementById('searchResults');
    
    // Search button click
    searchBtn.addEventListener('click', function() {
        const query = searchInput.value.trim();
        if (query.length >= 2) {
            searchAddress(query);
        }
    });
    
    // Search on Enter key
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const query = this.value.trim();
            if (query.length >= 2) {
                searchAddress(query);
            }
        }
    });
    
    // Hide search results when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target) && !searchBtn.contains(e.target)) {
            searchResults.classList.add('hidden');
        }
    });
    
    function searchAddress(query) {
        // Add Indonesia bias to search
        const searchQuery = query + ', Indonesia';
        const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(searchQuery)}&limit=5&countrycodes=id&addressdetails=1`;
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                displaySearchResults(data);
            })
            .catch(error => {
                console.error('Search error:', error);
                searchResults.innerHTML = '<div class="p-3 text-red-600 text-sm">Gagal mencari alamat</div>';
                searchResults.classList.remove('hidden');
            });
    }
    
    function displaySearchResults(results) {
        if (results.length === 0) {
            searchResults.innerHTML = '<div class="p-3 text-gray-600 text-sm">Alamat tidak ditemukan</div>';
            searchResults.classList.remove('hidden');
            return;
        }
        
        let html = '';
        results.forEach((result, index) => {
            const displayName = result.display_name;
            const shortName = displayName.split(',').slice(0, 3).join(', ');
            
            html += `
                <div class="search-result-item p-3 hover:bg-amber-50 cursor-pointer border-b border-gray-100 last:border-b-0" 
                     data-lat="${result.lat}" data-lng="${result.lon}" data-address="${displayName}">
                    <div class="font-medium text-amber-900 text-sm">${shortName}</div>
                    <div class="text-xs text-amber-700 mt-1">${displayName}</div>
                </div>
            `;
        });
        
        searchResults.innerHTML = html;
        searchResults.classList.remove('hidden');
        
        // Add click handlers to results
        document.querySelectorAll('.search-result-item').forEach(item => {
            item.addEventListener('click', function() {
                const lat = parseFloat(this.dataset.lat);
                const lng = parseFloat(this.dataset.lng);
                const address = this.dataset.address;
                
                selectSearchResult(lat, lng, address);
            });
        });
    }
    
    function selectSearchResult(lat, lng, address) {
        // Hide search results
        searchResults.classList.add('hidden');
        searchInput.value = address.split(',')[0];
        
        // Calculate distance
        const distance = calculateDistance(warungLat, warungLng, lat, lng);
        
        // Update form fields
        document.querySelector('input[name="customer_lat"]').value = lat;
        document.querySelector('input[name="customer_lng"]').value = lng;
        document.getElementById('customerAddress').value = address;
        
        // Show location info
        const locationInfo = document.getElementById('locationInfo');
        const distanceDisplay = document.getElementById('distanceDisplay');
        const deliveryStatus = document.getElementById('deliveryStatus');
        const mapContainer = document.getElementById('mapContainer');
        
        distanceDisplay.textContent = distance.toFixed(2);
        
        if (distance <= 10) {
            deliveryStatus.textContent = 'Dalam zona pengiriman';
            deliveryStatus.className = 'text-green-600';
            locationInfo.className = 'mb-4 p-3 bg-green-50 border border-green-200 rounded-lg';
        } else {
            deliveryStatus.textContent = 'Di luar zona pengiriman (maks 10km)';
            deliveryStatus.className = 'text-red-600';
            locationInfo.className = 'mb-4 p-3 bg-red-50 border border-red-200 rounded-lg';
        }
        
        locationInfo.classList.remove('hidden');
        
        // Update existing map
        updateMapLocation(lat, lng, distance);
    }
    
    // GPS Location handler
    document.getElementById('getLocationBtn').addEventListener('click', function() {
        const btn = this;
        const originalText = btn.innerHTML;
        
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mendapatkan lokasi...';
        btn.disabled = true;
        
        if (!navigator.geolocation) {
            alert('GPS tidak didukung oleh browser Anda');
            btn.innerHTML = originalText;
            btn.disabled = false;
            return;
        }
        
        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                
                // Calculate distance
                const distance = calculateDistance(warungLat, warungLng, lat, lng);
                
                // Update form fields
                document.querySelector('input[name="customer_lat"]').value = lat;
                document.querySelector('input[name="customer_lng"]').value = lng;
                
                // Show location info
                const locationInfo = document.getElementById('locationInfo');
                const distanceDisplay = document.getElementById('distanceDisplay');
                const deliveryStatus = document.getElementById('deliveryStatus');
                const mapContainer = document.getElementById('mapContainer');
                
                distanceDisplay.textContent = distance.toFixed(2);
                
                if (distance <= 10) {
                    deliveryStatus.textContent = 'Dalam zona pengiriman';
                    deliveryStatus.className = 'text-green-600';
                    locationInfo.className = 'mb-4 p-3 bg-green-50 border border-green-200 rounded-lg';
                } else {
                    deliveryStatus.textContent = 'Di luar zona pengiriman (maks 10km)';
                    deliveryStatus.className = 'text-red-600';
                    locationInfo.className = 'mb-4 p-3 bg-red-50 border border-red-200 rounded-lg';
                }
                
                locationInfo.classList.remove('hidden');
                
                // Update existing map
                updateMapLocation(lat, lng, distance);
                
                // Get address from coordinates (reverse geocoding)
                getAddressFromCoords(lat, lng);
                
                btn.innerHTML = '<i class="fas fa-check mr-2"></i>Lokasi didapatkan';
                btn.disabled = false;
                btn.className = 'bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center';
            },
            function(error) {
                let errorMsg = 'Gagal mendapatkan lokasi';
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        errorMsg = 'Akses lokasi ditolak. Mohon izinkan akses lokasi.';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        errorMsg = 'Informasi lokasi tidak tersedia.';
                        break;
                    case error.TIMEOUT:
                        errorMsg = 'Timeout mendapatkan lokasi.';
                        break;
                }
                alert(errorMsg);
                btn.innerHTML = originalText;
                btn.disabled = false;
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 60000
            }
        );
    });
    
    // Calculate distance between two coordinates
    // Move calculateDistance to global scope for reuse
    window.calculateDistance = function(lat1, lng1, lat2, lng2) {
        const R = 6371; // Earth's radius in km
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLng = (lng2 - lng1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLng/2) * Math.sin(dLng/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c;
    }
    
    // Initialize map (called when delivery option is selected)
    function initializeMap() {
        if (map) {
            map.remove();
        }
        
        // Create map centered on warung
        map = L.map('map').setView([warungLat, warungLng], 13);
        
        // Add tile layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);
        
        // Add warung marker (red)
        warungMarker = L.marker([warungLat, warungLng], {
            icon: L.divIcon({
                className: 'custom-marker',
                html: '<div style="background-color: #ef4444; width: 24px; height: 24px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 6px rgba(0,0,0,0.4);"></div>',
                iconSize: [24, 24],
                iconAnchor: [12, 12]
            })
        }).addTo(map);
        
        warungMarker.bindPopup('<b>🍛 Nasi Goreng Alif</b><br>Warung Kami');
        
        // Add delivery zone circle (10km radius)
        L.circle([warungLat, warungLng], {
            color: '#10b981',
            fillColor: '#10b981',
            fillOpacity: 0.1,
            radius: 10000 // 10km in meters
        }).addTo(map);
        
        // Add click handler to map
        map.on('click', function(e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;
            
            // Calculate distance
            const distance = calculateDistance(warungLat, warungLng, lat, lng);
            
            // Update location
            updateMapLocation(lat, lng, distance);
            
            // Get address for clicked location
            getAddressFromCoords(lat, lng);
        });
    }
    
    // Update map with customer location
    function updateMapLocation(customerLat, customerLng, distance) {
        // Remove existing customer marker and route
        if (customerMarker) {
            map.removeLayer(customerMarker);
        }
        if (routeLine) {
            map.removeLayer(routeLine);
        }
        
        // Add customer marker (blue)
        customerMarker = L.marker([customerLat, customerLng], {
            icon: L.divIcon({
                className: 'custom-marker',
                html: '<div style="background-color: #3b82f6; width: 20px; height: 20px; border-radius: 50%; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>',
                iconSize: [20, 20],
                iconAnchor: [10, 10]
            })
        }).addTo(map);
        
        customerMarker.bindPopup(`<b>📍 Lokasi Anda</b><br>Jarak: ${distance.toFixed(2)} km`);
        
        // Add line between markers
        routeLine = L.polyline([[warungLat, warungLng], [customerLat, customerLng]], {
            color: distance <= 10 ? '#10b981' : '#ef4444',
            weight: 3,
            opacity: 0.7,
            dashArray: '5, 10'
        }).addTo(map);
        
        // Update form fields
        document.querySelector('input[name="customer_lat"]').value = customerLat;
        document.querySelector('input[name="customer_lng"]').value = customerLng;
        
        // Update location info
        const locationInfo = document.getElementById('locationInfo');
        const distanceDisplay = document.getElementById('distanceDisplay');
        const deliveryStatus = document.getElementById('deliveryStatus');
        
        distanceDisplay.textContent = distance.toFixed(2);
        
        if (distance <= 10) {
            deliveryStatus.textContent = 'Dalam zona pengiriman';
            deliveryStatus.className = 'text-green-600';
            locationInfo.className = 'mb-4 p-3 bg-green-50 border border-green-200 rounded-lg';
        } else {
            deliveryStatus.textContent = 'Di luar zona pengiriman (maks 10km)';
            deliveryStatus.className = 'text-red-600';
            locationInfo.className = 'mb-4 p-3 bg-red-50 border border-red-200 rounded-lg';
        }
        
        locationInfo.classList.remove('hidden');
        
        // Fit map to show both markers
        const group = new L.featureGroup([warungMarker, customerMarker]);
        map.fitBounds(group.getBounds().pad(0.1));
    }
    
    // Get address from coordinates using reverse geocoding
    function getAddressFromCoords(lat, lng) {
        const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&addressdetails=1`;
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                const addressField = document.getElementById('customerAddress');
                if (data && data.display_name) {
                    addressField.value = data.display_name;
                } else {
                    addressField.value = `Koordinat: ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                }
            })
            .catch(error => {
                console.error('Reverse geocoding error:', error);
                const addressField = document.getElementById('customerAddress');
                addressField.value = `Koordinat: ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
            });
    }
    
    // Load cart and update summary
    function updateOrderSummary() {
        const cartData = localStorage.getItem('cart') || localStorage.getItem('orderItems') || '[]';
        const cart = JSON.parse(cartData);
        const summaryDiv = document.getElementById('orderSummary');
        const totalSection = document.getElementById('totalSection');
        const submitBtn = document.getElementById('submitOrder');
        
        if (cart.length === 0) {
            summaryDiv.innerHTML = `
                <div class="text-center text-amber-600 py-8">
                    <i class="fas fa-shopping-cart text-4xl mb-4 text-amber-300"></i>
                    <p class="text-amber-700 mb-4">Keranjang Anda kosong</p>
                    <a href="{{ route('menu') }}" class="bg-gradient-to-r from-amber-600 to-orange-600 text-white px-6 py-3 rounded-xl font-semibold hover:from-amber-700 hover:to-orange-700 transform hover:scale-105 transition duration-200 inline-flex items-center shadow-lg">
                        <i class="fas fa-utensils mr-2"></i>Lihat Menu Kami
                    </a>
                </div>
            `;
            totalSection.classList.add('hidden');
            submitBtn.disabled = true;
            return;
        }
        
        let subtotal = 0;
        let html = '<div class="space-y-3">';
        
        cart.forEach((item, index) => {
            console.log('Cart item:', item); // Debug log
            
            const itemName = item.name || item.product_name || 'Unknown Item';
            const itemPrice = parseInt(item.price) || 0;
            const itemQuantity = parseInt(item.quantity) || 1;
            const itemTotal = itemPrice * itemQuantity;
            
            subtotal += itemTotal;
            
            // Debug image path
            // Get image from products data
            let itemImage = '/assets/images/nasigorengspesial.jpg';
            
            // Try to get image from cart data first
            if (item.image && item.image !== '') {
                itemImage = item.image;
            } else {
                // Fallback: try to match with products data
                const productId = item.product_id || item.id;
                const products = window.products || [];
                const product = products.find(p => p.id == productId);
                
                if (product && product.image) {
                    if (product.image.startsWith('assets/')) {
                        itemImage = '/' + product.image;
                    } else {
                        itemImage = '/storage/' + product.image;
                    }
                }
            }
            
            html += `
                <div class="flex items-start p-3 bg-amber-50 rounded-lg border border-amber-200">
                    <div class="w-16 h-16 rounded-lg overflow-hidden mr-3 flex-shrink-0">
                        <img src="${itemImage}" alt="${itemName}" class="w-full h-full object-cover" onerror="this.src='/assets/images/nasigorengspesial.jpg'" onload="console.log('Image loaded:', this.src)" onerror="console.log('Image failed:', this.src)">
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="font-medium text-amber-900 text-sm truncate">${itemName}</h4>
                        <p class="text-xs text-amber-700">Rp ${itemPrice.toLocaleString('id-ID')} x ${itemQuantity}</p>
                        <div class="flex items-center justify-between mt-2">
                            <div class="flex items-center">
                                <button type="button" onclick="updateQuantity(${index}, -1)" class="w-6 h-6 bg-amber-200 rounded-full flex items-center justify-center hover:bg-amber-300 transition">
                                    <i class="fas fa-minus text-xs text-amber-700"></i>
                                </button>
                                <span class="mx-2 font-medium text-amber-900">${itemQuantity}</span>
                                <button type="button" onclick="updateQuantity(${index}, 1)" class="w-6 h-6 bg-amber-200 rounded-full flex items-center justify-center hover:bg-amber-300 transition">
                                    <i class="fas fa-plus text-xs text-amber-700"></i>
                                </button>
                            </div>
                            <div class="text-right">
                                <p class="font-medium text-amber-900 text-sm">Rp ${itemTotal.toLocaleString('id-ID')}</p>
                                <button type="button" onclick="removeFromCart(${index})" class="text-red-500 hover:text-red-700 text-xs">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        
        html += '</div>';
        summaryDiv.innerHTML = html;
        
        const deliveryFee = parseInt(deliveryFeeInput.value || 0);
        const total = subtotal + deliveryFee;
        
        // Update displays
        document.getElementById('subtotalDisplay').textContent = `Rp ${subtotal.toLocaleString('id-ID')}`;
        document.getElementById('deliveryFeeDisplay').textContent = `Rp ${deliveryFee.toLocaleString('id-ID')}`;
        document.getElementById('totalDisplay').textContent = `Rp ${total.toLocaleString('id-ID')}`;
        
        // Update hidden fields
        document.getElementById('subtotalAmount').value = subtotal;
        document.getElementById('totalAmount').value = total;
        
        // Create individual hidden inputs for items array
        const itemsContainer = document.getElementById('itemsContainer');
        itemsContainer.innerHTML = '';
        
        cart.forEach((item, index) => {
            const productId = item.product_id || item.id;
            const itemName = item.name || item.product_name;
            const itemQuantity = parseInt(item.quantity);
            const itemPrice = parseInt(item.price);
            
            itemsContainer.innerHTML += `
                <input type="hidden" name="items[${index}][product_id]" value="${productId}">
                <input type="hidden" name="items[${index}][name]" value="${itemName}">
                <input type="hidden" name="items[${index}][quantity]" value="${itemQuantity}">
                <input type="hidden" name="items[${index}][price]" value="${itemPrice}">
                <input type="hidden" name="items[${index}][image]" value="${item.image || ''}">
            `;
        });
        
        totalSection.classList.remove('hidden');
        submitBtn.disabled = false;
    }
    
    // Remove item from cart
    window.removeFromCart = function(index) {
        const cartData = localStorage.getItem('cart') || localStorage.getItem('orderItems') || '[]';
        let cart = JSON.parse(cartData);
        cart.splice(index, 1);
        localStorage.setItem('cart', JSON.stringify(cart));
        localStorage.setItem('orderItems', JSON.stringify(cart));
        updateOrderSummary();
    }
    
    // Update quantity
    window.updateQuantity = function(index, change) {
        const cartData = localStorage.getItem('cart') || localStorage.getItem('orderItems') || '[]';
        let cart = JSON.parse(cartData);
        if (cart[index]) {
            cart[index].quantity += change;
            if (cart[index].quantity <= 0) {
                cart.splice(index, 1);
            }
            localStorage.setItem('cart', JSON.stringify(cart));
            localStorage.setItem('orderItems', JSON.stringify(cart));
            updateOrderSummary();
        }
    }
    
    // Form submission
    document.getElementById('orderForm').addEventListener('submit', function(e) {
        const cart = JSON.parse(localStorage.getItem('cart') || '[]');
        if (cart.length === 0) {
            e.preventDefault();
            alert('Keranjang kosong! Silakan pilih menu terlebih dahulu.');
            return false;
        }
        
        // Validate required fields
        const customerName = document.querySelector('input[name="customer_name"]').value;
        const customerPhone = document.querySelector('input[name="customer_phone"]').value;
        const deliveryOption = document.querySelector('input[name="delivery_option"]:checked').value;
        
        if (!customerName || !customerPhone) {
            e.preventDefault();
            alert('Mohon lengkapi informasi pelanggan!');
            return false;
        }
        
        // Handle delivery address
        if (deliveryOption === 'delivery') {
            const address = document.querySelector('textarea[name="customer_address"]').value;
            const lat = parseFloat(document.querySelector('input[name="customer_lat"]').value);
            const lng = parseFloat(document.querySelector('input[name="customer_lng"]').value);
            
            if (!address.trim()) {
                e.preventDefault();
                alert('Mohon isi alamat pengiriman!');
                return false;
            }
            
            if (lat === 0 || lng === 0) {
                e.preventDefault();
                alert('Mohon dapatkan lokasi GPS terlebih dahulu!');
                return false;
            }
            
            // Check distance
            const distance = calculateDistance(warungLat, warungLng, lat, lng);
            if (distance > 10) {
                e.preventDefault();
                alert(`Alamat terlalu jauh (${distance.toFixed(2)} km). Maksimal jarak pengiriman adalah 10 km.`);
                return false;
            }
        }
        
        // Validate payment method selections
        const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
        if (paymentMethod === 'bank_transfer') {
            const bankType = document.querySelector('select[name="bank_type"]').value;
            if (!bankType) {
                e.preventDefault();
                alert('Mohon pilih bank untuk transfer!');
                return false;
            }
        } else if (paymentMethod === 'ewallet') {
            const ewalletType = document.querySelector('select[name="ewallet_type"]').value;
            if (!ewalletType) {
                e.preventDefault();
                alert('Mohon pilih e-wallet!');
                return false;
            }
        }
        
        const submitBtn = document.getElementById('submitOrder');
        const submitText = document.getElementById('submitText');
        const submitLoading = document.getElementById('submitLoading');
        
        submitBtn.disabled = true;
        submitText.classList.add('hidden');
        submitLoading.classList.remove('hidden');
    });
    
    // Initial load
    updateOrderSummary();
    
    // Set initial address value
    document.getElementById('hiddenAddress').value = 'Ambil di tempat';
});
</script>
@endsection