@extends('layouts.app')

@section('title', 'Mes rendez-vous')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Mes rendez-vous</h1>
        <a href="{{ route('booking.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nouveau rendez-vous
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appointments as $appointment)
                        <tr>
                            <td>{{ $appointment->service->name }}</td>
                            <td>{{ $appointment->date->format('d/m/Y') }}</td>
                            <td>{{ $appointment->time }}</td>
                            <td>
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
                                    @case('cancelled')
                                        <span class="badge bg-secondary">Annulé</span>
                                        @break
                                    @default
                                        <span class="badge bg-secondary">{{ $appointment->status }}</span>
                                @endswitch
                            </td>
                            <td>
                                @if($appointment->status === 'pending')
                                <form action="{{ route('appointments.cancel', $appointment) }}" method="POST" class="d-inline">
                                    @csrf
                                    @if($appointment->status === 'accepted' && $appointment->qr_code_hash)
    <a href="{{ route('qr.show', $appointment) }}" class="btn btn-sm btn-info">
        <i class="bi bi-qr-code"></i> QR Code
    </a>
@endif
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Annuler ce rendez-vous ?')">
                                        Annuler
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <i class="bi bi-calendar-x display-6"></i>
                                <p class="mt-2">Aucun rendez-vous trouvé</p>
                                <a href="{{ route('booking.create') }}" class="btn btn-primary btn-sm">Réserver maintenant</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $appointments->links() }}
    </div>
</div>
@endsection