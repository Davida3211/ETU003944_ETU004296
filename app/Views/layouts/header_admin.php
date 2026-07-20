<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titre ?? 'NovaCash') ?> - NovaCash Operateur</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-nova">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('admin/dashboard') ?>">
            <i class="bi bi-bank"></i> FlexyMoney <span class="brand-badge">Operateur</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navAdmin">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navAdmin">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= (uri_string() === 'admin/dashboard') ? 'active' : '' ?>" href="<?= site_url('admin/dashboard') ?>">
                        <i class="bi bi-speedometer2"></i> Tableau de bord
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (uri_string() === 'admin/prefixes') ? 'active' : '' ?>" href="<?= site_url('admin/prefixes') ?>">
                        <i class="bi bi-sim"></i> Prefixes
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (strpos(uri_string(), 'admin/operations') === 0) ? 'active' : '' ?>" href="<?= site_url('admin/operations') ?>">
                        <i class="bi bi-sliders"></i> Operations &amp; Frais
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (uri_string() === 'admin/gains') ? 'active' : '' ?>" href="<?= site_url('admin/gains') ?>">
                        <i class="bi bi-graph-up-arrow"></i> Gains
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (uri_string() === 'admin/clients') ? 'active' : '' ?>" href="<?= site_url('admin/clients') ?>">
                        <i class="bi bi-people"></i> Comptes clients
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('admin/logout') ?>">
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
