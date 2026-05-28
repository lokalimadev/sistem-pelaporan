<?php

namespace App\Mail;

use App\Models\Laporan;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;

class StatusLaporanMail extends Mailable
{
    use Queueable, SerializesModels;

    public $laporan;
    public $jenisNotif;

    /**
     * Create a new message instance.
     *
     * @param Laporan $laporan Data laporan
     * @param string $jenisNotif Kategori notifikasi (masuk, proses, selesai, ditolak)
     */
    public function __construct(Laporan $laporan, $jenisNotif = 'masuk')
    {
        $this->laporan = $laporan;
        $this->jenisNotif = $jenisNotif;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subjek = match($this->jenisNotif) {
            'masuk'   => 'Laporan Diterima: ' . $this->laporan->nomor_tiket_publik,
            'proses'  => 'Laporan Diproses: ' . $this->laporan->nomor_tiket_publik,
            'selesai' => 'Laporan Selesai: ' . $this->laporan->nomor_tiket_publik,
            'ditolak' => 'Laporan Ditolak: ' . $this->laporan->nomor_tiket_publik,
            default   => 'Pembaruan Laporan: ' . $this->laporan->nomor_tiket_publik,
        };

        return new Envelope(
            from: new Address(env('MAIL_FROM_ADDRESS', 'lokalimadev@gmail.com'), env('MAIL_FROM_NAME', 'Dishub Bojonegoro')),
            subject: $subjek,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.status_laporan',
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
