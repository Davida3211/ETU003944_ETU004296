<?= view('layouts/header_admin', ['titre' => $titre]) ?>

<a href="<?= site_url('admin/operations') ?>" class="text-decoration-none small text-muted"><i class="bi bi-arrow-left"></i> Retour aux types d'operations</a>

<h2 class="nova-page-title mt-2">Bareme de frais - <?= esc($type['libelle']) ?></h2>
<p class="nova-page-subtitle">Tranches de montant et frais associes (modifiable).</p>

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="nova-card">
            <div class="card-header"><i class="bi bi-table"></i> Tranches configurees</div>
            <div class="card-body p-0">
                <?php if (empty($baremes)): ?>
                    <p class="text-muted p-4 mb-0 text-center">
                        <?= ($type['code'] === 'depot') ? 'Le depot est gratuit, aucune tranche de frais n\'est necessaire.' : 'Aucune tranche configuree pour le moment.' ?>
                    </p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-nova mb-0">
                            <thead>
                                <tr>
                                    <th>Montant min (Ar)</th>
                                    <th>Montant max (Ar)</th>
                                    <th>Frais (Ar)</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($baremes as $b): ?>
                                    <tr>
                                        <td><?= number_format((float) $b['montant_min'], 0, ',', ' ') ?></td>
                                        <td><?= number_format((float) $b['montant_max'], 0, ',', ' ') ?></td>
                                        <td><?= number_format((float) $b['frais'], 0, ',', ' ') ?></td>
                                        <td class="text-end">
                                            <a href="<?= site_url('admin/operations/tranche/modifier/' . $b['id']) ?>" class="btn btn-sm btn-outline-nova">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="<?= site_url('admin/operations/tranche/supprimer/' . $type['id'] . '/' . $b['id']) ?>"
                                               class="btn btn-sm btn-outline-danger"
                                               onclick="return confirm('Supprimer cette tranche ?');">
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

    <div class="col-12 col-lg-4">
        <div class="nova-card">
            <div class="card-header"><i class="bi bi-plus-circle"></i> Ajouter une tranche</div>
            <div class="card-body p-4">
                <?= form_open('admin/operations/' . $type['id'] . '/ajouter') ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Montant min (Ar)</label>
                        <input type="number" step="1" name="montant_min" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Montant max (Ar)</label>
                        <input type="number" step="1" name="montant_max" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Frais (Ar)</label>
                        <input type="number" step="1" name="frais" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-nova w-100">
                        <i class="bi bi-check2-circle"></i> Ajouter la tranche
                    </button>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/footer') ?>
