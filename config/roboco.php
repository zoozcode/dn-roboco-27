<?php

// Simpan sebagai config/roboco.php
return [
    // Tautan grup WhatsApp peserta (isi di .env)
    'grup_wa' => env('ROBOCO_GRUP_WA'),

    // Narahubung yang tampil di email (CP). Nomor diisi di .env, format 62xxxxxxxxxx.
    'kontak' => [
        ['nama' => 'Julian', 'nomor' => env('ROBOCO_KONTAK_JOELIAN', '')],
    ],
];
