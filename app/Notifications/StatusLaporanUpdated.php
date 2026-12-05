<?php

namespace App\Notifications;

use App\Models\Laporan;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StatusLaporanUpdated extends Notification
{
    public function __construct(
        public Laporan $laporan,
        public string $pesan,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('['.$this->laporan->kode_tiket.'] Status laporan: '.$this->laporan->labelStatus())
            ->greeting('Halo, '.$notifiable->nama.'!')
            ->line($this->pesan)
            ->line('Judul laporan: '.$this->laporan->judul)
            ->line('Status terkini: '.$this->laporan->labelStatus());

        if ($this->laporan->status === 'ditolak' && $this->laporan->alasan_ditolak) {
            $mail->line('Alasan: '.$this->laporan->alasan_ditolak);
        }

        return $mail
            ->action('Lihat detail laporan', route('laporan.show', $this->laporan))
            ->line('Terima kasih telah ikut menjaga fasilitas umum Kota Makassar.');
    }
}
