<?= view('layouts/header_client', ['titre' => $titre]) ?>

<h2 class="nova-page-title">Effectuer un transfert</h2>
<p class="nova-page-subtitle">Envoyez de l'argent vers un ou plusieurs comptes FlexyMoney. Vous pouvez répartir le montant de façon égale ou personnalisée, et choisir si les frais seront à la charge du destinataire.</p>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-7">
        <div class="nova-card">
            <div class="card-header"><i class="bi bi-arrow-left-right"></i> Nouveau transfert</div>
            <div class="card-body p-4">
                <p class="mb-3">Solde actuel : <strong><?= number_format((float) $client['solde'], 0, ',', ' ') ?> Ar</strong></p>
                <?= form_open('client/transfert') ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Numeros des destinataires</label>
                        <textarea name="telephone_destinataire" class="form-control" rows="3" placeholder="0409876543, 0201234567, 0347869732" required autofocus><?= esc(old('telephone_destinataire')) ?></textarea>
                        <div class="form-text">Vous pouvez envoyer vers un compte FlexyMoney ou vers un numéro externe comme Airtel. Les frais, commissions et total à payer seront affichés après validation.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Montant global a transferer (Ar)</label>
                        <input type="number" min="1" step="1" name="montant" class="form-control form-control-lg" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Repartition</label>
                        <select name="mode_repartition" id="mode_repartition" class="form-select">
                            <option value="egal">Repartition egale</option>
                            <option value="personnalisee">Montants personnalises</option>
                        </select>
                    </div>
                    <div id="montants-personnalises" class="d-none">
                        <label class="form-label fw-semibold">Montants par destinataire</label>
                        <div id="liste-montants"></div>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="payer_frais_destinataire" id="payer_frais_destinataire" value="1">
                        <label class="form-check-label" for="payer_frais_destinataire">Le destinataire paye ses frais de retrait</label>
                    </div>
                    <button type="submit" class="btn btn-nova w-100 btn-lg">
                        <i class="bi bi-check2-circle"></i> Confirmer le transfert
                    </button>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<script>
    const modeSelect = document.getElementById('mode_repartition');
    const customBox = document.getElementById('montants-personnalises');
    const list = document.getElementById('liste-montants');

    function renderAmounts() {
        const textarea = document.querySelector('textarea[name="telephone_destinataire"]');
        const numbers = textarea.value.split(/[,;\n]+/).filter(Boolean).length;
        list.innerHTML = '';
        for (let i = 0; i < numbers; i++) {
            const group = document.createElement('div');
            group.className = 'input-group mb-2';
            group.innerHTML = '<span class="input-group-text">Destinataire ' + (i + 1) + '</span><input type="number" min="1" step="1" name="montant_destinataire[]" class="form-control" required>';
            list.appendChild(group);
        }
    }

    modeSelect.addEventListener('change', function () {
        customBox.classList.toggle('d-none', this.value !== 'personnalisee');
        if (this.value === 'personnalisee') {
            renderAmounts();
        }
    });
    document.querySelector('textarea[name="telephone_destinataire"]').addEventListener('input', function () {
        if (modeSelect.value === 'personnalisee') {
            renderAmounts();
        }
    });
</script>

<?= view('layouts/footer') ?>
