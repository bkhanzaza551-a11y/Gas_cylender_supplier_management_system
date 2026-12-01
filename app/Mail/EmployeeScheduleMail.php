<?php

namespace App\Mail;

use App\Models\EmployeeSchedule;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EmployeeScheduleMail extends Mailable
{
    use Queueable, SerializesModels;

    public $schedule;
    public $employee;
    public $requirement;
    public $client;

    /**
     * Create a new message instance.
     */
    public function __construct(EmployeeSchedule $schedule)
    {
        $this->schedule = $schedule;
        $this->employee = $schedule->employee;
        $this->requirement = $schedule->dailyRequirement;
        $this->client = $schedule->client;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Work Schedule Assignment - ' . now()->format('d M Y'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.employee-schedule',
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