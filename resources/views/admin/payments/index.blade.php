@extends('layouts.admin')

@section('title', 'Kelola Pembayaran')

@section('content')
<div class="flex-1 p-8 bg-amber-50 nasgor-bg">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-amber-900">Kelola Pembayaran</h1>
            <p class="text-amber-700 mt-2">Verifikasi dan kelola bukti pembayaran pelanggan</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
                <img src="{{ asset('assets/images/nasgor-image1-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
            </div>
            <div class="flex items-center relative z-10">
                <div class="bg-yellow-100 p-3 rounded-lg">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-amber-700 text-sm">Menunggu Verifikasi</p>
                    <p class="text-2xl font-bold text-amber-900">{{ $payments->where('payment_status', 'pending')->count() }}</p>
                </div>
            </div>
        </div>
        <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
                <img src="{{ asset('assets/images/nasgor-image2-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
            </div>
            <div class="flex items-center relative z-10">
                <div class="bg-green-100 p-3 rounded-lg">
                    <i class="fas fa-check text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-amber-700 text-sm">Disetujui</p>
                    <p class="text-2xl font-bold text-amber-900">{{ $payments->where('payment_status', 'paid')->count() }}</p>
                </div>
            </div>
        </div>
        <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
                <img src="{{ asset('assets/images/nasgor-image3-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
            </div>
            <div class="flex items-center relative z-10">
                <div class="bg-red-100 p-3 rounded-lg">
                    <i class="fas fa-times text-red-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-amber-700 text-sm">Ditolak</p>
                    <p class="text-2xl font-bold text-amber-900">{{ $payments->where('payment_status', 'failed')->count() }}</p>
                </div>
            </div>
        </div>
        <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
                <img src="{{ asset('assets/images/nasgor-image4-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
            </div>
            <div class="flex items-center relative z-10">
                <div class="bg-amber-100 p-3 rounded-lg">
                    <i class="fas fa-money-bill text-amber-700 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-amber-700 text-sm">Total Pembayaran</p>
                    <p class="text-2xl font-bold text-amber-900">{{ $payments->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="bg-white rounded-xl shadow-sm border border-amber-200">
        <div class="p-6 border-b border-amber-200 bg-amber-50">
            <h2 class="text-xl font-semibold text-amber-900">Daftar Pembayaran</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full relative">
                <div class="absolute bottom-4 left-4 w-32 h-32 opacity-15 z-0 pointer-events-none">
                    <img src="{{ asset('assets/images/nasgor-image7-removebg-preview.png') }}" alt="Nasi Goreng" class="w-full h-full object-contain">
                </div>
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pesanan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelanggan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Metode</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($payments as $payment)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">{{ $payment->order_number }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-gray-900">{{ $payment->customer_name }}</div>
                            <div class="text-gray-500 text-sm">{{ $payment->customer_phone }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-gray-900">{{ $payment->payment_method_label }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">Rp {{ number_format($payment->total_amount, 0, ',', '.') }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($payment->payment_status === 'pending')
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-medium">Menunggu</span>
                            @elseif($payment->payment_status === 'paid')
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium">Disetujui</span>
                            @else
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium">Ditolak</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-500 text-sm">
                            {{ $payment->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.payments.show', $payment) }}" class="bg-amber-600 text-white px-3 py-1 rounded text-sm hover:bg-amber-700 transition">
                                <i class="fas fa-eye mr-1"></i>Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-4"></i>
                            <p>Belum ada pembayaran</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $payments->links() }}
        </div>
    </div>
</div>
@endsection