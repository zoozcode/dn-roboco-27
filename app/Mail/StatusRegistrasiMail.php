<?php

namespace App\Mail;

use App\Models\Registrasi;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class StatusRegistrasiMail extends Mailable
{
    public function __construct(public Registrasi $registrasi) {}

    public function envelope(): Envelope
    {
        $lolos = $this->registrasi->status === 'approved';

        return new Envelope(
            subject: $lolos
                ? 'Selamat! Pendaftaran tim ' . $this->registrasi->nama_tim . ' disetujui - DN Roboco 2027'
                : 'Hasil verifikasi pendaftaran tim ' . $this->registrasi->nama_tim . ' - DN Roboco 2027',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.status',
            with: [
                'lolos' => $this->registrasi->status === 'approved',
                'reg' => $this->registrasi,
                'grupWa' => config('roboco.grup_wa'),
                'kontak' => config('roboco.kontak'),
            ],
        );
    }
}
