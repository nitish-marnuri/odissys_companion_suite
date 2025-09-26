<?php

namespace App\Mail;

use App\Models\PasswordReset;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public PasswordReset $reset;

    public User $user;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(
        PasswordReset $reset,
        User $user,
    ) {
        $this->reset = $reset;
        $this->user = $user;
    }

    public function envelope()
    {
        return new Envelope(
            subject: 'Password reset',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.password-reset',
            with: [
                'link' => $this->reset->link(),
                'name' => $this->user->forename,
            ],
        );
    }
}
