@extends('layouts.app')

@section('title', 'QR code invalide — HairBook')

@section('content')
<section class="hb-container py-5">
    <div class="booking-card mx-auto text-center p-4 p-md-5" style="max-width:620px">
        <span class="trust-icon mx-auto mb-3"><i class="bi bi-x-lg" aria-hidden="true"></i></span>
        <span class="hb-eyebrow">Vérification</span>
        <h1 class="hb-title mt-2">Ce QR code n’est pas valide.</h1>
        <p class="hb-lead mx-auto">Il a peut-être déjà été utilisé, le rendez-vous peut ne pas être confirmé, ou sa date peut être passée.</p>
        <a href="{{ route('home') }}" class="hb-btn mt-3">Retour à l’accueil</a>
    </div>
</section>
@endsection
