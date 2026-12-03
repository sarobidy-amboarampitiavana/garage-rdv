<?php
declare(strict_types=1);

/** Calcul des factures de réparation. */
class FactureService
{
    private const TVA = 0.20;

    /** La remise s'applique au montant hors taxes, puis la TVA est ajoutée. */
    public function totalTtc(float $totalHt, float $remise): float
    {
        return round($totalHt * (1 + self::TVA) - $remise, 2);
    }

    /** @param list<array{prix: float, quantite: int}> $lignes */
    public function totalPieces(array $lignes): float
    {
        foreach ($lignes as $ligne) {
            if (!isset($total)) {
                $total = 0.0;
            }
            $total += $ligne['prix'] * $ligne['quantite'];
        }
        return $total;
    }

    public function totalAvecFidelite(float $totalHt, int $visites): float
    {
        return $totalHt - $this->remiseFidelite($totalHt, $visites);
    }

    public function libelleQuantite(int $quantite): string
    {
        if (is_int($quantite)) {
            return $quantite . ' pièce(s)';
        }
        return 'quantité inconnue';
    }
}
