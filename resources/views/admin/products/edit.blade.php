@extends('layouts.admin')

@section('title', 'Edit Produk - Admin')
@section('page-title', 'Edit Produk')

@section('content')
<!-- Header Section -->
<div class="bg-gradient-to-r from-amber-800 via-amber-700 to-yellow-600 rounded-2xl p-8 mb-8 text-white">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold mb-2">Edit Produk Nasi Goreng</h1>
            <p class="text-amber-100">Perbarui informasi produk {{ $product->name }}</p>
        </div>
        <div class="text-6xl opacity-20">
            <i class="fas fa-edit"></i>
        </div>
    </div>
</div>

<div class="max-w-4xl mx-auto">
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="bg-gradient-to-br from-amber-50 to-orange-50 p-8 rounded-2xl shadow-xl border border-amber-200">
        @csrf
        @method('PUT')
        
        <div class="grid lg:grid-cols-2 gap-8">
            <!-- Left Column -->
            <div class="space-y-6">
                <!-- Nama Produk -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-amber-100">
                    <label for="name" class="block text-lg font-semibold text-amber-800 mb-3">
                        <i class="fas fa-utensils mr-2"></i>Nama Produk *
                    </label>
                    <input type="text" id="name" name="name" required 
                           class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 bg-cream-50 text-amber-900 placeholder-amber-400"
                           value="{{ old('name', $product->name) }}" placeholder="Contoh: Nasi Goreng Spesial">
                    @error('name')
                        <p class="text-red-600 text-sm mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>
                
                <!-- Kategori -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-amber-100">
                    <label for="category_id" class="block text-lg font-semibold text-amber-800 mb-3">
                        <i class="fas fa-tags mr-2"></i>Kategori *
                    </label>
                    <select id="category_id" name="category_id" required 
                            class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 bg-cream-50 text-amber-900">
                        <option value="" class="text-amber-400">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-red-600 text-sm mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>
                
                <!-- Deskripsi -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-amber-100">
                    <label for="description" class="block text-lg font-semibold text-amber-800 mb-3">
                        <i class="fas fa-align-left mr-2"></i>Deskripsi Produk
                    </label>
                    <textarea id="description" name="description" rows="4" 
                              class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 bg-cream-50 text-amber-900 placeholder-amber-400"
                              placeholder="Deskripsikan kelezatan nasi goreng Anda...">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <p class="text-red-600 text-sm mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>
            </div>
            
            <!-- Right Column -->
            <div class="space-y-6">
                <!-- Harga & Stok -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-amber-100">
                        <label for="price" class="block text-lg font-semibold text-amber-800 mb-3">
                            <i class="fas fa-money-bill-wave mr-2"></i>Harga *
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-3 text-amber-600 font-semibold">Rp</span>
                            <input type="number" id="price" name="price" required min="0" step="1000"
                                   class="w-full pl-12 pr-4 py-3 border-2 border-amber-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 bg-cream-50 text-amber-900"
                                   value="{{ old('price', $product->price) }}" placeholder="15000">
                        </div>
                        @error('price')
                            <p class="text-red-600 text-sm mt-2 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>
                    
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-amber-100">
                        <label for="stock" class="block text-lg font-semibold text-amber-800 mb-3">
                            <i class="fas fa-boxes mr-2"></i>Stok *
                        </label>
                        <input type="number" id="stock" name="stock" required min="0"
                               class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 bg-cream-50 text-amber-900"
                               value="{{ old('stock', $product->stock) }}" placeholder="50">
                        @error('stock')
                            <p class="text-red-600 text-sm mt-2 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
                
                <!-- Gambar Produk -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-amber-100">
                    <label for="image" class="block text-lg font-semibold text-amber-800 mb-3">
                        <i class="fas fa-camera mr-2"></i>Gambar Produk
                    </label>
                    @if($product->image)
                        <div class="mb-4 text-center">
                            <div class="inline-block p-2 bg-gradient-to-br from-amber-100 to-orange-100 rounded-xl">
                                @if(str_starts_with($product->image, 'assets/'))
                                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" 
                                         class="w-40 h-40 object-cover rounded-lg shadow-md border-2 border-amber-200">
                                @else
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                                         class="w-40 h-40 object-cover rounded-lg shadow-md border-2 border-amber-200">
                                @endif
                            </div>
                            <p class="text-amber-600 text-sm mt-2 font-medium">Gambar saat ini</p>
                            <p class="text-xs text-gray-500 mt-1">Path: {{ $product->image }}</p>
                        </div>
                    @else
                        <div class="mb-4 text-center">
                            <div class="inline-block p-8 bg-gray-100 rounded-xl border-2 border-dashed border-gray-300">
                                <i class="fas fa-image text-4xl text-gray-400"></i>
                                <p class="text-gray-500 mt-2">Belum ada gambar</p>
                            </div>
                        </div>
                    @endif
                    <input type="file" id="image" name="image" accept="image/*"
                           class="w-full px-4 py-3 border-2 border-dashed border-amber-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 bg-amber-50 text-amber-900 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-amber-600 file:text-white hover:file:bg-amber-700">
                    <p class="text-amber-600 text-sm mt-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        Format: JPG, PNG. Maksimal 2MB. Kosongkan jika tidak ingin mengubah.
                    </p>
                    @error('image')
                        <p class="text-red-600 text-sm mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>
                
                <!-- Status Ketersediaan -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-amber-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-amber-800 mb-1">
                                <i class="fas fa-toggle-on mr-2"></i>Status Produk
                            </h3>
                            <p class="text-amber-600 text-sm">Aktifkan untuk menampilkan di menu</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" id="is_available" name="is_available" value="1" 
                                   class="sr-only peer"
                                   {{ old('is_available', $product->is_available) ? 'checked' : '' }}>
                            <div class="w-14 h-7 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-amber-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-amber-600"></div>
                        </label>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-amber-200">
            <a href="{{ route('admin.products.index') }}" 
               class="bg-gradient-to-r from-gray-500 to-gray-600 text-white px-8 py-3 rounded-xl font-semibold hover:from-gray-600 hover:to-gray-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                <i class="fas fa-times mr-2"></i>Batal
            </a>
            <button type="submit" 
                    class="bg-gradient-to-r from-amber-600 to-orange-600 text-white px-8 py-3 rounded-xl font-semibold hover:from-amber-700 hover:to-orange-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                <i class="fas fa-save mr-2"></i>Update Produk
            </button>
        </div>
    </form>
</div>
@endsection
