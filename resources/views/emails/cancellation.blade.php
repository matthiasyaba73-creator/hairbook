<!DOCTYPE html>
<html>
<head>
    <title>Annulation de rendez-vous - HairBook</title>
</head>
<body>
    <h1>✂️ HairBook</h1>
    <h2>Bonjour {{ $appointment->client_name }},</h2>
    <p>Votre rendez-vous du <strong>{{ $appointment->date }}</strong> à <strong>{{ $appointment->time }}</strong> a été annulé.</p>
    <p>Pour toute question, veuillez contacter le salon.</p>
</body>
</html>