@extends('layouts.app')

@section('title', 'Connexion — HairBook')

@section('content')
<section class="hb-container py-5">
    <div class="booking-card mx-auto overflow-hidden" style="max-width:620px">
        <div class="booking-card-head"><span class="hb-eyebrow">Votre espace</span><h1 class="h3 mb-0 mt-2">Connexion</h1><p class="text-muted mb-0 mt-2">Retrouvez vos informations et vos rendez-vous.</p></div>
        <div class="booking-card-body">
            @if(session('status'))<div class="alert alert-success" role="status">{{ session('status') }}</div>@endif
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3"><label for="email" class="form-label">Adresse e-mail</label><input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="mb-3"><label for="password" class="form-label">Mot de passe</label><input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}><label class="form-check-label small" for="remember">Rester connecté·e</label></div>
                    @if(Route::has('password.request'))<a class="small" href="{{ route('password.request') }}">Mot de passe oublié ?</a>@endif
                </div>
                <button type="submit" class="hb-btn w-100">Se connecter</button>
            </form>
            @if(Route::has('register'))<p class="text-muted small text-center mt-4 mb-0">Nouveau·elle chez HairBook ? <a href="{{ route('register') }}">Créer un compte</a></p>@endif
        </div>
    </div>
</section>
@endsection
