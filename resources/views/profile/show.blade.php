@extends('layouts.app')

@section('title', 'Profile - Nasi Goreng Alif')

@section('content')
<!-- Header -->
<section class="bg-white py-16 border-b border-gray-200">
    <div class="container mx-auto px-4">
        <div class="text-center mb-8">
            <h1 class="text-4xl lg:text-5xl font-brand text-gray-900 mb-4">Profile Saya</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Kelola informasi akun dan preferensi Anda
            </p>
        </div>
    </div>
</section>

@include('partials.breadcrumb', ['breadcrumbs' => [
    ['title' => 'Profile', 'url' => route('profile.show')]
]])

<!-- Profile Section -->
<section class="py-12">
    <div class="container mx-auto px-4 max-w-4xl">
        <!-- Alert Messages -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6">
                <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
            </div>
        @endif
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Profile Card -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 text-center">
                <div class="mb-6">
                    <img src="{{ auth()->user()->avatar_url }}" 
                         alt="{{ auth()->user()->name }}" 
                         class="w-24 h-24 rounded-full mx-auto border-4 border-gray-200 object-cover">
                </div>
                <h2 class="text-2xl font-heading text-gray-900 mb-2">{{ auth()->user()->name }}</h2>
                <p class="text-gray-600 mb-4">{{ auth()->user()->email }}</p>
                @if(auth()->user()->is_admin)
                    <span class="bg-accent text-amber-800 px-3 py-1 rounded-full text-sm font-semibold">
                        Administrator
                    </span>
                @else
                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
                        Customer
                    </span>
                @endif
            </div>
            
            <!-- Profile Info -->
            <div class="md:col-span-2 bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-heading text-gray-900">Informasi Profile</h3>
                    <a href="{{ route('profile.edit') }}" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-secondary transition">
                        <i class="fas fa-edit mr-2"></i>Edit Profile
                    </a>
                </div>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                        <p class="text-gray-900 bg-gray-50 p-3 rounded-lg">{{ auth()->user()->name }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                        <p class="text-gray-900 bg-gray-50 p-3 rounded-lg">{{ auth()->user()->email }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Telepon</label>
                        <p class="text-gray-900 bg-gray-50 p-3 rounded-lg">
                            {{ auth()->user()->phone ?? 'Belum diisi' }}
                        </p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat</label>
                        <p class="text-gray-900 bg-gray-50 p-3 rounded-lg">
                            {{ auth()->user()->address ?? 'Belum diisi' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="mt-8 grid md:grid-cols-3 gap-6">
            <a href="{{ route('profile.orders') }}" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="flex items-center">
                    <div class="bg-blue-100 p-3 rounded-xl mr-4">
                        <i class="fas fa-history text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">Riwayat Pesanan</h4>
                        <p class="text-gray-600 text-sm">Lihat pesanan Anda</p>
                    </div>
                </div>
            </a>
            
            <a href="{{ route('order.create') }}" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="flex items-center">
                    <div class="bg-accent p-3 rounded-xl mr-4">
                        <i class="fas fa-shopping-cart text-primary text-xl"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">Pesan Sekarang</h4>
                        <p class="text-gray-600 text-sm">Buat pesanan baru</p>
                    </div>
                </div>
            </a>
            
            <a href="{{ route('profile.edit') }}" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="flex items-center">
                    <div class="bg-orange-100 p-3 rounded-xl mr-4">
                        <i class="fas fa-edit text-orange-600 text-xl"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">Edit Profile</h4>
                        <p class="text-gray-600 text-sm">Update informasi</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</section>
@endsection
