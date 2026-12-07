<nav class="navbar navbar-expand-lg navbar-custom" aria-label="Navigation principale">
    <div class="container">
        <a href="{{ route('home') }}" class="navbar-brand-custom" aria-label="HairBook, accueil">
            <span class="brand-mark" aria-hidden="true"><i class="bi bi-scissors"></i></span>
            <span>HairBook</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#hairbookNavigation" aria-controls="hairbookNavigation" aria-expanded="false" aria-label="Ouvrir le menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="hairbookNavigation">
            <div class="navbar-links ms-auto">
                <a href="{{ route('home') }}" class="nav-link-custom {{ request()->routeIs('home') ? 'active' : '' }}">Accueil</a>
                <a href="{{ route('services') }}" class="nav-link-custom {{ request()->routeIs('services') ? 'active' : '' }}">Services</a>
                <a href="{{ route('booking.step1') }}" class="nav-link-custom {{ request()->routeIs('booking.*') ? 'active' : '' }}">Réserver</a>

                <button type="button" class="theme-toggle" data-theme-toggle aria-pressed="false" aria-label="Activer le mode sombre">
                    <span class="theme-toggle-icon" aria-hidden="true">☾</span><span class="d-none d-lg-inline">Mode sombre</span>
                </button>

                @if(Session::get('admin_authenticated'))
                    <a href="{{ route('admin.index') }}" class="nav-link-custom {{ request()->routeIs('admin.*') ? 'active' : '' }}">Administration</a>
                    <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn-login">Déconnexion</button>
                    </form>
                @else
                    <a href="{{ route('admin.login') }}" class="btn-nav-primary">Espace admin</a>
                @endif
            </div>
        </div>
    </div>
</nav>
