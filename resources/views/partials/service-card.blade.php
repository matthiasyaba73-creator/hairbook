@php
    $serviceName = strtolower((string) $service->name);
    $serviceImage = 'images/services/image 1.jpg';
    if (str_contains($serviceName, 'homme')) $serviceImage = 'images/services/coupe-homme.jpg';
    elseif (str_contains($serviceName, 'femme')) $serviceImage = 'images/services/coupe-femme.jpg';
    elseif (str_contains($serviceName, 'coloration')) $serviceImage = 'images/services/coloration.jpg';
    elseif (str_contains($serviceName, 'brushing')) $serviceImage = 'images/services/brushing.jpg';
    elseif (str_contains($serviceName, 'barbe')) $serviceImage = 'images/services/barbe.jpg';
@endphp
<article class="service-card">
    <img class="service-image" src="{{ asset($serviceImage) }}" alt="Prestation {{ $service->name }}" loading="lazy">
    <div class="service-card-body">
        <div class="service-title-row">
            <h3>{{ $service->name }}</h3>
            <span class="service-price">{{ $service->formatted_price }}</span>
        </div>
        <p class="service-description">{{ $service->description ?: 'Une prestation réalisée avec attention par notre équipe.' }}</p>
        <div class="service-meta"><i class="bi bi-clock" aria-hidden="true"></i><span>{{ $service->duration }} min</span></div>
        <a class="hb-btn" href="{{ route('booking.step1', ['service_id' => $service->id]) }}">Choisir cette prestation <span aria-hidden="true">→</span></a>
    </div>
</article>
