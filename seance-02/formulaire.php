<?php
declare(strict_types=1);
require __DIR__ . '/inc/db.php';

date_default_timezone_set('Indian/Antananarivo');
session_name("PRETSEANCE02");
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
$_SESSION['jeton'] ??= bin2hex(random_bytes(32));

if (!is_file(DB_FILE)) {
    http_response_code(503);
    exit('Base absente. Exécutez php init.php dans le dossier seance-02.');
}
$pdo = connecter();

function champ(array $source, string $cle): string
{
    return is_string($source[$cle] ?? null) ? trim($source[$cle]) : '';
}

function identifiant(string $valeur): int
{
    return (int) filter_var($valeur, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
}

function dateValide(string $valeur): bool
{
    if (!preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D', $valeur, $m)) {
        return false;
    }
    return checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
}

function verifierJeton(): void
{
    if (!hash_equals($_SESSION['jeton'], champ($_POST, 'jeton'))) {
        http_response_code(403);
        exit('Session expirée. Rechargez le formulaire avant de recommencer.');
    }
}

$envoi = $_SERVER['REQUEST_METHOD'] === 'POST';
$nom = champ($_POST, 'emprunteur');
$email = champ($_POST, 'email');
$sortie = champ($_POST, 'date_sortie');
$retour = champ($_POST, 'date_retour');
$remarques = champ($_POST, 'remarques');
$id = identifiant(champ($envoi ? $_POST : $_GET, 'equipement'));
$erreurs = [];

function disponibles(PDO $pdo): array
{
    $sql = "SELECT id, reference, designation FROM equipements
            WHERE etat = 'Disponible' ORDER BY reference";
    return $pdo->query($sql)->fetchAll();
}

$materiel = disponibles($pdo);
$ids = array_map('intval', array_column($materiel, 'id'));
if ($envoi) {
    verifierJeton();
    if ($nom === '') {
        $erreurs[] = 'Indiquez le nom de l’emprunteur.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'Saisissez une adresse e-mail valide.';
    }
    if (!dateValide($sortie)) {
        $erreurs[] = 'Indiquez une date de sortie valide.';
    }
    if (!dateValide($retour)) {
        $erreurs[] = 'Indiquez une date de retour valide.';
    }
    if (dateValide($sortie) && dateValide($retour) && $retour < $sortie) {
        $erreurs[] = 'Le retour prévu ne peut pas précéder la date de sortie.';
    }
    if (!in_array($id, $ids, true)) {
        $erreurs[] = 'Choisissez un équipement disponible.';
    }

    if (!$erreurs) {
        try {
            $pdo->beginTransaction();

            // Revérifie la disponibilité au moment exact de la modification.
            $reservation = $pdo->prepare("UPDATE equipements SET etat = 'Prêté'
                                         WHERE id = ? AND etat = 'Disponible'");
            $reservation->execute([$id]);
            if ($reservation->rowCount() !== 1) {
                throw new DomainException('Cet équipement vient d’être emprunté.');
            }

            $ajout = $pdo->prepare('INSERT INTO prets
                (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                VALUES (?, ?, ?, ?, ?, ?)');
            $ajout->execute([$id, $nom, $email, $sortie, $retour, $remarques]);
            $pdo->commit();
            $_SESSION['pret_confirme'] = $id;
            header('Location: detail.php?id=' . $id, true, 303);
            exit;
        } catch (Throwable $erreur) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreurs[] = $erreur instanceof DomainException
                ? $erreur->getMessage() : 'Le prêt n’a pas été enregistré. Réessayez.';
            $materiel = disponibles($pdo);
        }
    }
    if ($erreurs) {
        http_response_code(422);
    }
} elseif (isset($_GET['equipement']) && !in_array($id, $ids, true)) {
    $erreurs[] = 'L’équipement demandé est introuvable ou indisponible.';
}

?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nouveau prêt | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary d-flex flex-column min-vh-100">
  <header class="bg-body border-bottom">
    <nav class="navbar navbar-expand-md py-3" aria-label="Navigation principale">
      <div class="container">
        <a class="navbar-brand fw-bold fs-5 d-flex align-items-center gap-2 me-0" href="index.php">
          <span class="bg-primary text-white rounded-3 p-2 d-inline-flex"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7l9-5 9 5v10l-9 5-9-5z M3 7l9 5 9-5 M12 12v10 M7.5 4.5l9 5"/></svg></span>
          Prêt de matériel
        </a>
        <div class="d-flex gap-2 ms-auto order-md-last align-items-center">
          <button class="btn btn-outline-secondary rounded-circle d-inline-flex p-2" id="theme" type="button" aria-label="Mode sombre" title="Mode sombre" aria-pressed="false"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.6 14a9 9 0 0 1-10.7-11 9.2 9.2 0 1 0 10.7 11z"/></svg></button>
          <button type="button" class="navbar-toggler border-0 px-1" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Afficher ou masquer la navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
        </div>
        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav ms-auto me-md-4 gap-md-3">
            <li class="nav-item"><a class="nav-link" href="liste.php">Équipements</a></li>
            <li class="nav-item"><a class="nav-link active fw-semibold text-primary-emphasis" aria-current="page" href="formulaire.php">Nouveau prêt</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
  <main class="container flex-grow-1 py-4 py-md-5">
    <div class="row justify-content-center">
      <div class="col-lg-9 col-xl-8">
        <a class="link-secondary text-decoration-none small d-inline-flex align-items-center gap-2 mb-4" href="liste.php"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 12H4m7-7-7 7 7 7"/></svg> Retour à la liste</a>
        <h1 class="fw-bold mb-4">Nouveau prêt</h1>
        <?php if ($erreurs): ?>
          <div role="alert" class="alert alert-danger">
            <ul class="mb-0">
              <?php foreach ($erreurs as $erreur): ?>
                <li><?= e($erreur) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>
        <?php if (!$materiel): ?>
          <p class="alert alert-warning">Aucun équipement disponible.</p>
        <?php endif; ?>
        <form action="formulaire.php" method="post" class="bg-body rounded-4 border shadow-sm p-3 p-sm-4" novalidate>
          <input type="hidden" name="jeton" value="<?= e($_SESSION['jeton']) ?>">
          <fieldset>
            <legend class="fs-5 fw-semibold mb-3">Emprunteur</legend>
            <label class="form-label" for="emprunteur">Nom de l’emprunteur</label>
            <input class="form-control mb-3" type="text" id="emprunteur" name="emprunteur" autocomplete="name" value="<?= e($nom) ?>" required>
            <label class="form-label" for="email">E-mail</label>
            <input class="form-control" type="email" id="email" name="email" autocomplete="email" value="<?= e($email) ?>" required>
          </fieldset>
          <hr class="my-4">
          <fieldset>
            <legend class="fs-5 fw-semibold mb-3">Matériel et dates</legend>
            <label class="form-label" for="equipement">Équipement</label>
            <select class="form-select mb-3" id="equipement" name="equipement" required>
              <option value="">Choisir un équipement disponible</option>
              <?php foreach ($materiel as $eq): ?>
                <option value="<?= (int) $eq['id'] ?>" <?= $id === (int) $eq['id'] ? 'selected' : '' ?>>
                  <?= e($eq['designation']) ?> · <?= e($eq['reference']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label" for="date_sortie">Date de sortie</label>
                <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?= e($sortie) ?>" required>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="date_retour">Retour prévu</label>
                <input class="form-control" type="date" id="date_retour" name="date_retour" value="<?= e($retour) ?>" required>
              </div>
            </div>
            <label class="form-label" for="remarques">Remarques <span class="text-body-secondary">(facultatif)</span></label>
            <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($remarques) ?></textarea>
          </fieldset>
          <div class="d-grid d-sm-flex justify-content-sm-end mt-4">
            <button class="btn btn-primary px-4 py-2" type="submit" <?= !$materiel ? 'disabled' : '' ?>>Enregistrer le prêt</button>
          </div>
        </form>
      </div>
    </div>
  </main>
  <footer class="border-top text-center text-body-secondary small py-4">© 2026 ITUniversity</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>
