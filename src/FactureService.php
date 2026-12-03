<?php
declare(strict_types=1);

/** Calcul des factures de réparation. */
class FactureService
{
    private const TVA = 0.20;

    /** La remise s'applique au montant hors taxes, puis la TVA est ajoutée. */
    public function totalTtc(float $totalHt, float $remise): float
    {
        return round(($totalHt - $remise) * (1 + self::TVA), 2);
    }
}
