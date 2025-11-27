<?php

namespace App\Mail;

use App\Models\PopStar;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PopStarWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public PopStar $popStar;

    /**
     * Create a new message instance.
     */
    public function __construct(PopStar $popStar)
    {
        $this->popStar = $popStar;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Bienvenue dans le programme PopStar',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.popstar.welcome',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        $contractPath = resource_path('contracts/Contrat_PopStar.pdf');

        if (file_exists($contractPath)) {
            return [
                Attachment::fromPath($contractPath)
                    ->as('Contrat_PopStar.pdf')
                    ->withMime('application/pdf'),
            ];
        }

        return [];
    }
}
