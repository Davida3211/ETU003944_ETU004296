<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Client - FlexyMoney</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<div class="nova-hero">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-8 col-md-6 col-lg-4">
                <div class="nova-auth-card">
                    <div class="text-center mb-4">
                        <div class="logo-circle" style="width:64px;height:64px;font-size:1.4rem;"></div>
                        <h4 class="fw-bold mb-0">Espace Client</h4>
                        <p class="text-muted small">Entrez votre numero pour continuer</p>
                    </div>

                    <?php if (session()->getFlashdata('erreur')): ?>
                        <div class="alert alert-danger small"><?= esc(session()->getFlashdata('erreur')) ?></div>
                    <?php endif; ?>

                    <?= form_open('client/login') ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Numero de telephone</label>
                            <input type="text" name="telephone" class="form-control form-control-lg" placeholder="Ex: 0201234567" value="<?= esc(old('telephone')) ?>" required autofocus>
                            <div class="form-text">Prefixes FlexyMoney valables : 069 et 070</div>
                        </div>
                        <button type="submit" class="btn btn-nova w-100 btn-lg">
                            <i class="bi bi-box-arrow-in-right"></i> Se connecter
                        </button>
                    <?= form_close() ?>

                    <div class="text-center mt-4">
                        <a href="<?= site_url('/') ?>" class="text-decoration-none small text-muted"><i class="bi bi-arrow-left"></i> Retour a l'accueil</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
