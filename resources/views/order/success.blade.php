@extends('layouts.app')

@section('title', 'Pesanan Berhasil - Nasi Goreng Alif')

@section('content')
<!-- Header -->
<section class="bg-white py-16 border-b border-gray-200">
    <div class="container mx-auto px-4">
        <div class="text-center mb-8">
            <div class="bg-green-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-check text-green-600 text-4xl"></i>
            </div>
            @if($order->payment_method === 'cod')
                <h1 class="text-4xl lg:text-5xl font-brand text-gray-900 mb-4">Pesanan Berhasil!</h1>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Terima kasih atas kepercayaan Anda. Pesanan sedang diproses dengan baik.
                </p>
            @elseif($order->payment_status === 'paid')
                <h1 class="text-4xl lg:text-5xl font-brand text-gray-900 mb-4">Pembayaran Dikonfirmasi!</h1>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Pembayaran Anda telah dikonfirmasi. Pesanan sedang diproses.
                </p>
            @else
                <h1 class="text-4xl lg:text-5xl font-brand text-gray-900 mb-4">Menunggu Verifikasi</h1>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Bukti pembayaran telah diterima. Menunggu verifikasi admin.
                </p>
            @endif
        </div>
    </div>
</section>

@include('partials.breadcrumb', ['breadcrumbs' => [
    ['title' => 'Menu', 'url' => route('menu')],
    ['title' => 'Pesan Sekarang', 'url' => route('order.create')],
    ['title' => 'Pesanan Berhasil', 'url' => '#']
]])

