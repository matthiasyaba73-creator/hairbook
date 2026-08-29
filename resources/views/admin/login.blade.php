<!-- resources/views/admin/login.blade.php -->
@extends('layouts.app')

@section('title', 'Connexion admin - HairBook')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-[#0B1020] text-white text-center py-3">
                    <i class="bi bi-shield-lock fs-3"></i>
                    <h4 class="mb-0 mt-2 font-playfair">Accès administrateur</h4>
                </div>
                <div class="card-body p-4">
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form method="POST" action="{{ route('admin.verify') }}">
                        @csrf

                        <!-- Nom -->
                        <div class="mb-3">
                            <label class="form-label font-poppins fw-medium">Nom</label>
                            <input type="text" name="last_name" class="form-control form-control-lg" 
                                   placeholder="Votre nom" required>
                        </div>

                        <!-- Postnom -->
                        <div class="mb-3">
                            <label class="form-label font-poppins fw-medium">Postnom</label>
                            <input type="text" name="first_name" class="form-control form-control-lg" 
                                   placeholder="Votre postnom" required>
                        </div>

                        <!-- Mot de passe -->
                        <div class="mb-3">
                            <label class="form-label font-poppins fw-medium">Mot de passe</label>
                            <input type="password" name="password" class="form-control form-control-lg" 
                                   placeholder="Entrez le mot de passe" required>
                        </div>

                        <button type="submit" class="btn btn-gold w-100 py-2 rounded-pill fw-semibold" 
                                style="background: #D4A85A; color: #0B1020; border: none;">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Se connecter
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <small class="text-muted">Contactez l'administrateur si vous avez perdu vos identifiants.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .font-playfair { font-family: 'Playfair Display', serif; }
    .font-poppins { font-family: 'Poppins', sans-serif; }
    .btn-gold:hover {
        background: #C99743 !important;
        transform: translateY(-2px);
        transition: all 0.3s;
    }
</style>
@endsection