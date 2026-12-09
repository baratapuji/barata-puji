<?php

namespace App\Domain;

final class Status
{
    public const SEMUA = ['diajukan', 'diverifikasi', 'ditolak', 'disetujui', 'dikerjakan', 'selesai'];
    public const ATURAN = [
        'diajukan'     => ['diverifikasi' => Peran::ADMIN, 'ditolak' => Peran::ADMIN],
        'diverifikasi' => ['disetujui' => Peran::ADMIN],
        'disetujui'    => ['dikerjakan' => Peran::DEVELOPER],
        'dikerjakan'   => ['selesai' => Peran::DEVELOPER],
    ];

    public const PRIORITAS = ['rendah', 'sedang', 'tinggi'];
}