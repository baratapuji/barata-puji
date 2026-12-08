<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePenomoran extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tahun' => [
                'type'       => 'SMALLINT',
                'constraint' => 5,
                'unsigned'   => true,
            ],
            'nomor_terakhir' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'default'    => 0,
            ],
        ]);

        $this->forge->addKey('tahun', true);

        $this->forge->createTable('penomoran', true);
    }

    public function down()
    {
        $this->forge->dropTable('penomoran', true);
    }
}