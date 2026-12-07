@extends('layouts.app')

@section('title', 'Demande envoyée — HairBook')

@section('content')
<section class="hb-container py-5">
    <div class="booking-card mx-auto text-center p-4 p-md-5" style="max-width:780px">
        <span class="trust-icon mx-auto mb-3"><i class="bi bi-envelope-check" aria-hidden="true"></i></span>
        <span class="hb-eyebrow">Demande transmise</span>
        <h1 class="hb-title mt-2">Merci pour votre demande.</h1>
        <p class="hb-lead mx-auto">Votre demande a bien été transmise@if(session('client_name')), {{ session('client_name') }}@endif. Le salon vous contactera pour confirmer le rendez-vous.</p>

        <div class="alert alert-light border text-start mt-4">
            <strong><i class="bi bi-clock-history me-2" aria-hidden="true"></i>La prochaine étape</strong>
            <p class="mb-0 mt-2">Une fois votre créneau validé, vous recevrez les détails de votre rendez-vous et votre QR code.</p>
        </div>

        <a href="{{ route('home') }}" class="hb-btn mt-3"><i class="bi bi-arrow-left" aria-hidden="true"></i> Retour à l’accueil</a>
    </div>
</section>
@endsection
