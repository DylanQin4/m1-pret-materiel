<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Liste des appareils pour les emprunts.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <link href="css/style.css" rel="stylesheet">
    <title>Équipements | Prêt de matériel</title>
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
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href="liste.php">Équipements</a></li>
                        <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
                    </ul>
                </div>
            </dialog>
        </div>
    </nav>

    <main class="container my-4">
        <h1 class="mb-4">Équipements</h1>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>VP-001</td><td>Vidéo projecteur</td><td><span class="badge theme-success">Disponible</span></td>
                        <td><a class="btn btn-sm btn-outline theme-primary" href="detail.php">Voir</a></td>
                    </tr>
                    <tr>
                        <td>VP-002</td><td>Analyseurs de sang</td><td><span class="badge theme-success">Disponible</span></td>
                        <td><a class="btn btn-sm btn-outline theme-primary" href="detail.php">Voir</a></td>
                    </tr>
                    <tr>
                        <td>VP-003</td><td>Microscopes</td><td><span class="badge theme-danger">En panne</span></td>
                        <td><a class="btn btn-sm btn-outline theme-primary" href="detail.php">Voir</a></td>
                    </tr>
                    <tr>
                        <td>VP-004</td><td>Appareils de culture cellulaire</td><td><span class="badge theme-warning">Prêté</span></td>
                        <td><a class="btn btn-sm btn-outline theme-primary" href="detail.php">Voir</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

  <footer class="container border-top py-3 mt-4 text-center text-sm fg-3">
    <p>© 2026 ITUniversity</p>
  </footer>
  <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
</body>
</html>
