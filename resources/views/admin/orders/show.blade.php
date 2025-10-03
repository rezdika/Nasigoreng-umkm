@extends('layouts.admin')

@section('title', 'Detail Pesanan - Admin')
@section('page-title', 'Detail Pesanan #' . $order->order_number)

@section('content')
<div class="grid md:grid-cols-2 gap-8">
    <!-- Order Info -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold mb-4">Informasi Pesanan</h3>
        <div class="space-y-3">
            <div class="flex justify-between">
                <span class="font-medium">Nomor Pesanan:</span>
                <span class="text-red-600 font-bold">{{ $order->order_number }}</span>
            </div>
            <div class="flex justify-between">
                <span class="font-medium">Tanggal:</span>
                <span>{{ $order->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="font-medium">Status:</span>
                <span class="px-2 py-1 rounded text-sm font-semibold
                    @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                    @elseif($order->status == 'confirmed') bg-blue-100 text-blue-800
                    @elseif($order->status == 'preparing') bg-orange-100 text-orange-800
                    @elseif($order->status == 'ready') bg-purple-100 text-purple-800
                    @elseif($order->status == 'delivered') bg-green-100 text-green-800
                    @else bg-red-100 text-red-800
                    @endif">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
            <div class="flex justify-between">
                <span class="font-medium">Total:</span>
                <span class="text-lg font-bold text-red-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Customer Info -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold mb-4">Informasi Pelanggan</h3>
        <div class="space-y-3">
            <div>
                <span class="font-medium">Nama:</span>
                <p class="text-gray-600">{{ $order->customer_name }}</p>
            </div>
            <div>
                <span class="font-medium">Telepon:</span>
                <p class="text-gray-600">{{ $order->customer_phone }}</p>
            </div>
            <div>
                <span class="font-medium">Alamat:</span>
                <p class="text-gray-600">{{ $order->customer_address }}</p>
            </div>
            @if($order->notes)
            <div>
                <span class="font-medium">Catatan:</span>
                <p class="text-gray-600">{{ $order->notes }}</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Order Items -->
<div class="bg-white p-6 rounded-lg shadow mt-8">
    <h3 class="text-lg font-semibold mb-4">Item Pesanan</h3>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($order->orderItems as $item)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $item->product->name }}</div>
                        <div class="text-sm text-gray-500">{{ $item->product->category->name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        Rp {{ number_format($item->price, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $item->quantity }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Update Status -->
@if($order->status !== 'cancelled')
<div class="grid md:grid-cols-2 gap-8 mt-8">
    <!-- Update Status -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold mb-4">Update Status Pesanan</h3>
        <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="space-y-4">
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                    <option value="preparing" {{ $order->status == 'preparing' ? 'selected' : '' }}>Sedang Dimasak</option>
                    <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>Siap Diantar</option>
                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Selesai</option>
                </select>
                <button type="submit" class="w-full bg-primary text-white px-4 py-3 rounded-lg hover:bg-secondary transition font-semibold">
                    <i class="fas fa-check mr-2"></i>Update Status
                </button>
            </div>
        </form>
    </div>

    <!-- Cancel Order -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold mb-4 text-red-600">Batalkan Pesanan</h3>
        <form action="{{ route('admin.orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
            @csrf
            @method('PATCH')
            <div class="space-y-4">
                <textarea name="cancellation_reason" rows="3" placeholder="Alasan pembatalan (wajib diisi)" required 
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"></textarea>
                <button type="submit" class="w-full bg-red-600 text-white px-4 py-3 rounded-lg hover:bg-red-700 transition font-semibold">
                    <i class="fas fa-times mr-2"></i>Batalkan Pesanan
                </button>
            </div>
        </form>
    </div>
</div>
@else
<!-- Cancelled Order Info -->
<div class="bg-red-50 border border-red-200 p-6 rounded-lg mt-8">
    <div class="flex items-center mb-4">
        <i class="fas fa-times-circle text-red-600 text-2xl mr-3"></i>
        <h3 class="text-lg font-semibold text-red-800">Pesanan Dibatalkan</h3>
    </div>
    @if($order->cancellation_reason)
    <div>
        <span class="font-medium text-red-800">Alasan Pembatalan:</span>
        <p class="text-red-700 mt-1">{{ $order->cancellation_reason }}</p>
    </div>
    @endif
</div>
@endif

<div class="mt-8">
    <a href="{{ route('admin.orders.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">
        Kembali ke Daftar Pesanan
    </a>
</div>
@endsection
