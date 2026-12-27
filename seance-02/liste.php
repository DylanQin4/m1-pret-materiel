<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$search = $_GET['q'] ?? '';

$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
$stmt->execute(['%' . $search . '%']);
$equipements = $stmt->fetchAll();

$couleurs = [
    'Disponible' => 'theme-success',
    'Prêté'      => 'theme-warning',
    'En panne'   => 'theme-danger',
];
?>
<?php
$title = "Équipements | Prêt de matériel";
$description = "Liste des appareils pour les emprunts.";
$activePage = "liste.php";
?>
<?php include __DIR__ . '/inc/header.php'; ?>

    <main class="container my-4">
        <h1 class="mb-4">Équipements</h1>

        <form method="get" action="liste.php" class="mb-4">
            <label for="q" class="form-label">Rechercher un équipement</label>
            <div class="input-group">
                <input type="search" id="q" name="q" class="form-control" value="<?= e($search) ?>">
                <button type="submit" class="btn btn-outline theme-primary">Rechercher</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($equipements)): ?>
                        <tr><td colspan="4" class="text-center">
                            <?= $search === '' ? 'Aucun équipement' : 'Aucun résultat pour « ' . e($search) . ' »' ?>
                        </td></tr>
                    <?php else: ?>
                        <?php foreach ($equipements as $eq): ?>
                            <tr>
                                <td><?= e($eq['reference']) ?></td>
                                <td><?= e($eq['designation']) ?></td>
                                <td>
                                    <span class="badge <?= $couleurs[$eq['etat']] ?? 'theme-secondary' ?>">
                                        <?= e($eq['etat']) ?>
                                    </span>
                                </td>
                                <td><a class="btn btn-sm btn-outline theme-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

<?php include __DIR__ . '/inc/footer.php'; ?>
