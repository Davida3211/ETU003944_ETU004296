<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Config\Database;

class GainController extends BaseController
{
    public function index(): string
    {
        $db = Database::connect();

        $gains      = $db->table('v_gains_par_type')->get()->getResultArray();
        $totalGains = array_sum(array_column($gains, 'total_frais'));

        // Dernieres operations ayant genere des frais (retrait / transfert)
        $dernieresOperations = $db->table('transactions tr')
            ->select('tr.*, c.telephone, t.libelle AS type_libelle, t.code AS type_code')
            ->join('clients c', 'c.id = tr.client_id')
            ->join('types_operation t', 't.id = tr.type_operation_id')
            ->where('tr.frais >', 0)
            ->orderBy('tr.date_transaction', 'DESC')
            ->limit(20)
            ->get()
            ->getResultArray();

        return view('admin/gains', [
            'titre'               => 'Situation des gains',
            'gains'                => $gains,
            'totalGains'           => $totalGains,
            'dernieresOperations'  => $dernieresOperations,
        ]);
    }
}
