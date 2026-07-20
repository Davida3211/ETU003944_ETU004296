<?= view('layouts/header_client', ['titre' => $titre]) ?>

<h2 class="nova-page-title">Effectuer un retrait</h2>
<p class="nova-page-subtitle">Des frais sont appliques selon le bareme en vigueur.</p>

<div class="row justify-content-center">
    <div class="col-12 col-md-7 col-lg-5">
        <div class="nova-card">
            <div class="card-header"><i class="bi bi-dash-circle"></i> Nouveau retrait</div>
            <div class="card-body p-4">
                <p class="mb-3">Solde actuel : <strong><?= number_format((float) $client['solde'], 0, ',', ' ') ?> Ar</strong></p>
                <?= form_open('client/retrait') ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Montant a retirer (Ar)</label>
                        <input type="number" min="1" step="1" name="montant" class="form-control form-control-lg" required autofocus>
                        <div class="form-text">Des frais seront ajoutes selon le montant retire.</div>
                    </div>
                    <button type="submit" class="btn btn-nova w-100 btn-lg">
                        <i class="bi bi-check2-circle"></i> Confirmer le retrait
                    </button>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/footer') ?>
