@extends('layouts.app')

@section('title', 'Réserver un rendez-vous')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Nouvelle réservation</h4>
                </div>
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('booking.send') }}" method="POST" id="bookingForm">
                        @csrf
                        
                        <!-- Service -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">1. Choisissez votre coiffure</label>
                            @foreach($services as $service)
                            <div class="form-check mb-2 service-option" data-price="{{ $service->price }}" data-duration="{{ $service->duration }}">
                               <input class="form-check-input" type="radio" name="service_id" id="service_{{ $service->id }}" value="{{ $service->id }}" {{ $loop->first ? 'checked' : '' }} required>
                                <label class="form-check-label d-flex justify-content-between w-100" for="service_{{ $service->id }}">
                                    <span>
                                        <strong>{{ $service->name }}</strong>
                                        <br><small class="text-muted">{{ $service->duration }} minutes</small>
                                    </span>
                                    <span class="fw-bold text-primary">{{ number_format($service->price, 2) }} DT</span>
                                </label>
                            </div>
                            @endforeach
                        </div>
                        
                        <!-- Date et Heure -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">2. Choisissez la date</label>
                                <input type="date" name="date" class="form-control" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">3. Choisissez l'heure</label>
                                <select name="time" class="form-select" required>
                                    <option value="">Sélectionnez une heure</option>
                                    <option value="09:00">09:00</option>
                                    <option value="10:00">10:00</option>
                                    <option value="11:00">11:00</option>
                                    <option value="12:00">12:00</option>
                                    <option value="14:00">14:00</option>
                                    <option value="15:00">15:00</option>
                                    <option value="16:00">16:00</option>
                                    <option value="17:00">17:00</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Coordonnées -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">4. Vos coordonnées</label>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Votre nom complet" required>
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6 mb-2">
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Votre email" required>
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-12">
                                    <input type="tel" name="phone" class="form-control" placeholder="Votre téléphone (optionnel)">
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 py-2">
                            <i class="bi bi-envelope"></i> Prendre rendez-vous
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-5">
            <div class="card bg-light">
                <div class="card-body">
                    <h5 class="card-title">Comment ça fonctionne ?</h5>
                    <ol class="mt-3">
                        <li>Remplissez le formulaire</li>
                        <li>L'admin reçoit votre demande par email</li>
                        <li>L'admin vous contacte pour confirmer</li>
                        <li>Vous recevez votre QR Code</li>
                        <li>Présentez le QR Code le jour J</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection