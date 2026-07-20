<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;
use App\Models\ClientModel;
use App\Models\PrefixeModel;

class AuthController extends BaseController
{
    public function index()
    {
        if ($this->session->get('client_id')) {
            return redirect()->to('/client/dashboard');
        }

        return view('auth/client_login', ['titre' => 'Connexion Client']);
    }

    public function connexion()
    {
        $telephone = trim((string) $this->request->getPost('telephone'));

        if ($telephone === '' || ! preg_match('/^[0-9]{7,12}$/', $telephone)) {
            return redirect()->back()->withInput()->with('erreur', 'Veuillez saisir un numero de telephone valide (chiffres uniquement).');
        }

        $prefixeModel = new PrefixeModel();

        if (! $prefixeModel->telephoneValide($telephone)) {
            return redirect()->back()->withInput()->with('erreur', 'Ce numero ne correspond a aucun prefixe FlexyMoney valable.');
        }

        $clientModel = new ClientModel();
        $client      = $clientModel->trouverOuCreer($telephone);

        $this->session->set([
            'client_id'        => $client['id'],
            'client_telephone' => $client['telephone'],
        ]);

        return redirect()->to('/client/dashboard')->with('succes', 'Bienvenue sur FlexyMoney, ' . $client['telephone'] . ' !');
    }

    public function deconnexion()
    {
        $this->session->remove(['client_id', 'client_telephone']);

        return redirect()->to('/')->with('succes', 'Vous avez ete deconnecte.');
    }
}
