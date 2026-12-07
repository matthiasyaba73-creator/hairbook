@extends('layouts.app')

@section('title', 'Administration — HairBook')

@section('content')
<section class="container-fluid px-3 px-lg-4 py-4">
    <div class="admin-page-title">
        <div><span class="hb-eyebrow">Espace sécurisé</span><h1 class="h2 mb-0 mt-2">Tableau de bord</h1><p class="text-muted mb-0 mt-1">Connecté en tant que {{ Session::get('admin_name') }}</p></div>
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-secondary"><i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i> Déconnexion</button>
        </form>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <div class="row g-4">
        <div class="col-xl-6">
            <section class="card h-100">
                <div class="card-header py-3"><h2 class="h5 mb-0"><i class="bi bi-hourglass-split me-2" aria-hidden="true"></i>Demandes en attente</h2></div>
                <div class="card-body">
                    @forelse($pending as $appointment)
                        <article class="border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start gap-3"><strong>{{ $appointment->client_name }}</strong><span class="status-pill">En attente</span></div>
                            <p class="text-muted small mb-1 mt-2"><i class="bi bi-envelope me-1" aria-hidden="true"></i>{{ $appointment->client_email }}</p>
                            <p class="text-muted small mb-1"><i class="bi bi-scissors me-1" aria-hidden="true"></i>{{ $appointment->service->name }}</p>
                            <p class="text-muted small mb-3"><i class="bi bi-calendar3 me-1" aria-hidden="true"></i>{{ $appointment->date }} à {{ $appointment->time }}</p>
                            <div class="d-flex flex-wrap gap-2">
                                <form action="{{ route('admin.confirm', $appointment->id) }}" method="POST">@csrf<button type="submit" class="btn btn-success btn-sm"><i class="bi bi-check-lg me-1" aria-hidden="true"></i>Confirmer</button></form>
                                <form action="{{ route('admin.cancel', $appointment->id) }}" method="POST">@csrf<button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Annuler ce rendez-vous ?')"><i class="bi bi-x-lg me-1" aria-hidden="true"></i>Refuser</button></form>
                            </div>
                        </article>
                    @empty
                        <div class="text-center py-4"><span class="trust-icon mx-auto mb-3"><i class="bi bi-calendar2-check" aria-hidden="true"></i></span><p class="text-muted mb-0">Aucune demande en attente.</p></div>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="col-xl-6">
            <section class="card h-100">
                <div class="card-header py-3"><h2 class="h5 mb-0"><i class="bi bi-calendar-x me-2" aria-hidden="true"></i>Demandes annulées</h2></div>
                <div class="card-body">
                    @forelse($cancelled as $appointment)
                        <article class="border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start gap-3"><strong>{{ $appointment->client_name }}</strong><span class="status-pill">Annulé</span></div>
                            <p class="text-muted small mb-1 mt-2"><i class="bi bi-scissors me-1" aria-hidden="true"></i>{{ $appointment->service->name }}</p>
                            <p class="text-muted small mb-2"><i class="bi bi-calendar3 me-1" aria-hidden="true"></i>{{ $appointment->date }} à {{ $appointment->time }}</p>
                        </article>
                    @empty
                        <div class="text-center py-4"><span class="trust-icon mx-auto mb-3"><i class="bi bi-calendar2" aria-hidden="true"></i></span><p class="text-muted mb-0">Aucune demande annulée.</p></div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</section>
@endsection
