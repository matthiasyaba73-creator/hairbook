<!DOCTYPE html>
<html lang="fr">
<head>
    
<link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<style>
    body { font-family: 'Inter', sans-serif; }
    .hero-gradient { background: linear-gradient(135deg, #1a1a2e 0%, #0f0f1a 100%); }
    .service-card { transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .service-card:hover { transform: translateY(-6px); box-shadow: 0 20px 25px -12px rgba(0,0,0,0.15); }
</style>

<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>HairBook - @yield('title', 'Gestion de rendez-vous')</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --color-background-primary: #ffffff;
            --color-background-secondary: #f9fafb;
            --color-background-tertiary: #f3f4f6;
            --color-border-tertiary: #e5e7eb;
            --color-text-primary: #111827;
            --color-text-secondary: #6b7280;
            --color-primary: #7c3aed;
            --color-primary-dark: #5b21b6;
            --border-radius-md: 0.5rem;
            --border-radius-lg: 1rem;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            background: var(--color-background-tertiary);
            color: var(--color-text-primary);
        }
        
        /* Navbar styles */
        .navbar-custom {
            background: #1a1a2e;
            padding: 0.75rem 1.5rem;
        }
        
        .navbar-brand-custom {
            color: white;
            font-weight: 500;
            font-size: 1.25rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .navbar-brand-custom:hover { color: #c084fc; }
        
        .nav-link-custom {
            color: rgba(255,255,255,0.65);
            text-decoration: none;
            font-size: 0.875rem;
            padding: 0.5rem 0.75rem;
            transition: color 0.2s;
        }
        
        .nav-link-custom:hover, .nav-link-custom.active {
            color: white;
        }
        
        .btn-login {
            background: #7c3aed;
            color: white;
            border: none;
            border-radius: 0.5rem;
            padding: 0.375rem 1rem;
            font-size: 0.875rem;
        }
        
        .btn-login:hover { background: #6d28d9; }
        
        /* Hero section */
        .hero {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 60%, #0f3460 100%);
            padding: 3rem 2rem;
            text-align: center;
            border-radius: 0 0 1rem 1rem;
        }
        
        /* Service cards */
        .service-card {
            background: white;
            border: 1px solid var(--color-border-tertiary);
            border-radius: 0.75rem;
            padding: 1rem;
            transition: all 0.2s;
            cursor: pointer;
        }
        
        .service-card:hover {
            border-color: var(--color-primary);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        /* Admin sidebar */
        .admin-sidebar {
            background: #1a1a2e;
            min-height: calc(100vh - 56px);
        }
        
        .sidebar-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            color: rgba(255,255,255,0.55);
            text-decoration: none;
            font-size: 0.875rem;
            transition: all 0.2s;
        }
        
        .sidebar-item:hover, .sidebar-item.active {
            background: rgba(124,58,237,0.25);
            color: #c084fc;
        }
        
        /* Badges */
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-accepted { background: #d1fae5; color: #065f46; }
        .badge-refused { background: #fee2e2; color: #991b1b; }
        .badge-completed { background: #ede9fe; color: #4c1d95; }
        
        /* Buttons */
        .btn-primary-custom {
            background: var(--color-primary);
            color: white;
            border: none;
            border-radius: 0.5rem;
            padding: 0.5rem 1rem;
        }
        
        .btn-primary-custom:hover { background: var(--color-primary-dark); }
        .logo-container {
    display: flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}
.logo-icon {
    background: #D4A85A;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    color: white;
}
.logo-text {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    font-weight: bold;
    color: #0B1020;
    letter-spacing: 2px;
}
    </style>
    
    @stack('styles')
</head>
<body>
    @include('partials.navbar')
    
    <main>
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>