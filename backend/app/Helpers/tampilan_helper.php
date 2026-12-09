<?php

if (! function_exists('badge_status')) {
    function badge_status(string $status): string
    {
        $warna = [
            'diajukan'     => 'secondary',
            'diverifikasi' => 'info',
            'ditolak'      => 'danger',
            'disetujui'    => 'primary',
            'dikerjakan'   => 'warning',
            'selesai'      => 'success',
        ];

        return '<span class="badge text-bg-' . ($warna[$status] ?? 'dark') . '">' . esc(ucfirst($status)) . '</span>';
    }
}

if (! function_exists('fmt_tgl')) {
    function fmt_tgl(?string $tanggal, bool $denganJam = false): string
    {
        if (! $tanggal) {
            return '-';
        }

        $timestamp = strtotime($tanggal);
        if ($timestamp === false) {
            return '-';
        }

        return date($denganJam ? 'd/m/Y H:i' : 'd/m/Y', $timestamp);
    }
}

if (! function_exists('user_id')) {
    function user_id(): int
    {
        return (int) (\App\Services\JwtService::user()['id'] ?? 0);
    }
}

if (! function_exists('peran')) {
    function peran(): ?string
    {
        $peran = \App\Services\JwtService::user()['peran'] ?? null;

        return $peran !== null ? (string) $peran : null;
    }
}

if (! function_exists('nama_user')) {
    function nama_user(): string
    {
        return (string) (\App\Services\JwtService::user()['nama'] ?? '');
    }
}