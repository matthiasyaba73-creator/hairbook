<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration HairBook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-4">
        <h1 class="mb-4">Administration HairBook</h1>
        
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
        <div class="row">
            <!-- Demandes en attente -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-warning">
                        <h4>📋 Demandes en attente</h4>
                    </div>
                    <div class="card-body">
                        @forelse($pendingAppointments as $appointment)
                        <div class="border-bottom mb-3 pb-3">
                            <p><strong>{{ $appointment->client_name }}</strong></p>
                            <p>Email : {{ $appointment->client_email }}</p>
                            <p>Service : {{ $appointment->service->name }}</p>
                            <p>Date : {{ $appointment->date }} à {{ $appointment->time }}</p>
                            <div class="btn-group">
                                <a href="{{ route('admin.confirm', $appointment->id) }}" class="btn btn-success btn-sm">Confirmer</a>
                                <a href="{{ route('admin.cancel', $appointment->id) }}" class="btn btn-danger btn-sm">Annuler</a>
                            </div>
                        </div>
                        @empty
                            <p>Aucune demande en attente</p>
                        @endforelse
                    </div>
                </div>
            </div>
            
            <!-- Rendez-vous confirmés -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h4>✅ Rendez-vous confirmés</h4>
                    </div>
                    <div class="card-body">
                        @forelse($confirmedAppointments as $appointment)
                        <div class="border-bottom mb-3 pb-3">
                            <p><strong>{{ $appointment->client_name }}</strong> - {{ $appointment->date }} à {{ $appointment->time }}</p>
                        </div>
                        @empty
                            <p>Aucun rendez-vous confirmé</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>