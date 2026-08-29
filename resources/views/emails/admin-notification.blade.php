<!DOCTYPE html>
<html>
<head><title>Nouvelle demande de rendez-vous</title></head>
<body>
    <h2>Nouvelle demande de rendez-vous</h2>
    <p><strong>Client :</strong> {{ $appointment->client_name }}</p>
    <p><strong>Email :</strong> {{ $appointment->client_email }}</p>
    <p><strong>Téléphone :</strong> {{ $appointment->client_phone ?? 'Non fourni' }}</p>
    <p><strong>Service :</strong> {{ $appointment->service->name }}</p>
    <p><strong>Date :</strong> {{ \Carbon\Carbon::parse($appointment->date)->format('d/m/Y') }}</p>
    <p><strong>Heure :</strong> {{ $appointment->time }}</p>
    <hr>
    <p>Connectez-vous à l'administration : <a href="{{ url('/admin') }}">Admin HairBook</a></p>
</body>
</html>