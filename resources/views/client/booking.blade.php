@extends('layouts.app')

@section('title', 'Réserver un rendez-vous')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-5 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">1. Choisissez un service</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @foreach($services as $service)
                        <a href="{{ route('booking.create', ['service_id' => $service->id]) }}" 
                           class="list-group-item list-group-item-action {{ $selectedService && $selectedService->id == $service->id ? 'active' : '' }}">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $service->name }}</strong>
                                    <br>
                                    <small>{{ $service->duration }} min</small>
                                </div>
                                <span class="fw-bold">{{ number_format($service->price, 2) }} DT</span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            @if($selectedService)
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">2. Choisissez la date et l'heure</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('appointments.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="service_id" value="{{ $selectedService->id }}">

                        <div class="mb-3">
                            <label for="date" class="form-label">Date</label>
                            <input type="date" class="form-control @error('date') is-invalid @enderror" 
                                   id="date" name="date" min="{{ date('Y-m-d') }}" required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="time" class="form-label">Heure</label>
                            <select class="form-select @error('time') is-invalid @enderror" 
                                    id="time" name="time" required>
                                <option value="">Sélectionnez une heure</option>
                                <option value="09:00">09:00</option>
                                <option value="10:00">10:00</option>
                                <option value="11:00">11:00</option>
                                <option value="14:00">14:00</option>
                                <option value="15:00">15:00</option>
                                <option value="16:00">16:00</option>
                                <option value="17:00">17:00</option>
                            </select>
                            @error('time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info">
                            <strong>Récapitulatif</strong><br>
                            Service : {{ $selectedService->name }}<br>
                            Durée : {{ $selectedService->duration }} minutes<br>
                            Prix : {{ number_format($selectedService->price, 2) }} DT
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Confirmer la réservation</button>
                    </form>
                </div>
            </div>
            @else
            <div class="card">
                <div class="card-body text-center text-muted">
                    <i class="bi bi-calendar-plus display-1"></i>
                    <p class="mt-3">Sélectionnez d'abord un service</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection