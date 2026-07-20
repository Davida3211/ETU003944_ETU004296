<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;
use App\Models\ClientModel;
use App\Models\TransactionModel;

class HistoriqueController extends BaseController
{
    public function index(): string
    {
        $clientModel = new ClientModel();
        $client      = $clientModel->find($this->session->get('client_id'));

        $transactionModel = new TransactionModel();

        return view('client/historique', [
            'titre'       => 'Historique',
            'client'      => $client,
            'operations'  => $transactionModel->historiqueClient($client['id']),
        ]);
    }
}
