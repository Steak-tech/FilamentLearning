<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EventAttendanceConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $name,
        public string $guestId
    ) {}

    public function build(): EventAttendanceConfirmation
    {
        return $this
            ->subject('Confirmation de votre présence à l’événement')
            ->view('emails.event-attendance-confirmation');
    }
}
