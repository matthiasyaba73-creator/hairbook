@extends('layouts.app')

@section('title', 'HairBook — Salon de coiffure')

@section('content')
<section class="hb-container py-5">
    <div class="booking-card p-4 p-md-5 text-center">
        <span class="trust-icon mx-auto mb-3"><i class="bi bi-scissors" aria-hidden="true"></i></span>
        <span class="hb-eyebrow">HairBook</span>
        <h1 class="hb-title mt-2">Bienvenue dans votre salon.</h1>
        <p class="hb-lead mx-auto">Parcourez nos prestations et réservez le moment qui vous convient.</p>
        <div class="d-flex justify-content-center flex-wrap gap-2 mt-4">
            <a href="{{ route('services') }}" class="hb-btn hb-btn-outline">Découvrir les services</a>
            <a href="{{ route('booking.step1') }}" class="hb-btn">Réserver un rendez-vous <span aria-hidden="true">→</span></a>
        </div>
    </div>
</section>
@endsection
