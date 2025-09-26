<?php

namespace App\Mail;

use App\Models\SafeguardingDisclosure;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SafeguardingDisclosureMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(
        public SafeguardingDisclosure $disclosure
    ) {}

    public function envelope()
    {
        return new Envelope(
            subject: 'New safeguarding disclosure',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.safeguarding-disclosure',
            with: [
                'link' => $this->disclosure->link(),
            ],
        );
    }
}
