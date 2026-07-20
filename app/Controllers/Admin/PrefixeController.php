<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PrefixeModel;

class PrefixeController extends BaseController
{
    public function index(): string
    {
        $prefixeModel = new PrefixeModel();

        return view('admin/prefixes', [
            'titre'    => 'Prefixes',
            'prefixes' => $prefixeModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function ajouter()
    {
        $prefixeModel = new PrefixeModel();
        $prefixe      = trim((string) $this->request->getPost('prefixe'));

        if (! $prefixeModel->insert(['prefixe' => $prefixe, 'actif' => 1, 'date_creation' => date('Y-m-d H:i:s')])) {
            return redirect()->to('/admin/prefixes')->with('erreur', implode(' ', $prefixeModel->errors()));
        }

        return redirect()->to('/admin/prefixes')->with('succes', 'Prefixe ajoute avec succes.');
    }

    public function modifier($id)
    {
        $prefixeModel = new PrefixeModel();
        $actif        = $this->request->getPost('actif') ? 1 : 0;

        $prefixeModel->update($id, ['actif' => $actif]);

        return redirect()->to('/admin/prefixes')->with('succes', 'Prefixe mis a jour.');
    }

    public function supprimer($id)
    {
        $prefixeModel = new PrefixeModel();
        $prefixeModel->delete($id);

        return redirect()->to('/admin/prefixes')->with('succes', 'Prefixe supprime.');
    }
}
