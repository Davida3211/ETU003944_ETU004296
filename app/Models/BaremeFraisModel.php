<?php

namespace App\Models;

use CodeIgniter\Model;

class BaremeFraisModel extends Model
{
    protected $table         = 'baremes_frais';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['type_operation_id', 'montant_min', 'montant_max', 'frais'];

    protected $validationRules = [
        'montant_min' => 'required|numeric',
        'montant_max' => 'required|numeric',
        'frais'       => 'required|numeric',
    ];

    public function getByType(int $typeOperationId): array
    {
        return $this->where('type_operation_id', $typeOperationId)
                    ->orderBy('montant_min', 'ASC')
                    ->findAll();
    }

    /**
     * Calcule le frais applicable pour un montant et un type d'operation donnes.
     * Retourne null si aucune tranche ne correspond (aucun frais applique).
     */
    public function calculerFrais(int $typeOperationId, float $montant): float
    {
        $bareme = $this->where('type_operation_id', $typeOperationId)
                       ->where('montant_min <=', $montant)
                       ->where('montant_max >=', $montant)
                       ->first();

        return $bareme ? (float) $bareme['frais'] : 0.0;
    }
}
