<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Page d'accueil : choix Espace Client / Espace Operateur
$routes->get('/', 'Home::index');

// ---------------------------------------------------------------
// Espace Client
// ---------------------------------------------------------------
$routes->group('client', static function (RouteCollection $routes) {
    $routes->get('login', 'Client\AuthController::index');
    $routes->post('login', 'Client\AuthController::connexion');
    $routes->get('logout', 'Client\AuthController::deconnexion');

    $routes->group('', ['filter' => 'clientAuth'], static function (RouteCollection $routes) {
        $routes->get('dashboard', 'Client\DashboardController::index');

        $routes->get('depot', 'Client\OperationController::depot');
        $routes->post('depot', 'Client\OperationController::traiterDepot');

        $routes->get('retrait', 'Client\OperationController::retrait');
        $routes->post('retrait', 'Client\OperationController::traiterRetrait');

        $routes->get('transfert', 'Client\OperationController::transfert');
        $routes->post('transfert', 'Client\OperationController::traiterTransfert');

        $routes->get('historique', 'Client\HistoriqueController::index');
    });
});

// ---------------------------------------------------------------
// Espace Operateur (Admin)
// ---------------------------------------------------------------
$routes->group('admin', static function (RouteCollection $routes) {
    $routes->get('login', 'Admin\AuthController::index');
    $routes->post('login', 'Admin\AuthController::connexion');
    $routes->get('logout', 'Admin\AuthController::deconnexion');

    $routes->group('', ['filter' => 'adminAuth'], static function (RouteCollection $routes) {
        $routes->get('dashboard', 'Admin\DashboardController::index');

        // Configuration des prefixes valables
        $routes->get('prefixes', 'Admin\PrefixeController::index');
        $routes->post('prefixes/ajouter', 'Admin\PrefixeController::ajouter');
        $routes->post('prefixes/modifier/(:num)', 'Admin\PrefixeController::modifier/$1');
        $routes->get('prefixes/supprimer/(:num)', 'Admin\PrefixeController::supprimer/$1');

        // Types d'operations et baremes de frais
        $routes->get('operations', 'Admin\OperationController::index');
        $routes->get('operations/(:num)', 'Admin\OperationController::voir/$1');
        $routes->post('operations/(:num)/ajouter', 'Admin\OperationController::ajouterTranche/$1');
        $routes->get('operations/tranche/modifier/(:num)', 'Admin\OperationController::editerTranche/$1');
        $routes->post('operations/tranche/modifier/(:num)', 'Admin\OperationController::modifierTranche/$1');
        $routes->get('operations/tranche/supprimer/(:num)/(:num)', 'Admin\OperationController::supprimerTranche/$1/$2');

        // Situation des gains (frais retrait / transfert)
        $routes->get('gains', 'Admin\GainController::index');

        // Situation des comptes clients
        $routes->get('clients', 'Admin\ClientController::index');
    });
});
