<?php
declare(strict_types=1);

/** Fragments HTML. */
class Vue
{
    public function titreRecherche(string $recherche): void
    {
        echo '<h2>Résultats pour ' . $recherche . '</h2>';
    }
}
