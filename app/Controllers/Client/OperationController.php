<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;
use App\Models\BaremeFraisModel;
use App\Models\ClientModel;
use App\Models\OperateurModel;
use App\Models\TransactionModel;
use App\Models\TransfertMultiModel;
use App\Models\TypeOperationModel;
use Config\Database;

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
        $telephones = array_values(array_filter(array_map('trim', preg_split('/[\s,;]+/', $telephoneDestinataire) ?: [])));
        $montant = (float) $this->request->getPost('montant');
        $modeRepartition = (string) $this->request->getPost('mode_repartition');
        $montantsPersonnalises = $this->request->getPost('montant_destinataire');
        $payerFraisDestinataire = (bool) $this->request->getPost('payer_frais_destinataire');

        if ($montant <= 0 || empty($telephones)) {
            return redirect()->back()->withInput()->with('erreur', 'Veuillez saisir un montant valide et au moins un destinataire.');
        }

        $clientModel = new ClientModel();
        $client = $this->clientActuel($clientModel);

        $typeOperationModel = new TypeOperationModel();
        $baremeModel = new BaremeFraisModel();
        $transactionModel = new TransactionModel();
        $transfertMultiModel = new TransfertMultiModel();
        $operateurModel = new OperateurModel();
        $db = Database::connect();
        $param = $db->table('parametres')->where('cle', 'pourcentage_autre_operateur')->get()->getRowArray();
        $pourcentageAutreOperateur = $param ? (float) $param['valeur'] : 0.0;

        $type = $typeOperationModel->getByCode('transfert');
        $typeRetrait = $typeOperationModel->getByCode('retrait');

        $destinataires = [];
        foreach ($telephones as $tel) {
            if ($tel === $client['telephone']) {
                return redirect()->back()->withInput()->with('erreur', 'Vous ne pouvez pas effectuer un transfert vers votre propre numero.');
            }

            $destinataire = $clientModel->getByTelephone($tel);
            $destinataires[] = [
                'telephone' => $tel,
                'client' => $destinataire,
                'est_compte_novacash' => (bool) $destinataire,
            ];
        }

        $nombreDestinataires = count($destinataires);
        if ($modeRepartition === 'personnalisee' && is_array($montantsPersonnalises)) {
            $montants = array_map(static fn($val) => (float) $val, array_values($montantsPersonnalises));
            $montantTotal = array_sum($montants);
        } else {
            $montantParDestinataire = round($montant / $nombreDestinataires, 2);
            $montants = array_fill(0, $nombreDestinataires, $montantParDestinataire);
            $montantTotal = $montant;
        }

        if ($modeRepartition === 'personnalisee' && abs($montantTotal - $montant) > 0.001) {
            return redirect()->back()->withInput()->with('erreur', 'La somme des montants personnalises doit correspondre au montant global saisi.');
        }

        $operateurExpediteur = $operateurModel->trouverParPrefixe($client['telephone']);
        $fraisExpediteur = 0.0;
        $fraisRetraitDestinataire = 0.0;
        foreach ($destinataires as $index => $destinataire) {
            $montantDestinataire = $montants[$index] ?? 0;
            $fraisBase = $baremeModel->calculerFrais((int) $type['id'], $montantDestinataire);
            $fraisExpediteur += $fraisBase;

            $operateurDestinataire = $operateurModel->trouverParPrefixe($destinataire['telephone']);
            if ($operateurExpediteur && $operateurDestinataire && (int) $operateurExpediteur['id'] !== (int) $operateurDestinataire['id']) {
                $fraisExpediteur += ($montantDestinataire * $pourcentageAutreOperateur) / 100;
            }

            if ($payerFraisDestinataire && $typeRetrait) {
                $fraisRetraitDestinataire += $baremeModel->calculerFrais((int) $typeRetrait['id'], $montantDestinataire);
            }
        }

        $total = $montantTotal + $fraisExpediteur + ($payerFraisDestinataire ? $fraisRetraitDestinataire : 0);

        if ($total > (float) $client['solde']) {
            return redirect()->back()->withInput()->with('erreur', 'Solde insuffisant pour effectuer ce transfert.');
        }

        $soldeExpediteur = $clientModel->debiter($client['id'], $total);
        $transfertId = $transactionModel->enregistrer([
            'client_id' => $client['id'],
            'type_operation_id' => $type['id'],
            'montant' => $montantTotal,
            'frais' => $fraisExpediteur + ($payerFraisDestinataire ? $fraisRetraitDestinataire : 0),
            'client_contrepartie_id' => null,
            'solde_apres' => $soldeExpediteur,
            'date_transaction' => date('Y-m-d H:i:s'),
        ]);

        foreach ($destinataires as $index => $destinataire) {
            $montantDestinataire = $montants[$index] ?? 0;
            if ($destinataire['client']) {
                $soldeDestinataire = $clientModel->crediter($destinataire['client']['id'], $montantDestinataire);
                $transactionModel->enregistrer([
                    'client_id' => $destinataire['client']['id'],
                    'type_operation_id' => $type['id'],
                    'montant' => $montantDestinataire,
                    'frais' => 0,
                    'client_contrepartie_id' => $client['id'],
                    'destinataire_telephone' => $destinataire['telephone'],
                    'solde_apres' => $soldeDestinataire,
                    'date_transaction' => date('Y-m-d H:i:s'),
                ]);
                $transfertMultiModel->insert([
                    'transfert_id' => $transfertId,
                    'destinataire_id' => $destinataire['client']['id'],
                    'montant' => $montantDestinataire,
                    'date_creation' => date('Y-m-d H:i:s'),
                ]);
            }
        }

        $message = 'Transfert de ' . number_format($montantTotal, 0, ',', ' ') . ' Ar effectue. Frais transfert : ' . number_format($fraisExpediteur, 0, ',', ' ') . ' Ar, commission inter-operateur : ' . number_format($payerFraisDestinataire ? 0 : 0, 0, ',', ' ') . ' Ar, frais retrait destinataire : ' . number_format($payerFraisDestinataire ? $fraisRetraitDestinataire : 0, 0, ',', ' ') . ' Ar. Total a payer : ' . number_format($total, 0, ',', ' ') . ' Ar.';
        return redirect()->to('/client/dashboard')->with('succes', $message);
    }
}
