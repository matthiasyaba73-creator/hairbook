<!DOCTYPE html>
<html>
<head>
    <title>Rappel de rendez-vous - HairBook</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { text-align: center; border-bottom: 3px solid #BD936B; padding-bottom: 15px; }
        .header h1 { color: #282329; margin: 0; }
        .badge { display: inline-block; background: #ffc107; color: #282329; padding: 4px 12px; border-radius: 20px; font-size: 12px; margin-top: 8px; }
        .info { background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0; }
        .footer { text-align: center; color: #888; font-size: 12px; margin-top: 20px; border-top: 1px solid #ddd; padding-top: 15px; }
        .btn { display: inline-block; background: #BD936B; color: #282329; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✂️ HairBook</h1>
            <p class="badge">⏰ Rappel de rendez-vous</p>
        </div>

        <h2>Bonjour {{ $appointment->client_name }},</h2>
        <p>Ce message est pour vous rappeler que votre rendez-vous a lieu dans <strong>2 heures</strong>.</p>

        <div class="info">
            <p><strong>📅 Date :</strong> {{ \Carbon\Carbon::parse($appointment->date)->format('d/m/Y') }}</p>
            <p><strong>⏰ Heure :</strong> {{ $appointment->time }}</p>
            <p><strong>✂️ Service :</strong> {{ $appointment->service->name }}</p>
        </div>

        <p style="text-align: center;">
            <a href="{{ route('qr.verify', $appointment->id) }}" class="btn">📱 Voir mon QR Code</a>
        </p>

        <div class="footer">
            <p>HairBook - Salon de coiffure<br>© 2026 - Tous droits réservés</p>
        </div>
    </div>
</body>
</html>