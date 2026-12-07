@extends('layouts.app')

@section('title', 'Vérification du QR code — HairBook')

@section('content')
<section class="hb-container py-5">
    <div class="booking-card mx-auto text-center p-4 p-md-5" style="max-width:620px">
        <span class="trust-icon mx-auto mb-3"><i class="bi bi-check-lg" aria-hidden="true"></i></span>
        <span class="hb-eyebrow">Vérification</span>
        <h1 class="hb-title mt-2">QR code valide</h1>
        <div class="alert alert-light border text-start mt-4">
            <p><strong>Client :</strong> {{ $appointment->user->name }}</p>
            <p><strong>Service :</strong> {{ $appointment->service->name }}</p>
            <p class="mb-0"><strong>Date :</strong> {{ $appointment->date->format('d/m/Y') }} à {{ $appointment->time }}</p>
        </div>
        <form action="{{ route('qr.confirm', $appointment) }}" method="POST">
            @csrf
            <button type="submit" class="hb-btn w-100" onclick="return confirm('Confirmer la présence du client ?')"><i class="bi bi-person-check" aria-hidden="true"></i> Confirmer la présence</button>
        </form>
    </div>
</section>
@endsection
