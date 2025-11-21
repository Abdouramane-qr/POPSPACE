<?php

namespace App\Mail;

use App\Models\User;
use App\Models\InvitationCode;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ParrainWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $parrain;
    public InvitationCode $invitationCode;
    public ?string $temporaryPassword;

    /**
     * Create a new message instance.
     */
    public function __construct(User $parrain, InvitationCode $invitationCode, ?string $temporaryPassword = null)
    {
        $this->parrain = $parrain;
        $this->invitationCode = $invitationCode;
        $this->temporaryPassword = $temporaryPassword;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🎉 Bienvenue chez POPSPACE - Votre code parrain',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.parrain.welcome',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
