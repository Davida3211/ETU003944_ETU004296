<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlexyMoney - Mobile Money</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<div class="nova-hero">
    <div class="container">
        <div class="hero-header text-center mb-5">
            <div class="logo-circle">NC</div>
        </div>
        
        <div class="hero-content mb-5">
            <div class="row g-3 align-items-center">
                <div class="col-lg-6 col-md-12 mb-3 mb-lg-0">
                    <h1 class="flexymoney-title">FlexyMoney</h1>
                </div>
                <div class="col-lg-6 col-md-12">
                    <p class="tagline-highlight">Votre argent, en toute simplicéité, où que vous soyez.</p>
                </div>
            </div>
        </div>
        
        <div class="row g-4 justify-content-center">
            <div class="col-md-5">
                <a href="<?= site_url('client/login') ?>" class="choice-card text-center">
                    <div class="choice-icon"><i class="bi bi-phone"></i></div>
                    <h3 class="fw-bold">Espace Client</h3>
                    <p class="mb-0 text-white-50">Connectez-vous avec votre numéro de téléphone pour gérer votre compte FlexyMoney : dépôts, retraits, transferts et suivi d'historique </p>
                </a>
            </div>
            <div class="col-md-5">
                <a href="<?= site_url('admin/login') ?>" class="choice-card text-center">
                    <div class="choice-icon"><i class="bi bi-building"></i></div>
                    <h3 class="fw-bold">Espace Operateur</h3>
                    <p class="mb-0 text-white-50">Gérez vos préfixes, types d'opérations et grilles tarifaires, et gardez un œil sur les bénéfices et les comptes utilisateurs</p>
                </a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
