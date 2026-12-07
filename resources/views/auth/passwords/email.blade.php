@extends('layouts.app')

@section('title', 'Mot de passe oublié — HairBook')

@section('content')
<section class="hb-container py-5">
    <div class="booking-card mx-auto overflow-hidden" style="max-width:620px">
        <div class="booking-card-head"><span class="hb-eyebrow">Aide à la connexion</span><h1 class="h3 mb-0 mt-2">Réinitialiser votre mot de passe</h1><p class="text-muted mb-0 mt-2">Saisissez votre adresse e-mail pour recevoir un lien de réinitialisation.</p></div>
        <div class="booking-card-body">
            @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-4"><label for="email" class="form-label">Adresse e-mail</label><input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <button type="submit" class="hb-btn w-100">Envoyer le lien</button>
            </form>
        </div>
    </div>
</section>
@endsection
