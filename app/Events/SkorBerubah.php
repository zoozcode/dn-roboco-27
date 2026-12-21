<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Sinyal "ada perubahan skor/jadwal/hasil" ke layar skor publik.
 * Hanya membawa nama kategori; data lengkap diambil browser lewat /skor/data,
 * jadi tidak ada data baru yang terbuka ke publik.
 *
 * ShouldBroadcastNow: dikirim langsung, tidak perlu queue worker.
 */
class SkorBerubah implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public function __construct(public string $kategori) {}

    public function broadcastOn(): array
    {
        return [new Channel('skor')]; // channel publik, tanpa login
    }

    public function broadcastAs(): string
    {
        return 'berubah';
    }

    public function broadcastWith(): array
    {
        return ['kategori' => $this->kategori];
    }
}
