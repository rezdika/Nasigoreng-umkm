@extends('layouts.app')

@section('title', 'Pesan Sekarang - Nasi Goreng Alif')

@section('content')
<!-- Header -->
<section class="bg-white py-16 border-b border-gray-200">
    <div class="container mx-auto px-4">
        <div class="text-center mb-8">
            <h1 class="text-4xl lg:text-5xl font-brand text-gray-900 mb-4">Pesan Sekarang</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Lengkapi informasi pesanan Anda untuk mendapatkan nasi goreng terbaik
            </p>
        </div>
    </div>
</section>

@include('partials.breadcrumb', ['breadcrumbs' => [
    ['title' => 'Menu', 'url' => route('menu')],
    ['title' => 'Pesan Sekarang', 'url' => route('order.create')]
]])

<!-- Order Form -->
<section class="py-12">
    <div class="container mx-auto px-4 max-w-6xl">
        @if($errors->has('items'))
            <div class="bg-red-50 border-l-4 border-red-400 text-red-700 p-4 mb-6 rounded">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    {{ $errors->first('items') }}
                </div>
            </div>
        @endif
        
        <form action="{{ route('order.store') }}" method="POST" id="order-form">
            @csrf
            <div class="grid md:grid-cols-2 gap-8">
                <!-- Customer Info -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex items-center mb-6">
                        <div class="bg-accent p-3 rounded-xl mr-4">
                            <i class="fas fa-user text-primary text-xl"></i>
                        </div>
                        <h2 class="text-2xl font-heading text-gray-900">Informasi Pemesan</h2>
                    </div>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap *</label>
                            <input type="text" id="customer_name" name="customer_name" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition"
                                   value="{{ old('customer_name', $user ? $user->name : '') }}" placeholder="Masukkan nama lengkap Anda">
                            @error('customer_name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="customer_phone" class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon *</label>
                            <input type="tel" id="customer_phone" name="customer_phone" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition"
                                   value="{{ old('customer_phone', $user ? $user->phone : '') }}" placeholder="Contoh: 08123456789">
                            @error('customer_phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="customer_address" class="block text-sm font-medium text-gray-700 mb-2">Alamat Lengkap *</label>
                            <textarea id="customer_address" name="customer_address" rows="4" required 
                                      class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition"
                                      placeholder="Masukkan alamat lengkap untuk pengiriman">{{ old('customer_address', $user ? $user->address : '') }}</textarea>
                            @error('customer_address')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div id="payment-section">
                            <label class="block text-sm font-medium text-gray-700 mb-3">Metode Pembayaran *</label>
                            
                            <!-- COD Section -->
                            <div class="mb-4">
                                <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                                    <label class="flex items-center cursor-pointer">
                                        <input type="radio" name="payment_method" value="cod" class="mr-3" checked onchange="showPaymentDetails('cod')">
                                        <div class="flex-1">
                                            <div class="font-semibold text-green-900">💵 Bayar di Tempat (COD)</div>
                                            <div class="text-sm text-green-700">Bayar saat pesanan diterima</div>
                                        </div>
                                    </label>
                                    <div id="cod-details" class="mt-3 pl-6">
                                        <label class="flex items-center mb-2">
                                            <input type="radio" name="payment_sub_method" value="Cash" class="mr-2" checked>
                                            <span class="text-sm">💵 Tunai</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="radio" name="payment_sub_method" value="QRIS COD" class="mr-2">
                                            <span class="text-sm">📱 QRIS saat terima</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Bank Transfer Section -->
                            <div class="mb-4">
                                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                                    <label class="flex items-center cursor-pointer">
                                        <input type="radio" name="payment_method" value="bank_transfer" class="mr-3" onchange="showPaymentDetails('bank_transfer')">
                                        <div class="flex-1">
                                            <div class="font-semibold text-blue-900">🏦 Transfer Bank</div>
                                            <div class="text-sm text-blue-700">Transfer ke rekening bank</div>
                                        </div>
                                    </label>
                                    <div id="bank-details" class="mt-3 pl-6 hidden">
                                        <div class="grid grid-cols-2 gap-2">
                                            <label class="flex items-center p-2 border rounded cursor-pointer hover:bg-blue-100">
                                                <input type="radio" name="payment_sub_method" value="BCA" class="mr-2">
                                                <span class="text-sm">🏦 BCA</span>
                                            </label>
                                            <label class="flex items-center p-2 border rounded cursor-pointer hover:bg-blue-100">
                                                <input type="radio" name="payment_sub_method" value="BRI" class="mr-2">
                                                <span class="text-sm">🏦 BRI</span>
                                            </label>
                                            <label class="flex items-center p-2 border rounded cursor-pointer hover:bg-blue-100">
                                                <input type="radio" name="payment_sub_method" value="BNI" class="mr-2">
                                                <span class="text-sm">🏦 BNI</span>
                                            </label>
                                            <label class="flex items-center p-2 border rounded cursor-pointer hover:bg-blue-100">
                                                <input type="radio" name="payment_sub_method" value="Mandiri" class="mr-2">
                                                <span class="text-sm">🏦 Mandiri</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- E-Wallet Section -->
                            <div class="mb-4">
                                <div class="bg-purple-50 border border-purple-200 rounded-xl p-4">
                                    <label class="flex items-center cursor-pointer">
                                        <input type="radio" name="payment_method" value="ewallet" class="mr-3" onchange="showPaymentDetails('ewallet')">
                                        <div class="flex-1">
                                            <div class="font-semibold text-purple-900">📱 E-Wallet</div>
                                            <div class="text-sm text-purple-700">Bayar dengan dompet digital</div>
                                        </div>
                                    </label>
                                    <div id="ewallet-details" class="mt-3 pl-6 hidden">
                                        <div class="grid grid-cols-2 gap-2">
                                            <label class="flex items-center p-2 border rounded cursor-pointer hover:bg-purple-100">
                                                <input type="radio" name="payment_sub_method" value="GoPay" class="mr-2">
                                                <span class="text-sm">💚 GoPay</span>
                                            </label>
                                            <label class="flex items-center p-2 border rounded cursor-pointer hover:bg-purple-100">
                                                <input type="radio" name="payment_sub_method" value="OVO" class="mr-2">
                                                <span class="text-sm">💜 OVO</span>
                                            </label>
                                            <label class="flex items-center p-2 border rounded cursor-pointer hover:bg-purple-100">
                                                <input type="radio" name="payment_sub_method" value="DANA" class="mr-2">
                                                <span class="text-sm">💙 DANA</span>
                                            </label>
                                            <label class="flex items-center p-2 border rounded cursor-pointer hover:bg-purple-100">
                                                <input type="radio" name="payment_sub_method" value="ShopeePay" class="mr-2">
                                                <span class="text-sm">🧡 ShopeePay</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            @error('payment_method')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            @error('payment_sub_method')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Catatan Tambahan</label>
                            <textarea id="notes" name="notes" rows="3" 
                                      class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition"
                                      placeholder="Contoh: Pedas sedang, tanpa kerupuk, dll.">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex items-center mb-6">
                        <div class="bg-orange-100 p-3 rounded-xl mr-4">
                            <i class="fas fa-shopping-cart text-orange-600 text-xl"></i>
                        </div>
                        <h2 class="text-2xl font-heading text-gray-900">Ringkasan Pesanan</h2>
                    </div>
                    
                    <div id="order-items" class="space-y-4 mb-6">
                        <!-- Items will be populated by JavaScript -->
                    </div>
                    
                    <div class="border-t border-gray-200 pt-6 mt-6">
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <div class="flex justify-between items-center text-xl font-bold">
                                <span class="text-gray-900">Total Pembayaran:</span>
                                <span id="total-amount" class="text-primary">Rp 0</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-8 space-y-3">
                        <button type="button" onclick="window.location.href='{{ route('menu') }}'" 
                                class="w-full bg-gray-100 text-gray-700 py-4 rounded-xl font-semibold hover:bg-gray-200 transition border border-gray-300">
                            <i class="fas fa-plus mr-2"></i>Tambah Menu Lain
                        </button>
                        <button type="submit" id="submit-btn" disabled
                                class="w-full bg-primary text-white py-4 rounded-xl font-semibold hover:bg-secondary transition disabled:bg-gray-300 disabled:cursor-not-allowed text-lg">
                            <i class="fas fa-check mr-2"></i>Konfirmasi Pesanan
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
let orderItems = [];

document.addEventListener('DOMContentLoaded', function() {
    loadOrderItems();
    updateOrderDisplay();
});

function loadOrderItems() {
    const savedItems = localStorage.getItem('orderItems');
    if (savedItems) {
        orderItems = JSON.parse(savedItems);
    }
}

function updateOrderDisplay() {
    const orderItemsContainer = document.getElementById('order-items');
    const totalAmountElement = document.getElementById('total-amount');
    const submitBtn = document.getElementById('submit-btn');
    
    if (orderItems.length === 0) {
        orderItemsContainer.innerHTML = '<p class="text-gray-500 text-center">Belum ada item yang dipilih</p>';
        totalAmountElement.textContent = 'Rp 0';
        submitBtn.disabled = true;
        return;
    }
    
    let html = '';
    let total = 0;
    
    orderItems.forEach((item, index) => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;
        
        html += `
            <div class="flex justify-between items-center border-b pb-2">
                <div class="flex-1">
                    <h4 class="font-semibold">${item.name}</h4>
                    <p class="text-sm text-gray-600">Rp ${new Intl.NumberFormat('id-ID').format(item.price)} x ${item.quantity}</p>
                </div>
                <div class="flex items-center space-x-2">
                    <button type="button" onclick="updateQuantity(${index}, -1)" class="bg-gray-200 w-8 h-8 rounded-full">-</button>
                    <span class="w-8 text-center">${item.quantity}</span>
                    <button type="button" onclick="updateQuantity(${index}, 1)" class="bg-gray-200 w-8 h-8 rounded-full">+</button>
                    <button type="button" onclick="removeItem(${index})" class="text-red-600 ml-2">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            <input type="hidden" name="items[${index}][product_id]" value="${item.product_id}">
            <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">
            <input type="hidden" name="items[${index}][price]" value="${item.price}">
            <input type="hidden" name="items[${index}][name]" value="${item.name}">
        `;
    });
    
    // Add hidden input for total amount
    html += `<input type="hidden" name="total_amount" value="${total}">`;
    
    orderItemsContainer.innerHTML = html;
    totalAmountElement.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
    submitBtn.disabled = false;
}

function updateQuantity(index, change) {
    orderItems[index].quantity += change;
    
    if (orderItems[index].quantity <= 0) {
        orderItems.splice(index, 1);
    }
    
    localStorage.setItem('orderItems', JSON.stringify(orderItems));
    updateOrderDisplay();
}

function removeItem(index) {
    orderItems.splice(index, 1);
    localStorage.setItem('orderItems', JSON.stringify(orderItems));
    updateOrderDisplay();
}

// Payment method handling
function showPaymentDetails(method) {
    // Hide all details
    document.getElementById('cod-details').style.display = 'none';
    document.getElementById('bank-details').classList.add('hidden');
    document.getElementById('ewallet-details').classList.add('hidden');
    
    // Clear sub-method selections
    document.querySelectorAll('input[name="payment_sub_method"]').forEach(input => {
        input.checked = false;
    });
    
    // Show selected method details
    if (method === 'cod') {
        document.getElementById('cod-details').style.display = 'block';
        document.querySelector('input[name="payment_sub_method"][value="Cash"]').checked = true;
    } else if (method === 'bank_transfer') {
        document.getElementById('bank-details').classList.remove('hidden');
    } else if (method === 'ewallet') {
        document.getElementById('ewallet-details').classList.remove('hidden');
    }
}

// Clear localStorage after successful order
document.getElementById('order-form').addEventListener('submit', function() {
    localStorage.removeItem('orderItems');
});
</script>
@endsection
