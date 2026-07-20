<?php

namespace App\Models;

use CodeIgniter\Model;

class OperateurModel extends Model
{
    protected $table         = 'operateurs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['nom', 'code', 'actif', 'date_creation'];

    public function getActifs(): array
    {
        return $this->where('actif', 1)->orderBy('nom', 'ASC')->findAll();
    }

    public function trouverParPrefixe(string $telephone): ?array
    {
        $operateurPrefixModel = new OperateurPrefixModel();

        foreach ($operateurPrefixModel->getActifs() as $prefixe) {
            if (str_starts_with($telephone, $prefixe['prefixe'])) {
                return $this->find($prefixe['operateur_id']);
            }
        }

        return null;
    }
}
