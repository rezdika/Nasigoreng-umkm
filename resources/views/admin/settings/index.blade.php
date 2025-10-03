@extends('layouts.admin')

@section('title', 'Pengaturan Toko')

@section('content')
<div class="flex-1 p-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Pengaturan Toko</h1>
            <p class="text-gray-600 mt-2">Kelola informasi dan konfigurasi toko</p>
        </div>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-8">
        @csrf
        @method('PATCH')

        <!-- Store Information -->
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">Informasi Toko</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Toko</label>
                    <input type="text" name="store_name" value="{{ $settings['store_name'] }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                    <input type="text" name="store_phone" value="{{ $settings['store_phone'] }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Toko</label>
                    <textarea name="store_address" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">{{ $settings['store_address'] }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jam Operasional</label>
                    <input type="text" name="operating_hours" value="{{ $settings['operating_hours'] }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                </div>
            </div>
        </div>

        <!-- Order Settings -->
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">Pengaturan Pesanan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Minimum Order (Rp)</label>
                    <input type="number" name="min_order" value="{{ $settings['min_order'] }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Biaya Pengiriman (Rp)</label>
                    <input type="number" name="delivery_fee" value="{{ $settings['delivery_fee'] }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                </div>
            </div>
        </div>

        <!-- Bank Accounts -->
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">Rekening Bank</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($settings['bank_accounts'] as $bank => $account)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ $bank }}</label>
                    <input type="text" name="bank_accounts[{{ $bank }}]" value="{{ $account }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary">
                </div>
                @endforeach
            </div>
        </div>

        <!-- Save Button -->
        <div class="flex justify-end">
            <button type="submit" class="bg-primary text-white px-8 py-3 rounded-lg hover:bg-secondary font-semibold">
                <i class="fas fa-save mr-2"></i>Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection