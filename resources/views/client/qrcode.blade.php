@extends('layouts.app')

@section('title', 'Mon QR Code')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card text-center">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-check-circle-fill"></i> Rendez-vous confirmé
                    </h4>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <div class="alert alert-info">
                            <strong>{{ $appointment->service->name }}</strong><br>
                            {{ $appointment->date->format('d/m/Y') }} à {{ $appointment->time }}<br>
                            Durée : {{ $appointment->service->duration }} minutes
                        </div>
                    </div>

                    <div class="mb-4">
                        <h5>Votre QR Code</h5>
                        <div class="p-4 bg-white d-inline-block rounded shadow-sm">
                            {!! $appointment->generateQrCode() !!}
                        </div>
                        <p class="text-muted mt-2 small">
                            <i class="bi bi-info-circle"></i> Présentez ce QR Code à votre arrivée au salon
                        </p>
                    </div>

                    <div class="alert alert-warning small">
                        <i class="bi bi-clock-history"></i> QR Code à usage unique - valable uniquement le jour du rendez-vous
                    </div>

                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('qr.download', $appointment) }}" class="btn btn-primary">
                            <i class="bi bi-download"></i> Télécharger
                        </a>
                        <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Mes rendez-vous
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection