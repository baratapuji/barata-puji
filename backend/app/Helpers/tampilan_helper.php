<?php

if (! function_exists('badge_status')) {
    function badge_status(string $status): string
    {
        $warna = [
            'diajukan' => 'secondary', 'diverifikasi' => 'info', 'ditolak' => 'danger',
            'disetujui' => 'primary', 'dikerjakan' => 'warning', 'selesai' => 'success',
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

        return date($denganJam ? 'd/m/Y H:i' : 'd/m/Y', strtotime($tanggal));
    }
}