@extends('layouts.app')

@section('title', 'Connexion admin — HairBook')

@section('content')
<section class="hb-container py-5">
    <div class="booking-card mx-auto overflow-hidden" style="max-width:560px">
        <div class="booking-card-head text-center">
            <span class="trust-icon mx-auto mb-2"><i class="bi bi-shield-lock" aria-hidden="true"></i></span>
            <span class="hb-eyebrow">Espace sécurisé</span>
            <h1 class="h3 mb-0 mt-2">Connexion administrateur</h1>
        </div>
        <div class="booking-card-body">
            @if(session('error'))<div class="alert alert-danger" role="alert">{{ session('error') }}</div>@endif
            @if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif

            <form method="POST" action="{{ route('admin.verify') }}">
                @csrf
                <div class="mb-3"><label for="last_name" class="form-label">Nom</label><input id="last_name" type="text" name="last_name" value="{{ old('last_name') }}" class="form-control" autocomplete="family-name" required></div>
                <div class="mb-3"><label for="first_name" class="form-label">Postnom</label><input id="first_name" type="text" name="first_name" value="{{ old('first_name') }}" class="form-control" autocomplete="given-name" required></div>
                <div class="mb-4"><label for="password" class="form-label">Mot de passe</label><input id="password" type="password" name="password" class="form-control" autocomplete="current-password" required></div>
                <button type="submit" class="hb-btn w-100"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Se connecter</button>
            </form>
            <p class="text-muted small text-center mt-3 mb-0">Contactez l’administrateur si vous avez perdu vos identifiants.</p>
        </div>
    </div>
</section>
@endsection
