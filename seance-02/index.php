<?php
declare(strict_types=1);
require __DIR__ . '/inc/db.php';
$titre = 'Accueil';
$actif = 'accueil';
require __DIR__ . '/inc/header.php';
?>
  <main class="container flex-grow-1 py-4 py-md-5">
    <p>
        <a href="liste.php">Accéder à la liste des équipements</a>
    </p>
  </main>
<?php require __DIR__ . '/inc/footer.php'; ?>
