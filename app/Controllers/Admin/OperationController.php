<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BaremeFraisModel;
use App\Models\TypeOperationModel;

class OperationController extends BaseController
{
    public function index(): string
    {
        $typeOperationModel = new TypeOperationModel();

        return view('admin/operations', [
            'titre' => 'Operations & Frais',
            'types' => $typeOperationModel->findAll(),
        ]);
    }

    public function voir($typeId)
    {
        $typeOperationModel = new TypeOperationModel();
        $baremeModel         = new BaremeFraisModel();

        $type = $typeOperationModel->find($typeId);

        if (! $type) {
            return redirect()->to('/admin/operations')->with('erreur', 'Type d\'operation introuvable.');
        }

        return view('admin/operation_detail', [
            'titre'   => 'Bareme - ' . $type['libelle'],
            'type'    => $type,
            'baremes' => $baremeModel->getByType((int) $typeId),
        ]);
    }

    public function ajouterTranche($typeId)
    {
        $baremeModel = new BaremeFraisModel();

        $data = [
            'type_operation_id' => (int) $typeId,
            'montant_min'       => (float) $this->request->getPost('montant_min'),
            'montant_max'       => (float) $this->request->getPost('montant_max'),
            'frais'             => (float) $this->request->getPost('frais'),
        ];

        if (! $baremeModel->insert($data)) {
            return redirect()->to('/admin/operations/' . $typeId)->with('erreur', implode(' ', $baremeModel->errors()));
        }

        return redirect()->to('/admin/operations/' . $typeId)->with('succes', 'Tranche de frais ajoutee.');
    }

    public function editerTranche($trancheId)
    {
        $baremeModel         = new BaremeFraisModel();
        $typeOperationModel  = new TypeOperationModel();

        $tranche = $baremeModel->find($trancheId);

        if (! $tranche) {
            return redirect()->to('/admin/operations')->with('erreur', 'Tranche introuvable.');
        }

        $type = $typeOperationModel->find($tranche['type_operation_id']);

        return view('admin/tranche_edit', [
            'titre'   => 'Modifier une tranche',
            'type'    => $type,
            'tranche' => $tranche,
        ]);
    }

    public function modifierTranche($trancheId)
    {
        $baremeModel = new BaremeFraisModel();
        $tranche     = $baremeModel->find($trancheId);

        if (! $tranche) {
            return redirect()->to('/admin/operations')->with('erreur', 'Tranche introuvable.');
        }

        $baremeModel->update($trancheId, [
            'montant_min' => (float) $this->request->getPost('montant_min'),
            'montant_max' => (float) $this->request->getPost('montant_max'),
            'frais'       => (float) $this->request->getPost('frais'),
        ]);

        return redirect()->to('/admin/operations/' . $tranche['type_operation_id'])->with('succes', 'Tranche mise a jour.');
    }

    public function supprimerTranche($typeId, $trancheId)
    {
        $baremeModel = new BaremeFraisModel();
        $baremeModel->delete($trancheId);

        return redirect()->to('/admin/operations/' . $typeId)->with('succes', 'Tranche supprimee.');
    }
}
