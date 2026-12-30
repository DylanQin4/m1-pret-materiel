<?php
$chemin = chemin_courant();
$menu = [
    '/equipements' => 'Équipements', 
    '/prets/nouveau' => 'Nouveau prêt'
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Application de prêt de matériel.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <link href="<?= url('/css/style.css') ?>" rel="stylesheet">
    <title><?= e($titre) ?></title>
</head>
<body>
    <nav class="navbar md:navbar-expand border-bottom">
        <div class="container">
            <a class="navbar-brand" href="<?= url('/') ?>"><?= e(NOM_APPLICATION) ?></a>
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
                        <?php foreach ($menu as $adresse => $libelle): ?>
                            <?php $actif = $chemin === $adresse || str_starts_with($chemin, $adresse . '/'); ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $actif ? 'active' : '' ?>" <?= $actif ? 'aria-current="page"' : '' ?> href="<?= url($adresse) ?>"><?= e($libelle) ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </dialog>
        </div>
    </nav>

    <main class="container my-4">
        <?= $contenu ?>
    </main>

    <footer class="container border-top py-3 mt-4 text-center text-sm fg-3">
        <p>© 2026 ITUniversity</p>
    </footer>
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
</body>
</html>