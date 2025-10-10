@extends('layouts.app')

@section('title', 'Pesanan Berhasil')

@section('content')
<!-- Header Section -->
<section class="bg-gradient-to-r from-amber-800 via-orange-700 to-amber-900 py-8 relative overflow-hidden">
    <div class="absolute inset-0 bg-black bg-opacity-20"></div>
    <div class="container mx-auto px-4 relative z-10">
        <!-- Breadcrumb -->
        <nav class="flex items-center space-x-2 text-amber-100 text-sm mb-6">
            <a href="{{ route('home') }}" class="hover:text-white transition duration-200">
                <i class="fas fa-home mr-1"></i>Beranda
            </a>
            <i class="fas fa-chevron-right text-xs"></i>
            <a href="{{ route('menu') }}" class="hover:text-white transition duration-200">Menu</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <a href="{{ route('order.create') }}" class="hover:text-white transition duration-200">Pesan</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-white font-medium">Konfirmasi Pesanan</span>
        </nav>
        
        <!-- Header Content -->
        <div class="text-center">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white bg-opacity-20 backdrop-blur-sm rounded-full mb-4">
                @if($order->payment_method === 'cod' || $order->payment_status === 'paid')
                <i class="fas fa-check text-white text-2xl"></i>
                @else
                <i class="fas fa-clock text-white text-2xl"></i>
                @endif
            </div>
            <h1 class="text-4xl font-bold text-white mb-3">
                @if($order->payment_method === 'cod' || $order->payment_status === 'paid')
                Pesanan Berhasil Dibuat!
                @else
                Pesanan Sedang Diproses
                @endif
            </h1>
            <p class="text-xl text-amber-100 mb-4">Terima kasih atas kepercayaan Anda</p>
            <div class="inline-flex items-center px-6 py-3 bg-white bg-opacity-20 backdrop-blur-sm text-white rounded-full font-semibold text-lg">
                <i class="fas fa-receipt mr-3"></i>
                {{ $order->order_number }}
            </div>
        </div>
    </div>
</section>

