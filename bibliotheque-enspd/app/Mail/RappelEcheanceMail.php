<?php

namespace App\Mail;

use App\Models\Emprunt;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RappelEcheanceMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Emprunt $emprunt) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Rappel : retour de document avant le '.$this->emprunt->date_echeance->format('d/m/Y'),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.rappel-echeance');
    }
}
