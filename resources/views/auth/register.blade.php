@extends('layouts.app')

@section('title', 'Créer un compte — HairBook')

@section('content')
<section class="hb-container py-5">
    <div class="booking-card mx-auto overflow-hidden" style="max-width:620px">
        <div class="booking-card-head"><span class="hb-eyebrow">Bienvenue</span><h1 class="h3 mb-0 mt-2">Créer un compte</h1><p class="text-muted mb-0 mt-2">Quelques informations suffisent pour commencer.</p></div>
        <div class="booking-card-body">
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3"><label for="name" class="form-label">Nom complet</label><input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="mb-3"><label for="email" class="form-label">Adresse e-mail</label><input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="mb-3"><label for="password" class="form-label">Mot de passe</label><input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="mb-4"><label for="password-confirm" class="form-label">Confirmer le mot de passe</label><input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password"></div>
                <button type="submit" class="hb-btn w-100">Créer mon compte</button>
            </form>
            <p class="text-muted small text-center mt-4 mb-0">Vous avez déjà un compte ? <a href="{{ route('login') }}">Se connecter</a></p>
        </div>
    </div>
</section>
@endsection
