<?php

namespace App\Models;

use CodeIgniter\Model;

class ClientModel extends Model
{
    protected $table         = 'clients';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['telephone', 'solde', 'date_creation'];

    public function getByTelephone(string $telephone): ?array
    {
        return $this->where('telephone', $telephone)->first();
    }

    /**
     * Recupere le client s'il existe, sinon cree automatiquement son compte
     * (aucune inscription prealable requise).
     */
    public function trouverOuCreer(string $telephone): array
    {
        $client = $this->getByTelephone($telephone);

        if ($client) {
            return $client;
        }

        $id = $this->insert([
            'telephone'     => $telephone,
            'solde'         => 0,
            'date_creation' => date('Y-m-d H:i:s'),
        ], true);

        return $this->find($id);
    }

    public function crediter(int $clientId, float $montant): float
    {
        $client = $this->find($clientId);
        $nouveauSolde = (float) $client['solde'] + $montant;
        $this->update($clientId, ['solde' => $nouveauSolde]);

        return $nouveauSolde;
    }

    public function debiter(int $clientId, float $montant): float
    {
        $client = $this->find($clientId);
        $nouveauSolde = (float) $client['solde'] - $montant;
        $this->update($clientId, ['solde' => $nouveauSolde]);

        return $nouveauSolde;
    }
}
