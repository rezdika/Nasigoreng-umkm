@extends('layouts.app')

@section('title', 'Edit Profile - Nasi Goreng Alif')

@section('content')
<!-- Header -->
<section class="bg-white py-16 border-b border-gray-200">
    <div class="container mx-auto px-4">
        <div class="text-center mb-8">
            <h1 class="text-4xl lg:text-5xl font-brand text-gray-900 mb-4">Edit Profile</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Perbarui informasi akun Anda
            </p>
        </div>
    </div>
</section>

@include('partials.breadcrumb', ['breadcrumbs' => [
    ['title' => 'Profile', 'url' => route('profile.show')],
    ['title' => 'Edit Profile', 'url' => route('profile.edit')]
]])

<!-- Edit Form -->
<section class="py-12">
    <div class="container mx-auto px-4 max-w-2xl">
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
        
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <strong>Terjadi kesalahan:</strong>
                <ul class="mt-2 ml-4">
                    @foreach($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <!-- Avatar Upload -->
                    <div class="text-center">
                        <div class="mb-4">
                            <img id="avatar-preview" src="{{ auth()->user()->avatar_url }}" 
                                 alt="{{ auth()->user()->name }}" 
                                 class="w-32 h-32 rounded-full mx-auto border-4 border-gray-200 object-cover">
                        </div>
                        <div>
                            <label for="avatar" class="block text-sm font-medium text-gray-700 mb-2">Foto Profile</label>
                            <input type="file" id="avatar" name="avatar" accept="image/*" 
                                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-secondary">
                            <p class="text-xs text-gray-500 mt-1">JPG, PNG, GIF maksimal 2MB</p>
                            @if(auth()->user()->avatar)
                                <button type="button" onclick="removeAvatar()" class="text-red-600 hover:text-red-800 text-sm mt-2">
                                    <i class="fas fa-trash mr-1"></i>Hapus Foto
                                </button>
                            @endif
                            @error('avatar')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap *</label>
                        <input type="text" id="name" name="name" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition"
                               value="{{ old('name', auth()->user()->name) }}">
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" id="email" disabled
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl bg-gray-100 text-gray-500"
                               value="{{ auth()->user()->email }}">
                        <p class="text-sm text-gray-500 mt-1">Email tidak dapat diubah</p>
                    </div>
                    
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                        <input type="tel" id="phone" name="phone"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition"
                               value="{{ old('phone', auth()->user()->phone) }}" placeholder="Contoh: 08123456789">
                        @error('phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                        <textarea id="address" name="address" rows="4"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition"
                                  placeholder="Masukkan alamat lengkap Anda">{{ old('address', auth()->user()->address) }}</textarea>
                        @error('address')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="mt-8 flex gap-4">
                    <button type="submit" class="flex-1 bg-primary text-white py-3 rounded-xl font-semibold hover:bg-secondary transition">
                        <i class="fas fa-save mr-2"></i>Simpan Perubahan
                    </button>
                    <a href="{{ route('profile.show') }}" class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl font-semibold hover:bg-gray-200 transition text-center">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const avatarInput = document.getElementById('avatar');
    const avatarPreview = document.getElementById('avatar-preview');
    const form = document.querySelector('form');
    
    // Avatar preview functionality
    if (avatarInput && avatarPreview) {
        avatarInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validate file size (2MB)
                if (file.size > 2048 * 1024) {
                    alert('Ukuran file terlalu besar. Maksimal 2MB.');
                    this.value = '';
                    return;
                }
                
                // Validate file type
                const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Format file tidak didukung. Gunakan JPG, PNG, atau GIF.');
                    this.value = '';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    avatarPreview.src = e.target.result;
                };
                reader.onerror = function() {
                    alert('Gagal membaca file.');
                };
                reader.readAsDataURL(file);
            }
        });
    }
    
    // Form submission debug
    if (form) {
        form.addEventListener('submit', function(e) {
            console.log('Form is being submitted...');
        });
    }
});

// Function to remove avatar
function removeAvatar() {
    if (confirm('Yakin ingin menghapus foto profile?')) {
        // Create a temporary form for DELETE request
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route('profile.avatar.remove') }}';
        
        // Add CSRF token
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        // Add method override for DELETE
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);
        
        // Submit form
        document.body.appendChild(form);
        form.submit();
    }
} console.log('Form action:', form.action);
            console.log('Form method:', form.method);
            
            // Check if name field is filled
            const nameField = document.getElementById('name');
            if (!nameField.value.trim()) {
                e.preventDefault();
                alert('Nama harus diisi!');
                return false;
            }
            
            // Show loading state
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
            }
        });
    }
});
</script>
@endsection
