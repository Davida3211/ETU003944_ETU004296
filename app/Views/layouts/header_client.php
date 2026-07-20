<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titre ?? 'FlexyMoney') ?> - FlexyMoney</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon"><i class="bi bi-wallet2"></i></div>
            <div>
                <h5>FlexyMoney</h5>
                <span>Client</span>
            </div>
        </div>
        <nav class="sidebar-nav">
            <a class="nav-link <?= (uri_string() === 'client/dashboard') ? 'active' : '' ?>" href="<?= site_url('client/dashboard') ?>">
                <i class="bi bi-speedometer2"></i><span>Tableau de bord</span>
            </a>
            <a class="nav-link <?= (uri_string() === 'client/depot') ? 'active' : '' ?>" href="<?= site_url('client/depot') ?>">
                <i class="bi bi-plus-circle"></i><span>Depot</span>
            </a>
            <a class="nav-link <?= (uri_string() === 'client/retrait') ? 'active' : '' ?>" href="<?= site_url('client/retrait') ?>">
                <i class="bi bi-dash-circle"></i><span>Retrait</span>
            </a>
            <a class="nav-link <?= (uri_string() === 'client/transfert') ? 'active' : '' ?>" href="<?= site_url('client/transfert') ?>">
                <i class="bi bi-arrow-left-right"></i><span>Transfert</span>
            </a>
            <a class="nav-link <?= (uri_string() === 'client/historique') ? 'active' : '' ?>" href="<?= site_url('client/historique') ?>">
                <i class="bi bi-clock-history"></i><span>Historique</span>
            </a>
            <a class="nav-link" href="<?= site_url('client/logout') ?>">
                <i class="bi bi-box-arrow-right"></i><span>Deconnexion</span>
            </a>
        </nav>
    </aside>
    <main class="main-panel">
        <div class="topbar">
            <div class="topbar-title">
                <h2 class="nova-page-title mb-0"><?= esc($titre ?? 'FlexyMoney') ?></h2>
                <p class="nova-page-subtitle mb-0">Tableau de bord moderne et responsive</p>
            </div>
        </div>
        <div class="container-fluid content-area">
        <?php if (session()->getFlashdata('succes')): ?>
            <div class="alert alert-success shadow-sm border-0"><i class="bi bi-check-circle"></i> <?= esc(session()->getFlashdata('succes')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('erreur')): ?>
            <div class="alert alert-danger shadow-sm border-0"><i class="bi bi-exclamation-triangle"></i> <?= esc(session()->getFlashdata('erreur')) ?></div>
        <?php endif; ?>
