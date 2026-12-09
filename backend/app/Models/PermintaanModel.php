<?php

namespace App\Models;

use App\Domain\Peran;
use CodeIgniter\Model;

class PermintaanModel extends Model
{
    protected $table            = 'permintaan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = ['nomor', 'judul', 'jenis', 'deskripsi', 'target_tanggal', 'prioritas', 'status', 'perangkat_daerah_id', 'pemohon_id', 'developer_id'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function forUser(array $user): static
    {
        return match ($user['peran']) {
            Peran::ADMIN => $this,
            Peran::DEVELOPER => $this->where('developer_id', $user['id']),
            Peran::OPERATOR => $this->where('perangkat_daerah_id', $user['perangkat_daerah_id']),
            default => throw new \InvalidArgumentException('Peran tidak valid.'),
        };
    }
}
