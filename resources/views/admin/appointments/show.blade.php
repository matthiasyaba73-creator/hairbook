@extends('layouts.app')

@section('title', 'Détail du rendez-vous')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Détail du rendez-vous #{{ $appointment->id }}</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Client :</strong>
                            <p>{{ $appointment->user->name }}<br>
                            <small class="text-muted">{{ $appointment->user->email }}</small></p>
                        </div>
                        <div class="col-md-6">
                            <strong>Service :</strong>
                            <p>{{ $appointment->service->name }}<br>
                            <small>{{ $appointment->service->duration }} min - {{ number_format($appointment->service->price, 2) }} DT</small></p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Date :</strong>
                            <p>{{ $appointment->date->format('d/m/Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Heure :</strong>
                            <p>{{ $appointment->time }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Statut :</strong>
                            <p>
                                @switch($appointment->status)
                                    @case('pending')
                                        <span class="badge bg-warning">En attente</span>
                                        @break
                                    @case('accepted')
                                        <span class="badge bg-success">Accepté</span>
                                        @break
                                    @case('refused')
                                        <span class="badge bg-danger">Refusé</span>
                                        @break
                                    @case('completed')
                                        <span class="badge bg-info">Effectué</span>
                                        @break
                                @endswitch
                            </p>
                        </div>
                        @if($appointment->refusal_reason)
                        <div class="col-md-6">
                            <strong>Motif du refus :</strong>
                            <p>{{ $appointment->refusal_reason }}</p>
                        </div>
                        @endif
                    </div>

                    @if($appointment->qr_code_hash && $appointment->status == 'accepted')
                    <div class="alert alert-info">
                        <strong>QR Code généré</strong><br>
                        Le client peut présenter son QR Code à l'arrivée.
                    </div>
                    @endif
                </div>
                <div class="card-footer">
                    <a href="{{ route('admin.appointments.index') }}" class="btn btn-secondary">Retour</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection