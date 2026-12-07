@extends('layouts.app')

@section('title', 'Vérifier votre e-mail — HairBook')

@section('content')
<section class="hb-container py-5">
    <div class="booking-card mx-auto overflow-hidden" style="max-width:620px">
        <div class="booking-card-head"><span class="hb-eyebrow">Une dernière étape</span><h1 class="h3 mb-0 mt-2">Vérifiez votre adresse e-mail</h1></div>
        <div class="booking-card-body">
            @if(session('resent'))<div class="alert alert-success" role="status">Un nouveau lien de vérification vient de vous être envoyé.</div>@endif
            <p class="text-muted">Consultez votre boîte de réception et ouvrez le lien de vérification pour continuer.</p>
            <form method="POST" action="{{ route('verification.resend') }}">
                @csrf
                <button type="submit" class="hb-btn">Renvoyer le lien</button>
            </form>
        </div>
    </div>
</section>
@endsection
