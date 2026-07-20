<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titre ?? 'NovaCash') ?> - NovaCash</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-nova">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('client/dashboard') ?>">
            <i class="bi bi-wallet2"></i> FlexyMoney <span class="brand-badge">Client</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navClient">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navClient">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= (uri_string() === 'client/dashboard') ? 'active' : '' ?>" href="<?= site_url('client/dashboard') ?>">
                        <i class="bi bi-speedometer2"></i> Tableau de bord
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (uri_string() === 'client/depot') ? 'active' : '' ?>" href="<?= site_url('client/depot') ?>">
                        <i class="bi bi-plus-circle"></i> Depot
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (uri_string() === 'client/retrait') ? 'active' : '' ?>" href="<?= site_url('client/retrait') ?>">
                        <i class="bi bi-dash-circle"></i> Retrait
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (uri_string() === 'client/transfert') ? 'active' : '' ?>" href="<?= site_url('client/transfert') ?>">
                        <i class="bi bi-arrow-left-right"></i> Transfert
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (uri_string() === 'client/historique') ? 'active' : '' ?>" href="<?= site_url('client/historique') ?>">
                        <i class="bi bi-clock-history"></i> Historique
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('client/logout') ?>">
                        <i class="bi bi-box-arrow-right"></i> Deconnexion
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<main class="nova-main">
    <div class="container">
        <?php if (session()->getFlashdata('succes')): ?>
            <div class="alert alert-success shadow-sm border-0"><i class="bi bi-check-circle"></i> <?= esc(session()->getFlashdata('succes')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('erreur')): ?>
            <div class="alert alert-danger shadow-sm border-0"><i class="bi bi-exclamation-triangle"></i> <?= esc(session()->getFlashdata('erreur')) ?></div>
        <?php endif; ?>
