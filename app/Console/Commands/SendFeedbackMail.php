<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Event;
use Illuminate\Support\Facades\Mail;
use App\Mail\FeedbackRequestMail; // Ton Mailable
use Carbon\Carbon;
use Illuminate\Support\Facades\URL;

class SendFeedbackMail extends Command
{
    protected $signature = 'app:send-feedback-mail';

    protected $description = 'Envoie un mail de feedback aux participants des événements terminés';

    public function handle()
    {
        $events = Event::whereDate('event_date', '<', now())
            ->whereNull('feedback_sent_at')
            ->with('registrations.guests')
            ->get();


        if ($events->isEmpty()) {
            $this->info('Aucun nouvel événement terminé');
            return;
        }

        foreach ($events as $event) {
            $this->info("Traitement de l'événement : {$event->title}");

            foreach ($event->registrations as $registration) {
                foreach ($registration->guests as $guest) {
                    $url = URL::signedRoute('avis.register', [
                        'guest' => $guest->guest_id,
                        'event' => $event->event_id
                    ]);

                    Mail::to($guest->email)->send(new FeedbackRequestMail($guest, $event, $url));

                    $this->line("Mail envoyé à : {$guest->email}");
                }
            }
        }

        $this->info('Tous les mails de feedback ont été envoyés.');
    }
}
