<?= view('layouts/header_admin', ['titre' => $titre]) ?>

<h2 class="nova-page-title">Montants total a envoyer</h2>
<p class="nova-page-subtitle">Vue synthese du montant cumule envoye par client pour les transferts.</p>

<div class="nova-card">
    <div class="card-header"><i class="bi bi-cash-coin"></i> Totaux par operateur / client</div>
    <div class="card-body">
        <?php if (empty($rows)): ?>
            <p class="text-muted mb-0">Aucune donnees disponible.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-nova mb-0">
                    <thead>
                        <tr>
                            <th>Operateur</th>
                            <th>Montant total a envoyer</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $row): ?>
                            <tr>
                                <td><?= esc($row['nom_operateur'] ?? 'Inconnu') ?></td>
                                <td><?= number_format((float) $row['montant_total_envoye'], 0, ',', ' ') ?> Ar</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= view('layouts/footer') ?>
