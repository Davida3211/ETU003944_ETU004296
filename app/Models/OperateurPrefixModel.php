<?php

namespace App\Models;

use CodeIgniter\Model;

class OperateurPrefixModel extends Model
{
    protected $table         = 'operateur_prefixes';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['operateur_id', 'prefixe', 'actif', 'date_creation'];

    public function getActifs(): array
    {
        return $this->where('actif', 1)->orderBy('prefixe', 'ASC')->findAll();
    }
}
