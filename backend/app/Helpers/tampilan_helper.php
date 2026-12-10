<?php

/*
 * Fungsi kecil khusus tampilan. Tidak ada aturan bisnis di sini:
 * hak akses sebenarnya tetap ditegakkan di Service/Filter (backend).
 */

// ---------- identitas pengguna (dari JWT) ----------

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

// ---------- penentu tombol (server tetap memeriksa ulang) ----------

if (! function_exists('pemohon_boleh_ubah')) {
    function pemohon_boleh_ubah(array $p): bool
    {
        return peran() === 'operator' && (int) $p['pemohon_id'] === user_id() && $p['status'] === 'diajukan';
    }
}

if (! function_exists('developer_penanggung_jawab')) {
    function developer_penanggung_jawab(array $p): bool
    {
        return peran() === 'developer' && (int) $p['developer_id'] === user_id();
    }
}

// ---------- format tampilan ----------

if (! function_exists('badge_status')) {
    function badge_status(string $status): string
    {
        $label = ucfirst($status);
        return '<span class="status-pill status-pill--' . esc($status) . '">'
             . '<span class="dot"></span>' . esc($label)
             . '</span>';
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

if (! function_exists('label_jenis')) {
    function label_jenis(string $jenis): string
    {
        return ucfirst(str_replace('_', ' ', $jenis));
    }
}

// ---------- galat formulir ----------

// Kelas untuk <input>/<select>/<textarea>: merah bila field itu punya galat validasi
if (! function_exists('kelas_input')) {
    function kelas_input(string $field): string
    {
        return session('errors.' . $field) ? 'form-control is-invalid' : 'form-control';
    }
}

if (! function_exists('galat_field')) {
    function galat_field(string $field): string
    {
        $err = session('errors.' . $field);
        return $err ? '<div class="invalid-feedback d-block">' . esc($err) . '</div>' : '';
    }
}