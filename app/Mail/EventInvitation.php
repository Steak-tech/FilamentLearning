<?php


namespace App\Mail;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EventInvitation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Event $event
    )
    {
    }

    public function build(): EventInvitation
    {
        return $this
            ->subject("Invitation à l'événement {$this->event->title}")
            ->view('emails.event-invitation');
    }
}
