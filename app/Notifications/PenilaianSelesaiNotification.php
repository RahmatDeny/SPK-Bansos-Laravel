<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\User;
use App\Models\Penduduk;

class PenilaianSelesaiNotification extends Notification
{
    use Queueable;

    protected $perangkatDesa;
    protected $penduduk;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(User $perangkatDesa, Penduduk $penduduk)
    {
        $this->perangkatDesa = $perangkatDesa;
        $this->penduduk = $penduduk;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database']; // Kita akan menyimpan notifikasi ke database
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toDatabase($notifiable)
    {
        return [
            'perangkat_desa_nama' => $this->perangkatDesa->name,
            'penduduk_nama' => $this->penduduk->nama_lengkap,
            'rt_nomor' => $this->penduduk->rt->nomor_rt,
            'message' => "{$this->perangkatDesa->name} telah menilai {$this->penduduk->nama_lengkap} di RT {$this->penduduk->rt->nomor_rt}."
        ];
    }
}
