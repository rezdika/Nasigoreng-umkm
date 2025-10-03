<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Nasi Goreng Alif')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/admin.css') }}" rel="stylesheet">
    @stack('admin-styles')
</head>
<body class="bg-amber-50 overflow-x-hidden">
    <div class="flex h-screen w-full">
        @include('partials.admin-sidebar')

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden min-w-0">
            @include('partials.admin-header')

            <!-- Content -->
            <main class="flex-1 overflow-y-auto overflow-x-hidden">
                @if(session('success'))
                    <div class="admin-alert admin-alert-success">
                        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="admin-alert admin-alert-error">
                        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    
    <script src="{{ asset('assets/js/admin.js') }}"></script>
    @stack('admin-scripts')
</body>
</html>
