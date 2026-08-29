<!DOCTYPE html>
<html>
<head>
    <title>Confirmation de rendez-vous - HairBook</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { text-align: center; border-bottom: 3px solid #D4A85A; padding-bottom: 15px; }
        .header h1 { color: #0B1020; margin: 0; }
        .info { background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0; }
        .qr-container { text-align: center; margin: 20px 0; padding: 20px; background: #f8f9fa; border-radius: 8px; }
        .footer { text-align: center; color: #888; font-size: 12px; margin-top: 20px; border-top: 1px solid #ddd; padding-top: 15px; }
        .badge { display: inline-block; background: #28a745; color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✂️ HairBook</h1>
            <p class="badge">✅ Rendez-vous confirmé</p>
        </div>

        <h2>Bonjour {{ $appointment->client_name }},</h2>
        <p>Votre rendez-vous a été <strong>confirmé</strong> avec succès !</p>

        <div class="info">
            <p><strong>📅 Date :</strong> {{ \Carbon\Carbon::parse($appointment->date)->format('d/m/Y') }}</p>
            <p><strong>⏰ Heure :</strong> {{ $appointment->time }}</p>
            <p><strong>✂️ Service :</strong> {{ $appointment->service->name }}</p>
            <p><strong>💰 Prix :</strong> {{ number_format($appointment->service->price, 2) }} DT</p>
        </div>

        <div class="qr-container">
            <p><strong>📱 Présentez ce QR Code à votre arrivée :</strong></p>
            {!! $qrCode !!}
            <p style="font-size: 12px; color: #888; margin-top: 10px;">Ce QR Code est à usage unique.</p>
        </div>

        <p style="text-align: center; font-size: 14px; color: #888;">
            ⏰ Un rappel vous sera envoyé 2h avant le rendez-vous.
        </p>

        <div class="footer">
            <p>HairBook - Salon de coiffure<br>© 2026 - Tous droits réservés</p>
        </div>
    </div>
</body>
</html>