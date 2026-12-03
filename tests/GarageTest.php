<?php
declare(strict_types=1);

// Tests sans framework ni base : php tests/GarageTest.php
// Sur la branche develop, ces tests échouent tant que les problèmes correspondants ne sont pas corrigés.
require_once __DIR__ . '/../src/Planning.php';
require_once __DIR__ . '/../src/FactureService.php';
require_once __DIR__ . '/../src/Auth.php';
require_once __DIR__ . '/../src/Upload.php';
require_once __DIR__ . '/../src/Vue.php';
require_once __DIR__ . '/../src/Statistiques.php';

function verifier(string $nom, callable $test): bool
{
    try {
        $ok = (bool) $test();
        $detail = '';
    } catch (Throwable $e) {
        $ok = false;
        $detail = '  (' . get_class($e) . ' : ' . $e->getMessage() . ')';
    }
    echo ($ok ? 'OK    ' : 'ECHEC ') . $nom . $detail . PHP_EOL;
    return $ok;
}

$resultats = [
    verifier('creneau chevauchant refusé', fn () => !(new Planning())->creneauDisponible([['debut' => 600, 'fin' => 660]], 570, 630)),
    verifier('durée de la vidange numérique', fn () => (new Planning())->dureeStandard('vidange') === 30),
    verifier('remise avant TVA', fn () => (new FactureService())->totalTtc(100.0, 10.0) === 108.0),
    verifier('total sans aucune pièce', fn () => (new FactureService())->totalPieces([]) === 0.0),
    verifier('remise fidélité calculable', fn () => (new FactureService())->totalAvecFidelite(100.0, 5) <= 100.0),
    verifier('taux sans rendez-vous', fn () => (new Statistiques())->tauxAnnulation(0) === 0.0),
    verifier('mot de passe haché sûrement', fn () => password_verify('essai', (new Auth())->hacher('essai'))),
    verifier('fichier PHP refusé', fn () => !(new Upload())->nomAccepte('porte.php')),
    verifier('recherche échappée', function () {
        ob_start();
        (new Vue())->titreRecherche('<script>');
        return !str_contains((string) ob_get_clean(), '<script>');
    }),
];

$echecs = count(array_filter($resultats, fn ($ok) => !$ok));
echo PHP_EOL . $echecs . ' échec(s) sur ' . count($resultats) . PHP_EOL;
exit($echecs > 0 ? 1 : 0);
