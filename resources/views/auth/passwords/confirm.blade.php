@extends('layouts.app')

@section('title', 'Confirmer votre identité — HairBook')

@section('content')
<section class="hb-container py-5">
    <div class="booking-card mx-auto overflow-hidden" style="max-width:620px">
        <div class="booking-card-head"><span class="hb-eyebrow">Sécurité du compte</span><h1 class="h3 mb-0 mt-2">Confirmer votre identité</h1><p class="text-muted mb-0 mt-2">Veuillez confirmer votre mot de passe avant de continuer.</p></div>
        <div class="booking-card-body">
            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf
                <div class="mb-4"><label for="password" class="form-label">Mot de passe</label><input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <button type="submit" class="hb-btn w-100">Confirmer</button>
                @if(Route::has('password.request'))<div class="text-center mt-3"><a href="{{ route('password.request') }}" class="small">Mot de passe oublié ?</a></div>@endif
            </form>
        </div>
    </div>
</section>
@endsection
