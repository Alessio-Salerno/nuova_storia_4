<?php

namespace App\Mail;

use App\Models\User; // Importazione necessaria per tipizzare l'utente
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BecomeRevisor extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * L'utente che richiede di diventare revisore.
     * Deve essere public per essere accessibile nella view.
     */
    public $user;

    /**
     * Crea una nuova istanza del messaggio.
     */
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Ottiene la busta del messaggio (soggetto, mittenti, ecc.).
     */
  public function envelope(): Envelope
{
    return new Envelope(
        from: 'noreply@tuosito.com', // <- qui metti l'email del mittente
        subject: "Rendi revisore l'utente " . $this->user->name,
    );
}

    /**
     * Ottiene la definizione del contenuto del messaggio.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.become-revisor', // Template Blade specifico
        );
    }

    /**
     * Ottiene gli allegati per il messaggio.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}