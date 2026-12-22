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

function dateFr(string $iso): string
{
    return implode('/', array_reverse(explode('-', $iso)));
}


// Le paramètre id doit être un entier strictement positif.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
$eq = false;
$prets = [];
if ($id !== false && $id !== null) {
    $requete = $pdo->prepare('SELECT id, reference, designation, etat FROM equipements WHERE id = ?');
    $requete->execute([$id]);
    $eq = $requete->fetch();
}

if (!$eq) {
    http_response_code(404);
    $titre = 'Équipement introuvable';
} else {
    $titre = $eq['designation'];
    $couleur = match ($eq['etat']) {
        'Disponible' => 'success',
        'Prêté' => 'warning',
        'En panne' => 'danger',
        default => 'secondary',
    };

    $historique = $pdo->prepare('SELECT id, emprunteur, date_sortie, date_retour_prevue,
        date_retour_effective, remarques FROM prets
        WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $historique->execute([$id]);
    $prets = $historique->fetchAll();
}

// Le message n’apparaît qu’une fois après l’enregistrement.
$confirmation = $eq && ($_SESSION['pret_confirme'] ?? null) === $id;
unset($_SESSION['pret_confirme']);
$retour = null;
if ($eq && ($_SESSION['retour']['id'] ?? null) === $id) {
    $retour = $_SESSION['retour'];
    unset($_SESSION['retour']);
}
$actif = 'detail';
require __DIR__ . '/inc/header.php';
?>
  <main class="container flex-grow-1 py-4 py-md-5">
    <div class="row justify-content-center">
      <div class="col-lg-9 col-xl-8">
        <a class="link-secondary text-decoration-none small d-inline-flex align-items-center gap-2 mb-4" href="liste.php"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 12H4m7-7-7 7 7 7"/></svg> Retour à la liste</a>
        <?php if (!$eq): ?>
          <h1 class="fw-bold mb-3">Équipement introuvable</h1>
          <p class="alert alert-warning">L’identifiant est absent, invalide ou inconnu.</p>
        <?php else: ?>
          <?php if ($confirmation): ?>
            <p class="alert alert-success" role="status">Le prêt a été enregistré.</p>
          <?php endif; ?>
          <?php if ($retour): ?>
            <p class="alert <?= $retour['succes'] ? 'alert-success' : 'alert-warning' ?>" role="status">
              <?= e($retour['message']) ?>
            </p>
          <?php endif; ?>
          <div class="card rounded-4 shadow-sm my-4">
            <div class="card-body p-4">
              <div class="d-flex justify-content-between align-items-center">
                <span class="font-monospace text-body-secondary"><?= e($eq['reference']) ?></span>
                <span class="badge rounded-pill p-2 bg-<?= $couleur ?>-subtle text-<?= $couleur ?>-emphasis">
                  <span class="text-<?= $couleur ?>" aria-hidden="true">●</span> <?= e($eq['etat']) ?>
                </span>
              </div>
              <h1 class="fw-bold mt-2 mb-3 text-break"><?= e($eq['designation']) ?></h1>
              <?php if ($eq['etat'] === 'Disponible'): ?>
                <a class="btn btn-primary px-4" href="formulaire.php?equipement=<?= $id ?>">Emprunter</a>
              <?php else: ?>
                <p class="text-body-secondary mb-0">Cet équipement est indisponible pour le moment.</p>
              <?php endif; ?>
            </div>
          </div>
          <section class="border bg-body rounded-4 p-4">
            <h2 class="fs-5 fw-semibold mb-3">Historique des prêts</h2>
            <?php if (!$prets): ?>
              <p class="text-body-secondary mb-0">Aucun prêt enregistré.</p>
            <?php endif; ?>
            <ul class="list-group list-group-flush">
              <?php foreach ($prets as $pret): ?>
                <li class="list-group-item px-0 py-3">
                  <div class="d-flex justify-content-between gap-3 flex-wrap align-items-center">
                    <strong class="text-break"><?= e($pret['emprunteur']) ?></strong>
                    <?php if ($pret['date_retour_effective'] !== null): ?>
                      <span class="text-success-emphasis">Rendu le <?= e(dateFr($pret['date_retour_effective'])) ?></span>
                    <?php else: ?>
                      <span class="badge text-bg-warning">En cours</span>
                    <?php endif; ?>
                  </div>
                  <p class="my-2 small text-body-secondary">
                    Sortie le <?= e(dateFr($pret['date_sortie'])) ?> · Retour prévu le <?= e(dateFr($pret['date_retour_prevue'])) ?>
                  </p>
                  <?php if ($pret['remarques'] !== null && $pret['remarques'] !== ''): ?>
                    <p class="text-break mb-1"><?= nl2br(e($pret['remarques'])) ?></p>
                  <?php endif; ?>
                  <?php if ($pret['date_retour_effective'] === null): ?>
                    <form method="post" action="retour.php" class="mt-3">
                      <input type="hidden" name="pret_id" value="<?= (int) $pret['id'] ?>">
                      <input type="hidden" name="jeton" value="<?= e($_SESSION['jeton']) ?>">
                      <button type="submit" class="btn btn-success">
                        Enregistrer le retour
                      </button>
                    </form>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </section>
        <?php endif; ?>
      </div>
    </div>
  </main>
<?php require __DIR__ . '/inc/footer.php'; ?>
