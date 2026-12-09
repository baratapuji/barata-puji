<?php

namespace App\Services;

class StatusException extends \RuntimeException
{
    public function __construct(string $pesan, int $kode, public readonly array $errors = [])
    {
        parent::__construct($pesan, $kode);
    }
}