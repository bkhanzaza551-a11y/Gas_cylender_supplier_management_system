<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Invoice;

class InvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public $invoice;
    public $pdf;

    public function __construct(Invoice $invoice, $pdf)
    {
        $this->invoice = $invoice;
        $this->pdf = $pdf;
    }

    public function build()
    {
        return $this->view('emails.invoice')
            ->subject('Invoice #' . $this->invoice->invoice_number)
            ->attachData($this->pdf->output(), 'invoice-' . $this->invoice->invoice_number . '.pdf')
            ->with([
                'invoice' => $this->invoice,
                'clientName' => $this->invoice->client->client_name,
            ]);
    }
}