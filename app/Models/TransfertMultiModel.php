<?php

namespace App\Models;

use CodeIgniter\Model;

class TransfertMultiModel extends Model
{
    protected $table         = 'transferts_multi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['transfert_id', 'destinataire_id', 'montant', 'date_creation'];
}
