@extends('layouts.app')

@section('title', 'Demande envoyée - HairBook')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg text-center">
                <div class="card-body py-5">
                    <!-- Icône -->
                    <div class="mb-4">
                        <i class="bi bi-envelope-check" style="font-size: 5rem; color: #D4A85A;"></i>
                    </div>

                    <h1 class="font-playfair display-5 fw-bold mb-3" style="color: #0B1020;">
                        Demande envoyée avec succès ! ✅
                    </h1>

                    <p class="font-poppins text-muted fs-5 mb-4">
                        Merci pour votre confiance, <strong>{{ session('client_name') ?? 'cher client' }}</strong>.
                    </p>

                    <div class="alert alert-warning border-0 bg-light p-4 rounded-4" style="border-left: 5px solid #D4A85A !important;">
                        <p class="mb-0 font-poppins">
                            <i class="bi bi-clock-history me-2" style="color: #D4A85A;"></i>
                            Vous recevrez un <strong>email de confirmation</strong> dans les <strong>prochaines minutes</strong>.
                            <br>
                            <small class="text-muted">Veuillez vérifier vos spams si vous ne trouvez pas notre message.</small>
                        </p>
                    </div>

                    <div class="row mt-4 g-3">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <span class="font-poppins fw-medium">Rendez-vous en attente de validation</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3">
                                <i class="bi bi-qr-code text-primary"></i>
                                <span class="font-poppins fw-medium">QR Code envoyé après confirmation</span>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <p class="font-poppins text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Vous serez notifié par email dès que votre rendez-vous sera confirmé.
                    </p>

                    <a href="{{ url('/') }}" class="btn btn-gold mt-3 px-5 py-3 rounded-pill font-poppins fw-semibold" style="background: #D4A85A; color: #0B1020; border: none;">
                        <i class="bi bi-arrow-left me-2"></i>
                        Retour à l'accueil
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-gold:hover {
        background: #C99743 !important;
        transform: translateY(-2px);
        transition: all 0.3s;
    }
    .font-playfair { font-family: 'Playfair Display', serif; }
    .font-poppins { font-family: 'Poppins', sans-serif; }
</style>
@endsection