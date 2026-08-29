@extends('layouts.app')

@section('title', 'Vérification QR Code')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Vérification du QR Code</h4>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <i class="bi bi-check-circle-fill" style="font-size: 4rem; color: #28a745;"></i>
                        <h3 class="mt-3">QR Code valide</h3>
                    </div>

                    <div class="alert alert-info text-start">
                        <p><strong>Client :</strong> {{ $appointment->user->name }}</p>
                        <p><strong>Service :</strong> {{ $appointment->service->name }}</p>
                        <p><strong>Date :</strong> {{ $appointment->date->format('d/m/Y') }} à {{ $appointment->time }}</p>
                    </div>

                    <form action="{{ route('qr.confirm', $appointment) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success btn-lg w-100" onclick="return confirm('Confirmer la présence du client ?')">
                            <i class="bi bi-check2-circle"></i> Confirmer la présence
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection