<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PermintaanSeeder extends Seeder
{
    public function run()
    {
        $u = array_column($this->db->table('users')->get()->getResultArray(), null, 'username');

        // jalur status yang dilalui => jumlah permintaan
        $skenario = [
            [['diajukan'], 3],
            [['diajukan', 'diverifikasi'], 2],
            [['diajukan', 'ditolak'], 2],
            [['diajukan', 'diverifikasi', 'disetujui'], 3],
            [['diajukan', 'diverifikasi', 'disetujui', 'dikerjakan'], 3],
            [['diajukan', 'diverifikasi', 'disetujui', 'dikerjakan', 'selesai'], 2],
        ];
        $catatan = [
            'diajukan'     => 'Permintaan diajukan.',
            'diverifikasi' => 'Berkas sudah diperiksa.',
            'ditolak'      => 'Kebutuhan belum lengkap.',
            'disetujui'    => 'Disetujui dan developer ditugaskan.',
            'dikerjakan'   => 'Pengerjaan dimulai.',
            'selesai'      => 'Pekerjaan selesai.',
        ];
        $jenis = ['aplikasi_baru', 'pengembangan_fitur', 'perbaikan_bug'];
        $prioritas = ['rendah', 'sedang', 'tinggi'];
        $i = 0;

        foreach ($skenario as [$jalur, $jumlah]) {
            for ($n = 0; $n < $jumlah; $n++, $i++) {
                $op = $u[$i % 2 ? 'operator.kecamatan' : 'operator.dinas'];
                $dev = $u[intdiv($i, 2) % 2 ? 'dev2' : 'dev1'];
                $disetujui = in_array('disetujui', $jalur, true);
                $awal = strtotime('2026-11-01 08:00:00 +' . $i . ' days');
                $waktu = static fn (int $hari) => date('Y-m-d H:i:s', $awal + $hari * 86400);

                $data = [
                    'nomor'               => sprintf('REQ-2026-%04d', $i + 1),
                    'judul'               => 'Contoh permintaan ' . ($i + 1),
                    'jenis'               => $jenis[$i % 3],
                    'deskripsi'           => 'Data contoh untuk pengujian.',
                    'target_tanggal'      => '2027-01-31',
                    'prioritas'           => $disetujui ? $prioritas[$i % 3] : null,
                    'status'              => $jalur[count($jalur) - 1],
                    'perangkat_daerah_id' => $op['perangkat_daerah_id'],
                    'pemohon_id'          => $op['id'],
                    'developer_id'        => $disetujui ? $dev['id'] : null,
                    'created_at'          => $waktu(0),
                    'updated_at'          => $waktu(count($jalur) - 1),
                ];
                foreach ($jalur as $hari => $status) {
                    if (in_array($status, ['diverifikasi', 'disetujui', 'dikerjakan', 'selesai'], true)) {
                        $data[$status . '_at'] = $waktu($hari);
                    }
                }
                $this->db->table('permintaan')->insert($data);
                $id = $this->db->insertID();

                $dari = null;
                foreach ($jalur as $hari => $status) {
                    $pelaku = match ($status) {
                        'diajukan' => $op,
                        'dikerjakan', 'selesai' => $dev,
                        default => $u['admin'],
                    };
                    $this->db->table('riwayat_status')->insert([
                        'permintaan_id' => $id,
                        'status_dari'   => $dari,
                        'status_ke'     => $status,
                        'user_id'       => $pelaku['id'],
                        'catatan'       => $catatan[$status],
                        'waktu'         => $waktu($hari),
                    ]);
                    $dari = $status;
                }

                if (in_array('dikerjakan', $jalur, true)) {
                    $this->db->table('catatan_progres')->insert([
                        'permintaan_id' => $id,
                        'user_id'       => $dev['id'],
                        'isi'           => 'Analisis kebutuhan selesai, mulai membuat modul.',
                        'created_at'    => date('Y-m-d H:i:s', $awal + 3 * 86400 + 3600),
                    ]);
                }
            }
        }

        $this->db->table('penomoran')->insert(['tahun' => 2026, 'nomor_terakhir' => $i]);
    }
}