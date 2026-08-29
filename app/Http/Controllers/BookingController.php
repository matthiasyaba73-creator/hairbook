<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function home()
    {
        $services = Service::where('is_active', true)->get();
        return view('home', compact('services'));
    }

    public function services()
    {
        $services = Service::where('is_active', true)->get();
        return view('services', compact('services'));
    }

    public function step1()
    {
        $services = Service::where('is_active', true)->get();
        return view('booking.step1', compact('services'));
    }

    public function send(Request $request)
{
    $validated = $request->validate([
        'service_id' => 'required|exists:services,id',
        'date'       => 'required|date|after:today',
        'time'       => 'required',
        'name'       => 'required|string|max:255',
        'email'      => 'required|email',
        'phone'      => 'nullable|string|max:20',
    ]);

    $appointment = Appointment::create([
        'client_name'  => $validated['name'],
        'client_email' => $validated['email'],
        'client_phone' => $validated['phone'],
        'service_id'   => $validated['service_id'],
        'date'         => $validated['date'],
        'time'         => $validated['time'],
        'status'       => 'pending',
    ]);

    // Envoi des emails...
    Mail::send('emails.admin-notification', ['appointment' => $appointment], function ($m) {
        $m->to('admin@hairbook.com')->subject('Nouvelle demande de rendez-vous');
    });
    Mail::send('emails.client-pending', ['appointment' => $appointment], function ($m) use ($appointment) {
        $m->to($appointment->client_email)->subject('Votre demande a été reçue');
    });

    // Enregistrer le nom du client pour l'afficher sur la page de confirmation
    session(['client_name' => $validated['name']]);

    return redirect()->route('booking.confirmation')
        ->with('success', 'Votre demande a bien été envoyée ! Vous recevrez un email de confirmation dans les prochaines minutes.');
}

    public function confirmation()
    {
        return view('booking.confirmation');
    }
}