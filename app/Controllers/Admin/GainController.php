<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Config\Database;

class GainController extends BaseController
{
    private function getOperateurIdPourTelephone(string $telephone, $db): ?int
    {
        $prefixes = $db->table('operateur_prefixes')
            ->where('actif', 1)
            ->orderBy('prefixe', 'DESC')
            ->get()
            ->getResultArray();

        foreach ($prefixes as $prefixe) {
            if (str_starts_with($telephone, $prefixe['prefixe'])) {
                return (int) $prefixe['operateur_id'];
            }
        }

        return null;
    }

    public function index(): string
    {
        $db = Database::connect();

        $gains = $db->table('v_gains_par_type')->get()->getResultArray();
        $totalGains = array_sum(array_column($gains, 'total_frais'));

        $gainsParCategorie = [
            'retrait' => 0.0,
            'transfert_meme_operateur' => 0.0,
            'transfert_autre_operateur' => 0.0,
        ];

        $dernieresOperations = $db->table('transactions tr')
            ->select('tr.*, c.telephone AS client_telephone, c2.telephone AS contrepartie_telephone, t.libelle AS type_libelle, t.code AS type_code')
            ->join('clients c', 'c.id = tr.client_id')
            ->join('clients c2', 'c2.id = tr.client_contrepartie_id', 'left')
            ->join('types_operation t', 't.id = tr.type_operation_id')
            ->where('tr.frais >', 0)
            ->orderBy('tr.date_transaction', 'DESC')
            ->limit(20)
            ->get()
            ->getResultArray();

        foreach ($dernieresOperations as $op) {
            if ((string) ($op['type_code'] ?? '') === 'retrait') {
                $gainsParCategorie['retrait'] += (float) $op['frais'];
                continue;
            }

            if ((string) ($op['type_code'] ?? '') === 'transfert') {
                $operateurExpediteur = $this->getOperateurIdPourTelephone((string) ($op['client_telephone'] ?? ''), $db);
                $operateurDestinataire = $this->getOperateurIdPourTelephone((string) ($op['contrepartie_telephone'] ?? ''), $db);

                if ($operateurExpediteur !== null && $operateurDestinataire !== null && $operateurExpediteur === $operateurDestinataire) {
                    $gainsParCategorie['transfert_meme_operateur'] += (float) $op['frais'];
                } else {
                    $gainsParCategorie['transfert_autre_operateur'] += (float) $op['frais'];
                }
            }
        }

        return view('admin/gains', [
            'titre' => 'Situation des gains',
            'gains' => $gains,
            'gainsParCategorie' => $gainsParCategorie,
            'totalGains' => $totalGains,
            'dernieresOperations' => $dernieresOperations,
        ]);
    }
}
