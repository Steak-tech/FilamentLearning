<?php

namespace App\Mail;

use App\Models\Event;
use App\Models\Guest;
use Illuminate\Mail\Mailable;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class FeedbackRequestMail extends Mailable {

    use Queueable, SerializesModels;

    public function __construct(
        public Guest $guest,
        public Event $event,
        public string $url,
    )
    {
    }

    public function build(): FeedbackRequestMail
    {
        $event = $this->event;

        return $this
            ->subject("Retour sur l'événement {$event->title}")
            ->view('emails.event-feedback-request');
    }
}
