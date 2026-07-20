<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Config\Database;

class ClientController extends BaseController
{
    public function index(): string
    {
        $db = Database::connect();

        $clients    = $db->table('v_situation_clients')->get()->getResultArray();
        $soldeTotal = array_sum(array_column($clients, 'solde'));

        return view('admin/clients', [
            'titre'      => 'Comptes clients',
            'clients'    => $clients,
            'soldeTotal' => $soldeTotal,
        ]);
    }
}
