<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Config\Database;

class CommissionController extends BaseController
{
    public function index(): string
    {
        $db = Database::connect();
        $settings = $db->table('parametres')->get()->getResultArray();
        $config = [];
        foreach ($settings as $row) {
            $config[$row['cle']] = $row['valeur'];
        }

        return view('admin/commissions', [
            'titre' => 'Configuration des commissions',
            'config' => $config,
        ]);
    }

    public function enregistrer()
    {
        $db = Database::connect();
        $pourcentage = (float) $this->request->getPost('pourcentage_autre_operateur');
        $db->table('parametres')->where('cle', 'pourcentage_autre_operateur')->delete();
        $db->table('parametres')->insert([
            'cle' => 'pourcentage_autre_operateur',
            'valeur' => (string) $pourcentage,
        ]);

        return redirect()->to('/admin/commissions')->with('succes', 'Configuration enregistree.');
    }
}
