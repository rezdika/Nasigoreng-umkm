<!-- Breadcrumb -->
<nav class="bg-gray-100 py-3">
    <div class="container mx-auto px-4">
        <ol class="flex items-center space-x-2 text-sm">
            <li>
                <a href="{{ route('home') }}" class="text-primary hover:text-amber-800">
                    <i class="fas fa-home mr-1"></i>Beranda
                </a>
            </li>
            @if(isset($breadcrumbs))
                @foreach($breadcrumbs as $breadcrumb)
                    <li class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        @if($loop->last)
                            <span class="text-gray-600">{{ $breadcrumb['title'] }}</span>
                        @else
                            <a href="{{ $breadcrumb['url'] }}" class="text-primary hover:text-amber-800">{{ $breadcrumb['title'] }}</a>
                        @endif
                    </li>
                @endforeach
            @endif
        </ol>
    </div>
</nav>
