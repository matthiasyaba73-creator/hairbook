@extends('layouts.app')

@section('title', 'Tableau de bord — HairBook')

@section('content')
<section class="container-fluid px-3 px-lg-4 py-4">
    <div class="admin-page-title"><div><span class="hb-eyebrow">Espace sécurisé</span><h1 class="h2 mb-0 mt-2">Vue d’ensemble</h1></div><span class="status-pill">Administration</span></div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl"><article class="card h-100"><div class="card-body"><span class="text-muted small">Clients</span><div class="h3 mb-0 mt-2">{{ $stats['total_clients'] }}</div></div></article></div>
        <div class="col-6 col-xl"><article class="card h-100"><div class="card-body"><span class="text-muted small">Rendez-vous</span><div class="h3 mb-0 mt-2">{{ $stats['total_appointments'] }}</div></div></article></div>
        <div class="col-6 col-xl"><article class="card h-100"><div class="card-body"><span class="text-muted small">En attente</span><div class="h3 mb-0 mt-2">{{ $stats['pending_appointments'] }}</div></div></article></div>
        <div class="col-6 col-xl"><article class="card h-100"><div class="card-body"><span class="text-muted small">Aujourd’hui</span><div class="h3 mb-0 mt-2">{{ $stats['today_appointments'] }}</div></div></article></div>
        <div class="col-6 col-xl"><article class="card h-100"><div class="card-body"><span class="text-muted small">Services</span><div class="h3 mb-0 mt-2">{{ $stats['total_services'] }}</div></div></article></div>
    </div>

    <section class="card">
        <div class="card-header py-3"><h2 class="h5 mb-0">Rendez-vous récents</h2></div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Client</th><th>Service</th><th>Date</th><th>Heure</th><th>Statut</th></tr></thead>
                <tbody>
                    @forelse($recent_appointments as $appointment)
                        <tr><td>{{ $appointment->user->name ?? $appointment->client_name ?? '—' }}</td><td>{{ $appointment->service->name ?? '—' }}</td><td>{{ $appointment->date }}</td><td>{{ $appointment->time }}</td><td><span class="status-pill">{{ ucfirst($appointment->status) }}</span></td></tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Aucun rendez-vous à afficher.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</section>
@endsection
