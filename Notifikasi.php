<?php

declare(strict_types=1);

// Nama: Nia Monika Putri | NIM: 24.24.029898

interface Notifikasi
{
    public function kirim(string $pesan): string;
}
