<!DOCTYPE html>
<html>
<head>
    <title>Nouvelle demande de rendez-vous</title>
</head>
<body>
    <h2>✨ Nouvelle demande de rendez-vous ✨</h2>
    
    <p><strong>👤 Client :</strong> {{ $booking['name'] }}</p>
    <p><strong>📧 Email :</strong> {{ $booking['email'] }}</p>
    <p><strong>📞 Téléphone :</strong> {{ $booking['phone'] ?? 'Non fourni' }}</p>
    <p><strong>✂️ Service :</strong> {{ $service->name }}</p>
    <p><strong>📅 Date :</strong> {{ \Carbon\Carbon::parse($booking['date'])->format('d/m/Y') }}</p>
    <p><strong>⏰ Heure :</strong> {{ $booking['time'] }}</p>
    <p><strong>💰 Prix :</strong> {{ number_format($service->price, 2) }} DT</p>
    
    <hr>
    <p>Connectez-vous à votre espace admin pour gérer cette demande.</p>
    <a href="{{ url('/admin/dashboard') }}">📊 Accéder au dashboard</a>
</body>
</html>