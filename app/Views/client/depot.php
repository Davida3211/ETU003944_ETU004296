<?= view('layouts/header_client', ['titre' => $titre]) ?>

<h2 class="nova-page-title">Effectuer un depot</h2>
<p class="nova-page-subtitle">Le dépôt sur votre compte FlexyMoney est gratuit.</p>

<div class="row justify-content-center">
    <div class="col-12 col-md-7 col-lg-5">
        <div class="nova-card">
            <div class="card-header"><i class="bi bi-plus-circle"></i> Nouveau depot</div>
            <div class="card-body p-4">
                <p class="mb-3">Solde actuel : <strong><?= number_format((float) $client['solde'], 0, ',', ' ') ?> Ar</strong></p>
                <?= form_open('client/depot') ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Montant a deposer (Ar)</label>
                        <input type="number" min="1" step="1" name="montant" class="form-control form-control-lg" required autofocus>
                    </div>
                    <button type="submit" class="btn btn-nova w-100 btn-lg">
                        <i class="bi bi-check2-circle"></i> Confirmer le depot
                    </button>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/footer') ?>
