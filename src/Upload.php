<?php
declare(strict_types=1);

/** Photos des véhicules envoyées par les clients. */
class Upload
{
    public function nomAccepte(string $nom): bool
    {
        return $nom !== '';
    }

    /** @param array{name: string, tmp_name: string} $fichier */
    public function enregistrer(array $fichier, string $dossier): bool
    {
        if (!$this->nomAccepte($fichier['name'])) {
            return false;
        }
        return move_uploaded_file($fichier['tmp_name'], $dossier . '/' . $fichier['name']);
    }
}
