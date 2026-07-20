<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Config\Database;

class MontantTotalController extends BaseController
{
    public function index(): string
    {
        $db = Database::connect();
        $rows = $db->query("SELECT op.nom AS nom_operateur, SUM(CASE WHEN tr.type_operation_id = 3 THEN tr.montant ELSE 0 END) AS montant_total_envoye
            FROM operateurs op
            LEFT JOIN operateur_prefixes opf ON opf.operateur_id = op.id AND opf.actif = 1
            LEFT JOIN clients c ON c.telephone LIKE opf.prefixe || '%' 
            LEFT JOIN transactions tr ON tr.client_id = c.id
            WHERE op.actif = 1
            GROUP BY op.id, op.nom
            ORDER BY op.nom")->getResultArray();

        return view('admin/montants_totaux', [
            'titre' => 'Montants total a envoyer',
            'rows' => $rows,
        ]);
    }
}
