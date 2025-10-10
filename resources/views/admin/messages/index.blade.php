@extends('layouts.admin')

@section('title', 'Pesan Kontak')

@section('content')
<div class="p-4 md:p-6 lg:p-8 w-full max-w-full bg-amber-50 nasgor-bg">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-amber-900 mb-2">Pesan Kontak</h1>
                <p class="text-lg text-amber-700">Kelola pesan masuk dari contact form</p>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
                <i class="fas fa-envelope text-amber-300 text-4xl"></i>
            </div>
            <div class="flex items-center relative z-10">
                <div class="bg-amber-100 p-3 rounded-lg">
                    <i class="fas fa-envelope text-amber-700 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-amber-700 text-sm">Total Pesan</p>
                    <p class="text-2xl font-bold text-amber-900">{{ $messages->total() }}</p>
                </div>
            </div>
        </div>
        <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
                <i class="fas fa-calendar-day text-amber-300 text-4xl"></i>
            </div>
            <div class="flex items-center relative z-10">
                <div class="bg-amber-200 p-3 rounded-lg">
                    <i class="fas fa-calendar-day text-amber-800 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-amber-700 text-sm">Hari Ini</p>
                    <p class="text-2xl font-bold text-amber-900">{{ $messages->where('created_at', '>=', today())->count() }}</p>
                </div>
            </div>
        </div>
        <div class="nasgor-card bg-white p-6 rounded-2xl shadow-sm border border-amber-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 opacity-15">
                <i class="fas fa-clock text-amber-300 text-4xl"></i>
            </div>
            <div class="flex items-center relative z-10">
                <div class="bg-amber-300 p-3 rounded-lg">
                    <i class="fas fa-clock text-amber-900 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-amber-700 text-sm">Minggu Ini</p>
                    <p class="text-2xl font-bold text-amber-900">{{ $messages->where('created_at', '>=', now()->startOfWeek())->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Messages Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-amber-200 overflow-hidden">
        <div class="px-8 py-6 border-b border-amber-200 bg-amber-50 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-20 h-20 opacity-10">
                <i class="fas fa-envelope text-amber-300 text-6xl"></i>
            </div>
            <h2 class="text-xl font-semibold text-amber-900 relative z-10">Daftar Pesan</h2>
            <p class="text-sm text-amber-700 mt-1 relative z-10">Total: {{ $messages->total() }} pesan</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-amber-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                            Tanggal
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                            Pengirim
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                            Subjek
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                            Pesan
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-amber-100">
                    @forelse($messages as $message)
                    <tr class="hover:bg-amber-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-amber-900">
                            {{ $message->created_at->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-amber-900">{{ $message->name }}</div>
                            <div class="text-sm text-amber-700">{{ $message->email }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="bg-amber-100 text-amber-800 px-2 py-1 rounded-full text-sm">{{ $message->subject }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-amber-900">
                            {{ Str::limit($message->message, 60) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.messages.show', $message) }}" 
                                   class="nasgor-btn bg-amber-700 text-white px-3 py-1 rounded text-sm hover:bg-amber-800">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            onclick="return confirm('Yakin ingin menghapus pesan ini?')"
                                            class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-4 text-amber-400"></i>
                            <p class="text-amber-700">Belum ada pesan masuk</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($messages->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $messages->links() }}
        </div>
        @endif
    </div>
</div>
@endsection