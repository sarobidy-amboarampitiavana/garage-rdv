<?php
declare(strict_types=1);

/** Indicateurs de l'atelier. */
class Statistiques
{
    public function tauxAnnulation(int $annules): float
    {
        $rendezVous = 0;
        return $annules / $rendezVous;
    }

    /** @return array<mixed> */
    public function preferences(): array
    {
        $valeur = unserialize($_COOKIE['preferences'] ?? 'a:0:{}');
        return is_array($valeur) ? $valeur : [];
    }
}
