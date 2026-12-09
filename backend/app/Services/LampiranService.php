<?php

namespace App\Services;

use App\Models\LampiranModel;
use CodeIgniter\HTTP\Files\UploadedFile;

class LampiranService
{
    public const MAKS_BYTE = 2097152; // 2 MB

    // mime asli (dibaca dari isi file) => ekstensi yang disimpan
    private const TIPE = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'];

    public static function adaFile(?UploadedFile $file): bool
    {
        return $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;
    }

    // Mengembalikan pesan galat, atau null kalau file sah (atau tidak ada file)
    public static function periksa(?UploadedFile $file): ?string
    {
        if (! self::adaFile($file)) {
            return null;
        }
        if (in_array($file->getError(), [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
            return 'Ukuran file maksimal 2 MB.';
        }
        if (! $file->isValid()) {
            return 'File gagal diunggah, coba lagi.';
        }
        if ($file->getSize() > self::MAKS_BYTE) {
            return 'Ukuran file maksimal 2 MB.';
        }
        // dua lapis: ekstensi bawaan klien dan jenis asli dari isi file
        if (! in_array(strtolower($file->getClientExtension()), ['pdf', 'jpg', 'jpeg', 'png'], true)
            || ! isset(self::TIPE[$file->getMimeType()])) {
            return 'File harus berformat PDF, JPG, atau PNG.';
        }

        return null;
    }

    public function simpan(int $permintaanId, array $user, UploadedFile $file): void
    {
        $svc = new PermintaanService();
        $svc->cekMilikOperator($permintaanId, $user); // hanya pemohon, hanya saat Diajukan

        $galat = self::periksa($file);
        if ($galat !== null) {
            throw new StatusException($galat, 422, ['berkas' => $galat]);
        }

        $tipe = $file->getMimeType();
        $ukuran = $file->getSize();
        $namaAsli = $this->bersihkanNama($file->getClientName());
        $nama = bin2hex(random_bytes(16)) . '.' . self::TIPE[$tipe];

        $dir = WRITEPATH . 'uploads';
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $file->move($dir, $nama);

        $model = new LampiranModel();
        $ok = $model->insert([
            'permintaan_id' => $permintaanId,
            'diunggah_oleh' => $user['id'],
            'nama_file'     => $namaAsli,
            'path'          => $nama,
            'ukuran'        => $ukuran,
            'tipe'          => $tipe,
            'created_at'    => date('Y-m-d H:i:s'),
        ]);
        if (! $ok) {
            @unlink($dir . DIRECTORY_SEPARATOR . $nama); // jangan tinggalkan file yatim
            throw new StatusException('Gagal menyimpan lampiran.', 500);
        }
    }

    public function daftar(int $permintaanId): array
    {
        return (new LampiranModel())
            ->select('lampiran.*, users.nama AS pengunggah')
            ->join('users', 'users.id = lampiran.diunggah_oleh')
            ->where('permintaan_id', $permintaanId)
            ->orderBy('lampiran.id')
            ->findAll();
    }

    // Cek hak akses lewat permintaannya, baru berikan lokasi file
    public function untukUnduh(int $lampiranId, array $user): array
    {
        $l = (new LampiranModel())->find($lampiranId);
        if (! $l) {
            throw new StatusException('Lampiran tidak ditemukan.', 404);
        }
        (new PermintaanService())->ambil((int) $l['permintaan_id'], $user); // 403/404 di sini

        $path = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . basename($l['path']); // basename cegah path traversal
        if (! is_file($path)) {
            throw new StatusException('File lampiran tidak ditemukan di server.', 404);
        }

        return ['path' => $path, 'nama_file' => $l['nama_file']];
    }

    // Mengembalikan id permintaan supaya controller bisa kembali ke halaman detail
    public function hapus(int $lampiranId, array $user): int
    {
        $l = (new LampiranModel())->find($lampiranId);
        if (! $l) {
            throw new StatusException('Lampiran tidak ditemukan.', 404);
        }
        (new PermintaanService())->cekMilikOperator((int) $l['permintaan_id'], $user);

        (new LampiranModel())->delete($lampiranId);
        @unlink(WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . basename($l['path']));

        return (int) $l['permintaan_id'];
    }

    private function bersihkanNama(string $nama): string
    {
        $nama = basename(str_replace('\\', '/', $nama));
        $nama = preg_replace('/[^\p{L}\p{N}\s._()\-]/u', '_', $nama);

        return mb_substr($nama, -150);
    }
}