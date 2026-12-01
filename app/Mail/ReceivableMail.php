<?php
// app/Mail/ReceivableMail.php

namespace App\Mail;

use App\Models\Receivable;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReceivableMail extends Mailable
{
    use Queueable, SerializesModels;

    public $receivable;
    public $pdfContent;

    /**
     * Create a new message instance.
     */
    public function __construct(Receivable $receivable, $pdfContent)
    {
        $this->receivable = $receivable;
        $this->pdfContent = $pdfContent;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Receivable Statement #' . $this->receivable->receivable_no,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'admin.receivables.email',
            with: [
                'receivable' => $this->receivable
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [
            Attachment::fromData(fn () => $this->pdfContent, 'receivable-'.$this->receivable->receivable_no.'.pdf')
                ->withMime('application/pdf'),
        ];
    }
}