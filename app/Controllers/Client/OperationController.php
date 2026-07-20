<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;
use App\Models\BaremeFraisModel;
use App\Models\ClientModel;
use App\Models\TransactionModel;
use App\Models\TypeOperationModel;

class OperationController extends BaseController
{
    private function clientActuel(ClientModel $clientModel): array
    {
        return $clientModel->find($this->session->get('client_id'));
    }

    // ---------------------------------------------------------------
    // DEPOT (gratuit)
    // ---------------------------------------------------------------
    public function depot(): string
    {
        $clientModel = new ClientModel();

        return view('client/depot', [
            'titre'  => 'Depot',
            'client' => $this->clientActuel($clientModel),
        ]);
    }

    public function traiterDepot()
    {
        $montant = (float) $this->request->getPost('montant');

        if ($montant <= 0) {
            return redirect()->back()->withInput()->with('erreur', 'Veuillez saisir un montant valide.');
        }

        $clientModel       = new ClientModel();
        $typeOperationModel = new TypeOperationModel();
        $transactionModel   = new TransactionModel();

        $client = $this->clientActuel($clientModel);
        $type   = $typeOperationModel->getByCode('depot');

        $nouveauSolde = $clientModel->crediter($client['id'], $montant);

        $transactionModel->enregistrer([
            'client_id'         => $client['id'],
            'type_operation_id' => $type['id'],
            'montant'           => $montant,
            'frais'             => 0,
            'solde_apres'       => $nouveauSolde,
            'date_transaction'  => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/client/dashboard')->with('succes', 'Depot de ' . number_format($montant, 0, ',', ' ') . ' Ar effectue avec succes.');
    }

    // ---------------------------------------------------------------
    // RETRAIT (avec frais selon bareme)
    // ---------------------------------------------------------------
    public function retrait(): string
    {
        $clientModel = new ClientModel();

        return view('client/retrait', [
            'titre'  => 'Retrait',
            'client' => $this->clientActuel($clientModel),
        ]);
    }

    public function traiterRetrait()
    {
        $montant = (float) $this->request->getPost('montant');

        if ($montant <= 0) {
            return redirect()->back()->withInput()->with('erreur', 'Veuillez saisir un montant valide.');
        }

        $clientModel        = new ClientModel();
        $typeOperationModel = new TypeOperationModel();
        $baremeModel         = new BaremeFraisModel();
        $transactionModel    = new TransactionModel();

        $client = $this->clientActuel($clientModel);
        $type   = $typeOperationModel->getByCode('retrait');
        $frais  = $baremeModel->calculerFrais((int) $type['id'], $montant);
        $total  = $montant + $frais;

        if ($total > (float) $client['solde']) {
            return redirect()->back()->withInput()->with('erreur', 'Solde insuffisant pour effectuer ce retrait (montant + frais de ' . number_format($frais, 0, ',', ' ') . ' Ar).');
        }

        $nouveauSolde = $clientModel->debiter($client['id'], $total);

        $transactionModel->enregistrer([
            'client_id'         => $client['id'],
            'type_operation_id' => $type['id'],
            'montant'           => $montant,
            'frais'             => $frais,
            'solde_apres'       => $nouveauSolde,
            'date_transaction'  => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/client/dashboard')->with('succes', 'Retrait de ' . number_format($montant, 0, ',', ' ') . ' Ar effectue (frais : ' . number_format($frais, 0, ',', ' ') . ' Ar).');
    }

    // ---------------------------------------------------------------
    // TRANSFERT (avec frais selon bareme)
    // ---------------------------------------------------------------
    public function transfert(): string
    {
        $clientModel = new ClientModel();

        return view('client/transfert', [
            'titre'  => 'Transfert',
            'client' => $this->clientActuel($clientModel),
        ]);
    }

    public function traiterTransfert()
    {
        $telephoneDestinataire = trim((string) $this->request->getPost('telephone_destinataire'));
        $montant               = (float) $this->request->getPost('montant');

        if ($montant <= 0) {
            return redirect()->back()->withInput()->with('erreur', 'Veuillez saisir un montant valide.');
        }

        $clientModel = new ClientModel();
        $client      = $this->clientActuel($clientModel);

        if ($telephoneDestinataire === $client['telephone']) {
            return redirect()->back()->withInput()->with('erreur', 'Vous ne pouvez pas effectuer un transfert vers votre propre numero.');
        }

        $destinataire = $clientModel->getByTelephone($telephoneDestinataire);

        if (! $destinataire) {
            return redirect()->back()->withInput()->with('erreur', 'Aucun compte NovaCash n\'est associe a ce numero de telephone.');
        }

        $typeOperationModel = new TypeOperationModel();
        $baremeModel         = new BaremeFraisModel();
        $transactionModel    = new TransactionModel();

        $type  = $typeOperationModel->getByCode('transfert');
        $frais = $baremeModel->calculerFrais((int) $type['id'], $montant);
        $total = $montant + $frais;

        if ($total > (float) $client['solde']) {
            return redirect()->back()->withInput()->with('erreur', 'Solde insuffisant pour effectuer ce transfert (montant + frais de ' . number_format($frais, 0, ',', ' ') . ' Ar).');
        }

        $soldeExpediteur = $clientModel->debiter($client['id'], $total);
        $clientModel->crediter($destinataire['id'], $montant);

        // Transaction cote expediteur (les frais impactent uniquement l'expediteur)
        $transactionModel->enregistrer([
            'client_id'              => $client['id'],
            'type_operation_id'      => $type['id'],
            'montant'                => $montant,
            'frais'                  => $frais,
            'client_contrepartie_id' => $destinataire['id'],
            'solde_apres'            => $soldeExpediteur,
            'date_transaction'       => date('Y-m-d H:i:s'),
        ]);

        // Transaction cote destinataire (reception, sans frais)
        $soldeDestinataire = $clientModel->find($destinataire['id'])['solde'];
        $transactionModel->enregistrer([
            'client_id'              => $destinataire['id'],
            'type_operation_id'      => $type['id'],
            'montant'                => $montant,
            'frais'                  => 0,
            'client_contrepartie_id' => $client['id'],
            'solde_apres'            => $soldeDestinataire,
            'date_transaction'       => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/client/dashboard')->with('succes', 'Transfert de ' . number_format($montant, 0, ',', ' ') . ' Ar vers ' . $telephoneDestinataire . ' effectue (frais : ' . number_format($frais, 0, ',', ' ') . ' Ar).');
    }
}
