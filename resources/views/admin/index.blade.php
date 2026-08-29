@extends('layouts.app')

@section('title', 'Administration - HairBook')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="font-playfair">📋 Administration</h1>
      <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
    @csrf
    <button type="submit" class="btn btn-danger">
        <i class="bi bi-box-arrow-right"></i> Déconnexion
    </button>
</form>
        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <!-- Demandes en attente -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Demandes en attente</h5>
                </div>
                <div class="card-body">
                    @forelse($pending as $appointment)
                    <div class="border-bottom pb-3 mb-3">
                        <p class="mb-0"><strong>{{ $appointment->client_name }}</strong></p>
                        <p class="text-muted small mb-0">📧 {{ $appointment->client_email }}</p>
                        <p class="text-muted small mb-0">✂️ {{ $appointment->service->name }}</p>
                        <p class="text-muted small mb-2">📅 {{ $appointment->date }} à {{ $appointment->time }}</p>
                        <div class="btn-group">
                            <form action="{{ route('admin.confirm', $appointment->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="bi bi-check-circle"></i> Confirmer
                                </button>
                            </form>
                            <form action="{{ route('admin.cancel', $appointment->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Annuler ce rendez-vous ?')">
                                    <i class="bi bi-x-circle"></i> Annuler
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted">Aucune demande en attente</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Rendez-vous confirmés -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-check-circle-fill"></i> Rendez-vous confirmés</h5>
                </div>
                <div class="card-body">
                    @forelse($confirmed as $appointment)
                    <div class="border-bottom pb-3 mb-3">
                        <p class="mb-0"><strong>{{ $appointment->client_name }}</strong></p>
                        <p class="text-muted small mb-0">📧 {{ $appointment->client_email }}</p>
                        <p class="text-muted small mb-0">✂️ {{ $appointment->service->name }}</p>
                        <p class="text-muted small mb-2">📅 {{ $appointment->date }} à {{ $appointment->time }}</p>
                        <span class="badge bg-success">✅ Confirmé</span>
                        <a href="{{ route('qr.verify', $appointment->id) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-qr-code"></i> QR Code
                        </a>
                    </div>
                    @empty
                    <p class="text-muted">Aucun rendez-vous confirmé</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Dans admin/index.blade.php -->
<div class="mb-4">
    <h1 class="font-playfair">📋 Administration</h1>
    <p class="text-muted">Connecté en tant que <strong>{{ Session::get('admin_name') }}</strong></p>
</div>

<style>
    .font-playfair { font-family: 'Playfair Display', serif; }
</style>
@endsection