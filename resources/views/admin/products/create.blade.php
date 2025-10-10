@extends('layouts.admin')

@section('title', 'Tambah Produk - Admin')
@section('page-title', 'Tambah Produk')

@section('content')
<div class="p-4 md:p-6 lg:p-8 w-full max-w-full bg-amber-50 nasgor-bg">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-amber-900 mb-2">Tambah Produk</h1>
                    <p class="text-lg text-amber-700">Tambahkan produk baru ke menu</p>
                </div>
                <a href="{{ route('admin.products.index') }}" class="bg-amber-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-amber-700 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-2xl shadow-sm border border-amber-200 p-8">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="space-y-6">
            <div>
                <label for="name" class="block text-sm font-semibold text-amber-800 mb-3">Nama Produk *</label>
                <input type="text" id="name" name="name" required 
                       class="w-full px-4 py-3 border border-amber-300 rounded-xl focus:ring-2 focus:ring-amber-600 focus:border-amber-600 text-lg"
                       value="{{ old('name') }}">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="category_id" class="block text-sm font-semibold text-amber-800 mb-3">Kategori *</label>
                <select id="category_id" name="category_id" required 
                        class="w-full px-4 py-3 border border-amber-300 rounded-xl focus:ring-2 focus:ring-amber-600 focus:border-amber-600 text-lg">
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="description" class="block text-sm font-semibold text-amber-800 mb-3">Deskripsi</label>
                <textarea id="description" name="description" rows="4" 
                          class="w-full px-4 py-3 border border-amber-300 rounded-xl focus:ring-2 focus:ring-amber-600 focus:border-amber-600 text-lg">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="price" class="block text-sm font-semibold text-amber-800 mb-3">Harga *</label>
                    <input type="number" id="price" name="price" required min="0" step="1000"
                           class="w-full px-4 py-3 border border-amber-300 rounded-xl focus:ring-2 focus:ring-amber-600 focus:border-amber-600 text-lg"
                           value="{{ old('price') }}">
                    @error('price')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="stock" class="block text-sm font-semibold text-amber-800 mb-3">Stok *</label>
                    <input type="number" id="stock" name="stock" required min="0"
                           class="w-full px-4 py-3 border border-amber-300 rounded-xl focus:ring-2 focus:ring-amber-600 focus:border-amber-600 text-lg"
                           value="{{ old('stock') }}">
                    @error('stock')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div>
                <label for="image" class="block text-sm font-semibold text-amber-800 mb-3">Gambar Produk</label>
                <input type="file" id="image" name="image" accept="image/*"
                       class="w-full px-4 py-3 border border-amber-300 rounded-xl focus:ring-2 focus:ring-amber-600 focus:border-amber-600 text-lg">
                <p class="text-sm text-gray-500 mt-1">Format: JPG, PNG. Maksimal 2MB</p>
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="flex items-center">
                <input type="checkbox" id="is_available" name="is_available" value="1" 
                       class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded"
                       {{ old('is_available', true) ? 'checked' : '' }}>
                <label for="is_available" class="ml-2 block text-sm text-gray-900">
                    Produk tersedia untuk dijual
                </label>
            </div>
        </div>
        
                <div class="flex justify-end mt-8 pt-6 border-t border-amber-200">
                    <button type="submit" class="bg-gradient-to-r from-amber-600 to-amber-700 text-white px-8 py-3 rounded-xl font-semibold hover:from-amber-700 hover:to-amber-800 transition-all text-lg shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        <i class="fas fa-plus-circle mr-2"></i>Tambah Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
