<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OperateurModel;
use App\Models\OperateurPrefixModel;

class OperateurController extends BaseController
{
    public function index(): string
    {
        $operateurModel = new OperateurModel();
        $prefixModel = new OperateurPrefixModel();

        return view('admin/operateurs', [
            'titre' => 'Gestion des operateurs',
            'operateurs' => $operateurModel->orderBy('id', 'ASC')->findAll(),
            'prefixes' => $prefixModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function ajouterOperateur()
    {
        $operateurModel = new OperateurModel();
        $nom = trim((string) $this->request->getPost('nom'));
        $code = trim((string) $this->request->getPost('code'));

        if ($nom === '' || $code === '') {
            return redirect()->to('/admin/operateurs')->with('erreur', 'Le nom et le code sont obligatoires.');
        }

        $operateurModel->insert([
            'nom' => $nom,
            'code' => $code,
            'actif' => 1,
            'date_creation' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/admin/operateurs')->with('succes', 'Operateur ajoute.');
    }

    public function modifierOperateur($id)
    {
        $operateurModel = new OperateurModel();
        $actif = (int) $this->request->getPost('actif');
        $operateurModel->update($id, ['actif' => $actif]);

        return redirect()->to('/admin/operateurs')->with('succes', 'Etat de l\'operateur mis a jour.');
    }

    public function ajouterPrefixe()
    {
        $prefixModel = new OperateurPrefixModel();
        $operateurId = (int) $this->request->getPost('operateur_id');
        $prefixe = trim((string) $this->request->getPost('prefixe'));

        if ($operateurId <= 0 || $prefixe === '') {
            return redirect()->to('/admin/operateurs')->with('erreur', 'Veuillez choisir un operateur et saisir un prefixe.');
        }

        $prefixModel->insert([
            'operateur_id' => $operateurId,
            'prefixe' => $prefixe,
            'actif' => 1,
            'date_creation' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/admin/operateurs')->with('succes', 'Prefixe ajoute.');
    }

    public function modifierPrefixe($id)
    {
        $prefixModel = new OperateurPrefixModel();
        $actif = (int) $this->request->getPost('actif');
        $prefixModel->update($id, ['actif' => $actif]);

        return redirect()->to('/admin/operateurs')->with('succes', 'Prefixe mis a jour.');
    }

    public function supprimerPrefixe($id)
    {
        $prefixModel = new OperateurPrefixModel();
        $prefixModel->delete($id);

        return redirect()->to('/admin/operateurs')->with('succes', 'Prefixe supprime.');
    }
}
