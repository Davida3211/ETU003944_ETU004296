<?= view('layouts/header_admin', ['titre' => $titre]) ?>

<h2 class="nova-page-title">Situation des comptes clients</h2>
<p class="nova-page-subtitle">Vue d'ensemble de tous les comptes FlexyMoney.</p>

<div class="row g-4 mb-2">
    <div class="col-6 col-md-4">
        <div class="nova-stat">
            <div class="stat-label"><i class="bi bi-people"></i> Nombre de clients</div>
            <div class="stat-value"><?= count($clients) ?></div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="nova-stat">
            <div class="stat-label"><i class="bi bi-wallet2"></i> Solde total cumule</div>
            <div class="stat-value"><?= number_format($soldeTotal, 0, ',', ' ') ?> Ar</div>
        </div>
    </div>
</div>

<div class="nova-card mt-4">
    <div class="card-header"><i class="bi bi-people"></i> Liste des comptes</div>
    <div class="card-body p-0">
        <?php if (empty($clients)): ?>
            <p class="text-muted p-4 mb-0 text-center">Aucun client enregistre pour le moment.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-nova mb-0">
                    <thead>
                        <tr>
                            <th>Telephone</th>
                            <th>Solde</th>
                            <th>Nombre d'operations</th>
                            <th>Client depuis</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clients as $c): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($c['telephone']) ?></td>
                                <td><?= number_format((float) $c['solde'], 0, ',', ' ') ?> Ar</td>
                                <td><?= (int) $c['nombre_operations'] ?></td>
                                <td><?= date('d/m/Y', strtotime($c['date_creation'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= view('layouts/footer') ?>
