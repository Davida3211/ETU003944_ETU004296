<?php

namespace App\Models;

use CodeIgniter\Model;

class PrefixeModel extends Model
{
    protected $table            = 'prefixes';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = false;
    protected $allowedFields    = ['prefixe', 'actif', 'date_creation'];
    protected $validationRules  = [
        'prefixe' => 'required|min_length[2]|max_length[5]|is_unique[prefixes.prefixe,id,{id}]',
    ];
    protected $validationMessages = [
        'prefixe' => [
            'required'   => 'Le prefixe est obligatoire.',
            'is_unique'  => 'Ce prefixe existe deja.',
        ],
    ];

    /**
     * Retourne la liste des prefixes actifs.
     */
    public function getActifs(): array
    {
        return $this->where('actif', 1)->findAll();
    }

    /**
     * Verifie si un numero de telephone commence par un prefixe valable et actif.
     */
    public function telephoneValide(string $telephone): bool
    {
        foreach ($this->getActifs() as $p) {
            if (str_starts_with($telephone, $p['prefixe'])) {
                return true;
            }
        }

        return false;
    }
}
