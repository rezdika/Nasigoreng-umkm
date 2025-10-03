<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @auth
    <meta name="user-id" content="{{ auth()->id() }}">
    @endauth
    @if(session('admin_id'))
    <meta name="admin-id" content="{{ session('admin_id') }}">
    @endif
    <title>@yield('title', 'Nasi Goreng Alif - UMKM Pasar Online')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Poppins:wght@300;400;500;600;700&family=Pacifico&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/mobile.css') }}" rel="stylesheet">
    @stack('styles')

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'brand': ['Fredoka One', 'cursive'],
                        'heading': ['Pacifico', 'cursive'],
                        'body': ['Poppins', 'sans-serif']
                    },
                    colors: {
                        'primary': '#603F26',
                        'secondary': '#6C4E31', 
                        'accent': '#FFDBB5',
                        'dark-brown': '#603F26',
                        'medium-brown': '#6C4E31',
                        'cream': '#FFDBB5'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 font-body">
    @include('partials.navbar')
    @include('partials.google-setup')

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.scripts')
    <script src="{{ asset('assets/js/components/toast.js') }}"></script>
    <script src="{{ asset('assets/js/components/global.js') }}"></script>
    @stack('scripts')
</body>
</html>
