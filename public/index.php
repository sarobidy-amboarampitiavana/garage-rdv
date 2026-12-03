<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/Vue.php';

$page = (string) ($_GET['page'] ?? 'accueil');
(new Vue())->titreRecherche((string) ($_GET['q'] ?? ''));
include __DIR__ . '/../templates/' . $page . '.php';
