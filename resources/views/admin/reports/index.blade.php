@extends('layouts.admin')

@section('title', 'Laporan & Analytics')

@section('content')
<div class="flex-1 p-8 bg-amber-50 nasgor-bg">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-amber-900">Laporan & Analytics</h1>
            <p class="text-amber-700 mt-2">Analisis penjualan dan performa bisnis</p>
        </div>
        <div class="flex gap-2">
            <a href="?period=week" class="px-4 py-2 rounded-lg {{ $period === 'week' ? 'bg-primary text-white' : 'bg-amber-100 text-amber-800 hover:bg-amber-200' }}">Minggu</a>
            <a href="?period=month" class="px-4 py-2 rounded-lg {{ $period === 'month' ? 'bg-primary text-white' : 'bg-amber-100 text-amber-800 hover:bg-amber-200' }}">Bulan</a>
            <a href="?period=year" class="px-4 py-2 rounded-lg {{ $period === 'year' ? 'bg-primary text-white' : 'bg-amber-100 text-amber-800 hover:bg-amber-200' }}">Tahun</a>
        </div>
    </div>

    <!-- Sales Overview -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
                <img src="{{ asset('assets/images/nasgor-image1-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
            </div>
            <div class="flex items-center relative z-10">
                <div class="bg-green-100 p-3 rounded-lg">
                    <i class="fas fa-dollar-sign text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-amber-700 text-sm">Total Revenue</p>
                    <p class="text-2xl font-bold text-amber-900">Rp {{ number_format($salesData['total_revenue'], 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
        <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
                <img src="{{ asset('assets/images/nasgor-image2-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
            </div>
            <div class="flex items-center relative z-10">
                <div class="bg-amber-100 p-3 rounded-lg">
                    <i class="fas fa-shopping-cart text-amber-700 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-amber-700 text-sm">Total Orders</p>
                    <p class="text-2xl font-bold text-amber-900">{{ $salesData['total_orders'] }}</p>
                </div>
            </div>
        </div>
        <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
                <img src="{{ asset('assets/images/nasgor-image3-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
            </div>
            <div class="flex items-center relative z-10">
                <div class="bg-purple-100 p-3 rounded-lg">
                    <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-amber-700 text-sm">Avg Order Value</p>
                    <p class="text-2xl font-bold text-amber-900">Rp {{ number_format($salesData['avg_order_value'], 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
        <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
                <img src="{{ asset('assets/images/nasgor-image4-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
            </div>
            <div class="flex items-center relative z-10">
                <div class="bg-orange-100 p-3 rounded-lg">
                    <i class="fas fa-calendar text-orange-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-amber-700 text-sm">Period</p>
                    <p class="text-2xl font-bold text-amber-900">{{ ucfirst($period) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Profit Analysis -->
    <div class="bg-white rounded-2xl shadow-sm border border-amber-200 overflow-hidden mb-8">
        <div class="px-8 py-6 border-b border-amber-200 bg-gradient-to-r from-amber-50 to-orange-50">
            <h2 class="text-2xl font-semibold text-amber-900">Analisis Keuntungan</h2>
            <p class="text-sm text-amber-700 mt-1">Laporan profit dan margin keuntungan per produk</p>
        </div>
        
        <!-- Profit Summary Cards -->
        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-gradient-to-br from-amber-50 to-orange-50 p-6 rounded-2xl border border-amber-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-amber-700 text-sm font-medium">Total Revenue</p>
                            <p class="text-2xl font-bold text-amber-900">Rp {{ number_format($profitAnalysis['total_revenue'], 0, ',', '.') }}</p>
                        </div>
                        <i class="fas fa-chart-line text-3xl text-amber-600"></i>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-yellow-50 to-amber-50 p-6 rounded-2xl border border-yellow-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-yellow-700 text-sm font-medium">Total Cost</p>
                            <p class="text-2xl font-bold text-yellow-900">Rp {{ number_format($profitAnalysis['total_cost'], 0, ',', '.') }}</p>
                        </div>
                        <i class="fas fa-coins text-3xl text-yellow-600"></i>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-orange-50 to-red-50 p-6 rounded-2xl border border-orange-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-orange-700 text-sm font-medium">Net Profit</p>
                            <p class="text-2xl font-bold text-orange-900">Rp {{ number_format($profitAnalysis['total_profit'], 0, ',', '.') }}</p>
                        </div>
                        <i class="fas fa-trophy text-3xl text-orange-600"></i>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-amber-100 to-yellow-100 p-6 rounded-2xl border border-amber-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-amber-800 text-sm font-medium">Profit Margin</p>
                            <p class="text-2xl font-bold text-amber-900">{{ number_format($profitAnalysis['profit_margin'], 1) }}%</p>
                        </div>
                        <i class="fas fa-percentage text-3xl text-amber-700"></i>
                    </div>
                </div>
            </div>
            
            <!-- Profit per Product Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100 relative">
                    <div class="absolute bottom-4 left-4 w-32 h-32 opacity-15 z-0 pointer-events-none">
                        <img src="{{ asset('assets/images/nasgor-image7-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
                    </div>
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wide">Produk</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wide">Terjual</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wide">Revenue</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wide">Cost</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wide">Profit</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wide">Margin</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($profitAnalysis['products'] as $product)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ $product->name }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-gray-900">{{ $product->total_sold }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-green-600">Rp {{ number_format($product->total_revenue, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-red-600">Rp {{ number_format($product->total_cost, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-blue-600">Rp {{ number_format($product->total_profit, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $margin = $product->total_revenue > 0 ? ($product->total_profit / $product->total_revenue) * 100 : 0;
                                @endphp
                                <span class="px-3 py-1 rounded-full text-sm font-medium
                                    @if($margin >= 50) bg-green-100 text-green-800
                                    @elseif($margin >= 30) bg-yellow-100 text-yellow-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    {{ number_format($margin, 1) }}%
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-chart-bar text-4xl mb-4"></i>
                                <p>Belum ada data profit untuk periode ini</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Top Products -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-xl font-semibold text-gray-900">Produk Terlaris</h2>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($topProducts as $index => $product)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="bg-primary text-white w-8 h-8 rounded-full flex items-center justify-center text-sm mr-3">
                                {{ $index + 1 }}
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">{{ $product->name }}</div>
                                <div class="text-gray-500 text-sm">{{ $product->total_sold }} terjual</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="font-medium text-gray-900">Rp {{ number_format($product->revenue, 0, ',', '.') }}</div>
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-500 text-center py-4">Belum ada data</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Payment Methods -->
        <div class="bg-white rounded-xl shadow-sm border">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900">Metode Pembayaran</h2>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($paymentMethods as $method)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="bg-blue-100 p-2 rounded-lg mr-3">
                                @if($method->payment_method === 'cod')
                                    <i class="fas fa-money-bill text-blue-600"></i>
                                @elseif($method->payment_method === 'bank_transfer')
                                    <i class="fas fa-university text-blue-600"></i>
                                @else
                                    <i class="fas fa-mobile text-blue-600"></i>
                                @endif
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">{{ $method->payment_sub_method ?? ucfirst($method->payment_method) }}</div>
                                <div class="text-gray-500 text-sm">{{ $method->count }} transaksi</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="font-medium text-gray-900">Rp {{ number_format($method->revenue, 0, ',', '.') }}</div>
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-500 text-center py-4">Belum ada data</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection