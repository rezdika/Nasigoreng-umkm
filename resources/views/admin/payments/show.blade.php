@extends('layouts.admin')

@section('title', 'Detail Pembayaran')

@section('content')
<div class="flex-1 p-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Detail Pembayaran</h1>
            <p class="text-gray-600 mt-2">{{ $order->order_number }}</p>
        </div>
        <a href="{{ route('admin.payments.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Order Details -->
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <h2 class="text-xl font-semibold mb-4">Informasi Pesanan</h2>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">Nomor Pesanan:</span>
                    <span class="font-medium">{{ $order->order_number }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Pelanggan:</span>
                    <span class="font-medium">{{ $order->customer_name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Telepon:</span>
                    <span class="font-medium">{{ $order->customer_phone }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Metode Pembayaran:</span>
                    <span class="font-medium">{{ $order->payment_method_label }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Total:</span>
                    <span class="font-bold text-lg">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Status Pembayaran:</span>
                    @if($order->payment_status === 'pending')
                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-sm">Menunggu Verifikasi</span>
                    @elseif($order->payment_status === 'paid')
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm">Disetujui</span>
                    @else
                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-sm">Ditolak</span>
                    @endif
                </div>
            </div>

            <!-- Order Items -->
            <div class="mt-6 pt-6 border-t">
                <h3 class="font-semibold mb-3">Item Pesanan</h3>
                <div class="space-y-2">
                    @foreach($order->orderItems as $item)
                    <div class="flex justify-between text-sm">
                        <span>{{ $item->product_name }} x{{ $item->quantity }}</span>
                        <span>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Payment Proof -->
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <h2 class="text-xl font-semibold mb-4">Bukti Pembayaran</h2>
            
            @if($order->payment_proof)
                <div class="text-center mb-6">
                    <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Pembayaran" class="max-w-full h-auto rounded-lg border">
                </div>
                
                @if($order->payment_status === 'pending')
                <div class="flex gap-3">
                    <form action="{{ route('admin.payments.approve', $order) }}" method="POST" class="flex-1">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 font-semibold">
                            <i class="fas fa-check mr-2"></i>Setujui Pembayaran
                        </button>
                    </form>
                    <form action="{{ route('admin.payments.reject', $order) }}" method="POST" class="flex-1">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full bg-red-600 text-white py-3 rounded-lg hover:bg-red-700 font-semibold" onclick="return confirm('Yakin ingin menolak pembayaran ini?')">
                            <i class="fas fa-times mr-2"></i>Tolak Pembayaran
                        </button>
                    </form>
                </div>
                @endif
            @else
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-image text-4xl mb-4"></i>
                    <p>Belum ada bukti pembayaran</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection