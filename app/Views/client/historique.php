<?= view('layouts/header_client', ['titre' => $titre]) ?>

<h2 class="nova-page-title">Historique des operations</h2>
<p class="nova-page-subtitle">Toutes vos operations effectuees sur le numero <?= esc($client['telephone']) ?>.</p>

<div class="nova-card">
    <div class="card-body p-0">
        <?php if (empty($operations)): ?>
            <p class="text-muted p-4 mb-0 text-center">Aucune operation enregistree pour le moment.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-nova mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Contrepartie</th>
                            <th>Montant</th>
                            <th>Frais</th>
                            <th>Solde apres</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($operations as $op): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($op['date_transaction'])) ?></td>
                                <td><span class="badge badge-<?= esc($op['type_code']) ?>"><?= esc($op['type_libelle']) ?></span></td>
                                <td><?= !empty($op['contrepartie_telephone']) ? esc($op['contrepartie_telephone']) : '&mdash;' ?></td>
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
