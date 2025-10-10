@extends('layouts.admin')

@section('title', 'Pengaturan')

@section('content')
<div class="p-4 md:p-6 lg:p-8 w-full max-w-full bg-amber-50 nasgor-bg">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-amber-900 mb-2">Pengaturan</h1>
                <p class="text-lg text-amber-700">Kelola informasi kontak dan media sosial</p>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
        {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-8">
        @csrf
        @method('PATCH')

        <!-- Contact Information -->
        <div class="bg-white rounded-2xl shadow-sm border border-amber-200 overflow-hidden">
            <div class="px-8 py-6 border-b border-amber-200 bg-amber-50">
                <h2 class="text-xl font-semibold text-amber-900">Informasi Kontak</h2>
            </div>
            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-amber-800 mb-2">Alamat Warung</label>
                        <input type="text" name="contact_address" 
                               value="{{ $contactSettings['contact_address']->value ?? '' }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-amber-800 mb-2">Kota</label>
                        <input type="text" name="contact_city" 
                               value="{{ $contactSettings['contact_city']->value ?? '' }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-amber-800 mb-2">Kode Pos</label>
                        <input type="text" name="contact_postal" 
                               value="{{ $contactSettings['contact_postal']->value ?? '' }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-amber-800 mb-2">Telepon Utama</label>
                        <input type="text" name="contact_phone_primary" 
                               value="{{ $contactSettings['contact_phone_primary']->value ?? '' }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-amber-800 mb-2">Telepon Kedua</label>
                        <input type="text" name="contact_phone_secondary" 
                               value="{{ $contactSettings['contact_phone_secondary']->value ?? '' }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-amber-800 mb-2">WhatsApp</label>
                        <input type="text" name="contact_whatsapp" 
                               value="{{ $contactSettings['contact_whatsapp']->value ?? '' }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-amber-800 mb-2">Email</label>
                        <input type="email" name="contact_email" 
                               value="{{ $contactSettings['contact_email']->value ?? '' }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-amber-800 mb-2">Jam Operasional</label>
                        <input type="text" name="contact_hours" 
                               value="{{ $contactSettings['contact_hours']->value ?? '' }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-amber-800 mb-2">Google Maps URL</label>
                        <input type="url" name="maps_url" 
                               value="{{ $contactSettings['maps_url']->value ?? '' }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-amber-800 mb-2">Google Maps Embed URL</label>
                        <input type="url" name="maps_embed" 
                               value="{{ $contactSettings['maps_embed']->value ?? '' }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    </div>
                </div>
            </div>
        </div>

        <!-- Social Media -->
        <div class="bg-white rounded-2xl shadow-sm border border-amber-200 overflow-hidden">
            <div class="px-8 py-6 border-b border-amber-200 bg-amber-50">
                <h2 class="text-xl font-semibold text-amber-900">Media Sosial</h2>
            </div>
            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-amber-800 mb-2">Facebook</label>
                        <input type="text" name="social_facebook" 
                               value="{{ $socialSettings['social_facebook']->value ?? '' }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-amber-800 mb-2">Instagram</label>
                        <input type="text" name="social_instagram" 
                               value="{{ $socialSettings['social_instagram']->value ?? '' }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-amber-800 mb-2">YouTube</label>
                        <input type="text" name="social_youtube" 
                               value="{{ $socialSettings['social_youtube']->value ?? '' }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-amber-800 mb-2">Twitter</label>
                        <input type="text" name="social_twitter" 
                               value="{{ $socialSettings['social_twitter']->value ?? '' }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    </div>
                </div>
            </div>
        </div>

        <!-- Save Button -->
        <div class="flex justify-end">
            <button type="submit" class="nasgor-btn bg-amber-800 text-white px-8 py-3 rounded-xl font-medium hover:bg-amber-900 transition-colors">
                <i class="fas fa-save mr-2"></i>Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection