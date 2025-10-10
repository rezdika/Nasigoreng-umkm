@extends('layouts.app')

@section('title', 'Konfirmasi Pembayaran')

@section('content')
<!-- Header Section -->
<section class="bg-gradient-to-r from-amber-800 via-orange-700 to-amber-900 py-12 relative overflow-hidden">
    <div class="absolute inset-0 bg-black bg-opacity-20"></div>
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center">
            <h1 class="text-3xl font-bold text-white mb-2">Konfirmasi Pembayaran</h1>
            <p class="text-amber-100">Pesanan #{{ $order->order_number }}</p>
        </div>
    </div>
</section>

<div class="min-h-screen bg-amber-50 py-8">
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

        @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
            <p class="text-green-600">{{ session('success') }}</p>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Payment Instructions Card (Left) -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-bold text-amber-900 mb-6">Instruksi Pembayaran</h2>
                    
                    <!-- Payment Amount -->
                    <div class="bg-gradient-to-r from-amber-100 to-orange-100 rounded-lg p-6 mb-6 border border-amber-200">
                        <div class="text-center">
                            <p class="text-amber-700 mb-2">Total yang harus dibayar:</p>
                            <p class="text-3xl font-bold text-orange-700">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            <p class="text-sm text-amber-600 mt-2">{{ $order->orderItems->count() }} item • {{ $order->delivery_option === 'pickup' ? 'Ambil di tempat' : 'Antar ke alamat' }}</p>
                        </div>
                    </div>

                    <!-- Payment Method Details -->
                    @if($order->payment_method === 'bank_transfer')
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-amber-800 mb-4 flex items-center">
                            <i class="fas fa-university text-amber-600 mr-2"></i>
                            Transfer Bank - {{ $order->payment_sub_method }}
                        </h3>
                        
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                            <div class="flex items-center text-blue-800">
                                <i class="fas fa-info-circle mr-2"></i>
                                <span class="text-sm">Transfer sesuai nominal di atas, lalu upload bukti transfer</span>
                            </div>
                        </div>

                        @php
                            $bankAccounts = [
                                'bca' => ['name' => 'BCA', 'number' => '1234567890', 'holder' => 'Nasi Goreng Alif'],
                                'bri' => ['name' => 'BRI', 'number' => '0987654321', 'holder' => 'Nasi Goreng Alif'],
                                'bni' => ['name' => 'BNI', 'number' => '1122334455', 'holder' => 'Nasi Goreng Alif'],
                                'mandiri' => ['name' => 'Mandiri', 'number' => '5566778899', 'holder' => 'Nasi Goreng Alif']
                            ];
                            $selectedBank = $bankAccounts[$order->bank_type ?? 'bca'] ?? $bankAccounts['bca'];
                        @endphp

                        <div class="bg-white border border-amber-300 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-semibold text-lg text-amber-900">{{ $selectedBank['name'] }}</h4>
                                <button onclick="copyToClipboard('{{ $selectedBank['number'] }}')" 
                                        class="bg-amber-600 text-white px-3 py-1 rounded text-sm hover:bg-amber-700 transition">
                                    <i class="fas fa-copy mr-1"></i>Salin
                                </button>
                            </div>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-amber-700">No. Rekening:</span>
                                    <span class="font-mono font-bold text-amber-900">{{ $selectedBank['number'] }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-amber-700">Atas Nama:</span>
                                    <span class="font-semibold text-amber-900">{{ $selectedBank['holder'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @elseif($order->payment_method === 'ewallet')
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-amber-800 mb-4 flex items-center">
                            <i class="fas fa-qrcode text-amber-600 mr-2"></i>
                            E-Wallet - {{ $order->payment_sub_method }}
                        </h3>
                        
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                            <div class="flex items-center text-blue-800">
                                <i class="fas fa-info-circle mr-2"></i>
                                <span class="text-sm">Scan QR Code atau transfer ke nomor, lalu upload screenshot bukti</span>
                            </div>
                        </div>

                        @php
                            $ewalletAccounts = [
                                'gopay' => ['name' => 'GoPay', 'number' => '081234567890', 'color' => 'green'],
                                'ovo' => ['name' => 'OVO', 'number' => '081234567890', 'color' => 'purple'],
                                'dana' => ['name' => 'DANA', 'number' => '081234567890', 'color' => 'blue'],
                                'shopeepay' => ['name' => 'ShopeePay', 'number' => '081234567890', 'color' => 'orange'],
                                'qris' => ['name' => 'QRIS', 'number' => 'Scan QR Code', 'color' => 'gray']
                            ];
                            $selectedEwallet = $ewalletAccounts[$order->ewallet_type ?? 'qris'] ?? $ewalletAccounts['qris'];
                        @endphp

                        <div class="bg-white border border-amber-300 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-semibold text-lg text-amber-900">{{ $selectedEwallet['name'] }}</h4>
                                @if($selectedEwallet['number'] !== 'Scan QR Code')
                                <button onclick="copyToClipboard('{{ $selectedEwallet['number'] }}')" 
                                        class="bg-amber-600 text-white px-3 py-1 rounded text-sm hover:bg-amber-700 transition">
                                    <i class="fas fa-copy mr-1"></i>Salin
                                </button>
                                @endif
                            </div>
                            
                            @if($selectedEwallet['number'] === 'Scan QR Code')
                            <div class="text-center">
                                <div class="bg-gray-100 w-48 h-48 rounded-lg flex items-center justify-center mx-auto mb-3">
                                    <div class="text-center">
                                        <i class="fas fa-qrcode text-4xl text-gray-400 mb-2"></i>
                                        <p class="text-gray-500 text-sm">QR Code QRIS</p>
                                    </div>
                                </div>
                                <p class="text-sm text-amber-700">Scan dengan aplikasi e-wallet favorit Anda</p>
                            </div>
                            @else
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-amber-700">Nomor {{ $selectedEwallet['name'] }}:</span>
                                    <span class="font-mono font-bold text-amber-900">{{ $selectedEwallet['number'] }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-amber-700">Atas Nama:</span>
                                    <span class="font-semibold text-amber-900">Nasi Goreng Alif</span>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Upload Instructions -->
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <h4 class="font-semibold text-yellow-800 mb-2">Langkah Selanjutnya:</h4>
                        <ol class="text-yellow-700 text-sm space-y-1 list-decimal list-inside">
                            <li>Lakukan pembayaran sesuai nominal di atas</li>
                            <li>Screenshot atau foto bukti pembayaran</li>
                            <li>Upload bukti pembayaran di form sebelah kanan</li>
                            <li>Tunggu konfirmasi dari admin (maks 1x24 jam)</li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Upload & Order Summary Card (Right) -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-8">
                    <h2 class="text-xl font-bold text-amber-900 mb-6">Upload Bukti Pembayaran</h2>
                    
                    <!-- Current Payment Proof -->
                    @if($order->payment_proof)
                    <div class="mb-6">
                        <h3 class="font-semibold text-amber-800 mb-3">Bukti Saat Ini</h3>
                        <div class="text-center">
                            <img src="{{ asset('storage/' . $order->payment_proof) }}" 
                                 alt="Bukti Pembayaran" 
                                 class="w-full h-auto rounded-lg border border-amber-300 mb-2">
                            <p class="text-sm text-amber-700">
                                Status: <span class="font-medium px-2 py-1 rounded text-xs
                                    @if($order->payment_status === 'paid') bg-green-100 text-green-800
                                    @elseif($order->payment_status === 'pending') bg-yellow-100 text-yellow-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ $order->payment_status_label }}
                                </span>
                            </p>
                        </div>
                    </div>
                    @endif

                    <!-- Upload Form -->
                    <form action="{{ route('payment.upload-proof', $order) }}" method="POST" enctype="multipart/form-data" id="paymentForm">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-amber-800 mb-2">
                                {{ $order->payment_proof ? 'Ganti Bukti Pembayaran' : 'Pilih File Bukti Pembayaran' }}
                            </label>
                            <div class="relative">
                                <input type="file" name="payment_proof" accept="image/*" required id="fileInput"
                                       class="w-full px-3 py-2 border border-amber-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 bg-white">
                                <div id="filePreview" class="mt-3 hidden">
                                    <img id="previewImage" class="w-full h-auto rounded-lg border border-amber-300">
                                </div>
                            </div>
                            <p class="text-xs text-amber-600 mt-1">Format: JPG, PNG, JPEG. Maksimal 2MB</p>
                        </div>
                        
                        <button type="submit" id="uploadBtn"
                                class="w-full bg-gradient-to-r from-amber-600 to-orange-600 text-white py-3 px-4 rounded-lg font-semibold hover:from-amber-700 hover:to-orange-700 transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                            <span id="uploadText">
                                <i class="fas fa-{{ $order->payment_proof ? 'edit' : 'upload' }} mr-2"></i>{{ $order->payment_proof ? 'Update Bukti' : 'Upload Bukti' }}
                            </span>
                            <span id="uploadLoading" class="hidden">
                                <i class="fas fa-spinner fa-spin mr-2"></i>{{ $order->payment_proof ? 'Mengupdate...' : 'Mengupload...' }}
                            </span>
                        </button>
                    </form>

                    <!-- Order Summary -->
                    <div class="border-t border-amber-200 pt-6 mt-6">
                        <h3 class="font-semibold text-amber-800 mb-4">Ringkasan Pesanan</h3>
                        <div class="space-y-3">
                            @foreach($order->orderItems as $item)
                            <div class="flex justify-between text-sm">
                                <span class="text-amber-700">{{ $item->product_name }} x{{ $item->quantity }}</span>
                                <span class="font-medium text-amber-900">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                            </div>
                            @endforeach
                            
                            @if($order->delivery_fee > 0)
                            <div class="flex justify-between text-sm">
                                <span class="text-amber-700">Ongkos Kirim</span>
                                <span class="font-medium text-amber-900">Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span>
                            </div>
                            @endif
                            
                            <div class="border-t border-amber-200 pt-2">
                                <div class="flex justify-between font-bold">
                                    <span class="text-amber-900">Total</span>
                                    <span class="text-orange-700">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="border-t border-amber-200 pt-6 mt-6 space-y-3">
                        @if($order->payment_proof)
                        <div class="grid grid-cols-2 gap-3">
                            <a href="{{ route('order.success', $order) }}" 
                               class="bg-green-600 text-white py-2 px-3 rounded-lg font-medium text-center hover:bg-green-700 transition duration-200 block text-sm"
                               onclick="clearCartData()">
                                <i class="fas fa-check-circle mr-1"></i>Konfirmasi
                            </a>
                            <form action="{{ route('payment.delete-proof', $order) }}" method="POST" class="inline" onsubmit="return confirm('Hapus bukti pembayaran?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full bg-red-600 text-white py-2 px-3 rounded-lg font-medium text-center hover:bg-red-700 transition duration-200 text-sm">
                                    <i class="fas fa-trash mr-1"></i>Hapus
                                </button>
                            </form>
                        </div>
                        @else
                        <button onclick="document.getElementById('fileInput').click()" 
                                class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-semibold text-center hover:bg-blue-700 transition duration-200">
                            <i class="fas fa-camera mr-2"></i>Pilih Bukti Pembayaran
                        </button>
                        @endif
                        <a href="{{ route('menu') }}" 
                           class="w-full bg-amber-600 text-white py-2 px-4 rounded-lg font-medium text-center hover:bg-amber-700 transition duration-200 block">
                            <i class="fas fa-utensils mr-2"></i>Pesan Lagi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// File preview functionality
document.getElementById('fileInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImage').src = e.target.result;
            document.getElementById('filePreview').classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    } else {
        document.getElementById('filePreview').classList.add('hidden');
    }
});

// Form submission with loading state
document.getElementById('paymentForm').addEventListener('submit', function() {
    const uploadBtn = document.getElementById('uploadBtn');
    const uploadText = document.getElementById('uploadText');
    const uploadLoading = document.getElementById('uploadLoading');
    
    uploadBtn.disabled = true;
    uploadText.classList.add('hidden');
    uploadLoading.classList.remove('hidden');
});

// Copy to clipboard function
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Show success message
        const toast = document.createElement('div');
        toast.className = 'fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg z-50';
        toast.textContent = 'Nomor disalin ke clipboard!';
        document.body.appendChild(toast);
        
        setTimeout(() => {
            document.body.removeChild(toast);
        }, 2000);
    });
}

// Clear cart data function
function clearCartData() {
    localStorage.removeItem('cart');
    localStorage.removeItem('orderItems');
    localStorage.removeItem('cartItems');
    localStorage.removeItem('cartCount');
    localStorage.removeItem('cartTotal');
    sessionStorage.removeItem('cart');
    sessionStorage.removeItem('orderItems');
    sessionStorage.removeItem('cartItems');
    
    // Update cart UI
    const cartCounter = document.querySelector('.cart-counter');
    if (cartCounter) {
        cartCounter.textContent = '0';
        cartCounter.style.display = 'none';
    }
    const cartBadge = document.querySelector('#cart-count');
    if (cartBadge) {
        cartBadge.textContent = '0';
        cartBadge.style.display = 'none';
    }
    
    window.dispatchEvent(new CustomEvent('cartCleared'));
}

// Clear cart if coming from successful order
@if(session('cart_cleared'))
// Force clear all cart data
localStorage.removeItem('cart');
localStorage.removeItem('orderItems');
localStorage.removeItem('cartItems');
localStorage.removeItem('cartCount');
localStorage.removeItem('cartTotal');
sessionStorage.removeItem('cart');
sessionStorage.removeItem('orderItems');
sessionStorage.removeItem('cartItems');

// Update cart UI
const cartCounter = document.querySelector('.cart-counter');
if (cartCounter) {
    cartCounter.textContent = '0';
    cartCounter.style.display = 'none';
}
const cartBadge = document.querySelector('#cart-count');
if (cartBadge) {
    cartBadge.textContent = '0';
    cartBadge.style.display = 'none';
}
window.dispatchEvent(new CustomEvent('cartCleared'));
@endif

// Auto refresh payment status every 30 seconds
setInterval(function() {
    fetch(`/payment/{{ $order->id }}/status`)
        .then(response => response.json())
        .then(data => {
            if (data.payment_status === 'paid') {
                window.location.reload();
            }
        })
        .catch(error => console.log('Status check failed:', error));
}, 30000);
</script>
@endsection