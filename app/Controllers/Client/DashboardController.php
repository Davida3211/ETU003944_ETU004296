<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;
use App\Models\ClientModel;
use App\Models\TransactionModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $clientModel = new ClientModel();
        $client      = $clientModel->find($this->session->get('client_id'));

        $transactionModel  = new TransactionModel();
        $dernieresOperations = array_slice($transactionModel->historiqueClient($client['id']), 0, 5);

        return view('client/dashboard', [
            'titre'              => 'Tableau de bord',
            'client'             => $client,
            'dernieresOperations' => $dernieresOperations,
        ]);
    }
}
