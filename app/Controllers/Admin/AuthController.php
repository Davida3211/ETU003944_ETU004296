<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdministrateurModel;

class AuthController extends BaseController
{
    public function index()
    {
        if ($this->session->get('admin_id')) {
            return redirect()->to('/admin/dashboard');
        }

        return view('auth/admin_login', ['titre' => 'Connexion Operateur']);
    }

    public function connexion()
    {
        $username = trim((string) $this->request->getPost('nom_utilisateur'));
        $password = (string) $this->request->getPost('mot_de_passe');

        $adminModel = new AdministrateurModel();
        $admin      = $adminModel->getByUsername($username);

        if (! $admin || ! password_verify($password, $admin['mot_de_passe'])) {
            return redirect()->back()->withInput()->with('erreur', 'Identifiants incorrects.');
        }

        $this->session->set([
            'admin_id'       => $admin['id'],
            'admin_username' => $admin['nom_utilisateur'],
        ]);

        return redirect()->to('/admin/dashboard')->with('succes', 'Connexion reussie.');
    }

    public function deconnexion()
    {
        $this->session->remove(['admin_id', 'admin_username']);

        return redirect()->to('/')->with('succes', 'Vous avez ete deconnecte.');
    }
}
