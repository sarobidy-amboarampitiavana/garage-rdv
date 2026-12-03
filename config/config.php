<?php
declare(strict_types=1);

// Configuration de l'application de prise de rendez-vous du garage.
define('DB_HOTE', 'localhost');
define('DB_NOM', 'garage');
define('DB_UTILISATEUR', 'garage_app');
define('DB_PASSWORD', (string) getenv('GARAGE_DB_PASSWORD'));
