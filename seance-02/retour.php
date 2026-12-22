<?php
declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Utilisez le bouton de retour sur la fiche du matériel.');
}

require __DIR__ . '/inc/db.php';
date_default_timezone_set('Indian/Antananarivo');
session_name('PRETSEANCE02');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

$jeton = $_POST['jeton'] ?? null;
if (!isset($_SESSION['jeton']) || !is_string($jeton) || !hash_equals($_SESSION['jeton'], $jeton)) {
    http_response_code(403);
    exit('Session expirée. Rechargez la fiche avant de recommencer.');
}

$pretId = filter_input(INPUT_POST, 'pret_id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
if (!$pretId) {
    http_response_code(400);
    exit('Identifiant de prêt invalide.');
}
if (!is_file(DB_FILE)) {
    http_response_code(503);
    exit('La base de données est absente.');
}

function afficherRetour(int $id, string $message, bool $succes): never
{
    $_SESSION['retour'] = ['id' => $id, 'message' => $message, 'succes' => $succes];
    header('Location: detail.php?id=' . $id, true, 303);
    exit;
}

// Le prêt détermine le matériel à libérer.
$pdo = connecter();
$lecture = $pdo->prepare('SELECT equipement_id, date_sortie FROM prets WHERE id = ?');
$lecture->execute([$pretId]);
$pret = $lecture->fetch();
$lecture->closeCursor();
if (!$pret) {
    http_response_code(404);
    exit('Prêt introuvable.');
}
$id = (int) $pret['equipement_id'];
$jour = date('Y-m-d');
if ($jour < $pret['date_sortie']) {
    afficherRetour($id, 'Retour impossible avant la date de sortie.', false);
}

try {
    $pdo->beginTransaction();

    // Un second envoi ne doit pas modifier un prêt déjà clôturé.
    $retour = $pdo->prepare('UPDATE prets SET date_retour_effective = ?
        WHERE id = ? AND equipement_id = ? AND date_retour_effective IS NULL');
    $retour->execute([$jour, $pretId, $id]);
    if ($retour->rowCount() !== 1) {
        throw new DomainException('Ce prêt a déjà été clôturé. Vérifiez l’historique.');
    }

    $liberer = $pdo->prepare("UPDATE equipements SET etat = 'Disponible'
                              WHERE id = ? AND etat = 'Prêté'");
    $liberer->execute([$id]);
    if ($liberer->rowCount() !== 1) {
        throw new DomainException('Retour annulé. Vérifiez l’état du matériel.');
    }

    $pdo->commit();
} catch (Throwable $erreur) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $message = $erreur instanceof DomainException
        ? $erreur->getMessage() : 'Impossible de valider le retour. Réessayez.';
    afficherRetour($id, $message, false);
}

afficherRetour($id, 'Retour enregistré. Le matériel est de nouveau disponible.', true);
