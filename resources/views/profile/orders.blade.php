@extends('layouts.app')

@section('title', 'Riwayat Pesanan - Nasi Goreng Alif')

@section('content')
<!-- Header -->
<section class="bg-white py-16 border-b border-gray-200">
    <div class="container mx-auto px-4">
        <div class="text-center mb-8">
            <h1 class="text-4xl lg:text-5xl font-brand text-gray-900 mb-4">Riwayat Pesanan</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Lihat semua pesanan yang pernah Anda buat
            </p>
        </div>
    </div>
</section>

@include('partials.breadcrumb', ['breadcrumbs' => [
    ['title' => 'Profile', 'url' => '#'],
    ['title' => 'Riwayat Pesanan', 'url' => route('profile.orders')]
]])

<!-- Orders Section -->
<section class="py-12">
    <div class="container mx-auto px-4 max-w-5xl">
        @if(count($groupedOrders) > 0)
            <!-- Statistics -->
            <div class="grid md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gradient-to-r from-amber-50 to-orange-50 p-6 rounded-2xl border border-amber-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-amber-700 text-sm font-medium">Total Produk</p>
                            <p class="text-2xl font-bold text-amber-900">{{ count($groupedOrders) }}</p>
                        </div>
                        <i class="fas fa-utensils text-3xl text-amber-600"></i>
                    </div>
                </div>
                <div class="bg-gradient-to-r from-yellow-50 to-amber-50 p-6 rounded-2xl border border-yellow-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-yellow-700 text-sm font-medium">Total Pesanan</p>
                            <p class="text-2xl font-bold text-yellow-900">{{ array_sum(array_column($groupedOrders, 'total_orders')) }}</p>
                        </div>
                        <i class="fas fa-shopping-bag text-3xl text-yellow-600"></i>
                    </div>
                </div>
                <div class="bg-gradient-to-r from-orange-50 to-red-50 p-6 rounded-2xl border border-orange-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-orange-700 text-sm font-medium">Total Porsi</p>
                            <p class="text-2xl font-bold text-orange-900">{{ array_sum(array_column($groupedOrders, 'total_quantity')) }}</p>
                        </div>
                        <i class="fas fa-chart-bar text-3xl text-orange-600"></i>
                    </div>
                </div>
            </div>
            <div class="space-y-6">
                @foreach($groupedOrders as $productKey => $group)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <!-- Product Header -->
                    <div class="bg-gradient-to-r from-primary to-secondary px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="w-16 h-16 rounded-xl overflow-hidden bg-white/20 flex items-center justify-center">
                                    @if($group['product_image'])
                                        <img src="{{ asset($group['product_image']) }}" alt="{{ $group['product_name'] }}" class="w-full h-full object-cover">
                                    @else
                                        <i class="fas fa-utensils text-white text-2xl"></i>
                                    @endif
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-white">{{ $group['product_name'] }}</h3>
                                    <p class="text-white/80">{{ $group['total_orders'] }} pesanan • {{ $group['total_quantity'] }} porsi</p>
                                </div>
                            </div>
                            <button onclick="toggleOrders('product-{{ $productKey }}')" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg transition flex items-center space-x-2">
                                <span>Lihat Detail</span>
                                <i class="fas fa-chevron-down transform transition-transform" id="icon-product-{{ $productKey }}"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Orders List (Hidden by default) -->
                    <div id="product-{{ $productKey }}" class="hidden">
                        <div class="p-6 space-y-4">
                            @foreach($group['orders'] as $orderData)
                                @php
                                    $order = $orderData['order'];
                                    $item = $orderData['item'];
                                @endphp
                                <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                                    <div class="flex justify-between items-start mb-3">
                                        <div>
                                            <h4 class="font-bold text-gray-900">{{ $order->order_number }}</h4>
                                            <p class="text-sm text-gray-600">{{ $order->created_at->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }}</p>
                                        </div>
                                        @php
                                            $statusClasses = [
                                                'pending' => 'bg-yellow-100 text-yellow-800',
                                                'confirmed' => 'bg-blue-100 text-blue-800',
                                                'preparing' => 'bg-orange-100 text-orange-800',
                                                'ready' => 'bg-purple-100 text-purple-800',
                                                'delivered' => 'bg-green-100 text-green-800'
                                            ];
                                            $statusClass = $statusClasses[$order->status] ?? 'bg-red-100 text-red-800';
                                        @endphp
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </div>
                                    
                                    <div class="flex justify-between items-center mb-3">
                                        <div class="flex items-center space-x-3">
                                            <div class="bg-primary/10 p-2 rounded-lg">
                                                <i class="fas fa-utensils text-primary"></i>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-gray-900">{{ $item->quantity }} porsi</p>
                                                <p class="text-sm text-gray-600">@ Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-bold text-primary text-lg">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                    
                                    @if($order->notes)
                                    <div class="bg-white p-3 rounded-lg border border-gray-200">
                                        <p class="text-sm text-gray-600"><i class="fas fa-sticky-note mr-2 text-primary"></i><strong>Catatan:</strong> {{ $order->notes }}</p>
                                    </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-16">
                <div class="max-w-md mx-auto">
                    <div class="bg-gray-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-shopping-cart text-4xl text-gray-400"></i>
                    </div>
                    <h3 class="text-2xl font-heading text-gray-900 mb-4">Belum Ada Pesanan</h3>
                    <p class="text-gray-600 mb-6">Anda belum pernah melakukan pemesanan. Yuk mulai pesan makanan favorit Anda!</p>
                    <a href="{{ route('menu') }}" class="bg-primary text-white px-6 py-3 rounded-xl hover:bg-secondary transition font-semibold inline-flex items-center">
                        <i class="fas fa-utensils mr-2"></i>Lihat Menu
                    </a>
                </div>
            </div>
        @endif
    </div>
</section>

<style>
.order-details {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease-in-out;
}
.order-details.show {
    max-height: 1000px;
}
</style>

<script>
function toggleOrders(productKey) {
    const element = document.getElementById(productKey);
    const icon = document.getElementById('icon-' + productKey);
    const button = icon.closest('button');
    
    if (element.classList.contains('hidden')) {
        element.classList.remove('hidden');
        element.classList.add('order-details', 'show');
        icon.classList.add('rotate-180');
        button.querySelector('span').textContent = 'Sembunyikan';
    } else {
        element.classList.remove('show');
        icon.classList.remove('rotate-180');
        button.querySelector('span').textContent = 'Lihat Detail';
        setTimeout(() => {
            element.classList.add('hidden');
        }, 300);
    }
}
</script>
@endsection
