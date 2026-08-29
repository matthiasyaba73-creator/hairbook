<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Service;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AppointmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $query = Appointment::with(['user', 'service']);

        // Filtre par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtre par date
        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        $appointments = $query->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->paginate(15);

        $stats = [
            'total' => Appointment::count(),
            'pending' => Appointment::where('status', 'pending')->count(),
            'today' => Appointment::whereDate('date', today())->count(),
            'completed' => Appointment::where('status', 'completed')->count(),
        ];

        return view('admin.appointments.index', compact('appointments', 'stats'));
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['user', 'service']);
        return view('admin.appointments.show', compact('appointment'));
    }
public function accept(Appointment $appointment)
{
    // Générer le hash QR Code
    $qrHash = hash('sha256', $appointment->id . $appointment->user_id . $appointment->date . now());
    
    $appointment->update([
        'status' => 'accepted',
        'qr_code_hash' => $qrHash
    ]);

    return redirect()->route('admin.appointments.index')
        ->with('success', 'Rendez-vous accepté. QR Code généré.');
}
    public function refuse(Request $request, Appointment $appointment)
    {
        $request->validate([
            'refusal_reason' => 'nullable|string|max:255'
        ]);

        $appointment->update([
            'status' => 'refused',
            'refusal_reason' => $request->refusal_reason
        ]);

        // TODO: Envoyer email au client

        return redirect()->route('admin.appointments.index')
            ->with('success', 'Rendez-vous refusé.');
    }

    public function complete(Appointment $appointment)
    {
        $appointment->update(['status' => 'completed']);
        
        return redirect()->route('admin.appointments.index')
            ->with('success', 'Rendez-vous marqué comme effectué.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        
        return redirect()->route('admin.appointments.index')
            ->with('success', 'Rendez-vous supprimé.');
    }

    private function generateQrCodeHash($appointment)
    {
        return hash('sha256', $appointment->id . $appointment->user_id . $appointment->date . now());
    }
}