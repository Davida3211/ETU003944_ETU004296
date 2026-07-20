<?= view('layouts/header_admin', ['titre' => $titre]) ?>

<h2 class="nova-page-title">Configuration des prefixes</h2>
<p class="nova-page-subtitle">Definissez les prefixes valables pour les numeros de telephone FlexyMoney.</p>

<div class="row g-4">
    <div class="col-12 col-lg-7">
        <div class="nova-card">
            <div class="card-header"><i class="bi bi-sim"></i> Prefixes enregistres</div>
            <div class="card-body p-0">
                <?php if (empty($prefixes)): ?>
                    <p class="text-muted p-4 mb-0 text-center">Aucun prefixe configure.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-nova mb-0">
                            <thead>
                                <tr>
                                    <th>Prefixe</th>
                                    <th>Statut</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($prefixes as $p): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= esc($p['prefixe']) ?></td>
                                        <td>
                                            <?php if ((int) $p['actif'] === 1): ?>
                                                <span class="badge badge-depot">Actif</span>
                                            <?php else: ?>
                                                <span class="badge badge-retrait">Inactif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <?= form_open('admin/prefixes/modifier/' . $p['id'], ['class' => 'd-inline']) ?>
                                                <input type="hidden" name="actif" value="<?= ((int) $p['actif'] === 1) ? 0 : 1 ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-nova">
                                                    <?= ((int) $p['actif'] === 1) ? 'Desactiver' : 'Activer' ?>
                                                </button>
                                            <?= form_close() ?>
                                            <a href="<?= site_url('admin/prefixes/supprimer/' . $p['id']) ?>"
                                               class="btn btn-sm btn-outline-danger"
                                               onclick="return confirm('Supprimer ce prefixe ?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="nova-card">
            <div class="card-header"><i class="bi bi-plus-circle"></i> Ajouter un prefixe</div>
            <div class="card-body p-4">
                <?= form_open('admin/prefixes/ajouter') ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Prefixe (ex : 069, 070)</label>
                        <input type="text" name="prefixe" class="form-control form-control-lg" maxlength="5" required>
                    </div>
                    <button type="submit" class="btn btn-nova w-100">
                        <i class="bi bi-check2-circle"></i> Ajouter
                    </button>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/footer') ?>
