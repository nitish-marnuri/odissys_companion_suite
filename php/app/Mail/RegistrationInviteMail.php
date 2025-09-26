<?php

namespace App\Mail;

use App\Models\RegistrationInvite;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RegistrationInviteMail extends Mailable
{
    use Queueable, SerializesModels;

    public RegistrationInvite $invite;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(RegistrationInvite $invite)
    {
        $this->invite = $invite;
    }

    public function envelope()
    {
        return new Envelope(
            subject: 'ODISSYS',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.registration-invite',
            with: [
                'link' => $this->invite->link(),
                'name' => $this->invite->forename,
            ],
        );
    }
}
