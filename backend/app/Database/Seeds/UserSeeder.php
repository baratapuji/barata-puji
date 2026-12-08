<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $pd = array_column($this->db->table('perangkat_daerah')->get()->getResultArray(), 'id', 'kode');

        $users = [
            ['admin', 'Administrator', 'admin', 'Admin#2026', 'DISKOMINFO'],
            ['dev1', 'Developer Satu', 'developer', 'Dev#2026', 'DISKOMINFO'],
            ['dev2', 'Developer Dua', 'developer', 'Dev#2026', 'DISKOMINFO'],
            ['operator.dinas', 'Operator Dinas', 'operator', 'Operator#2026', 'DINKES'],
            ['operator.kecamatan', 'Operator Kecamatan', 'operator', 'Operator#2026', 'KEC-KOTABUMI'],
        ];
        $sekarang = date('Y-m-d H:i:s');

        foreach ($users as [$username, $nama, $peran, $password, $kode]) {
            $this->db->table('users')->insert([
                'username'            => $username,
                'nama'                => $nama,
                'email'               => $username . '@contoh.test',
                'peran'               => $peran,
                'password_hash'       => password_hash($password, PASSWORD_DEFAULT),
                'perangkat_daerah_id' => $pd[$kode],
                'created_at'          => $sekarang,
                'updated_at'          => $sekarang,
            ]);
        }
    }
}