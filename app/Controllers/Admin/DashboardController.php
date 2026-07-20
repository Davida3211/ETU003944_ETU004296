<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Config\Database;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $db = Database::connect();

        $gains = $db->table('v_gains_par_type')->get()->getResultArray();

        $totalGains = 0;
        $totalOperationsFrais = 0;

        foreach ($gains as $g) {
            $totalGains += (float) $g['total_frais'];
            $totalOperationsFrais += (int) $g['nombre_operations'];
        }

        $nbClients      = $db->table('clients')->countAllResults();
        $nbTransactions = $db->table('transactions')->countAllResults();
        $nbPrefixes     = $db->table('prefixes')->where('actif', 1)->countAllResults();

        return view('admin/dashboard', [
            'titre'                 => 'Tableau de bord',
            'gains'                 => $gains,
            'totalGains'            => $totalGains,
            'totalOperationsFrais'  => $totalOperationsFrais,
            'nbClients'             => $nbClients,
            'nbTransactions'        => $nbTransactions,
            'nbPrefixes'            => $nbPrefixes,
        ]);
    }
}
