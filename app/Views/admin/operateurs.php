<?= view('layouts/header_admin', ['titre' => $titre]) ?>

<h2 class="nova-page-title">Gestion des operateurs</h2>
<p class="nova-page-subtitle">Administrez les operateurs et leurs prefixes de telephone associes.</p>

<div class="row g-4">
    <div class="col-12 col-lg-7">
        <div class="nova-card">
            <div class="card-header"><i class="bi bi-people"></i> Operateurs et prefixes</div>
            <div class="card-body">
                <?php if (empty($operateurs)): ?>
                    <p class="text-muted mb-0">Aucun operateur enregistre.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-nova mb-0">
                            <thead>
                                <tr>
                                    <th>Operateur</th>
                                    <th>Code</th>
                                    <th>Etat</th>
                                    <th>Prefixes</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($operateurs as $op): ?>
                                    <tr>
                                        <td><?= esc($op['nom']) ?></td>
                                        <td><?= esc($op['code']) ?></td>
                                        <td>
                                            <?= form_open('admin/operateurs/modifier/' . $op['id'], ['class' => 'd-flex align-items-center gap-2']) ?>
                                                <select name="actif" class="form-select form-select-sm">
                                                    <option value="1" <?= (int) $op['actif'] === 1 ? 'selected' : '' ?>>Actif</option>
                                                    <option value="0" <?= (int) $op['actif'] === 0 ? 'selected' : '' ?>>Inactif</option>
                                                </select>
                                                <button class="btn btn-sm btn-outline-nova" type="submit">OK</button>
                                            <?= form_close() ?>
                                        </td>
                                        <td>
                                            <?php foreach ($prefixes as $p): ?>
                                                <?php if ((int) $p['operateur_id'] === (int) $op['id']): ?>
                                                    <span class="badge badge-transfert me-1 mb-1"><?= esc($p['prefixe']) ?></span>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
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
        <div class="nova-card mb-4">
            <div class="card-header"><i class="bi bi-plus-circle"></i> Ajouter un operateur</div>
            <div class="card-body">
                <?= form_open('admin/operateurs/ajouter') ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nom</label>
                        <input type="text" name="nom" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Code</label>
                        <input type="text" name="code" class="form-control" required>
                    </div>
                    <button class="btn btn-nova" type="submit">Enregistrer</button>
                <?= form_close() ?>
            </div>
        </div>

        <div class="nova-card">
            <div class="card-header"><i class="bi bi-sim"></i> Ajouter un prefixe</div>
            <div class="card-body">
                <?= form_open('admin/operateurs/prefixes/ajouter') ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Operateur</label>
                        <select name="operateur_id" class="form-select" required>
                            <option value="">-- Choisir --</option>
                            <?php foreach ($operateurs as $op): ?>
                                <option value="<?= (int) $op['id'] ?>"><?= esc($op['nom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Prefixe</label>
                        <input type="text" name="prefixe" class="form-control" maxlength="5" required>
                    </div>
                    <button class="btn btn-nova" type="submit">Ajouter</button>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/footer') ?>
