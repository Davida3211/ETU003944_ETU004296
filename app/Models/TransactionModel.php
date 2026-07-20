<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table         = 'transactions';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'client_id', 'type_operation_id', 'montant', 'frais',
        'client_contrepartie_id', 'destinataire_telephone', 'solde_apres', 'date_transaction',
    ];

    /**
     * Historique des operations d'un client, du plus recent au plus ancien.
     */
    public function historiqueClient(int $clientId): array
    {
        return $this->select('transactions.*, types_operation.libelle AS type_libelle, types_operation.code AS type_code, COALESCE(c2.telephone, transactions.destinataire_telephone) AS contrepartie_telephone')
            ->join('types_operation', 'types_operation.id = transactions.type_operation_id')
            ->join('clients c2', 'c2.id = transactions.client_contrepartie_id', 'left')
            ->where('transactions.client_id', $clientId)
            ->orderBy('transactions.date_transaction', 'DESC')
            ->findAll();
    }

    public function enregistrer(array $data): int
    {
        return (int) $this->insert($data, true);
    }
}
