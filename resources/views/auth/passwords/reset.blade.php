@extends('layouts.app')

@section('title', 'Nouveau mot de passe — HairBook')

@section('content')
<section class="hb-container py-5">
    <div class="booking-card mx-auto overflow-hidden" style="max-width:620px">
        <div class="booking-card-head"><span class="hb-eyebrow">Sécurité du compte</span><h1 class="h3 mb-0 mt-2">Choisir un nouveau mot de passe</h1></div>
        <div class="booking-card-body">
            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="mb-3"><label for="email" class="form-label">Adresse e-mail</label><input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="mb-3"><label for="password" class="form-label">Nouveau mot de passe</label><input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="mb-4"><label for="password-confirm" class="form-label">Confirmer le mot de passe</label><input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password"></div>
                <button type="submit" class="hb-btn w-100">Enregistrer le nouveau mot de passe</button>
            </form>
        </div>
    </div>
</section>
@endsection
