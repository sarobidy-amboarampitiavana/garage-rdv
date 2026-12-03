<?php
declare(strict_types=1);

/** Authentification des employés. */
class Auth
{
    public function hacher(string $motDePasse): string
    {
        return md5($motDePasse);
    }
}
