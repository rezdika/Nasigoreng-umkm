@extends('layouts.admin')

@section('title', 'Detail Pelanggan')

@section('content')
<div class="flex-1 p-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Detail Pelanggan</h1>
            <p class="text-gray-600 mt-2">{{ $customer->name }}</p>
        </div>
        <a href="{{ route('admin.customers.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Customer Info -->
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <div class="text-center mb-6">
                <div class="bg-primary text-white w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                    {{ strtoupper(substr($customer->name, 0, 1)) }}
                </div>
                <h2 class="text-xl font-semibold">{{ $customer->name }}</h2>
                <p class="text-gray-600">{{ $customer->email }}</p>
            </div>
            
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">Telepon:</span>
                    <span class="font-medium">{{ $customer->phone ?? 'Tidak ada' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Bergabung:</span>
                    <span class="font-medium">{{ $customer->created_at->setTimezone('Asia/Jakarta')->format('d/m/Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Alamat:</span>
                    <span class="font-medium">{{ $customer->address ?? 'Tidak ada' }}</span>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="lg:col-span-2">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-white p-4 rounded-xl shadow-sm border text-center">
                    <div class="text-2xl font-bold text-blue-600">{{ $stats['total_orders'] }}</div>
                    <div class="text-gray-600 text-sm">Total Pesanan</div>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-sm border text-center">
                    <div class="text-2xl font-bold text-green-600">Rp {{ number_format($stats['total_spent'], 0, ',', '.') }}</div>
                    <div class="text-gray-600 text-sm">Total Belanja</div>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-sm border text-center">
                    <div class="text-2xl font-bold text-purple-600">Rp {{ number_format($stats['avg_order'], 0, ',', '.') }}</div>
                    <div class="text-gray-600 text-sm">Rata-rata Order</div>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-sm border text-center">
                    <div class="text-2xl font-bold text-orange-600">{{ $stats['last_order'] ? $stats['last_order']->diffForHumans() : 'Belum ada' }}</div>
                    <div class="text-gray-600 text-sm">Terakhir Order</div>
                </div>
            </div>

            <!-- Order History -->
            <div class="bg-white rounded-xl shadow-sm border">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900">Riwayat Pesanan</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nomor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Items</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($customer->orders as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $order->order_number }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-gray-900">{{ $order->orderItems->count() }} item</div>
                                    <div class="text-gray-500 text-sm">
                                        {{ $order->orderItems->pluck('product_name')->take(2)->implode(', ') }}
                                        @if($order->orderItems->count() > 2)
                                            +{{ $order->orderItems->count() - 2 }} lainnya
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($order->status === 'pending')
                                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">Pending</span>
                                    @elseif($order->status === 'delivered')
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Selesai</span>
                                    @else
                                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">{{ ucfirst($order->status) }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-500 text-sm">
                                    {{ $order->created_at->setTimezone('Asia/Jakarta')->format('d/m/Y') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    Belum ada pesanan
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection