<?php

namespace App\Models;

use CodeIgniter\Model;

class AdministrateurModel extends Model
{
    protected $table         = 'administrateurs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['nom_utilisateur', 'mot_de_passe', 'date_creation'];

    public function getByUsername(string $username): ?array
    {
        return $this->where('nom_utilisateur', $username)->first();
    }
}
