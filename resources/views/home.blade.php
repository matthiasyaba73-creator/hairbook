@extends('layouts.app')

@section('title', 'Salon de coiffure à Sened — HairBook')

@section('content')
<section class="hb-container home-hero" aria-labelledby="home-title">
    <div class="home-hero-copy">
        <span class="hb-eyebrow">Le salon, à votre rythme</span>
        <h1 id="home-title">Un rendez-vous pour <em>vous.</em></h1>
        <p>Découvrez nos prestations et choisissez le moment qui vous convient. HairBook rend votre réservation simple et sereine.</p>
        <div class="home-hero-actions">
            <a href="{{ route('booking.step1') }}" class="hb-btn">Réserver un rendez-vous <span aria-hidden="true">→</span></a>
            <a href="{{ route('services') }}" class="hb-btn hb-btn-outline">Voir les services</a>
        </div>
    </div>
    <div class="home-hero-image">
        <img src="{{ asset('images/services/image 1.jpg') }}" alt="Un coiffeur prépare une prestation au salon" fetchpriority="high">
        <div class="hero-caption"><strong>HairBook</strong>Votre salon, en quelques clics</div>
    </div>
</section>

<section class="hb-container trust-grid" aria-label="À propos de la réservation">
    <div class="trust-card"><span class="trust-icon"><i class="bi bi-calendar2-check" aria-hidden="true"></i></span><span><strong>Choisissez votre créneau</strong><span>Une réservation en quelques étapes</span></span></div>
    <div class="trust-card"><span class="trust-icon"><i class="bi bi-scissors" aria-hidden="true"></i></span><span><strong>Des prestations variées</strong><span>Consultez les durées et les tarifs</span></span></div>
    <div class="trust-card"><span class="trust-icon"><i class="bi bi-qr-code" aria-hidden="true"></i></span><span><strong>Un QR code après validation</strong><span>Retrouvez votre rendez-vous facilement</span></span></div>
</section>

<section class="hb-section hb-section-soft mt-5">
    <div class="hb-container">
        <div class="hb-section-heading">
            <div><span class="hb-eyebrow">Un parcours tout simple</span><h2>Comment ça marche ?</h2></div>
            <a href="{{ route('booking.step1') }}" class="hb-btn hb-btn-outline">Commencer <span aria-hidden="true">→</span></a>
        </div>
        <div class="steps-grid">
            <article class="step-card"><span class="step-number">01</span><h3>Choisissez votre service</h3><p>Parcourez les prestations, leur durée et leur prix.</p></article>
            <article class="step-card"><span class="step-number">02</span><h3>Choisissez date et heure</h3><p>Indiquez le créneau qui vous convient.</p></article>
            <article class="step-card"><span class="step-number">03</span><h3>Envoyez votre demande</h3><p>Ajoutez vos coordonnées pour que le salon puisse vous répondre.</p></article>
            <article class="step-card"><span class="step-number">04</span><h3>Recevez la confirmation</h3><p>Après validation, retrouvez votre confirmation et votre QR code.</p></article>
        </div>
    </div>
</section>

<section class="hb-section">
    <div class="hb-container">
        <div class="hb-section-heading">
            <div><span class="hb-eyebrow">Nos prestations</span><h2>À chacun son style</h2></div>
            <a href="{{ route('services') }}" class="hb-btn hb-btn-outline">Tous les services <span aria-hidden="true">→</span></a>
        </div>
        <div class="service-grid">
            @forelse($services->take(3) as $service)
                @include('partials.service-card', ['service' => $service])
            @empty
                <div class="alert alert-light border">Les prestations seront bientôt disponibles. Contactez le salon pour plus d’informations.</div>
            @endforelse
        </div>
    </div>
</section>

<section class="hb-container cta-panel mb-5">
    <div><h2>Prêt·e à réserver ?</h2><p>Choisissez une prestation et trouvez le créneau qui vous convient.</p></div>
    <a href="{{ route('booking.step1') }}" class="hb-btn">Prendre rendez-vous <span aria-hidden="true">→</span></a>
</section>
@endsection
