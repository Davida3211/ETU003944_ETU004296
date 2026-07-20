<?= view('layouts/header_admin', ['titre' => $titre]) ?>

<h2 class="nova-page-title">Types d'operations</h2>
<p class="nova-page-subtitle">Consultez et configurez le bareme de frais de chaque type d'operation.</p>

<div class="row g-4">
    <?php foreach ($types as $t): ?>
        <div class="col-12 col-md-4">
            <a href="<?= site_url('admin/operations/' . $t['id']) ?>" class="nova-action">
                <div class="nova-action-icon bg-icon-<?= esc($t['code']) === 'depot' ? 'depot' : (esc($t['code']) === 'retrait' ? 'retrait' : 'transfert') ?>">
                    <i class="bi <?= $t['code'] === 'depot' ? 'bi-plus-lg' : ($t['code'] === 'retrait' ? 'bi-dash-lg' : 'bi-arrow-left-right') ?>"></i>
                </div>
                <?= esc($t['libelle']) ?>
                <span class="small text-muted fw-normal">Voir / modifier le bareme</span>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<div class="alert alert-info mt-4 border-0 shadow-sm">
    <i class="bi bi-info-circle"></i> Le depot est gratuit (aucun frais). Seuls le retrait et le transfert appliquent des frais selon des tranches de montant modifiables.
</div>

<?= view('layouts/footer') ?>