<!-- Success Section -->
<section class="py-12">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="grid md:grid-cols-2 gap-8">
            <!-- Order Details -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex items-center mb-6">
                    <div class="bg-accent p-3 rounded-xl mr-4">
                        <i class="fas fa-receipt text-primary text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-heading text-gray-900">Detail Pesanan</h2>
                </div>
            
                <div class="space-y-4">
                    <div class="bg-gray-50 p-4 rounded-xl">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Nomor Pesanan:</span>
                            <span class="text-primary font-bold text-lg">{{ $order->order_number }}</span>
                        </div>
                    </div>
                    <div class="flex justify-between py-3 border-b border-gray-200">
                        <span class="text-gray-600">Nama Pemesan:</span>
                        <span class="font-semibold">{{ $order->customer_name }}</span>
                    </div>
                    <div class="flex justify-between py-3 border-b border-gray-200">
                        <span class="text-gray-600">Telepon:</span>
                        <span class="font-semibold">{{ $order->customer_phone }}</span>
                    </div>
                    <div class="flex justify-between py-3 border-b border-gray-200">
                        <span class="text-gray-600">Metode Pembayaran:</span>
                        <span class="font-semibold">{{ $order->payment_method_label }}</span>
                    </div>
                    <div class="flex justify-between py-3 border-b border-gray-200">
                        <span class="text-gray-600">Status Pembayaran:</span>
                        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">{{ $order->payment_status_label }}</span>
                    </div>
                    <div class="flex justify-between py-3 border-b border-gray-200">
                        <span class="text-gray-600">Status Pesanan:</span>
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">{{ ucfirst($order->status) }}</span>
                    </div>
                    <div class="bg-amber-50 p-4 rounded-xl">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-900 font-semibold">Total Pembayaran:</span>
                            <span class="text-primary font-bold text-2xl">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Payment & Information -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
            
                @if($order->payment_method !== 'cod')
                <!-- Payment Instructions -->
                <div class="mb-8">
                    <div class="flex items-center mb-4">
                        <div class="bg-green-100 p-3 rounded-xl mr-4">
                            <i class="fas fa-credit-card text-green-600 text-xl"></i>
                        </div>
                        <h2 class="text-2xl font-heading text-gray-900">Instruksi Pembayaran</h2>
                    </div>
                    
                    @if($order->payment_method === 'bank_transfer')
                    <div class="bg-blue-50 p-4 rounded-xl mb-4">
                        <h4 class="font-semibold text-blue-900 mb-2">Transfer ke Rekening {{ $order->payment_sub_method }}:</h4>
                        <div class="space-y-1 text-blue-800">
                            @php
                                $bankInfo = [
                                    'BCA' => ['number' => '1234567890', 'name' => 'Nasi Goreng Alif'],
                                    'BRI' => ['number' => '0987654321', 'name' => 'Nasi Goreng Alif'],
                                    'BNI' => ['number' => '1122334455', 'name' => 'Nasi Goreng Alif'],
                                    'Mandiri' => ['number' => '5566778899', 'name' => 'Nasi Goreng Alif']
                                ];
                                $bank = $bankInfo[$order->payment_sub_method] ?? $bankInfo['BCA'];
                            @endphp
                            <p><strong>Bank:</strong> {{ $order->payment_sub_method }}</p>
                            <p><strong>No. Rekening:</strong> {{ $bank['number'] }}</p>
                            <p><strong>Atas Nama:</strong> {{ $bank['name'] }}</p>
                            <p><strong>Jumlah:</strong> Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    @elseif($order->payment_method === 'ewallet')
                    <div class="bg-purple-50 p-4 rounded-xl mb-4">
                        <h4 class="font-semibold text-purple-900 mb-2">Bayar dengan {{ $order->payment_sub_method }}:</h4>
                        @if(in_array($order->payment_sub_method, ['GoPay', 'OVO', 'DANA', 'ShopeePay']))
                        <div class="text-center">
                            <div class="bg-white p-4 rounded-lg inline-block mb-3">
                                <img src="{{ asset('assets/images/qris-' . strtolower($order->payment_sub_method) . '.jpg') }}" alt="{{ $order->payment_sub_method }} QRIS" class="w-48 h-48 mx-auto" onerror="this.src='{{ asset('assets/images/qris-sample.png') }}'">
                            </div>
                            <p class="text-purple-800">Scan QRIS dengan aplikasi {{ $order->payment_sub_method }}</p>
                            <p class="text-purple-900 font-bold">Jumlah: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        </div>
                        @endif
                    </div>
                    @elseif($order->payment_method === 'cod')
                    <div class="bg-green-50 p-4 rounded-xl mb-4">
                        <h4 class="font-semibold text-green-900 mb-2">Pembayaran {{ $order->payment_sub_method }}:</h4>
                        <div class="text-green-800">
                            @if($order->payment_sub_method === 'Cash')
                                <p><i class="fas fa-money-bill-wave mr-2"></i>Siapkan uang tunai sebesar <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></p>
                                <p class="text-sm mt-1">Bayar langsung kepada kurir saat pesanan tiba</p>
                            @else
                                <p><i class="fas fa-qrcode mr-2"></i>Siapkan aplikasi e-wallet untuk scan QRIS</p>
                                <p class="text-sm mt-1">Kurir akan menunjukkan QRIS saat pengiriman</p>
                            @endif
                        </div>
                    </div>
                    @endif
                    
                    @if($order->payment_status === 'pending')
                    <form action="{{ route('payment.upload-proof', $order) }}" method="POST" enctype="multipart/form-data" class="mt-4">
                        @csrf
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-6">
                            <label for="payment_proof" class="block text-center">
                                <i class="fas fa-upload text-gray-400 text-3xl mb-2"></i>
                                <p class="text-gray-600 font-semibold">Upload Bukti Pembayaran</p>
                                <p class="text-gray-500 text-sm">JPG, PNG maksimal 2MB</p>
                            </label>
                            <input type="file" id="payment_proof" name="payment_proof" accept="image/*" class="hidden" required>
                            <button type="submit" class="mt-4 bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                                <i class="fas fa-check mr-2"></i>Kirim Bukti Pembayaran
                            </button>
                        </div>
                    </form>
                    @endif
                </div>
                @endif
            
                <div class="flex items-center mb-6">
                    <div class="bg-blue-100 p-3 rounded-xl mr-4">
                        <i class="fas fa-info-circle text-blue-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-heading text-gray-900">Informasi Penting</h2>
                </div>
                
                <div class="space-y-4 mb-8">
                    <div class="flex items-start">
                        <div class="bg-green-100 p-2 rounded-lg mr-3 mt-1">
                            <i class="fas fa-clock text-green-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Pesanan Diproses</h4>
                            <p class="text-gray-600 text-sm">Pesanan Anda sedang diproses dengan baik</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="bg-blue-100 p-2 rounded-lg mr-3 mt-1">
                            <i class="fas fa-phone text-blue-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Konfirmasi</h4>
                            <p class="text-gray-600 text-sm">Kami akan menghubungi Anda untuk konfirmasi</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="bg-orange-100 p-2 rounded-lg mr-3 mt-1">
                            <i class="fas fa-truck text-orange-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Estimasi Pengiriman</h4>
                            <p class="text-gray-600 text-sm">30-45 menit setelah konfirmasi</p>
                        </div>
                    </div>
                </div>
            
                <div class="space-y-3">
                    <a href="{{ route('home') }}" 
                       class="block w-full bg-primary text-white py-4 rounded-xl font-semibold hover:bg-secondary transition text-center">
                        <i class="fas fa-home mr-2"></i>Kembali ke Beranda
                    </a>
                    <a href="{{ route('menu') }}" 
                       class="block w-full bg-gray-100 text-gray-700 py-4 rounded-xl font-semibold hover:bg-gray-200 transition text-center border border-gray-300">
                        <i class="fas fa-utensils mr-2"></i>Pesan Lagi
                    </a>
                </div>
            
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <div class="text-center">
                        <p class="text-gray-600 mb-2">Ada pertanyaan?</p>
                        <a href="tel:08123456789" class="text-primary font-bold text-lg hover:text-amber-700">
                            <i class="fas fa-phone mr-2"></i>0812-3456-7890
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('payment_proof');
    const uploadArea = document.querySelector('.border-dashed');
    
    if (fileInput && uploadArea) {
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    uploadArea.innerHTML = `
                        <div class="text-center">
                            <img src="${e.target.result}" alt="Preview" class="max-w-full h-32 mx-auto mb-2 rounded">
                            <p class="text-green-600 font-semibold">${file.name}</p>
                            <button type="submit" class="mt-4 bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                                <i class="fas fa-check mr-2"></i>Kirim Bukti Pembayaran
                            </button>
                        </div>
                    `;
                };
                reader.readAsDataURL(file);
            }
        });
        
        uploadArea.addEventListener('click', function() {
            fileInput.click();
        });
        
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            uploadArea.classList.add('border-primary', 'bg-blue-50');
        });
        
        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            uploadArea.classList.remove('border-primary', 'bg-blue-50');
        });
        
        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            uploadArea.classList.remove('border-primary', 'bg-blue-50');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                fileInput.files = files;
                fileInput.dispatchEvent(new Event('change'));
            }
        });
    }
});
</script>
@endsection
