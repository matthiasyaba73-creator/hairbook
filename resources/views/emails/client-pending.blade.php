<!DOCTYPE html>
<html>
<head><title>Votre demande de rendez-vous</title></head>
<body>
    <h2>Bonjour {{ $appointment->client_name }},</h2>
    <p>Nous avons bien reçu votre demande de rendez-vous.</p>
    <p><strong>Service :</strong> {{ $appointment->service->name }}</p>
    <p><strong>Date :</strong> {{ \Carbon\Carbon::parse($appointment->date)->format('d/m/Y') }}</p>
    <p><strong>Heure :</strong> {{ $appointment->time }}</p>
    <p>Vous recevrez un email de confirmation dès que l'administrateur aura validé votre rendez-vous.</p>
    <hr>
    <p>Merci de votre confiance.</p>
</body>
</html>