<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class QRCodeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function show(Appointment $appointment)
    {
        // Vérifier que le rendez-vous appartient au client connecté
        if ($appointment->user_id !== auth()->id()) {
            abort(403);
        }

        // Vérifier que le rendez-vous est accepté
        if ($appointment->status !== 'accepted') {
            return redirect()->route('appointments.index')
                ->with('error', 'QR Code disponible uniquement pour les rendez-vous acceptés.');
        }

        return view('client.qrcode', compact('appointment'));
    }

    public function download(Appointment $appointment)
    {
        if ($appointment->user_id !== auth()->id()) {
            abort(403);
        }

        if ($appointment->status !== 'accepted') {
            return redirect()->route('appointments.index')
                ->with('error', 'QR Code non disponible.');
        }

        $qrCode = $appointment->generateQrCode();
        
        return response($qrCode)
            ->header('Content-Type', 'image/svg+xml')
            ->header('Content-Disposition', 'attachment; filename="qrcode-rdv-'.$appointment->id.'.svg"');
    }

    public function verify($hash)
    {
        $appointment = Appointment::where('qr_code_hash', $hash)->firstOrFail();

        // Vérifier si le QR Code est valide
        if (!$appointment->isValidQrCode()) {
            return view('qr.invalid');
        }

        return view('qr.verify', compact('appointment'));
    }

    public function confirm(Request $request, Appointment $appointment)
    {
        // Vérifier que l'utilisateur est admin
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        if (!$appointment->isValidQrCode()) {
            return response()->json(['error' => 'QR Code invalide'], 400);
        }

        $appointment->update([
            'status' => 'completed',
            'scanned_at' => now()
        ]);

        return response()->json(['success' => 'Présence confirmée']);
    }
}