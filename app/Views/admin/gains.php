<?= view('layouts/header_admin', ['titre' => $titre]) ?>

<h2 class="nova-page-title">Situation des gains</h2>
<p class="nova-page-subtitle">Gains generes par les frais de retrait et de transfert.</p>

<div class="row g-4 mb-2">
    <div class="col-12 col-md-4">
        <div class="nova-stat">
            <div class="stat-label"><i class="bi bi-cash-stack"></i> Total des gains</div>
            <div class="stat-value"><?= number_format($totalGains, 0, ',', ' ') ?> Ar</div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="nova-stat">
            <div class="stat-label">Retraits</div>
            <div class="stat-value"><?= number_format((float) ($gainsParCategorie['retrait'] ?? 0), 0, ',', ' ') ?> Ar</div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="nova-stat">
            <div class="stat-label">Transferts vers même opérateur</div>
            <div class="stat-value"><?= number_format((float) ($gainsParCategorie['transfert_meme_operateur'] ?? 0), 0, ',', ' ') ?> Ar</div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="nova-stat">
            <div class="stat-label">Transferts vers autre opérateur</div>
            <div class="stat-value"><?= number_format((float) ($gainsParCategorie['transfert_autre_operateur'] ?? 0), 0, ',', ' ') ?> Ar</div>
        </div>
    </div>
</div>

<div class="nova-card mt-4">
    <div class="card-header"><i class="bi bi-list-ul"></i> Dernieres operations avec frais</div>
    <div class="card-body">
        <?php if (empty($dernieresOperations)): ?>
            <p class="text-muted p-4 mb-0 text-center">Aucune operation avec frais pour le moment.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-nova mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Type</th>
                            <th>Montant</th>
                            <th>Frais</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dernieresOperations as $op): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($op['date_transaction'])) ?></td>
                                <td><?= esc($op['telephone']) ?></td>
                                <td><span class="badge badge-<?= esc($op['type_code']) ?>"><?= esc($op['type_libelle']) ?></span></td>
                                <td><?= number_format((float) $op['montant'], 0, ',', ' ') ?> Ar</td>
                                <td class="fw-semibold"><?= number_format((float) $op['frais'], 0, ',', ' ') ?> Ar</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= view('layouts/footer') ?>
