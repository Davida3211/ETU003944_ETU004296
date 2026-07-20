<?= view('layouts/header_admin', ['titre' => $titre]) ?>

<h2 class="nova-page-title">Tableau de bord operateur</h2>
<p class="nova-page-subtitle">Vue d'ensemble de l'activité FlexyMoney.</p>

<div class="row g-4 mb-2">
    <div class="col-6 col-lg-3">
        <div class="nova-stat">
            <div class="stat-label"><i class="bi bi-cash-coin"></i> Gains totaux (frais)</div>
            <div class="stat-value"><?= number_format($totalGains, 0, ',', ' ') ?> Ar</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="nova-stat">
            <div class="stat-label"><i class="bi bi-people"></i> Comptes clients</div>
            <div class="stat-value"><?= $nbClients ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="nova-stat">
            <div class="stat-label"><i class="bi bi-arrow-left-right"></i> Operations totales</div>
            <div class="stat-value"><?= $nbTransactions ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="nova-stat">
            <div class="stat-label"><i class="bi bi-sim"></i> Prefixes actifs</div>
            <div class="stat-value"><?= $nbPrefixes ?></div>
        </div>
    </div>
</div>

<div class="nova-card mt-4">
    <div class="card-header"><i class="bi bi-graph-up-arrow"></i> Gains par type d'operation</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-nova mb-0">
                <thead>
                    <tr>
                        <th>Type d'operation</th>
                        <th>Nombre d'operations</th>
                        <th>Total des frais collectes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($gains as $g): ?>
                        <tr>
                            <td><?= esc($g['type_operation']) ?></td>
                            <td><?= (int) $g['nombre_operations'] ?></td>
                            <td><?= number_format((float) $g['total_frais'], 0, ',', ' ') ?> Ar</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row g-4 mt-1">
    <div class="col-6 col-md-3">
        <a href="<?= site_url('admin/prefixes') ?>" class="nova-action">
            <div class="nova-action-icon bg-icon-transfert"><i class="bi bi-sim"></i></div>
            Prefixes
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?= site_url('admin/operations') ?>" class="nova-action">
            <div class="nova-action-icon bg-icon-depot"><i class="bi bi-sliders"></i></div>
            Operations &amp; Frais
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?= site_url('admin/gains') ?>" class="nova-action">
            <div class="nova-action-icon bg-icon-retrait"><i class="bi bi-graph-up-arrow"></i></div>
            Gains
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?= site_url('admin/clients') ?>" class="nova-action">
            <div class="nova-action-icon bg-icon-histo"><i class="bi bi-people"></i></div>
            Comptes clients
        </a>
    </div>
</div>

<?= view('layouts/footer') ?>
