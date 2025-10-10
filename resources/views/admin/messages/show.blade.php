@extends('layouts.admin')

@section('title', 'Detail Pesan')

@section('content')
<div class="p-4 md:p-6 lg:p-8 w-full max-w-full bg-amber-50 nasgor-bg">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-amber-900 mb-2">Detail Pesan</h1>
                <p class="text-lg text-amber-700">Pesan dari {{ $message->name }}</p>
            </div>
            <a href="{{ route('admin.messages.index') }}" 
               class="nasgor-btn bg-amber-800 text-white px-6 py-3 rounded-xl font-medium hover:bg-amber-900 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>
    </div>

    <!-- Message Details -->
    <div class="bg-white rounded-2xl shadow-sm border border-amber-200 overflow-hidden mb-6">
        <div class="px-8 py-6 border-b border-amber-200 bg-amber-50 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-20 h-20 opacity-10">
                <i class="fas fa-envelope-open text-amber-300 text-6xl"></i>
            </div>
            <h2 class="text-xl font-semibold text-amber-900 relative z-10">Informasi Pengirim</h2>
        </div>
        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div class="flex items-center">
                        <div class="bg-amber-100 p-2 rounded-lg mr-3">
                            <i class="fas fa-user text-amber-700"></i>
                        </div>
                        <div>
                            <p class="text-sm text-amber-700">Nama</p>
                            <p class="font-semibold text-amber-900">{{ $message->name }}</p>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <div class="bg-amber-200 p-2 rounded-lg mr-3">
                            <i class="fas fa-envelope text-amber-800"></i>
                        </div>
                        <div>
                            <p class="text-sm text-amber-700">Email</p>
                            <p class="font-semibold text-amber-900">{{ $message->email }}</p>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <div class="bg-amber-300 p-2 rounded-lg mr-3">
                            <i class="fas fa-phone text-amber-900"></i>
                        </div>
                        <div>
                            <p class="text-sm text-amber-700">Telepon</p>
                            <p class="font-semibold text-amber-900">{{ $message->phone ?: '-' }}</p>
                        </div>
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center">
                        <div class="bg-amber-100 p-2 rounded-lg mr-3">
                            <i class="fas fa-tag text-amber-700"></i>
                        </div>
                        <div>
                            <p class="text-sm text-amber-700">Subjek</p>
                            <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm font-semibold">{{ $message->subject }}</span>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <div class="bg-amber-100 p-2 rounded-lg mr-3">
                            <i class="fas fa-calendar text-amber-600"></i>
                        </div>
                        <div>
                            <p class="text-sm text-amber-700">Tanggal</p>
                            <p class="font-semibold text-amber-900">{{ $message->created_at->setTimezone('Asia/Jakarta')->format('d F Y, H:i') }} WIB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Message Content -->
    <div class="bg-white rounded-2xl shadow-sm border border-amber-200 overflow-hidden mb-6">
        <div class="px-8 py-6 border-b border-amber-200 bg-amber-50">
            <h2 class="text-xl font-semibold text-amber-900">Isi Pesan</h2>
        </div>
        <div class="p-8">
            <div class="bg-amber-50 p-6 rounded-xl border border-amber-200">
                <p class="text-amber-900 leading-relaxed whitespace-pre-wrap">{{ $message->message }}</p>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="bg-white rounded-2xl shadow-sm border border-amber-200 overflow-hidden">
        <div class="px-8 py-6 border-b border-amber-200 bg-amber-50">
            <h2 class="text-xl font-semibold text-amber-900">Aksi</h2>
        </div>
        <div class="p-8">
            <div class="flex flex-wrap gap-4">
                <a href="mailto:{{ $message->email }}" 
                   class="nasgor-btn bg-amber-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-amber-700 transition-colors">
                    <i class="fas fa-reply mr-2"></i>Balas via Email
                </a>
                @if($message->phone)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $message->phone) }}" target="_blank" 
                   class="nasgor-btn bg-amber-700 text-white px-6 py-3 rounded-xl font-medium hover:bg-amber-800 transition-colors">
                    <i class="fab fa-whatsapp mr-2"></i>Balas via WhatsApp
                </a>
                @endif
                <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            onclick="return confirm('Yakin ingin menghapus pesan ini?')"
                            class="bg-red-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-red-700 transition-colors">
                        <i class="fas fa-trash mr-2"></i>Hapus Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection