<?= view('layouts/header_client', ['titre' => $titre]) ?>

<h2 class="nova-page-title">Bonjour, <?= esc($client['telephone']) ?></h2>
<p class="nova-page-subtitle">Voici un aperçu de votre compte FlexyMoney.</p>

<div class="row g-4">
    <div class="col-12 col-lg-5">
        <div class="nova-balance-card h-100">
            <div class="nova-balance-label"><i class="bi bi-wallet2"></i> Solde disponible</div>
            <p class="nova-balance-amount"><?= number_format((float) $client['solde'], 0, ',', ' ') ?> Ar</p>
            <p class="mb-0 mt-3 small opacity-75">Numero : <?= esc($client['telephone']) ?></p>
            <p class="mb-0 small opacity-75">Client depuis le <?= date('d/m/Y', strtotime($client['date_creation'])) ?></p>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <a href="<?= site_url('client/depot') ?>" class="nova-action">
                    <div class="nova-action-icon bg-icon-depot"><i class="bi bi-plus-lg"></i></div>
                    Depot
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="<?= site_url('client/retrait') ?>" class="nova-action">
                    <div class="nova-action-icon bg-icon-retrait"><i class="bi bi-dash-lg"></i></div>
                    Retrait
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="<?= site_url('client/transfert') ?>" class="nova-action">
                    <div class="nova-action-icon bg-icon-transfert"><i class="bi bi-arrow-left-right"></i></div>
                    Transfert
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="<?= site_url('client/historique') ?>" class="nova-action">
                    <div class="nova-action-icon bg-icon-histo"><i class="bi bi-clock-history"></i></div>
                    Historique
                </a>
            </div>
        </div>
    </div>
</div>

<div class="nova-card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history"></i> Dernieres operations</span>
        <a href="<?= site_url('client/historique') ?>" class="small text-decoration-none">Voir tout <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($dernieresOperations)): ?>
            <p class="text-muted p-4 mb-0 text-center">Aucune operation pour le moment.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-nova mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Montant</th>
                            <th>Frais</th>
                            <th>Solde apres</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dernieresOperations as $op): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($op['date_transaction'])) ?></td>
                                <td><span class="badge badge-<?= esc($op['type_code']) ?>"><?= esc($op['type_libelle']) ?></span></td>
                                <td><?= number_format((float) $op['montant'], 0, ',', ' ') ?> Ar</td>
                                <td><?= number_format((float) $op['frais'], 0, ',', ' ') ?> Ar</td>
                                <td><?= number_format((float) $op['solde_apres'], 0, ',', ' ') ?> Ar</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= view('layouts/footer') ?>
