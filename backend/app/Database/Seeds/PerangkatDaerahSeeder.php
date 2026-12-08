<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PerangkatDaerahSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['DISKOMINFO', 'Dinas Komunikasi dan Informatika', 'dinas'],
            ['DINKES', 'Dinas Kesehatan', 'dinas'],
            ['DISDIK', 'Dinas Pendidikan', 'dinas'],
            ['BAPPEDA', 'Badan Perencanaan Pembangunan Daerah', 'badan'],
            ['KEC-KOTABUMI', 'Kecamatan Kotabumi', 'kecamatan'],
        ];
        $sekarang = date('Y-m-d H:i:s');

        foreach ($data as [$kode, $nama, $jenis]) {
            $this->db->table('perangkat_daerah')->insert([
                'kode'       => $kode,
                'nama'       => $nama,
                'jenis'      => $jenis,
                'created_at' => $sekarang,
                'updated_at' => $sekarang,
            ]);
        }
    }
}