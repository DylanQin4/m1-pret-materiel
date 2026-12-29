<h1 class="mb-4">Équipements</h1>

<form method="get" action="<?= url('/equipements') ?>" class="row g-2 align-items-end mb-4">
    <div class="md:col-6">
        <label for="q" class="form-label">Désignation</label>
        <input type="search" id="q" name="q" class="form-control" value="<?= e($recherche) ?>">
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
        <a href="<?= url('/equipements') ?>" class="btn btn-link">Réinitialiser</a>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr><th>Référence</th><th>Désignation</th><th>État</th><th>Action</th></tr>
        </thead>
        <tbody>
            <?php if (empty($equipements)): ?>
                <tr><td colspan="4" class="text-center">
                    <?= $filtre ? 'Aucun résultat pour cette recherche' : 'Aucun équipement' ?>
                </td></tr>
            <?php endif; ?>
            <?php foreach ($equipements as $eq): ?>
                <tr>
                    <td><?= e($eq['reference']) ?></td>
                    <td><?= e($eq['designation']) ?></td>
                    <td><span class="badge <?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
                    <td><a class="btn btn-sm btn-outline theme-primary" href="<?= url('/equipements/' . (int) $eq['id']) ?>">Voir</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>