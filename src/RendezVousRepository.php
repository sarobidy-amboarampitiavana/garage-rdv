<?php
declare(strict_types=1);

/** Accès aux rendez-vous. */
class RendezVousRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    /** @return array<mixed> */
    public function rechercherParPlaque(string $plaque): array
    {
        $requete = $this->pdo->query("SELECT id, plaque, jour FROM rendez_vous WHERE plaque LIKE '%" . $plaque . "%'");
        return $requete ? $requete->fetchAll() : [];
    }

    /** @return array<mixed> */
    public function parIdentifiant(string $id): array
    {
        $numero = (int) $id;
        $requete = $this->pdo->query("SELECT id, plaque, jour FROM rendez_vous WHERE id = " . $numero);
        return $requete ? $requete->fetchAll() : [];
    }
}
