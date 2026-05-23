<?php
require_once __DIR__ . "/../traitements/requete.php";

$niveaux = getNiveaux();
$nb      = count($niveaux);
$max     = 5;
$complet = ($nb >= $max);
?>

<h1 class="mt-4">Niveaux de formation</h1>

<?php if ($complet) : ?>
    <div class="alert alert-warning">
        <strong>Limite atteinte.</strong>
        Le nombre maximum de niveaux est <strong><?= $max ?></strong>.
        Supprimez un niveau existant pour pouvoir en ajouter un nouveau.
    </div>
<?php else : ?>
    <div class="card mb-4">
        <div class="card-header bg-light">
            <strong>Ajouter un niveau</strong>
            <span class="text-muted small ms-2">(<?= $nb ?> / <?= $max ?>)</span>
        </div>
        <div class="card-body">
            <form method="POST" action="traitements/action.php">
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label">Libellé du niveau</label>
                        <input type="text" name="libelle" class="form-control" placeholder="Ex : Licence 1" required>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" name="addNiveau" class="btn btn-primary">Enregistrer</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header bg-light"><strong>Liste des niveaux (<?= $nb ?> / <?= $max ?>)</strong></div>
    <div class="card-body">
        <table class="table table-bordered table-hover datatable">
            <thead class="table-secondary">
                <tr>
                    <th>#</th>
                    <th>Libellé</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($niveaux as $niveau) : ?>
                <tr>
                    <td><?= $niveau['id_niveau'] ?></td>
                    <td><?= htmlspecialchars($niveau['libelle']) ?></td>
                    <td>
                        <a href="?page=classes&niveau=<?= $niveau['id_niveau'] ?>" class="btn btn-sm btn-info me-1">Voir classes</a>
                        <a href="traitements/action.php?supprimerNiveau=<?= $niveau['id_niveau'] ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Supprimer ce niveau ? Ses classes seront aussi supprimées.')">
                            Supprimer
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
