@extends('layouts.app')

@section('title', 'Pembayaran - Nasi Goreng Alif')

@section('content')
<!-- Header -->
<section class="bg-white py-16 border-b border-gray-200">
    <div class="container mx-auto px-4">
        <div class="text-center mb-8">
            <div class="bg-orange-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-credit-card text-orange-600 text-4xl"></i>
            </div>
            <h1 class="text-4xl lg:text-5xl font-brand text-gray-900 mb-4">Menunggu Pembayaran</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Silakan lakukan pembayaran untuk melanjutkan pesanan Anda
            </p>
        </div>
    </div>
</section>

@include('partials.breadcrumb', ['breadcrumbs' => [
    ['title' => 'Menu', 'url' => route('menu')],
    ['title' => 'Pesan Sekarang', 'url' => route('order.create')],
    ['title' => 'Pembayaran', 'url' => '#']
]])

<!-- Payment Section -->
<section class="py-12">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="grid md:grid-cols-2 gap-8">
            <!-- Order Summary -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex items-center mb-6">
                    <div class="bg-accent p-3 rounded-xl mr-4">
                        <i class="fas fa-receipt text-primary text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-heading text-gray-900">Ringkasan Pesanan</h2>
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
                        <span class="text-gray-600">Metode Pembayaran:</span>
                        <span class="font-semibold">{{ $order->payment_method_label }}</span>
                    </div>
                    <div class="bg-red-50 p-4 rounded-xl">
                        <div class="flex justify-between items-center">
                            <span class="text-red-900 font-semibold">Total yang Harus Dibayar:</span>
                            <span class="text-red-600 font-bold text-2xl">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Payment Instructions -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex items-center mb-6">
                    <div class="bg-green-100 p-3 rounded-xl mr-4">
                        <i class="fas fa-info-circle text-green-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-heading text-gray-900">Instruksi Pembayaran</h2>
                </div>
                
                @if($order->payment_method === 'bank_transfer')
                <div class="bg-blue-50 p-4 rounded-xl mb-6">
                    <h4 class="font-semibold text-blue-900 mb-3">Transfer ke Rekening {{ $order->payment_sub_method }}:</h4>
                    <div class="space-y-2 text-blue-800">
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
                        <p><strong>Jumlah Transfer:</strong> Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                    </div>
                </div>
                @elseif($order->payment_method === 'ewallet')
                <div class="bg-purple-50 p-4 rounded-xl mb-6">
                    <h4 class="font-semibold text-purple-900 mb-3">Bayar dengan {{ $order->payment_sub_method }}:</h4>
                    <div class="text-center">
                        <div class="bg-white p-4 rounded-lg inline-block mb-3">
                            <img src="{{ asset('assets/images/qris-' . strtolower($order->payment_sub_method) . '.jpg') }}" alt="{{ $order->payment_sub_method }} QRIS" class="w-48 h-48 mx-auto">
                        </div>
                        <p class="text-purple-800">Scan QRIS dengan aplikasi {{ $order->payment_sub_method }}</p>
                        <p class="text-purple-900 font-bold">Jumlah: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                    </div>
                </div>
                @endif
                
                <!-- Upload Proof Form -->
                <form action="{{ route('payment.upload-proof', $order) }}" method="POST" enctype="multipart/form-data" id="upload-form">
                    @csrf
                    <div id="upload-area" class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center cursor-pointer hover:border-primary transition">
                        <div id="upload-placeholder">
                            <i class="fas fa-upload text-gray-400 text-3xl mb-3"></i>
                            <h4 class="font-semibold text-gray-700 mb-2">Upload Bukti Pembayaran</h4>
                            <p class="text-gray-500 text-sm mb-4">Klik atau drag & drop gambar di sini</p>
                            <p class="text-gray-400 text-xs">JPG, PNG maksimal 2MB</p>
                        </div>
                        <div id="preview-area" class="hidden">
                            <img id="preview-image" class="max-w-full h-48 mx-auto rounded-lg mb-3">
                            <p id="file-name" class="text-green-600 font-semibold mb-2"></p>
                            <div class="flex gap-3 justify-center">
                                <button type="button" id="change-file" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                                    <i class="fas fa-edit mr-2"></i>Ganti Foto
                                </button>
                                <button type="submit" id="confirm-upload" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                                    <i class="fas fa-check mr-2"></i>Kirim Bukti
                                </button>
                            </div>
                        </div>
                        <input type="file" name="payment_proof" accept="image/*" required class="hidden" id="payment_proof">
                    </div>
                </form>
                
                <div class="mt-6 p-4 bg-yellow-50 rounded-xl">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-triangle text-yellow-600 mt-1 mr-3"></i>
                        <div>
                            <h5 class="font-semibold text-yellow-800">Penting!</h5>
                            <p class="text-yellow-700 text-sm">Pesanan akan diproses setelah pembayaran dikonfirmasi oleh admin (maks 1x24 jam)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
const fileInput = document.getElementById('payment_proof');
const uploadArea = document.getElementById('upload-area');
const placeholder = document.getElementById('upload-placeholder');
const previewArea = document.getElementById('preview-area');
const previewImage = document.getElementById('preview-image');
const fileName = document.getElementById('file-name');
const changeFileBtn = document.getElementById('change-file');
const confirmBtn = document.getElementById('confirm-upload');

// File input change handler
fileInput.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        // Validate file size (2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file terlalu besar! Maksimal 2MB.');
            return;
        }
        
        // Validate file type
        if (!file.type.startsWith('image/')) {
            alert('File harus berupa gambar!');
            return;
        }
        
        // Show preview
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImage.src = e.target.result;
            fileName.textContent = file.name;
            placeholder.classList.add('hidden');
            previewArea.classList.remove('hidden');
            uploadArea.classList.remove('border-dashed', 'border-gray-300');
            uploadArea.classList.add('border-solid', 'border-green-300', 'bg-green-50');
        };
        reader.readAsDataURL(file);
    }
});

// Click to upload
uploadArea.addEventListener('click', function(e) {
    if (!previewArea.classList.contains('hidden')) return;
    fileInput.click();
});

// Change file button
changeFileBtn.addEventListener('click', function(e) {
    e.stopPropagation();
    fileInput.click();
});

// Drag and drop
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

// Form submission with loading state
document.getElementById('upload-form').addEventListener('submit', function(e) {
    confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengirim...';
    confirmBtn.disabled = true;
});
</script>
@endsection