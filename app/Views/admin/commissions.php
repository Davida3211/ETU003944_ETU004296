<?= view('layouts/header_admin', ['titre' => $titre]) ?>

<h2 class="nova-page-title">Commission inter-operateurs</h2>
<p class="nova-page-subtitle">Definissez le pourcentage supplementaire applique pour les transferts vers un autre operateur.</p>

<div class="row justify-content-center">
    <div class="col-12 col-md-6">
        <div class="nova-card">
            <div class="card-header"><i class="bi bi-percent"></i> Parametre de commission</div>
            <div class="card-body">
                <?= form_open('admin/commissions/enregistrer') ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pourcentage supplementaire (%)</label>
                        <input type="number" step="0.01" min="0" name="pourcentage_autre_operateur" class="form-control form-control-lg" value="<?= esc($config['pourcentage_autre_operateur'] ?? 0) ?>" required>
                    </div>
                    <button class="btn btn-nova" type="submit">Enregistrer</button>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/footer') ?>
