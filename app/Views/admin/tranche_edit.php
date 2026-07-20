<?= view('layouts/header_admin', ['titre' => $titre]) ?>

<a href="<?= site_url('admin/operations/' . $type['id']) ?>" class="text-decoration-none small text-muted"><i class="bi bi-arrow-left"></i> Retour au bareme de <?= esc($type['libelle']) ?></a>

<h2 class="nova-page-title mt-2">Modifier une tranche de frais</h2>
<p class="nova-page-subtitle">Type d'operation : <?= esc($type['libelle']) ?></p>

<div class="row justify-content-center">
    <div class="col-12 col-md-7 col-lg-5">
        <div class="nova-card">
            <div class="card-header"><i class="bi bi-pencil"></i> Tranche #<?= (int) $tranche['id'] ?></div>
            <div class="card-body p-4">
                <?= form_open('admin/operations/tranche/modifier/' . $tranche['id']) ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Montant min (Ar)</label>
                        <input type="number" step="1" name="montant_min" class="form-control" value="<?= esc($tranche['montant_min']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Montant max (Ar)</label>
                        <input type="number" step="1" name="montant_max" class="form-control" value="<?= esc($tranche['montant_max']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Frais (Ar)</label>
                        <input type="number" step="1" name="frais" class="form-control" value="<?= esc($tranche['frais']) ?>" required>
                    </div>
                    <button type="submit" class="btn btn-nova w-100">
                        <i class="bi bi-save"></i> Enregistrer les modifications
                    </button>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/footer') ?>
