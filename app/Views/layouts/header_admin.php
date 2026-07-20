<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titre ?? 'FlexyMoney') ?> - FlexyMoney Operateur</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon"><i class="bi bi-bank"></i></div>
            <div>
                <h5>FlexyMoney</h5>
                <span>Operateur</span>
            </div>
        </div>
        <nav class="sidebar-nav">
            <a class="nav-link <?= (uri_string() === 'admin/dashboard') ? 'active' : '' ?>" href="<?= site_url('admin/dashboard') ?>">
                <i class="bi bi-speedometer2"></i><span>Tableau de bord</span>
            </a>
            <a class="nav-link <?= (uri_string() === 'admin/prefixes') ? 'active' : '' ?>" href="<?= site_url('admin/prefixes') ?>">
                <i class="bi bi-sim"></i><span>Prefixes</span>
            </a>
            <a class="nav-link <?= (uri_string() === 'admin/operateurs') ? 'active' : '' ?>" href="<?= site_url('admin/operateurs') ?>">
                <i class="bi bi-people"></i><span>Operateurs</span>
            </a>
            <a class="nav-link <?= (uri_string() === 'admin/commissions') ? 'active' : '' ?>" href="<?= site_url('admin/commissions') ?>">
                <i class="bi bi-percent"></i><span>Commissions</span>
            </a>
            <a class="nav-link <?= (uri_string() === 'admin/montants') ? 'active' : '' ?>" href="<?= site_url('admin/montants') ?>">
                <i class="bi bi-cash-coin"></i><span>Totaux</span>
            </a>
            <a class="nav-link <?= (strpos(uri_string(), 'admin/operations') === 0) ? 'active' : '' ?>" href="<?= site_url('admin/operations') ?>">
                <i class="bi bi-sliders"></i><span>Operations &amp; Frais</span>
            </a>
            <a class="nav-link <?= (uri_string() === 'admin/gains') ? 'active' : '' ?>" href="<?= site_url('admin/gains') ?>">
                <i class="bi bi-graph-up-arrow"></i><span>Gains</span>
            </a>
            <a class="nav-link <?= (uri_string() === 'admin/clients') ? 'active' : '' ?>" href="<?= site_url('admin/clients') ?>">
                <i class="bi bi-people"></i><span>Comptes clients</span>
            </a>
            <a class="nav-link" href="<?= site_url('admin/logout') ?>">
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
