<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $appointments = Auth::user()->appointments()
            ->with('service')
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->paginate(10);

        return view('client.appointments', compact('appointments'));
    }

    public function create(Request $request)
    {
        $services = Service::where('is_active', true)->get();
        $selectedService = $request->service_id ? Service::find($request->service_id) : null;

        return view('client.booking', compact('services', 'selectedService'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|date_format:H:i',
        ]);

        // Vérifier si le créneau est disponible
        $existing = Appointment::where('date', $validated['date'])
            ->where('time', $validated['time'])
            ->whereIn('status', ['pending', 'accepted'])
            ->exists();

        if ($existing) {
            return back()->with('error', 'Ce créneau n\'est plus disponible.');
        }

        $appointment = Appointment::create([
            'user_id' => Auth::id(),
            'service_id' => $validated['service_id'],
            'date' => $validated['date'],
            'time' => $validated['time'],
            'status' => 'pending',
        ]);

        return redirect()->route('appointments.index')
            ->with('success', 'Votre rendez-vous a été enregistré. En attente de confirmation.');
    }

    public function cancel(Appointment $appointment)
    {
        if ($appointment->user_id !== Auth::id()) {
            abort(403);
        }

        if ($appointment->status === 'pending') {
            $appointment->update(['status' => 'cancelled']);
            return back()->with('success', 'Rendez-vous annulé.');
        }

        return back()->with('error', 'Impossible d\'annuler ce rendez-vous.');
    }
}