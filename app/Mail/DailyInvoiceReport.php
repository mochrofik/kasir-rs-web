<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DailyInvoiceReport extends Mailable
{
    use Queueable, SerializesModels;

    public $filePath;
    public $fileName;
    public $invoices;
    public $insurances;

    /**
     * Create a new message instance.
     */
    public function __construct($filePath, $fileName, $invoices, $insurances)
    {
        $this->filePath = $filePath;
        $this->fileName = $fileName;
        $this->invoices = $invoices;
        $this->insurances = $insurances;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Laporan Transaksi Harian - RS Delta Surya (' . now()->format('d/m/Y') . ')',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.daily-report',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [
            Attachment::fromPath($this->filePath)
                ->as($this->fileName)
                ->withMime('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'),
        ];
    }
}
