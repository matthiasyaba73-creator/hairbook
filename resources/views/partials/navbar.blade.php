<nav style="background: #0B1020; padding: 15px 0; border-bottom: 2px solid #D4A85A;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; align-items: center;">
        <!-- Logo -->
        <a href="{{ url('/') }}" style="color: white; font-size: 24px; font-weight: bold; text-decoration: none; font-family: 'Playfair Display', serif;">
            <i class="bi bi-scissors" style="color: #D4A85A;"></i> HairBook
        </a>

        <!-- Liens -->
        <div style="display: flex; gap: 20px; align-items: center;">
            <a href="{{ url('/') }}" style="color: white; text-decoration: none; font-size: 16px; {{ request()->is('/') ? 'color: #D4A85A;' : '' }}">
                Accueil
            </a>
            <a href="{{ route('services') }}" style="color: white; text-decoration: none; font-size: 16px; {{ request()->is('services') ? 'color: #D4A85A;' : '' }}">
                Services
            </a>
            <a href="{{ route('booking.step1') }}" style="color: white; text-decoration: none; font-size: 16px; {{ request()->is('reserver') ? 'color: #D4A85A;' : '' }}">
                Réserver
            </a>
            
            @if(Session::get('admin_authenticated'))
                <a href="{{ route('admin.index') }}" style="color: #D4A85A; text-decoration: none; font-size: 16px;">
                    Admin
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" style="background: #dc3545; color: white; border: none; padding: 5px 15px; border-radius: 5px; cursor: pointer;">
                        Déconnexion
                    </button>
                </form>
            @else
                <a href="{{ route('admin.login') }}" style="background: #D4A85A; color: #0B1020; padding: 8px 20px; border-radius: 5px; text-decoration: none; font-weight: bold;">
                    Admin
                </a>
            @endif
        </div>
    </div>
</nav>