@extends('layouts.app')

@section('title', 'Réserver un rendez-vous — HairBook')

@section('content')
<section class="page-hero hb-container">
    <span class="hb-eyebrow">Réservation en ligne</span>
    <h1 class="hb-title">Votre prochain rendez-vous.</h1>
    <p class="hb-lead">Choisissez une prestation et indiquez vos disponibilités. Le salon vous recontactera pour confirmer votre demande.</p>
</section>

<section class="hb-container pb-5">
    @if(session('error'))<div class="alert alert-danger mb-4">{{ session('error') }}</div>@endif
    @if($errors->any())
        <div class="alert alert-danger mb-4" role="alert">
            <strong>Vérifiez les informations du formulaire :</strong>
            <ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="booking-layout">
        <section class="booking-card" aria-labelledby="booking-form-title">
            <div class="booking-card-head"><span class="hb-eyebrow">Étape unique</span><h2 id="booking-form-title" class="h3 mb-0 mt-2">Détails de votre demande</h2></div>
            <div class="booking-card-body">
                <form action="{{ route('booking.send') }}" method="POST" id="bookingForm">
                    @csrf

                    <fieldset class="mb-4">
                        <legend class="form-label mb-2">1. Choisissez votre prestation</legend>
                        @forelse($services as $service)
                            <label class="service-option d-flex justify-content-between align-items-center gap-3" for="service_{{ $service->id }}">
                                <span class="form-check d-flex align-items-start gap-2 mb-0">
                                    <input class="form-check-input mt-1" type="radio" name="service_id" id="service_{{ $service->id }}" value="{{ $service->id }}" {{ (string) old('service_id', request('service_id')) === (string) $service->id ? 'checked' : ($loop->first && !old('service_id') && !request('service_id') ? 'checked' : '') }} required>
                                    <span><strong>{{ $service->name }}</strong><small class="d-block text-muted">{{ $service->duration }} minutes</small></span>
                                </span>
                                <strong class="text-nowrap">{{ $service->formatted_price }}</strong>
                            </label>
                        @empty
                            <p class="text-muted">Aucune prestation n’est actuellement disponible. Contactez le salon pour plus d’informations.</p>
                        @endforelse
                    </fieldset>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6"><label for="date" class="form-label">2. Date souhaitée</label><input type="date" name="date" id="date" value="{{ old('date') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="form-control @error('date') is-invalid @enderror" required>@error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label for="time" class="form-label">3. Heure souhaitée</label><select name="time" id="time" class="form-select @error('time') is-invalid @enderror" required><option value="">Sélectionnez une heure</option>@foreach(['09:00','10:00','11:00','12:00','14:00','15:00','16:00','17:00'] as $time)<option value="{{ $time }}" {{ old('time') === $time ? 'selected' : '' }}>{{ $time }}</option>@endforeach</select>@error('time')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    </div>

                    <fieldset class="mb-4">
                        <legend class="form-label mb-2">4. Vos coordonnées</legend>
                        <div class="row g-3">
                            <div class="col-md-6"><label for="name" class="visually-hidden">Nom complet</label><input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Votre nom complet" autocomplete="name" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            <div class="col-md-6"><label for="email" class="visually-hidden">Adresse e-mail</label><input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Votre adresse e-mail" autocomplete="email" required>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            <div class="col-12"><label for="phone" class="visually-hidden">Téléphone, facultatif</label><input type="tel" name="phone" id="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="Téléphone (facultatif)" autocomplete="tel">@error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        </div>
                    </fieldset>

                    <button type="submit" class="hb-btn booking-submit" {{ $services->isEmpty() ? 'disabled' : '' }}><i class="bi bi-calendar2-check" aria-hidden="true"></i> Envoyer ma demande</button>
                    <p class="text-muted small text-center mt-3 mb-0">Votre demande reste en attente jusqu’à sa confirmation par le salon.</p>
                </form>
            </div>
        </section>

        <aside class="booking-card booking-aside" aria-label="Étapes de réservation">
            <span class="hb-eyebrow">Après l’envoi</span>
            <h3 class="mt-2">Comment ça se passe ?</h3>
            <ol class="list-unstyled mt-3 mb-0">
                <li><strong>01</strong> Le salon reçoit votre demande.</li>
                <li><strong>02</strong> L’équipe vous contacte pour confirmer le créneau.</li>
                <li><strong>03</strong> Après validation, vous recevez les détails et votre QR code.</li>
            </ol>
            <div class="alert alert-light border mt-3 mb-0 small"><i class="bi bi-info-circle me-1" aria-hidden="true"></i> Le prix et la durée sont visibles à côté de chaque prestation.</div>
        </aside>
    </div>
</section>
@endsection
