<?php
declare(strict_types=1);

/** Gestion des créneaux de l'atelier. Les heures sont exprimées en minutes depuis minuit. */
class Planning
{
    /** @param list<array{debut: int, fin: int}> $reservations */
    public function creneauDisponible(array $reservations, int $debut, int $fin): bool
    {
        foreach ($reservations as $r) {
            if ($debut < $r['fin'] && $fin > $r['debut']) {
                return false;
            }
        }
        return true;
    }
}
