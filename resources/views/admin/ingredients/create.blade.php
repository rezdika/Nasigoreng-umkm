@extends('layouts.admin')

@section('title', 'Tambah Bahan Baku')

@section('content')
<div class="p-4 md:p-6 lg:p-8 w-full max-w-full bg-amber-50 nasgor-bg">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-amber-900 mb-2">Tambah Bahan Baku</h1>
                    <p class="text-lg text-amber-700">Tambahkan bahan baku baru untuk menghitung cost produk</p>
                </div>
                <a href="{{ route('admin.ingredients.index') }}" class="bg-amber-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-amber-700 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-2xl shadow-sm border border-amber-200 p-8">
            <form action="{{ route('admin.ingredients.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-sm font-semibold text-amber-800 mb-3">Nama Bahan *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required 
                               class="w-full px-4 py-3 border border-amber-300 rounded-xl focus:ring-2 focus:ring-amber-600 focus:border-amber-600 text-lg">
                        @error('name')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-amber-800 mb-3">Satuan *</label>
                        <select name="unit" required class="w-full px-4 py-3 border border-amber-300 rounded-xl focus:ring-2 focus:ring-amber-600 focus:border-amber-600 text-lg">
                            <option value="">Pilih Satuan</option>
                            <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                            <option value="gram" {{ old('unit') == 'gram' ? 'selected' : '' }}>Gram (g)</option>
                            <option value="liter" {{ old('unit') == 'liter' ? 'selected' : '' }}>Liter (L)</option>
                            <option value="ml" {{ old('unit') == 'ml' ? 'selected' : '' }}>Mililiter (ml)</option>
                            <option value="pcs" {{ old('unit') == 'pcs' ? 'selected' : '' }}>Pieces (pcs)</option>
                        </select>
                        @error('unit')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-amber-800 mb-3">Harga per Satuan (Rp) *</label>
                        <input type="number" name="cost_per_unit" value="{{ old('cost_per_unit') }}" required min="0" step="0.01"
                               class="w-full px-4 py-3 border border-amber-300 rounded-xl focus:ring-2 focus:ring-amber-600 focus:border-amber-600 text-lg">
                        @error('cost_per_unit')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-amber-800 mb-3">Stok Awal *</label>
                        <input type="number" name="stock_quantity" value="{{ old('stock_quantity') }}" required min="0" step="0.01"
                               class="w-full px-4 py-3 border border-amber-300 rounded-xl focus:ring-2 focus:ring-amber-600 focus:border-amber-600 text-lg">
                        @error('stock_quantity')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-amber-800 mb-3">Deskripsi</label>
                        <textarea name="description" rows="4" 
                                  class="w-full px-4 py-3 border border-amber-300 rounded-xl focus:ring-2 focus:ring-amber-600 focus:border-amber-600 text-lg">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end mt-8 pt-6 border-t border-amber-200">
                    <button type="submit" class="bg-gradient-to-r from-amber-600 to-amber-700 text-white px-8 py-3 rounded-xl font-semibold hover:from-amber-700 hover:to-amber-800 transition-all text-lg shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        <i class="fas fa-plus-circle mr-2"></i>Tambah Bahan Baku
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection