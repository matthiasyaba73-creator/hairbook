<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminders:send';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envoie un rappel par email 2h avant le rendez-vous';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Récupérer les rendez-vous confirmés du jour, dans les 2h à venir
        $appointments = Appointment::where('status', 'confirmed')
            ->whereDate('date', now()->toDateString())
            ->where('time', '>=', now()->addHours(2)->format('H:i'))
            ->where('time', '<=', now()->addHours(2)->addMinutes(30)->format('H:i'))
            ->whereNull('reminder_sent_at')
            ->get();

        $count = 0;

        foreach ($appointments as $appointment) {
            try {
                // Envoyer l'email de rappel
                Mail::send('emails.reminder', ['appointment' => $appointment], function ($m) use ($appointment) {
                    $m->to($appointment->client_email)
                      ->subject('Rappel : votre rendez-vous dans 2h - HairBook');
                });

                // Marquer le rappel comme envoyé
                $appointment->update(['reminder_sent_at' => now()]);
                $count++;

                $this->info("Rappel envoyé pour le rendez-vous #{$appointment->id} ({$appointment->client_name})");

            } catch (\Exception $e) {
                $this->error("Erreur pour le rendez-vous #{$appointment->id} : " . $e->getMessage());
            }
        }

        $this->info("Total des rappels envoyés : {$count}");
    }
}