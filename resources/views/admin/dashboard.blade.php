@extends('layouts.admin')

@section('title', 'Dashboard Admin - Nasi Goreng Alif')
@section('page-title', 'Dashboard')

@push('admin-scripts')
<script src="{{ asset('assets/js/pages/admin-dashboard.js') }}"></script>
@endpush

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
            <img src="{{ asset('assets/images/nasgor-image1-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
        </div>
        <div class="flex items-center relative z-10">
            <div class="bg-amber-100 p-3 rounded-full">
                <i class="fas fa-shopping-cart text-amber-700 text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-sm font-medium text-amber-700">Total Pesanan</h3>
                <p class="text-2xl font-bold text-amber-900">{{ $stats['total_orders'] }}</p>
            </div>
        </div>
    </div>

    <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
            <img src="{{ asset('assets/images/nasgor-image2-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
        </div>
        <div class="flex items-center relative z-10">
            <div class="bg-amber-100 p-3 rounded-full">
                <i class="fas fa-clock text-amber-700 text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-sm font-medium text-amber-700">Pesanan Pending</h3>
                <p class="text-2xl font-bold text-amber-900">{{ $stats['pending_orders'] }}</p>
            </div>
        </div>
    </div>

    <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
            <img src="{{ asset('assets/images/nasgor-image3-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
        </div>
        <div class="flex items-center relative z-10">
            <div class="bg-amber-100 p-3 rounded-full">
                <i class="fas fa-utensils text-amber-700 text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-sm font-medium text-amber-700">Total Produk</h3>
                <p class="text-2xl font-bold text-amber-900">{{ $stats['total_products'] }}</p>
            </div>
        </div>
    </div>

    <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
            <img src="{{ asset('assets/images/nasgor-image4-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
        </div>
        <div class="flex items-center relative z-10">
            <div class="bg-amber-100 p-3 rounded-full">
                <i class="fas fa-money-bill-wave text-amber-700 text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-sm font-medium text-amber-700">Pendapatan Hari Ini</h3>
                <p class="text-2xl font-bold text-amber-900">Rp {{ number_format($stats['today_revenue'], 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="bg-white rounded-2xl shadow-sm border border-amber-200">
    <div class="px-6 py-4 border-b border-amber-200 bg-amber-50">
        <h3 class="text-lg font-medium text-amber-900">Pesanan Terbaru</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 relative admin-table" id="data-table">
            <div class="absolute bottom-4 left-4 w-32 h-32 opacity-15 z-0 pointer-events-none">
                <img src="{{ asset('assets/images/nasgor-image7-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
            </div>
            <thead class="bg-amber-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                        Nomor Pesanan
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                        Pelanggan
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                        Total
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                        Status
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                        Waktu
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-amber-100">
                @forelse($recentOrders as $order)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-amber-900">
                        {{ $order->order_number }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-amber-900">
                        {{ $order->customer_name }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-amber-900">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @include('partials.status-badge', ['status' => $order->status])
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-amber-700">
                        {{ $order->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="{{ route('admin.orders.show', $order) }}" 
                           class="text-amber-800 hover:text-amber-900">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-amber-600">
                        Belum ada pesanan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
