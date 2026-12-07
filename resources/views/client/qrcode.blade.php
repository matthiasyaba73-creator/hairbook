@extends('layouts.app')

@section('title', 'Mon QR code — HairBook')

@section('content')
<section class="hb-container py-5">
    <div class="booking-card mx-auto text-center overflow-hidden" style="max-width:700px">
        <div class="booking-card-head"><span class="trust-icon mx-auto mb-2"><i class="bi bi-check-lg" aria-hidden="true"></i></span><span class="hb-eyebrow">Rendez-vous confirmé</span><h1 class="h3 mb-0 mt-2">Votre confirmation</h1></div>
        <div class="booking-card-body">
            <div class="alert alert-light border mb-4"><strong>{{ $appointment->service->name }}</strong><br>{{ $appointment->date->format('d/m/Y') }} à {{ $appointment->time }}<br><span class="text-muted">Durée : {{ $appointment->service->duration }} minutes</span></div>
            <h2 class="h5">Votre QR code</h2>
            <div class="qr-canvas my-3">{!! $appointment->generateQrCode() !!}</div>
            <p class="text-muted small"><i class="bi bi-info-circle me-1" aria-hidden="true"></i>Présentez ce QR code à votre arrivée au salon.</p>
            <div class="alert alert-warning small mt-3"><i class="bi bi-clock-history me-1" aria-hidden="true"></i>Ce QR code est à usage unique et valable le jour du rendez-vous.</div>
            <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
                <a href="{{ route('qr.download', $appointment) }}" class="hb-btn"><i class="bi bi-download" aria-hidden="true"></i>Télécharger</a>
                <a href="{{ route('appointments.index') }}" class="hb-btn hb-btn-outline"><i class="bi bi-arrow-left" aria-hidden="true"></i>Mes rendez-vous</a>
            </div>
        </div>
    </div>
</section>
@endsection
