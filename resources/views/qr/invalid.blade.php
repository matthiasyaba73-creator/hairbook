@extends('layouts.app')

@section('title', 'QR Code invalide')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0">QR Code invalide</h4>
                </div>
                <div class="card-body">
                    <i class="bi bi-x-circle-fill" style="font-size: 4rem; color: #dc3545;"></i>
                    <h3 class="mt-3">Ce QR Code n'est pas valide</h3>
                    
                    <div class="alert alert-warning mt-3">
                        <p>Raisons possibles :</p>
                        <ul class="text-start">
                            <li>Le rendez-vous a déjà été utilisé</li>
                            <li>Le rendez-vous n'est pas accepté</li>
                            <li>La date du rendez-vous est passée</li>
                            <li>QR Code invalide ou corrompu</li>
                        </ul>
                    </div>

                    <a href="{{ url('/') }}" class="btn btn-primary">Retour à l'accueil</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection