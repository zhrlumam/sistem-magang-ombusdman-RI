<?php

namespace App\Mail;

use App\Models\Pendaftaran;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SelectionResultMail extends Mailable
{
    use Queueable, SerializesModels;

    public $pendaftaran;
    public $catatan;

    /**
     * Create a new message instance.
     */
    public function __construct(Pendaftaran $pendaftaran, $catatan = null)
    {
        $this->pendaftaran = $pendaftaran;
        $this->catatan = $catatan;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $status = $this->pendaftaran->status == 'diterima' ? 'Diterima' : 'Ditolak';
        return new Envelope(
            subject: 'Hasil Seleksi Magang Ombudsman RI Jatim - ' . $status,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.seleksi_result',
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
