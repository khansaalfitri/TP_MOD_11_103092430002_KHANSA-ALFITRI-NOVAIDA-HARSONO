<?php

namespace App\Models;

class Mahasiswa
{
    public static function simpan(array $data): void
    {
        session(['mahasiswa' => $data]);
    }

    public static function ambil(): ?array
    {
        return session('mahasiswa');
    }
}