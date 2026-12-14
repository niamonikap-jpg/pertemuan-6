<?php

declare(strict_types=1);

// Nama: Nia Monika Putri | NIM: 24.24.029898

require_once __DIR__ . '/Notifikasi.php';

class EmailNotifikasi implements Notifikasi
{
    public function __construct(
        public string $emailTujuan,
    ) {
    }

    public function kirim(string $pesan): string
    {
        return "[Email -> {$this->emailTujuan}]: {$pesan}";
    }
}
