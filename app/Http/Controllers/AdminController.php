<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
    public function index()
    {
        $pending = Appointment::where('status', 'pending')->with('service')->get();
        $confirmed = Appointment::where('status', 'confirmed')->with('service')->get();
        $cancelled = Appointment::where('status', 'cancelled')->with('service')->get();

        return view('admin.index', compact('pending', 'confirmed', 'cancelled'));
    }

    public function confirm($id)
    {
        $appointment = Appointment::findOrFail($id);

        // Générer le QR Code
        $qrCode = QrCode::size(200)->generate(route('qr.verify', $appointment->id));

        $appointment->update([
            'status' => 'confirmed',
            'qr_code' => $qrCode,
        ]);

        // Envoyer l'email de confirmation avec QR Code
        Mail::send('emails.confirmation', ['appointment' => $appointment, 'qrCode' => $qrCode], function ($m) use ($appointment) {
            $m->to($appointment->client_email)->subject('Votre rendez-vous est confirmé');
        });

        return redirect()->route('admin.index')->with('success', 'Rendez-vous confirmé et QR Code envoyé.');
    }

    public function cancel($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->update(['status' => 'cancelled']);

        Mail::send('emails.cancellation', ['appointment' => $appointment], function ($m) use ($appointment) {
            $m->to($appointment->client_email)->subject('Votre rendez-vous a été annulé');
        });

        return redirect()->route('admin.index')->with('success', 'Rendez-vous annulé.');
    }
}