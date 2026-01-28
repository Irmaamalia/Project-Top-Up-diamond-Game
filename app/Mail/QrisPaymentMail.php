<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QrisPaymentMail extends Mailable
{
    use Queueable, SerializesModels;
    public $order;
    public $qrisCodeUrl;

    public function __construct($order, $qrisCodeUrl)
    {
        $this->order = $order;
        $this->qrisCodeUrl = $qrisCodeUrl;
    }

    public function build()
    {
        return $this->subject('Kode QRIS Pembayaran Anda')
                    ->markdown('emails.qris_payment')
                    ->with([
                        'order' => $this->order,
                        'qrisCodeUrl' => $this->qrisCodeUrl,
                    ]);
    }

    /**
     * Create a new message instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Qris Payment Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.qris_payment',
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
