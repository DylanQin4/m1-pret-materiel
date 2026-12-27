<?php 
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$equipement_id = $_GET['id'] ?? null;
$equipement_id = filter_var($equipement_id, FILTER_VALIDATE_INT);

$stmt_eq = $pdo->prepare("SELECT * FROM equipements WHERE id = ?");
$stmt_eq->execute([$equipement_id]);
$equipement = $stmt_eq->fetch();

if (empty($equipement)) {
    http_response_code(404);
}

$stmt_history = $pdo->prepare("SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC");
$stmt_history->execute([$equipement_id]);
$historyEmprunts = $stmt_history->fetchAll();


$couleurs = [
    'Disponible' => 'theme-success',
    'Prêté'      => 'theme-warning',
    'En panne'   => 'theme-danger',
];

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Informations sur un appareil et ses emprunts.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <link href="css/style.css" rel="stylesheet">
    <title><?= !empty($equipement) ? e($equipement['reference']) . ' | ' . e($equipement['designation']) : "L'equipement n'existe pas" ?></title>
</head>
<body>
    <nav class="navbar md:navbar-expand border-bottom">
        <div class="container">
            <a class="navbar-brand" href="index.php">Prêt de matériel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#menu" aria-controls="menu" aria-label="Ouvrir la navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <dialog class="md:drawer drawer-end" id="menu" aria-labelledby="menu-titre">
                <div class="drawer-header">
                    <h2 class="drawer-title" id="menu-titre">Menu</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Fermer"></button>
                </div>
                <div class="drawer-body">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a class="nav-link active" aria-current="true" href="liste.php">Équipements</a></li>
                        <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
                    </ul>
                </div>
            </dialog>
        </div>
    </nav>

    <main class="container my-4">
        <p><a href="liste.php">← Retour à la liste</a></p>

        <?php if (empty($equipement)): ?>
            <h1>L'equipement n'existe pas</h1>
        <?php else: ?>
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h1 class="mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
                        <span class="badge <?= $couleurs[$equipement['etat']] ?? 'theme-secondary' ?>"><?= e($equipement['etat']) ?></span>
                    </div>
                    <?php if ($equipement['etat'] == 'Disponible'): ?>
                        <a class="btn btn-solid theme-primary" href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>">Emprunter</a>
                    <?php endif; ?>
                </div>
            </div>

            <h2>Historique des prêts</h2>
            <?php if (!empty($historyEmprunts)): ?>
                <ul>
                    <?php foreach ($historyEmprunts as $emp): ?>
                        <li><?= e($emp['emprunteur']) ?> · <?= e($emp['date_sortie']) ?> → <?= e($emp['date_retour_prevue']) ?><?= $emp['date_retour_effective'] != null ? ' · Rendu le: '. e($emp['date_retour_effective']) : null ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Aucun pret</p>
            <?php endif; ?>
        <?php endif; ?>
    </main>

  <footer class="container border-top py-3 mt-4 text-center text-sm fg-3">
    <p>© 2026 ITUniversity</p>
  </footer>
  <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
</body>
</html>
