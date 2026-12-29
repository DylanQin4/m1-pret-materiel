<h1 class="mb-4">Nouveau prêt</h1>

<?php if ($erreurs): ?>
    <div class="alert theme-danger" role="alert">
        <ul>
            <?php foreach ($erreurs as $texte): ?>
                <li><?= e($texte) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if (empty($equipements)): ?>
    <p>Aucun équipement disponible</p>
    <a class="btn btn-outline theme-secondary" href="<?= url('/prets/nouveau') ?>">Actualiser</a>
<?php else: ?>
    <form action="<?= url('/prets/nouveau') ?>" method="post">
        <div class="mb-3">
            <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
            <input value="<?= e($valeurs['emprunteur']) ?>" class="form-control" type="text" id="emprunteur" name="emprunteur" required>
        </div>

        <div class="mb-3">
            <label class="form-label" for="email">E-mail</label>
            <input value="<?= e($valeurs['email']) ?>" class="form-control" type="email" id="email" name="email" required>
        </div>

        <div class="mb-3">
            <label class="form-label" for="equipement">Équipement</label>
            <select class="form-control" id="equipement" name="equipement_id" required>
                <option value="">-- Choisir un équipement --</option>
                <?php foreach ($equipements as $eq): ?>
                    <option value="<?= (int) $eq['id'] ?>" <?= (string) $eq['id'] === $valeurs['equipement_id'] ? 'selected' : '' ?>><?= e($eq['designation']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="row g-3 mb-3">
            <div class="md:col-6">
                <label class="form-label" for="date_sortie">Date de sortie</label>
                <input value="<?= e($valeurs['date_sortie']) ?>" class="form-control" type="date" id="date_sortie" name="date_sortie" required>
            </div>
            <div class="md:col-6">
                <label class="form-label" for="date_retour">Retour prévu</label>
                <input value="<?= e($valeurs['date_retour']) ?>" class="form-control" type="date" id="date_retour" name="date_retour" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label" for="remarques">Remarques</label>
            <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>
        </div>

        <button class="btn btn-solid theme-primary" type="submit">Enregistrer le prêt</button>
    </form>
<?php endif; ?>