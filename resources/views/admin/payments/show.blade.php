@extends('layouts.admin')

@section('title', 'Detail Pembayaran')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-amber-900">Detail Pembayaran - {{ $order->order_number }}</h1>
    <a href="{{ route('admin.payments.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">
        <i class="fas fa-arrow-left mr-2"></i>Kembali
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Order Information (Left) -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Order Details -->
        <div class="bg-white rounded-2xl shadow-sm border border-amber-200">
            <div class="px-6 py-4 border-b border-amber-200 bg-amber-50">
                <h3 class="text-lg font-medium text-amber-900">Informasi Pesanan</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-amber-700 font-medium">No. Pesanan:</span>
                            <span class="text-amber-900 font-semibold">{{ $order->order_number }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-amber-700 font-medium">Pelanggan:</span>
                            <span class="text-amber-900">{{ $order->customer_name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-amber-700 font-medium">Telepon:</span>
                            <span class="text-amber-900">{{ $order->customer_phone }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-amber-700 font-medium">Pengiriman:</span>
                            <span class="text-amber-900">{{ $order->delivery_option === 'pickup' ? 'Ambil di Tempat' : 'Antar ke Alamat' }}</span>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-amber-700 font-medium">Tanggal:</span>
                            <span class="text-amber-900">{{ $order->created_at->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-amber-700 font-medium">Status Pesanan:</span>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($order->status === 'completed') bg-green-100 text-green-800
                                @else bg-blue-100 text-blue-800 @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-amber-700 font-medium">Total:</span>
                            <span class="text-amber-900 font-bold text-lg">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="bg-white rounded-2xl shadow-sm border border-amber-200">
            <div class="px-6 py-4 border-b border-amber-200 bg-amber-50">
                <h3 class="text-lg font-medium text-amber-900">Detail Pesanan</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-amber-100">
                    <thead class="bg-amber-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">Produk</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">Harga</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">Qty</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-amber-100">
                        @foreach($order->orderItems as $item)
                        <tr>
                            <td class="px-6 py-4 text-sm text-amber-900">{{ $item->product_name }}</td>
                            <td class="px-6 py-4 text-sm text-amber-900">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-sm text-amber-900">{{ $item->quantity }}</td>
                            <td class="px-6 py-4 text-sm font-medium text-amber-900">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                        @if($order->delivery_fee > 0)
                        <tr class="bg-amber-50">
                            <td colspan="3" class="px-6 py-4 text-sm font-medium text-amber-800">Ongkos Kirim</td>
                            <td class="px-6 py-4 text-sm font-medium text-amber-900">Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</td>
                        </tr>
                        @endif
                        <tr class="bg-amber-100">
                            <td colspan="3" class="px-6 py-4 text-sm font-bold text-amber-800">Total Pembayaran</td>
                            <td class="px-6 py-4 text-sm font-bold text-orange-700">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Payment Information (Right) -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Payment Status -->
        <div class="bg-white rounded-2xl shadow-sm border border-amber-200">
            <div class="px-6 py-4 border-b border-amber-200 bg-amber-50">
                <h3 class="text-lg font-medium text-amber-900">Status Pembayaran</h3>
            </div>
            <div class="p-6">
                <div class="text-center mb-4">
                    <div class="inline-flex px-4 py-2 text-lg font-semibold rounded-full
                        @if($order->payment_status === 'pending') bg-yellow-100 text-yellow-800
                        @elseif($order->payment_status === 'paid') bg-green-100 text-green-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ $order->payment_status_label }}
                    </div>
                </div>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-amber-700">Metode:</span>
                        <span class="text-amber-900 font-medium">{{ $order->payment_method_label }}</span>
                    </div>
                    @if($order->payment_sub_method)
                    <div class="flex justify-between">
                        <span class="text-amber-700">Detail:</span>
                        <span class="text-amber-900 font-medium">{{ $order->payment_sub_method }}</span>
                    </div>
                    @endif
                    @if($order->payment_note)
                    <div>
                        <span class="text-amber-700">Catatan:</span>
                        <p class="text-amber-900 mt-1">{{ $order->payment_note }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Payment Proof -->
        @if($order->payment_proof)
        <div class="bg-white rounded-2xl shadow-sm border border-amber-200">
            <div class="px-6 py-4 border-b border-amber-200 bg-amber-50">
                <h3 class="text-lg font-medium text-amber-900">Bukti Pembayaran</h3>
            </div>
            <div class="p-6 text-center">
                <img src="{{ asset('storage/' . $order->payment_proof) }}" 
                     alt="Bukti Pembayaran" 
                     class="w-full h-auto rounded-lg border border-amber-300 mb-3">
                <a href="{{ asset('storage/' . $order->payment_proof) }}" 
                   target="_blank" 
                   class="bg-amber-600 text-white px-4 py-2 rounded-lg hover:bg-amber-700 transition duration-200 text-sm">
                    <i class="fas fa-external-link-alt mr-1"></i>Lihat Full Size
                </a>
            </div>
        </div>
        @endif


    </div>
</div>

<!-- Payment Actions - Full Width -->
@if($order->payment_status === 'pending' && $order->payment_proof && $order->status === 'pending')
<div class="bg-white rounded-2xl shadow-sm border border-amber-200 mt-6">
    <div class="px-6 py-4 border-b border-amber-200 bg-amber-50">
        <h3 class="text-lg font-medium text-amber-900">Aksi Pembayaran</h3>
    </div>
    <div class="p-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Approve Payment -->
            <form action="{{ route('admin.payments.approve', $order) }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <label class="block text-sm font-medium text-amber-800 mb-2">Catatan Admin (Opsional)</label>
                    <textarea name="admin_note" class="w-full px-3 py-2 border border-amber-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500" rows="2" placeholder="Catatan untuk persetujuan..."></textarea>
                </div>
                <button type="submit" class="w-full bg-green-600 text-white py-3 px-4 rounded-lg hover:bg-green-700 transition duration-200 font-semibold" onclick="return confirm('Setujui pembayaran ini?')">
                    <i class="fas fa-check mr-2"></i>Setujui Pembayaran
                </button>
            </form>

            <!-- Reject Payment -->
            <form action="{{ route('admin.payments.reject', $order) }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <label class="block text-sm font-medium text-amber-800 mb-2">Alasan Penolakan</label>
                    <textarea name="rejection_reason" class="w-full px-3 py-2 border border-amber-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500" rows="2" placeholder="Alasan penolakan..." required></textarea>
                </div>
                <button type="submit" class="w-full bg-red-600 text-white py-3 px-4 rounded-lg hover:bg-red-700 transition duration-200 font-semibold" onclick="return confirm('Tolak pembayaran ini? Stok akan dikembalikan.')">
                    <i class="fas fa-times mr-2"></i>Tolak Pembayaran
                </button>
            </form>
        </div>
    </div>
</div>
@endif
@endsection