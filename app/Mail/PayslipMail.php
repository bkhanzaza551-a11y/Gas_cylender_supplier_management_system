<?php

namespace App\Mail;

use App\Models\PayrollRecord;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;

class PayslipMail extends Mailable
{
    use Queueable, SerializesModels;

    public $payroll;
    public $customMessage;
    public $subject;
    public $pdf;

    /**
     * Create a new message instance.
     */
    public function __construct(PayrollRecord $payroll, $subject, $customMessage = null)
    {
        $this->payroll = $payroll;
        $this->subject = $subject;
        $this->customMessage = $customMessage;
        
        // PDF generate karo
        $this->pdf = PDF::loadView('admin.payroll.pdf-payslip', ['payroll' => $payroll]);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'admin.payroll.email-payslip',
            with: [
                'payroll' => $this->payroll,
                'customMessage' => $this->customMessage,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        $fileName = 'payslip-' . $this->payroll->employee->full_name . '-' . $this->payroll->pay_period . '.pdf';
        
        return [
            Attachment::fromData(fn () => $this->pdf->output(), $fileName)
                ->withMime('application/pdf'),
        ];
    }
}