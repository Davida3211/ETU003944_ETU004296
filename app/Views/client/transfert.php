<?= view('layouts/header_client', ['titre' => $titre]) ?>

<h2 class="nova-page-title">Effectuer un transfert</h2>
<p class="nova-page-subtitle">Envoyez de l'argent vers un autre compte NovaCash. Des frais sont appliques selon le bareme.</p>

<div class="row justify-content-center">
    <div class="col-12 col-md-7 col-lg-5">
        <div class="nova-card">
            <div class="card-header"><i class="bi bi-arrow-left-right"></i> Nouveau transfert</div>
            <div class="card-body p-4">
                <p class="mb-3">Solde actuel : <strong><?= number_format((float) $client['solde'], 0, ',', ' ') ?> Ar</strong></p>
                <?= form_open('client/transfert') ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Numero du destinataire</label>
                        <input type="text" name="telephone_destinataire" class="form-control form-control-lg" placeholder="Ex: 0409876543" value="<?= esc(old('telephone_destinataire')) ?>" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Montant a transferer (Ar)</label>
                        <input type="number" min="1" step="1" name="montant" class="form-control form-control-lg" required>
                        <div class="form-text">Des frais seront ajoutes selon le montant transfere.</div>
                    </div>
                    <button type="submit" class="btn btn-nova w-100 btn-lg">
                        <i class="bi bi-check2-circle"></i> Confirmer le transfert
                    </button>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/footer') ?>
