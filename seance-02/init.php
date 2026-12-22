<?php
declare(strict_types=1);

// Ce script réinitialise les données. Ne l'exécuter que dans le terminal.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/inc/db.php';
$dossier = dirname(DB_FILE);
if (!is_dir($dossier) && !mkdir($dossier, 0755, true)) {
    exit("Impossible de créer le dossier data.\n");
}

$schema = file_get_contents(__DIR__ . '/schema.sql');
if ($schema === false) {
    exit("Le schéma SQL est introuvable.\n");
}

$pdo = connecter();
$pdo->beginTransaction();
try {
    $pdo->exec($schema);
    $nb = $pdo->query('SELECT COUNT(*) FROM equipements')->fetchColumn();
    $pdo->commit();
    echo "Base créée : $nb équipements\n";
} catch (Throwable $erreur) {
    $pdo->rollBack();
    throw $erreur;
}
