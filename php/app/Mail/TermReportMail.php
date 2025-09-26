<?php

namespace App\Mail;

use App\Models\TermReport;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TermReportMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(
        public TermReport $report
    ) {}

    public function envelope()
    {
        return new Envelope(
            subject: 'End of term report',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.term-report',
            with: [
                'link' => $this->report->link(),
                'period' => $this->report->period,
            ],
        );
    }
}
