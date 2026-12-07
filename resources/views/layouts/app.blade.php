<!doctype html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#241a23">
    <title>HairBook — @yield('title', 'Salon de coiffure')</title>
    <script>
        (function(){try{var saved=localStorage.getItem('hairbook-theme');var preferred=window.matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';document.documentElement.dataset.theme=saved||preferred;}catch(e){document.documentElement.dataset.theme='light';}})();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/hairbook.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-center">
            <a href="{{ route('home') }}" class="footer-brand text-decoration-none">HairBook</a>
            <div class="d-flex flex-wrap gap-3">
                <a href="{{ route('services') }}">Nos services</a>
                <a href="{{ route('booking.step1') }}">Réserver</a>
            </div>
            <span class="footer-meta">© {{ date('Y') }} HairBook · Votre rendez-vous, en toute simplicité.</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/hairbook-theme.js') }}"></script>
    @stack('scripts')
</body>
</html>
