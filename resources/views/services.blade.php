@extends('layouts.app')

@section('title', 'Nos services — HairBook')

@section('content')
<section class="page-hero hb-container">
    <span class="hb-eyebrow">Nos prestations</span>
    <h1 class="hb-title">Un moment pour votre style.</h1>
    <p class="hb-lead">Parcourez les services proposés par le salon. Chaque fiche indique la durée et le tarif avant de réserver.</p>
</section>

<section class="hb-container pb-5">
    @if($services->isNotEmpty())
        <div class="service-grid">
            @foreach($services as $service)
                @include('partials.service-card', ['service' => $service])
            @endforeach
        </div>
    @else
        <div class="booking-card p-4 text-center">
            <span class="trust-icon mx-auto mb-3"><i class="bi bi-scissors" aria-hidden="true"></i></span>
            <h2 class="h4">Les services arrivent bientôt</h2>
            <p class="text-muted mb-0">Contactez le salon pour connaître les prochaines disponibilités.</p>
        </div>
    @endif
</section>
@endsection
