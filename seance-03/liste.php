<?php
require_once __DIR__ . '/src/db.php';
require_once __DIR__ . '/src/helpers.php';

$pdo = connecter();

$search = $_GET['q'] ?? '';
$etat = $_GET['etat'] ?? '';

$conditions = [];
$params = [];

$etats = ['Disponible', 'Prêté', 'En panne'];

if (!in_array($etat, $etats, true)) {
    $etat = '';
}

if ($search !== '') {
    $conditions[] = 'designation LIKE ?';
    $params[] = '%' . $search . '%';
}

if ($etat !== '') {
    $conditions[] = 'etat = ?';
    $params[] = $etat;
}

$sql = 'SELECT * FROM equipements';
if ($conditions) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}
$sql .= ' ORDER BY reference';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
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

        <form method="get" action="liste.php" class="row g-2 align-items-end mb-4">
            <div class="md:col-6">
                <label for="q" class="form-label">Désignation</label>
                <input type="search" id="q" name="q" class="form-control" value="<?= e($search) ?>">
            </div>
            <div class="md:col-3">
                <label for="etat" class="form-label">État</label>
                <select id="etat" name="etat" class="form-control">
                    <option value="">Tous les états</option>
                    <?php foreach ($etats as $option): ?>
                        <option value="<?= e($option) ?>" <?= $option === $etat ? 'selected' : '' ?>><?= e($option) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="md:col-3">
                <button type="submit" class="btn btn-outline theme-primary">Rechercher</button>
                <a href="liste.php" class="btn btn-link">Réinitialiser</a>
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
                            <?= $conditions ? 'Aucun resultat pour cette recherche' : 'Aucun equipement' ?>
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
