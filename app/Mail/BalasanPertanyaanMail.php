<?php

namespace App\Mail;

use App\Models\Pertanyaan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BalasanPertanyaanMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Pertanyaan $pertanyaan)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Tanggapan Pertanyaan Anda - Pansel BUMD Kota Bogor',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.balasan-pertanyaan',
        );
    }
}

