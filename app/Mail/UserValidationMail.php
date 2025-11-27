<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserValidationMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public int $dailyViewsQuota;
    public array $platformViewsQuota;
    public int $estimatedEarning;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, int $dailyViewsQuota, array $platformViewsQuota, int $estimatedEarning)
    {
        $this->user = $user;
        $this->dailyViewsQuota = $dailyViewsQuota;
        $this->platformViewsQuota = $platformViewsQuota;
        $this->estimatedEarning = $estimatedEarning;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🎉 Votre compte POPSPACE est validé',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.users.validation',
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
