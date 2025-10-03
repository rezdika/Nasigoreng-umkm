<!-- Admin Header -->
<header class="bg-amber-100 shadow-sm border-b border-amber-200">
    <div class="flex justify-between items-center px-6 py-4">
        <h2 class="text-xl font-semibold text-amber-900">@yield('page-title', 'Dashboard')</h2>
        <div class="flex items-center space-x-4">
            <span class="text-amber-800">{{ auth()->user()->name }}</span>
            @if(auth()->user()->avatar)
                <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" class="w-8 h-8 rounded-full">
            @else
                <div class="w-8 h-8 bg-amber-800 rounded-full flex items-center justify-center">
                    <i class="fas fa-user text-white text-sm"></i>
                </div>
            @endif
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="text-amber-700 hover:text-red-600 transition" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </div>
</header>