<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-6xl mx-auto px-4">
        <!-- Status Summary -->
        <div class="bg-white rounded-xl shadow-sm border p-6 mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center mr-4">
                        @if($order->payment_method === 'cod' || $order->payment_status === 'paid')
                        <i class="fas fa-check text-white text-lg"></i>
                        @else
                        <i class="fas fa-clock text-white text-lg"></i>
                        @endif
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">
                            @if($order->payment_method === 'cod' || $order->payment_status === 'paid')
                            Pesanan Berhasil!
                            @else
                            Pesanan Diterima
                            @endif
                        </h2>
                        <p class="text-gray-600">{{ $order->created_at->setTimezone('Asia/Jakarta')->format('d F Y, H:i') }} WIB</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500 mb-1">Total Pembayaran</p>
                    <p class="text-2xl font-bold text-amber-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-4 gap-8">
            <!-- Main Content -->
            <div class="xl:col-span-3">
                <!-- Status Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- Order Status -->
                    <div class="bg-white rounded-xl shadow-sm border p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">Status Pesanan</h3>
                            <div class="w-3 h-3 rounded-full
                                @if($order->status === 'pending') bg-yellow-400
                                @elseif($order->status === 'confirmed') bg-blue-400
                                @elseif($order->status === 'preparing') bg-orange-400
                                @elseif($order->status === 'ready') bg-purple-400
                                @elseif($order->status === 'completed') bg-green-400
                                @elseif($order->status === 'cancelled') bg-red-400
                                @endif"></div>
                        </div>
                        <div class="text-2xl font-bold text-gray-900 mb-1">{{ ucfirst($order->status) }}</div>
                        <p class="text-sm text-gray-500">Pesanan sedang diproses</p>
                    </div>

                    <!-- Payment Status -->
                    <div class="bg-white rounded-xl shadow-sm border p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">Status Pembayaran</h3>
                            <div class="w-3 h-3 rounded-full
                                @if($order->payment_status === 'pending') bg-yellow-400
                                @elseif($order->payment_status === 'paid') bg-green-400
                                @elseif($order->payment_status === 'failed') bg-red-400
                                @endif"></div>
                        </div>
                        <div class="text-2xl font-bold text-gray-900 mb-1">{{ $order->payment_status_label }}</div>
                        <p class="text-sm text-gray-500">{{ $order->payment_method_label }}</p>
                    </div>
                </div>

                <!-- Customer Information -->
                <div class="bg-white rounded-xl shadow-sm border p-6 mb-8">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-user text-blue-600"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900">Informasi Pengiriman</h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <label class="text-sm font-medium text-gray-500 uppercase tracking-wide">Nama Penerima</label>
                                <p class="text-lg font-semibold text-gray-900 mt-1">{{ $order->customer_name }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500 uppercase tracking-wide">Nomor Telepon</label>
                                <p class="text-lg font-semibold text-gray-900 mt-1">{{ $order->customer_phone }}</p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label class="text-sm font-medium text-gray-500 uppercase tracking-wide">Metode Pengiriman</label>
                                <p class="text-lg font-semibold text-gray-900 mt-1">
                                    {{ $order->delivery_option === 'pickup' ? 'Ambil di Tempat' : 'Antar ke Alamat' }}
                                </p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500 uppercase tracking-wide">Metode Pembayaran</label>
                                <p class="text-lg font-semibold text-gray-900 mt-1">{{ $order->payment_method_label }}</p>
                            </div>
                        </div>
                    </div>
                    
                    @if($order->delivery_option === 'delivery' && $order->customer_address)
                    <div class="mt-6 pt-6 border-t">
                        <label class="text-sm font-medium text-gray-500 uppercase tracking-wide">Alamat Pengiriman</label>
                        <p class="text-lg font-semibold text-gray-900 mt-1">{{ $order->customer_address }}</p>
                    </div>
                    @endif
                </div>

                <!-- Order Items -->
                <div class="bg-white rounded-xl shadow-sm border p-6">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-shopping-bag text-amber-600"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900">Detail Pesanan</h3>
                    </div>
                    
                    <div class="space-y-4">
                        @foreach($order->orderItems as $item)
                        <div class="flex items-center justify-between py-4 border-b border-gray-100 last:border-0">
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-900 text-lg">{{ $item->product_name }}</h4>
                                <p class="text-gray-500 mt-1">Rp {{ number_format($item->price, 0, ',', '.') }} × {{ $item->quantity }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-xl font-bold text-gray-900">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Order Summary -->
                    <div class="mt-6 pt-6 border-t border-gray-200 space-y-3">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($order->subtotal_amount, 0, ',', '.') }}</span>
                        </div>
                        @if($order->delivery_fee > 0)
                        <div class="flex justify-between text-gray-600">
                            <span>Ongkos Kirim</span>
                            <span>Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between text-2xl font-bold text-gray-900 pt-3 border-t border-gray-200">
                            <span>Total</span>
                            <span class="text-amber-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="xl:col-span-1 space-y-6">
                <!-- Payment Action Card -->
                @if($order->payment_method === 'cod')
                <div class="bg-gradient-to-br from-green-50 to-emerald-50 border border-green-200 rounded-xl p-6">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-money-bill-wave text-green-600 text-2xl"></i>
                        </div>
                        <h4 class="text-lg font-bold text-green-900 mb-2">Cash on Delivery</h4>
                        <p class="text-green-700 text-sm mb-3">Siapkan uang pas sebesar:</p>
                        <div class="text-2xl font-bold text-green-800 bg-white rounded-lg py-2 px-4 inline-block">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
                @elseif($order->payment_status === 'pending' && !$order->payment_proof)
                <div class="bg-gradient-to-br from-yellow-50 to-amber-50 border border-yellow-200 rounded-xl p-6">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-exclamation-triangle text-yellow-600 text-2xl"></i>
                        </div>
                        <h4 class="text-lg font-bold text-yellow-900 mb-2">Pembayaran Diperlukan</h4>
                        <p class="text-yellow-700 text-sm mb-4">Lakukan pembayaran untuk melanjutkan pesanan</p>
                        <a href="{{ route('order.payment', $order) }}" 
                           class="w-full bg-gradient-to-r from-yellow-500 to-amber-500 text-white py-3 px-4 rounded-lg font-semibold hover:from-yellow-600 hover:to-amber-600 transition duration-200 inline-block">
                            <i class="fas fa-credit-card mr-2"></i>Bayar Sekarang
                        </a>
                    </div>
                </div>
                @elseif($order->payment_status === 'pending' && $order->payment_proof)
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-6">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-clock text-blue-600 text-2xl"></i>
                        </div>
                        <h4 class="text-lg font-bold text-blue-900 mb-2">Sedang Diverifikasi</h4>
                        <p class="text-blue-700 text-sm">Bukti pembayaran sedang ditinjau admin</p>
                    </div>
                </div>
                @elseif($order->payment_status === 'paid')
                <div class="bg-gradient-to-br from-green-50 to-emerald-50 border border-green-200 rounded-xl p-6">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                        </div>
                        <h4 class="text-lg font-bold text-green-900 mb-2">Pembayaran Berhasil</h4>
                        <p class="text-green-700 text-sm">Pesanan sedang diproses</p>
                    </div>
                </div>
                @endif

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-sm border p-6">
                    <h4 class="font-semibold text-gray-900 mb-4">Aksi Cepat</h4>
                    <div class="space-y-3">
                        <a href="{{ route('menu') }}" 
                           class="w-full bg-gradient-to-r from-amber-500 to-orange-500 text-white py-3 px-4 rounded-lg font-semibold text-center hover:from-amber-600 hover:to-orange-600 transition duration-200 flex items-center justify-center">
                            <i class="fas fa-utensils mr-2"></i>Pesan Lagi
                        </a>
                        <a href="{{ route('home') }}" 
                           class="w-full bg-gray-100 text-gray-700 py-3 px-4 rounded-lg font-semibold text-center hover:bg-gray-200 transition duration-200 flex items-center justify-center">
                            <i class="fas fa-home mr-2"></i>Kembali ke Beranda
                        </a>
                    </div>
                </div>

                <!-- Order Timeline -->
                <div class="bg-white rounded-xl shadow-sm border p-6">
                    <h4 class="font-semibold text-gray-900 mb-4">Timeline Pesanan</h4>
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-green-400 rounded-full mr-3"></div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Pesanan Dibuat</p>
                                <p class="text-xs text-gray-500">{{ $order->created_at->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                        @if($order->payment_status === 'paid')
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-green-400 rounded-full mr-3"></div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Pembayaran Dikonfirmasi</p>
                                <p class="text-xs text-gray-500">{{ $order->updated_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                        @else
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-gray-300 rounded-full mr-3"></div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Menunggu Pembayaran</p>
                            </div>
                        </div>
                        @endif
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-gray-300 rounded-full mr-3"></div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Pesanan Diproses</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-gray-300 rounded-full mr-3"></div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Pesanan Selesai</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer Note -->
        <div class="text-center mt-12 p-6 bg-white rounded-xl shadow-sm border">
            <p class="text-gray-600 mb-2">Ada pertanyaan tentang pesanan Anda?</p>
            <a href="{{ route('contact') }}" class="text-amber-600 hover:text-amber-700 font-semibold">
                Hubungi Customer Service
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Force clear all cart-related data after successful order
    localStorage.removeItem('cart');
    localStorage.removeItem('orderItems');
    localStorage.removeItem('cartItems');
    localStorage.removeItem('cartCount');
    localStorage.removeItem('cartTotal');
    
    // Also clear any session storage
    sessionStorage.removeItem('cart');
    sessionStorage.removeItem('orderItems');
    sessionStorage.removeItem('cartItems');
    
    // Update cart counter if exists
    const cartCounter = document.querySelector('.cart-counter');
    if (cartCounter) {
        cartCounter.textContent = '0';
        cartCounter.style.display = 'none';
    }
    
    // Update cart badge
    const cartBadge = document.querySelector('#cart-count');
    if (cartBadge) {
        cartBadge.textContent = '0';
        cartBadge.style.display = 'none';
    }
    
    // Dispatch custom event to notify other components
    window.dispatchEvent(new CustomEvent('cartCleared'));
    
    console.log('Cart cleared successfully after order completion');
});
</script>
@endsection